<?php
/**
 * Leads REST API for third-party CRMs.
 * Auth: "Authorization: Bearer rps_live_..." (or "X-API-Key: rps_live_...").
 *
 *   GET  /api/v1/leads.php                      list leads (newest first)
 *        ?since_id=120   only leads with id > 120 (best for syncing)
 *        ?since=2026-11-01T00:00:00  created on/after
 *        ?updated_since=...  changed on/after
 *        ?status=new&grade=LKG&limit=50&page=2
 *   GET  /api/v1/leads.php?id=123               one lead with its activity
 *   POST /api/v1/leads.php?id=123               update: status, follow_up (YYYY-MM-DD), note     [leads:write]
 *   POST /api/v1/leads.php                      create a lead: parent_name, phone, grade, ...    [leads:write]
 */
require dirname(__DIR__, 2) . '/app/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

function api_out(int $code, array $data): void { http_response_code($code); echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); exit; }
function api_input(): array
{
    $ct = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($ct, 'application/json') !== false) { $j = json_decode((string)file_get_contents('php://input'), true); return is_array($j) ? $j : []; }
    return $_POST;
}
function api_time(string $s): ?string { $t = strtotime($s); return $t ? date('Y-m-d H:i:s', $t) : null; }

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') api_out(204, []);
$key = api_authenticate();
if (!$key) {
    if (!too_many('apifail', 30, 10)) hit('apifail');
    api_out(401, ['error' => 'invalid_api_key', 'message' => 'Send a valid key as "Authorization: Bearer rps_live_..." – create one in Admin → Integrations.']);
}
// 120 requests per minute per key
$_SERVER['REMOTE_ADDR'] = 'key' . $key['id'];
if (too_many('api', 120, 1)) api_out(429, ['error' => 'rate_limited', 'message' => 'Max 120 requests per minute.']);
hit('api');

$id = (int)($_GET['id'] ?? 0);
$method = $_SERVER['REQUEST_METHOD'];

/* ---------------------------------------------------------------- read */
if ($method === 'GET') {
    if (!api_has_scope($key, 'leads:read')) api_out(403, ['error' => 'forbidden', 'message' => 'This key cannot read leads.']);
    if ($id) {
        $l = row('SELECT * FROM leads WHERE id = ?', [$id]);
        if (!$l) api_out(404, ['error' => 'not_found']);
        $act = array_map(fn($a) => ['note' => $a['note'], 'by' => $a['uname'] ?: 'Website', 'at' => str_replace(' ', 'T', $a['created_at'])],
            rows('SELECT a.*, u.name uname FROM lead_activity a LEFT JOIN users u ON u.id = a.user_id WHERE a.lead_id = ? ORDER BY a.id', [$id]));
        api_out(200, ['data' => lead_payload($l) + ['activity' => $act]]);
    }
    $w = []; $p = [];
    if (($v = (int)($_GET['since_id'] ?? 0)) > 0) { $w[] = 'id > ?'; $p[] = $v; }
    if (!empty($_GET['since']) && ($t = api_time((string)$_GET['since']))) { $w[] = 'created_at >= ?'; $p[] = $t; }
    if (!empty($_GET['updated_since']) && ($t = api_time((string)$_GET['updated_since']))) { $w[] = 'updated_at >= ?'; $p[] = $t; }
    if (!empty($_GET['status']) && isset(LEAD_STATUSES[$_GET['status']])) { $w[] = 'status = ?'; $p[] = $_GET['status']; }
    if (!empty($_GET['grade'])) { $w[] = 'grade = ?'; $p[] = (string)$_GET['grade']; }
    $W = $w ? 'WHERE ' . implode(' AND ', $w) : '';
    $limit = max(1, min(100, (int)($_GET['limit'] ?? 50)));
    $page = max(1, (int)($_GET['page'] ?? 1));
    $order = !empty($_GET['since_id']) ? 'id ASC' : 'id DESC';
    $total = (int)val("SELECT COUNT(*) FROM leads $W", $p);
    $list = rows("SELECT * FROM leads $W ORDER BY $order LIMIT $limit OFFSET " . (($page - 1) * $limit), $p);
    api_out(200, ['data' => array_map('lead_payload', $list), 'meta' => ['total' => $total, 'page' => $page, 'limit' => $limit, 'pages' => (int)ceil($total / $limit),
        'max_id' => (int)val('SELECT COALESCE(MAX(id),0) FROM leads')]]);
}

/* --------------------------------------------------------------- write */
if ($method === 'POST') {
    if (!api_has_scope($key, 'leads:write')) api_out(403, ['error' => 'forbidden', 'message' => 'This key is read-only. Tick "leads:write" when creating the key.']);
    $in = api_input();
    $by = 'API: ' . $key['name'];
    if ($id) {
        $l = row('SELECT * FROM leads WHERE id = ?', [$id]);
        if (!$l) api_out(404, ['error' => 'not_found']);
        $changes = [];
        if (isset($in['status'])) {
            if (!isset(LEAD_STATUSES[$in['status']])) api_out(422, ['error' => 'invalid_status', 'allowed' => array_keys(LEAD_STATUSES)]);
            if ($in['status'] !== $l['status']) { q('UPDATE leads SET status = ? WHERE id = ?', [$in['status'], $id]); $changes[] = 'Status: ' . (LEAD_STATUSES[$l['status']] ?? $l['status']) . ' → ' . LEAD_STATUSES[$in['status']]; }
        }
        if (array_key_exists('follow_up', $in)) {
            $f = $in['follow_up'] && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$in['follow_up']) ? (string)$in['follow_up'] : null;
            q('UPDATE leads SET follow_up = ? WHERE id = ?', [$f, $id]); $changes[] = 'Follow-up: ' . ($f ?: 'none');
        }
        $note = trim(mb_substr((string)($in['note'] ?? ''), 0, 2000));
        if ($changes) q('INSERT INTO lead_activity (lead_id, user_id, note, created_at) VALUES (?,?,?,?)', [$id, null, '[' . $by . '] ' . implode(' · ', $changes), now()]);
        if ($note !== '') q('INSERT INTO lead_activity (lead_id, user_id, note, created_at) VALUES (?,?,?,?)', [$id, null, '[' . $by . '] ' . $note, now()]);
        q('UPDATE leads SET updated_at = ? WHERE id = ?', [now(), $id]);
        api_out(200, ['data' => lead_payload(row('SELECT * FROM leads WHERE id = ?', [$id]))]);
    }
    // create
    $name = trim(mb_substr(strip_tags((string)($in['parent_name'] ?? '')), 0, 150));
    $phone = phone_digits((string)($in['phone'] ?? ''));
    if (strlen($phone) === 12 && str_starts_with($phone, '91')) $phone = substr($phone, 2);
    if ($name === '' || !preg_match('/^[6-9]\d{9}$/', $phone)) api_out(422, ['error' => 'validation', 'message' => 'parent_name and a valid 10-digit Indian mobile number are required.']);
    $t = now();
    q('INSERT INTO leads (parent_name, phone, email, child_name, grade, locality, message, source_page, utm_source, utm_medium, utm_campaign, status, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
        $name, $phone, filter_var($in['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: null, mb_substr((string)($in['child_name'] ?? ''), 0, 150) ?: null,
        in_array($in['grade'] ?? '', GRADES, true) ? $in['grade'] : null, mb_substr((string)($in['locality'] ?? ''), 0, 120) ?: null,
        mb_substr((string)($in['message'] ?? ''), 0, 1000) ?: null, mb_substr((string)($in['source'] ?? $by), 0, 120),
        mb_substr((string)($in['utm_source'] ?? ''), 0, 120) ?: null, mb_substr((string)($in['utm_medium'] ?? ''), 0, 120) ?: null,
        mb_substr((string)($in['utm_campaign'] ?? ''), 0, 120) ?: null, 'new', $t, $t]);
    $nid = (int)db()->lastInsertId();
    q('INSERT INTO lead_activity (lead_id, user_id, note, created_at) VALUES (?,?,?,?)', [$nid, null, 'Lead created via ' . $by, $t]);
    api_out(201, ['data' => lead_payload(row('SELECT * FROM leads WHERE id = ?', [$nid]))]);
}

api_out(405, ['error' => 'method_not_allowed']);
