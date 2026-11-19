<?php
/** CRM integrations: API keys (pull) and webhooks (push). */

const API_SCOPES = ['leads:read' => 'Read leads', 'leads:write' => 'Update lead status & add notes / create leads'];
const WEBHOOK_EVENTS = ['lead.created' => 'New lead from the website', 'lead.status_changed' => 'Lead status changed in the admin panel'];

/** Lead as the API / webhook sends it. */
function lead_payload(array $l): array
{
    $tz = (new DateTime('now'))->format('P');
    $iso = fn($d) => $d ? str_replace(' ', 'T', $d) . $tz : null;
    $digits = phone_digits((string)$l['phone']);
    return [
        'id' => (int)$l['id'],
        'created_at' => $iso($l['created_at']),
        'updated_at' => $iso($l['updated_at']),
        'parent_name' => $l['parent_name'],
        'phone' => $digits,
        'phone_e164' => strlen($digits) === 10 ? '+91' . $digits : '+' . $digits,
        'email' => $l['email'],
        'child_name' => $l['child_name'],
        'grade' => $l['grade'],
        'locality' => $l['locality'],
        'message' => $l['message'],
        'status' => $l['status'],
        'status_label' => LEAD_STATUSES[$l['status']] ?? $l['status'],
        'follow_up' => $l['follow_up'] ?: null,
        'source_page' => $l['source_page'],
        'utm_source' => $l['utm_source'],
        'utm_medium' => $l['utm_medium'],
        'utm_campaign' => $l['utm_campaign'],
        'school' => setting('school_name'),
        'admin_url' => site_url('admin/lead.php?id=' . (int)$l['id']),
    ];
}

/* ------------------------------------------------------------ API keys */
function api_key_generate(): string { return 'rps_live_' . bin2hex(random_bytes(20)); }
function api_key_hash(string $key): string { return hash('sha256', $key); }

/** Returns the api_keys row for the request's key, or null. */
function api_authenticate(): ?array
{
    $key = '';
    $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!$auth && function_exists('apache_request_headers')) { $h = array_change_key_case(apache_request_headers()); $auth = $h['authorization'] ?? ''; }
    if (stripos($auth, 'Bearer ') === 0) $key = trim(substr($auth, 7));
    if (!$key) $key = trim((string)($_SERVER['HTTP_X_API_KEY'] ?? ''));
    if (!$key && isset($_GET['api_key'])) $key = trim((string)$_GET['api_key']);
    if (!preg_match('/^rps_live_[a-f0-9]{40}$/', $key)) return null;
    $row = row('SELECT * FROM api_keys WHERE key_hash = ? AND revoked = 0', [api_key_hash($key)]);
    if ($row) q('UPDATE api_keys SET last_used_at = ?, last_ip = ?, uses = uses + 1 WHERE id = ?', [now(), client_ip(), $row['id']]);
    return $row;
}
function api_has_scope(array $key, string $scope): bool { return in_array($scope, explode(',', $key['scopes']), true); }

/* ------------------------------------------------------------ webhooks */
/** Only public http(s) URLs: blocks localhost and private / link-local networks. */
function webhook_url_ok(string $url, ?string &$why = null): bool
{
    $p = parse_url($url);
    if (!$p || !in_array(strtolower($p['scheme'] ?? ''), ['https', 'http'], true) || empty($p['host'])) { $why = 'Enter a full URL starting with https://'; return false; }
    $host = $p['host'];
    $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (gethostbynamel($host) ?: []);
    if (!$ips) { $why = 'That address could not be found (DNS).'; return false; }
    global $CONFIG;
    if (!empty($CONFIG['allow_private_webhooks'])) return true;   // local testing only; never set in production
    foreach ($ips as $ip) {
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) { $why = 'Private or local network addresses are not allowed.'; return false; }
    }
    return true;
}

/** POSTs a payload to one webhook and logs the result. Returns [status_code, error]. */
function webhook_send(array $wh, string $event, array $data, ?int $leadId = null): array
{
    $body = json_encode(['event' => $event, 'sent_at' => date('c'), 'school' => setting('school_name'), 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $sig = hash_hmac('sha256', $body, $wh['secret']);
    $headers = ['Content-Type: application/json', 'User-Agent: RishiPublicSchool-Webhook/1.0', 'X-RPS-Event: ' . $event, 'X-RPS-Signature: sha256=' . $sig];
    if ($wh['format'] === 'form') {
        $flat = ['event' => $event] + (isset($data['lead']) ? $data['lead'] : $data);
        $body = http_build_query(array_map(fn($v) => is_scalar($v) || $v === null ? (string)$v : json_encode($v), $flat));
        $headers[0] = 'Content-Type: application/x-www-form-urlencoded';
        $headers[3] = 'X-RPS-Signature: sha256=' . hash_hmac('sha256', $body, $wh['secret']);
    }
    $code = 0; $err = null; $t = microtime(true);
    $why = null;
    if (!webhook_url_ok($wh['url'], $why)) {
        $err = $why;
    } elseif (function_exists('curl_init')) {
        $ch = curl_init($wh['url']);
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $body, CURLOPT_HTTPHEADER => $headers, CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 6, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_FOLLOWLOCATION => false, CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS]);
        curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        if (curl_errno($ch)) $err = mb_substr(curl_error($ch), 0, 250);
        curl_close($ch);
    } else {
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => implode("\r\n", $headers), 'content' => $body, 'timeout' => 6, 'ignore_errors' => true, 'follow_location' => 0]]);
        $r = @file_get_contents($wh['url'], false, $ctx);
        if (isset($http_response_header[0]) && preg_match('~\s(\d{3})\s~', $http_response_header[0], $m)) $code = (int)$m[1];
        if ($r === false && !$code) $err = 'Connection failed';
    }
    if (!$err && ($code < 200 || $code >= 300)) $err = 'HTTP ' . $code;
    $ms = (int)round((microtime(true) - $t) * 1000);
    q('UPDATE webhooks SET last_status = ?, last_error = ?, last_sent_at = ? WHERE id = ?', [$code ?: null, $err, now(), $wh['id']]);
    q('INSERT INTO webhook_log (webhook_id, event, lead_id, status_code, error, duration_ms, created_at) VALUES (?,?,?,?,?,?,?)', [$wh['id'], $event, $leadId, $code ?: null, $err, $ms, now()]);
    if (random_int(1, 20) === 1) {
        $keep = (int)val('SELECT MIN(id) FROM (SELECT id FROM webhook_log ORDER BY id DESC LIMIT 300) t');
        if ($keep) q('DELETE FROM webhook_log WHERE id < ?', [$keep]);
    }
    return [$code, $err];
}

/** Sends an event for a lead to every active webhook subscribed to it. Never throws. */
function webhooks_fire(string $event, int $leadId, array $extra = []): void
{
    try {
        $hooks = rows('SELECT * FROM webhooks WHERE active = 1');
        if (!$hooks) return;
        $lead = row('SELECT * FROM leads WHERE id = ?', [$leadId]);
        if (!$lead) return;
        foreach ($hooks as $wh) {
            if (!in_array($event, explode(',', $wh['events']), true)) continue;
            webhook_send($wh, $event, ['lead' => lead_payload($lead)] + $extra, $leadId);
        }
    } catch (Throwable $e) { /* a failing CRM must never break the website */ }
}
