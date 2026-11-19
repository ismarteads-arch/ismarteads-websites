<?php
/** Receives admission enquiries from the website forms. Returns JSON. */
require dirname(__DIR__) . '/app/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

function out(int $code, array $data): void { http_response_code($code); echo json_encode($data); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(405, ['ok' => false, 'error' => 'Method not allowed']);

// Spam protection: hidden honeypot field, minimum fill time, per-IP rate limit
if (post('website') !== '') out(200, ['ok' => true]);
$ts = (int)post('ts', '0');
if ($ts && time() - $ts < 3) out(200, ['ok' => true]);
if (too_many('lead', 5, 10)) out(429, ['ok' => false, 'error' => 'Too many enquiries from this device. Please call us instead.']);

$name = mb_substr(strip_tags((string)post('parent')), 0, 150);
$phone = phone_digits((string)post('phone'));
$grade = (string)post('grade');
$data = [
    'parent_name' => $name,
    'phone' => $phone,
    'email' => filter_var(post('email'), FILTER_VALIDATE_EMAIL) ?: null,
    'child_name' => mb_substr(strip_tags((string)post('child')), 0, 150) ?: null,
    'grade' => in_array($grade, GRADES, true) ? $grade : null,
    'locality' => mb_substr(strip_tags((string)post('area')), 0, 120) ?: null,
    'message' => mb_substr(strip_tags((string)post('message')), 0, 1000) ?: null,
    'source_page' => mb_substr(strip_tags((string)post('source')), 0, 120) ?: null,
    'utm_source' => mb_substr(strip_tags((string)post('utm_source')), 0, 120) ?: null,
    'utm_medium' => mb_substr(strip_tags((string)post('utm_medium')), 0, 120) ?: null,
    'utm_campaign' => mb_substr(strip_tags((string)post('utm_campaign')), 0, 120) ?: null,
];
if ($name === '') out(422, ['ok' => false, 'error' => 'Please enter your name.']);
if (!preg_match('/^[6-9]\d{9}$/', $phone)) out(422, ['ok' => false, 'error' => 'Please enter a valid 10-digit mobile number.']);
if (!$data['grade']) out(422, ['ok' => false, 'error' => 'Please select the class you are seeking.']);

hit('lead');

// Same number enquired in the last 24h -> log activity on the existing lead instead of a duplicate
$dupe = row('SELECT id FROM leads WHERE phone = ? AND created_at > ? ORDER BY id DESC LIMIT 1', [$phone, date('Y-m-d H:i:s', time() - 86400)]);
if ($dupe) {
    q('INSERT INTO lead_activity (lead_id, user_id, note, created_at) VALUES (?,?,?,?)', [$dupe['id'], null, 'Repeat enquiry from website' . ($data['message'] ? ': ' . $data['message'] : ''), now()]);
    q('UPDATE leads SET updated_at = ? WHERE id = ?', [now(), $dupe['id']]);
    out(200, ['ok' => true, 'id' => (int)$dupe['id']]);
}

$t = now();
q('INSERT INTO leads (parent_name, phone, email, child_name, grade, locality, message, source_page, utm_source, utm_medium, utm_campaign, status, ip, user_agent, created_at, updated_at)
   VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
    $data['parent_name'], $data['phone'], $data['email'], $data['child_name'], $data['grade'], $data['locality'], $data['message'],
    $data['source_page'], $data['utm_source'], $data['utm_medium'], $data['utm_campaign'], 'new', client_ip(),
    mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255), $t, $t]);
$id = (int)db()->lastInsertId();
q('INSERT INTO lead_activity (lead_id, user_id, note, created_at) VALUES (?,?,?,?)', [$id, null, 'Lead created from website' . ($data['source_page'] ? ' (' . $data['source_page'] . ')' : ''), $t]);

// Email notification (uses the server's mail(); configure in Admin → Settings)
if (setting('notify_enabled', '1') === '1' && ($to = setting('notify_email'))) {
    $subject = 'New admission enquiry: ' . $name . ' (' . $data['grade'] . ')';
    $body = "New enquiry from the website\n\n"
        . "Parent: {$name}\nMobile: {$phone}\nChild: " . ($data['child_name'] ?? '-') . "\nClass: {$data['grade']}\n"
        . 'Locality: ' . ($data['locality'] ?? '-') . "\nMessage: " . ($data['message'] ?? '-') . "\nPage: " . ($data['source_page'] ?? '-') . "\n\n"
        . 'Open in admin: ' . site_url('admin/lead.php?id=' . $id) . "\n";
    $host = parse_url(site_url(), PHP_URL_HOST) ?: 'localhost';
    @mail($to, $subject, $body, "From: Website <no-reply@{$host}>\r\nContent-Type: text/plain; charset=UTF-8");
}

// Reply to the parent first, then push the lead to connected CRMs (webhooks)
http_response_code(200);
echo json_encode(['ok' => true, 'id' => $id]);
if (function_exists('litespeed_finish_request')) litespeed_finish_request();
elseif (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
else { @ob_end_flush(); @flush(); }
ignore_user_abort(true);
webhooks_fire('lead.created', $id);
exit;
