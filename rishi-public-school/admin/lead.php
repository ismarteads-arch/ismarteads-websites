<?php
require __DIR__ . '/_init.php';
$me = require_login();
$isNew = (bool)get('new');
$id = (int)get('id');
$lead = $isNew ? null : row('SELECT * FROM leads WHERE id = ?', [$id]);
if (!$isNew && !$lead) { flash('Lead not found.', 'error'); redirect('leads.php'); }

function log_activity(int $id, string $note): void { global $me; q('INSERT INTO lead_activity (lead_id, user_id, note, created_at) VALUES (?,?,?,?)', [$id, $me['id'], $note, now()]); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $act = (string)post('action');
    if ($act === 'delete' && $lead) {
        if ($me['role'] !== 'admin') { flash('Only administrators can delete leads.', 'error'); redirect('lead.php?id=' . $id); }
        q('DELETE FROM lead_activity WHERE lead_id = ?', [$id]); q('DELETE FROM leads WHERE id = ?', [$id]);
        flash('Lead deleted.'); redirect('leads.php');
    }
    if ($act === 'note' && $lead) {
        $n = trim((string)post('note'));
        if ($n !== '') { log_activity($id, $n); q('UPDATE leads SET updated_at = ? WHERE id = ?', [now(), $id]); flash('Note added.'); }
        redirect('lead.php?id=' . $id . '#activity');
    }
    // save details
    $phone = phone_digits((string)post('phone'));
    $f = [
        'parent_name' => mb_substr((string)post('parent_name'), 0, 150), 'phone' => $phone,
        'email' => filter_var(post('email'), FILTER_VALIDATE_EMAIL) ?: null,
        'child_name' => mb_substr((string)post('child_name'), 0, 150) ?: null, 'grade' => (string)post('grade') ?: null,
        'locality' => mb_substr((string)post('locality'), 0, 120) ?: null, 'message' => (string)post('message') ?: null,
        'status' => isset(LEAD_STATUSES[post('status')]) ? (string)post('status') : 'new',
        'follow_up' => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)post('follow_up')) ? (string)post('follow_up') : null,
        'source_page' => mb_substr((string)post('source_page'), 0, 120) ?: null,
    ];
    if ($f['parent_name'] === '' || strlen($phone) < 10) { flash('Parent name and a valid mobile number are required.', 'error'); redirect($isNew ? 'lead.php?new=1' : 'lead.php?id=' . $id); }
    if ($isNew) {
        $t = now();
        q('INSERT INTO leads (parent_name, phone, email, child_name, grade, locality, message, status, follow_up, source_page, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)',
            [$f['parent_name'], $f['phone'], $f['email'], $f['child_name'], $f['grade'], $f['locality'], $f['message'], $f['status'], $f['follow_up'], $f['source_page'] ?: 'Added by staff', $t, $t]);
        $nid = (int)db()->lastInsertId();
        log_activity($nid, 'Lead added manually by ' . $me['name'] . ($f['source_page'] ? ' (' . $f['source_page'] . ')' : ''));
        flash('Lead added.'); redirect('lead.php?id=' . $nid);
    }
    $changes = [];
    if ($lead['status'] !== $f['status']) $changes[] = 'Status: ' . (LEAD_STATUSES[$lead['status']] ?? $lead['status']) . ' → ' . LEAD_STATUSES[$f['status']];
    if (($lead['follow_up'] ?? '') !== ($f['follow_up'] ?? '')) $changes[] = 'Follow-up set to ' . ($f['follow_up'] ? date('j M Y', strtotime($f['follow_up'])) : 'none');
    q('UPDATE leads SET parent_name=?, phone=?, email=?, child_name=?, grade=?, locality=?, message=?, status=?, follow_up=?, source_page=?, updated_at=? WHERE id=?',
        [$f['parent_name'], $f['phone'], $f['email'], $f['child_name'], $f['grade'], $f['locality'], $f['message'], $f['status'], $f['follow_up'], $f['source_page'], now(), $id]);
    if ($changes) log_activity($id, implode(' · ', $changes));
    if ($lead['status'] !== $f['status']) webhooks_fire('lead.status_changed', $id, ['previous_status' => $lead['status']]);
    flash('Lead saved.'); redirect('lead.php?id=' . $id);
}

$L = $lead ?? ['parent_name' => '', 'phone' => '', 'email' => '', 'child_name' => '', 'grade' => '', 'locality' => '', 'message' => '', 'status' => 'new', 'follow_up' => '', 'source_page' => 'Phone call', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'created_at' => now(), 'ip' => ''];
$activity = $lead ? rows('SELECT a.*, u.name uname FROM lead_activity a LEFT JOIN users u ON u.id = a.user_id WHERE a.lead_id = ? ORDER BY a.id DESC', [$id]) : [];
$locs = array_unique(array_merge(localities(), $L['locality'] ? [$L['locality']] : []));
admin_header($isNew ? 'Add Lead' : $L['parent_name'], 'leads');
?>
<p><a href="leads.php" class="small">← All leads</a></p>
<div class="grid-side">
  <form method="post" class="card"><?= csrf_field() ?>
    <div class="card-head"><h2><?= $isNew ? 'New lead' : 'Lead details' ?></h2><?php if (!$isNew): ?><?= status_badge($L['status']) ?><?php endif; ?></div>
    <div class="grid2">
      <div class="field"><label>Parent name *</label><input name="parent_name" value="<?= e($L['parent_name']) ?>" required></div>
      <div class="field"><label>Mobile *</label><input name="phone" value="<?= e($L['phone']) ?>" required maxlength="13"></div>
      <div class="field"><label>Child name</label><input name="child_name" value="<?= e($L['child_name']) ?>"></div>
      <div class="field"><label>Class</label><select name="grade"><option value="">—</option><?php foreach (GRADES as $g): ?><option <?= $L['grade'] === $g ? 'selected' : '' ?>><?= e($g) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Locality</label><select name="locality"><option value="">—</option><?php foreach ($locs as $x): ?><option <?= $L['locality'] === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?><option <?= $L['locality'] === 'Other' ? 'selected' : '' ?>>Other</option></select></div>
      <div class="field"><label>Email</label><input type="email" name="email" value="<?= e($L['email']) ?>"></div>
    </div>
    <div class="field"><label>Message / requirement</label><textarea name="message" rows="3"><?= e($L['message']) ?></textarea></div>
    <div class="grid3">
      <div class="field"><label>Status</label><select name="status"><?php foreach (LEAD_STATUSES as $k => $v): ?><option value="<?= $k ?>" <?= $L['status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Next follow-up</label><input type="date" name="follow_up" value="<?= e($L['follow_up']) ?>"></div>
      <div class="field"><label>Source</label><input name="source_page" value="<?= e($L['source_page']) ?>" list="srcs"><datalist id="srcs"><option>Phone call</option><option>Walk-in</option><option>WhatsApp</option><option>Referral</option><option>Google Ads</option><option>Facebook / Instagram</option><option>Pamphlet / Banner</option></datalist></div>
    </div>
    <div class="row-btns">
      <button class="btn primary" name="action" value="save"><?= $isNew ? 'Add lead' : 'Save changes' ?></button>
      <?php if (!$isNew && $me['role'] === 'admin'): ?><button class="btn danger" name="action" value="delete" data-confirm="Delete this lead and its history permanently?">Delete</button><?php endif; ?>
    </div>
  </form>

  <?php if (!$isNew): ?>
  <div>
    <div class="card">
      <h2>Quick actions</h2>
      <div class="qa">
        <a class="btn block" href="<?= e(tel($L['phone'])) ?>">📞 Call <?= e(phone_fmt($L['phone'])) ?></a>
        <a class="btn block wa" target="_blank" href="https://wa.me/91<?= e(phone_digits($L['phone'])) ?>?text=<?= rawurlencode('Hello ' . $L['parent_name'] . ', thank you for your enquiry at ' . setting('school_name') . '. ') ?>">💬 WhatsApp</a>
      </div>
      <dl class="meta">
        <dt>Received</dt><dd><?= e(date('j M Y, g:i a', strtotime($L['created_at']))) ?></dd>
        <?php if ($L['utm_source'] || $L['utm_campaign']): ?><dt>Campaign</dt><dd><?= e(trim($L['utm_source'] . ' / ' . $L['utm_medium'] . ' / ' . $L['utm_campaign'], ' /')) ?></dd><?php endif; ?>
        <?php if ($L['ip']): ?><dt>IP</dt><dd><?= e($L['ip']) ?></dd><?php endif; ?>
      </dl>
    </div>
    <div class="card" id="activity">
      <h2>Notes &amp; activity</h2>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="note">
        <div class="field"><textarea name="note" rows="2" placeholder="e.g. Called – parent will visit on Saturday 10 AM" required></textarea></div>
        <button class="btn small primary">Add note</button>
      </form>
      <ul class="timeline">
        <?php foreach ($activity as $a): ?><li><p><?= nl2br(e($a['note'])) ?></p><small><?= e($a['uname'] ?: 'Website') ?> · <?= e(date('j M Y, g:i a', strtotime($a['created_at']))) ?></small></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php admin_footer();
