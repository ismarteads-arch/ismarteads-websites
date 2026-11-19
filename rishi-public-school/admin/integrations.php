<?php
require __DIR__ . '/_init.php';
$me = require_login();
require_admin();
$tab = get('tab', 'keys');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = (string)post('form');
    if ($f === 'key_new') {
        $name = trim(mb_substr((string)post('name'), 0, 120)) ?: 'CRM';
        $scopes = array_values(array_intersect(array_keys(API_SCOPES), (array)($_POST['scopes'] ?? [])));
        if (!$scopes) $scopes = ['leads:read'];
        $key = api_key_generate();
        q('INSERT INTO api_keys (name, key_prefix, key_hash, scopes, revoked, uses, created_by, created_at) VALUES (?,?,?,?,0,0,?,?)',
            [$name, substr($key, 0, 16), api_key_hash($key), implode(',', $scopes), $me['id'], now()]);
        $_SESSION['new_api_key'] = ['name' => $name, 'key' => $key];
        redirect('integrations.php?tab=keys');
    }
    if ($f === 'key_revoke') {
        q('UPDATE api_keys SET revoked = 1 WHERE id = ?', [(int)post('id')]);
        flash('API key revoked. Any CRM using it is now blocked.');
        redirect('integrations.php?tab=keys');
    }
    if ($f === 'hook_save') {
        $id = (int)post('id');
        $url = trim((string)post('url'));
        $why = null;
        if (!webhook_url_ok($url, $why)) { flash('Webhook URL: ' . $why, 'error'); redirect('integrations.php?tab=webhooks' . ($id ? '&edit=' . $id : '&edit=new')); }
        $events = array_values(array_intersect(array_keys(WEBHOOK_EVENTS), (array)($_POST['events'] ?? [])));
        if (!$events) $events = ['lead.created'];
        $vals = [trim(mb_substr((string)post('name'), 0, 120)) ?: 'CRM webhook', $url, implode(',', $events), post('format') === 'form' ? 'form' : 'json', post('active') ? 1 : 0];
        if ($id) q('UPDATE webhooks SET name=?, url=?, events=?, format=?, active=? WHERE id=?', [...$vals, $id]);
        else { q('INSERT INTO webhooks (name, url, events, format, active, secret, created_at) VALUES (?,?,?,?,?,?,?)', [...$vals, 'whsec_' . bin2hex(random_bytes(16)), now()]); $id = (int)db()->lastInsertId(); }
        flash('Webhook saved. Use "Send test" to check your CRM receives it.');
        redirect('integrations.php?tab=webhooks');
    }
    if ($f === 'hook_test') {
        $wh = row('SELECT * FROM webhooks WHERE id = ?', [(int)post('id')]);
        if ($wh) {
            $sample = row('SELECT * FROM leads ORDER BY id DESC LIMIT 1');
            $lead = $sample ? lead_payload($sample) : ['id' => 0, 'parent_name' => 'Test Parent', 'phone' => '9876543210', 'phone_e164' => '+919876543210', 'grade' => 'LKG', 'status' => 'new', 'status_label' => 'New'];
            [$code, $err] = webhook_send($wh, 'test', ['lead' => $lead, 'note' => 'This is a test from the Rishi Public School admin panel.']);
            $err ? flash('Test failed: ' . $err . ($code ? ' (HTTP ' . $code . ')' : ''), 'error') : flash('Test delivered successfully (HTTP ' . $code . ').');
        }
        redirect('integrations.php?tab=webhooks');
    }
    if ($f === 'hook_delete') {
        q('DELETE FROM webhook_log WHERE webhook_id = ?', [(int)post('id')]);
        q('DELETE FROM webhooks WHERE id = ?', [(int)post('id')]);
        flash('Webhook deleted.');
        redirect('integrations.php?tab=webhooks');
    }
    if ($f === 'hook_secret') {
        q('UPDATE webhooks SET secret = ? WHERE id = ?', ['whsec_' . bin2hex(random_bytes(16)), (int)post('id')]);
        flash('Signing secret regenerated. Update it in your CRM.');
        redirect('integrations.php?tab=webhooks');
    }
}

$apiUrl = site_url('api/v1/leads.php');
admin_header('Integrations / API', 'integrations');
?>
<div class="tabs">
  <a href="integrations.php?tab=keys" class="<?= $tab === 'keys' ? 'on' : '' ?>">🔑 API Keys</a>
  <a href="integrations.php?tab=webhooks" class="<?= $tab === 'webhooks' ? 'on' : '' ?>">⚡ Webhooks (instant push)</a>
  <a href="integrations.php?tab=docs" class="<?= $tab === 'docs' ? 'on' : '' ?>">📘 Developer guide</a>
</div>

<?php if ($tab === 'keys'):
    $new = $_SESSION['new_api_key'] ?? null; unset($_SESSION['new_api_key']);
    $keys = rows('SELECT * FROM api_keys ORDER BY revoked, id DESC'); ?>
<?php if ($new): ?>
<div class="card keybox">
  <h2>✅ New API key for “<?= e($new['name']) ?>”</h2>
  <p><b>Copy it now and keep it safe. It will not be shown again.</b> Anyone with this key can read your leads.</p>
  <div class="copyrow"><code id="newKey"><?= e($new['key']) ?></code><button type="button" class="btn primary small" data-copy="newKey">Copy</button></div>
  <p class="muted small">API address: <code><?= e($apiUrl) ?></code></p>
</div>
<?php endif; ?>
<div class="grid-side">
  <div class="card">
    <h2>API keys</h2>
    <p class="muted small">Give one key to each CRM or developer. Revoke a key anytime to cut off its access instantly.</p>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Name</th><th>Key</th><th>Access</th><th>Last used</th><th></th></tr></thead><tbody>
      <?php foreach ($keys as $k): ?>
        <tr class="<?= $k['revoked'] ? 'revoked' : '' ?>">
          <td><b><?= e($k['name']) ?></b><br><small class="muted">Created <?= e(date('j M Y', strtotime($k['created_at']))) ?></small></td>
          <td><code><?= e($k['key_prefix']) ?>…</code></td>
          <td><?php foreach (explode(',', $k['scopes']) as $sc): ?><span class="tag"><?= e($sc) ?></span> <?php endforeach; ?></td>
          <td><small><?= $k['last_used_at'] ? e(date('j M, g:i a', strtotime($k['last_used_at']))) . '<br>' . (int)$k['uses'] . ' requests' : 'Never' ?></small></td>
          <td><?php if ($k['revoked']): ?><span class="badge t-rejected">Revoked</span><?php else: ?>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="form" value="key_revoke"><input type="hidden" name="id" value="<?= $k['id'] ?>"><button class="btn small danger" data-confirm="Revoke this key? The CRM using it will stop receiving leads.">Revoke</button></form><?php endif; ?></td>
        </tr>
      <?php endforeach; if (!$keys): ?><tr><td colspan="5" class="muted">No API keys yet. Generate one on the right.</td></tr><?php endif; ?>
    </tbody></table></div>
  </div>
  <form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="form" value="key_new">
    <h2>Generate API key</h2>
    <div class="field"><label>Name (who is it for?)</label><input name="name" required placeholder="e.g. iSmart CRM, Zoho, LeadSquared"></div>
    <div class="field"><label>Access</label>
      <?php foreach (API_SCOPES as $sc => $lab): ?><label class="check"><input type="checkbox" name="scopes[]" value="<?= $sc ?>" <?= $sc === 'leads:read' ? 'checked' : '' ?>> <span><b><?= $sc ?></b><br><small class="muted"><?= e($lab) ?></small></span></label><?php endforeach; ?>
    </div>
    <button class="btn primary block">🔑 Generate key</button>
    <p class="muted small" style="margin-top:.8rem">The CRM uses the key to <b>pull</b> leads. To <b>push</b> each new lead instantly, add a Webhook instead (or as well).</p>
  </form>
</div>

<?php elseif ($tab === 'webhooks'):
    $hooks = rows('SELECT * FROM webhooks ORDER BY id');
    $ed = get('edit');
    $W = $ed && $ed !== 'new' ? row('SELECT * FROM webhooks WHERE id = ?', [(int)$ed]) : null; ?>
<?php if ($ed): $W = $W ?? ['id' => 0, 'name' => '', 'url' => '', 'events' => 'lead.created', 'format' => 'json', 'active' => 1]; ?>
<p><a href="integrations.php?tab=webhooks" class="small">← All webhooks</a></p>
<form method="post" class="card narrow"><?= csrf_field() ?><input type="hidden" name="form" value="hook_save"><input type="hidden" name="id" value="<?= (int)$W['id'] ?>">
  <h2><?= $W['id'] ? 'Edit webhook' : 'Add webhook' ?></h2>
  <div class="field"><label>Name</label><input name="name" value="<?= e($W['name']) ?>" placeholder="e.g. Zoho via Zapier"></div>
  <div class="field"><label>Webhook URL (from your CRM, Zapier, Make or Pabbly)</label><input name="url" value="<?= e($W['url']) ?>" required placeholder="https://hooks.zapier.com/hooks/catch/…"></div>
  <div class="field"><label>Send when</label>
    <?php foreach (WEBHOOK_EVENTS as $ev => $lab): ?><label class="check"><input type="checkbox" name="events[]" value="<?= $ev ?>" <?= in_array($ev, explode(',', $W['events']), true) ? 'checked' : '' ?>> <span><b><?= $ev ?></b> – <?= e($lab) ?></span></label><?php endforeach; ?></div>
  <div class="field"><label>Format</label><select name="format"><option value="json">JSON (recommended – Zapier, Make, Pabbly, most CRMs)</option><option value="form" <?= $W['format'] === 'form' ? 'selected' : '' ?>>Form fields (for older CRMs / Google Apps Script)</option></select></div>
  <label class="check"><input type="checkbox" name="active" value="1" <?= $W['active'] ? 'checked' : '' ?>> Active</label>
  <button class="btn primary">Save webhook</button>
</form>
<?php else: ?>
<div class="card">
  <div class="card-head"><h2>Webhooks</h2><a href="integrations.php?tab=webhooks&edit=new" class="btn primary small">+ Add webhook</a></div>
  <p class="muted small">Every new enquiry is sent to these URLs within seconds. Delivery happens after the parent sees their thank-you message, so a slow CRM never delays the website.</p>
  <?php foreach ($hooks as $h): $ok = $h['last_sent_at'] && !$h['last_error']; ?>
  <div class="hook">
    <div class="hook-top">
      <div><b><?= e($h['name']) ?></b> <?= $h['active'] ? '<span class="badge t-published">Active</span>' : '<span class="badge t-rejected">Paused</span>' ?><br><code class="small"><?= e($h['url']) ?></code></div>
      <div class="right small"><?php if ($h['last_sent_at']): ?><span class="<?= $ok ? 'ok' : 'late' ?>"><?= $ok ? '✓ Last delivery OK' : '✗ ' . e($h['last_error']) ?></span><br><span class="muted"><?= e(date('j M, g:i a', strtotime($h['last_sent_at']))) ?></span><?php else: ?><span class="muted">Not sent yet</span><?php endif; ?></div>
    </div>
    <p class="small muted">Events: <?= e(str_replace(',', ', ', $h['events'])) ?> · Format: <?= e(strtoupper($h['format'])) ?> · Signing secret: <code id="sec<?= $h['id'] ?>"><?= e($h['secret']) ?></code> <button type="button" class="btn small ghost" data-copy="sec<?= $h['id'] ?>">Copy</button></p>
    <div class="row-btns">
      <form method="post"><?= csrf_field() ?><input type="hidden" name="form" value="hook_test"><input type="hidden" name="id" value="<?= $h['id'] ?>"><button class="btn small primary">⚡ Send test</button></form>
      <a class="btn small" href="integrations.php?tab=webhooks&edit=<?= $h['id'] ?>">Edit</a>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="form" value="hook_secret"><input type="hidden" name="id" value="<?= $h['id'] ?>"><button class="btn small" data-confirm="Create a new signing secret? You must update it in your CRM.">New secret</button></form>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="form" value="hook_delete"><input type="hidden" name="id" value="<?= $h['id'] ?>"><button class="btn small danger" data-confirm="Delete this webhook?">Delete</button></form>
    </div>
    <?php $log = rows('SELECT * FROM webhook_log WHERE webhook_id = ? ORDER BY id DESC LIMIT 5', [$h['id']]); if ($log): ?>
    <table class="table mini"><thead><tr><th>When</th><th>Event</th><th>Lead</th><th>Result</th><th>Time</th></tr></thead><tbody>
      <?php foreach ($log as $g): ?><tr><td><?= e(date('j M, g:i:s a', strtotime($g['created_at']))) ?></td><td><?= e($g['event']) ?></td><td><?= $g['lead_id'] ? '<a href="lead.php?id=' . (int)$g['lead_id'] . '">#' . (int)$g['lead_id'] . '</a>' : '—' ?></td><td class="<?= $g['error'] ? 'late' : 'ok' ?>"><?= $g['error'] ? e($g['error']) : 'HTTP ' . (int)$g['status_code'] ?></td><td><?= (int)$g['duration_ms'] ?> ms</td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?>
  </div>
  <?php endforeach; if (!$hooks): ?><p class="muted">No webhooks yet. Paste a URL from your CRM, Zapier, Make or Pabbly Connect to start pushing leads automatically.</p><?php endif; ?>
</div>
<?php endif; ?>

<?php else: ?>
<div class="card docs narrow">
  <h2>Connect a CRM: two ways</h2>
  <div class="grid2">
    <div class="opt"><h3>⚡ Push (webhook) – easiest</h3><p>Best for Zapier, Make, Pabbly Connect, LeadSquared, Zoho Flow, HubSpot (via Zapier) and Google Sheets. Paste their "catch hook" URL under <b>Webhooks</b>, then click <b>Send test</b>. Every new enquiry arrives within seconds.</p></div>
    <div class="opt"><h3>🔑 Pull (API key)</h3><p>Best for custom CRMs and ERPs (e.g. iSmart CRM, Fedena, Campusbrain integrations). The CRM calls the API every few minutes with an API key and fetches new leads.</p></div>
  </div>

  <h2>REST API</h2>
  <p>Base URL: <code><?= e($apiUrl) ?></code><br>Authentication: header <code>Authorization: Bearer rps_live_…</code> (or <code>X-API-Key</code>). Limit: 120 requests per minute per key.</p>
  <table class="table mini"><thead><tr><th>Request</th><th>What it does</th><th>Access</th></tr></thead><tbody>
    <tr><td><code>GET ?since_id=120</code></td><td>Leads with ID greater than 120, oldest first (best for syncing). Save <code>meta.max_id</code> for the next call.</td><td>leads:read</td></tr>
    <tr><td><code>GET ?since=2026-11-01T00:00:00</code></td><td>Leads created on/after a date. Also <code>updated_since</code>, <code>status</code>, <code>grade</code>, <code>limit</code> (max 100), <code>page</code></td><td>leads:read</td></tr>
    <tr><td><code>GET ?id=123</code></td><td>One lead with its notes and activity history</td><td>leads:read</td></tr>
    <tr><td><code>POST ?id=123</code></td><td>Update a lead: <code>status</code>, <code>follow_up</code> (YYYY-MM-DD), <code>note</code>. Changes show in the lead's history.</td><td>leads:write</td></tr>
    <tr><td><code>POST</code></td><td>Create a lead (e.g. from a walk-in app or a Facebook Lead Ads connector): <code>parent_name</code>, <code>phone</code>, <code>grade</code>, <code>child_name</code>, <code>locality</code>, <code>message</code>, <code>source</code>, <code>utm_*</code></td><td>leads:write</td></tr>
  </tbody></table>
  <p>Status values: <?php foreach (LEAD_STATUSES as $k => $v): ?><code><?= $k ?></code> <?php endforeach; ?></p>

  <h3>Example: fetch new leads</h3>
<pre>curl "<?= e($apiUrl) ?>?since_id=0&amp;limit=50" \
  -H "Authorization: Bearer rps_live_YOUR_KEY"</pre>
  <h3>Example: mark a lead as admitted</h3>
<pre>curl -X POST "<?= e($apiUrl) ?>?id=123" \
  -H "Authorization: Bearer rps_live_YOUR_KEY" \
  -H "Content-Type: application/json" \
  -d '{"status":"admitted","note":"Fee paid, admission confirmed"}'</pre>
  <h3>Lead fields (API &amp; webhooks)</h3>
<pre><?= e(json_encode(lead_payload(['id' => 123, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'), 'parent_name' => 'Priya Sharma', 'phone' => '9845012345', 'email' => null, 'child_name' => 'Aarav', 'grade' => 'Nursery', 'locality' => 'Chandapura', 'message' => 'Visit on Saturday', 'status' => 'new', 'follow_up' => null, 'source_page' => 'admissions', 'utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'admissions-2027']), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?></pre>

  <h2>Webhook format</h2>
  <p>Each delivery is an HTTP <code>POST</code> with a JSON body <code>{"event":"lead.created","sent_at":"…","school":"…","data":{"lead":{…}}}</code>. For <code>lead.status_changed</code>, <code>data.previous_status</code> is included too.</p>
  <p><b>Verifying it came from your website:</b> the header <code>X-RPS-Signature: sha256=…</code> is an HMAC-SHA256 of the raw body using the webhook's signing secret.</p>
<pre>// PHP
$expected = 'sha256=' . hash_hmac('sha256', file_get_contents('php://input'), 'whsec_YOUR_SECRET');
$valid = hash_equals($expected, $_SERVER['HTTP_X_RPS_SIGNATURE'] ?? '');

// Node.js
const sig = 'sha256=' + crypto.createHmac('sha256', SECRET).update(rawBody).digest('hex');</pre>
  <p class="muted small">Your CRM should reply with HTTP 2xx. Failed deliveries are shown in the webhook's log so you can spot problems. The lead is always saved in this admin panel either way.</p>
</div>
<?php endif; ?>
<script>
document.querySelectorAll('[data-copy]').forEach(function (b) {
  b.addEventListener('click', function () {
    var t = document.getElementById(b.getAttribute('data-copy')).textContent;
    (navigator.clipboard ? navigator.clipboard.writeText(t) : Promise.reject()).then(function () { b.textContent = 'Copied ✓'; }).catch(function () {
      var r = document.createRange(); r.selectNodeContents(document.getElementById(b.getAttribute('data-copy'))); var s = getSelection(); s.removeAllRanges(); s.addRange(r); b.textContent = 'Selected – press Ctrl+C';
    });
  });
});
</script>
<?php admin_footer();
