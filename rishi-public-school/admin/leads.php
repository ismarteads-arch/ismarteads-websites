<?php
require __DIR__ . '/_init.php';
$me = require_login();

/* ---- bulk actions */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $ids = array_values(array_filter(array_map('intval', (array)($_POST['ids'] ?? []))));
    $act = (string)post('bulk');
    if ($ids && isset(LEAD_STATUSES[$act])) {
        foreach ($ids as $id) {
            $prev = (string)val('SELECT status FROM leads WHERE id = ?', [$id]);
            q('UPDATE leads SET status = ?, updated_at = ? WHERE id = ?', [$act, now(), $id]);
            if ($prev !== $act) webhooks_fire('lead.status_changed', $id, ['previous_status' => $prev]);
            q('INSERT INTO lead_activity (lead_id, user_id, note, created_at) VALUES (?,?,?,?)', [$id, $me['id'], 'Status changed to ' . LEAD_STATUSES[$act] . ' (bulk)', now()]);
        }
        flash(count($ids) . ' lead(s) updated.');
    } elseif ($ids && $act === 'delete') {
        if ($me['role'] !== 'admin') flash('Only administrators can delete leads.', 'error');
        else {
            foreach ($ids as $id) { q('DELETE FROM lead_activity WHERE lead_id = ?', [$id]); q('DELETE FROM leads WHERE id = ?', [$id]); }
            flash(count($ids) . ' lead(s) deleted.');
        }
    }
    redirect('leads.php?' . (string)post('qs'));
}

/* ---- filters */
$where = []; $p = [];
if ($s = get('q')) {
    $d = phone_digits($s);
    $where[] = '(parent_name LIKE ? OR phone LIKE ? OR child_name LIKE ? OR email LIKE ?)';
    array_push($p, "%$s%", $d !== '' ? "%$d%" : "%$s%", "%$s%", "%$s%");
}
if (($st = get('status')) && isset(LEAD_STATUSES[$st])) { $where[] = 'status = ?'; $p[] = $st; }
if ($g = get('grade')) { $where[] = 'grade = ?'; $p[] = $g; }
if ($l = get('locality')) { $where[] = 'locality = ?'; $p[] = $l; }
if ($src = get('source')) { $where[] = '(utm_source = ? OR source_page = ?)'; $p[] = $src; $p[] = $src; }
if (($f = get('from')) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $f)) { $where[] = 'created_at >= ?'; $p[] = "$f 00:00:00"; }
if (($t = get('to')) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $t)) { $where[] = 'created_at <= ?'; $p[] = "$t 23:59:59"; }
if (get('due')) { $where[] = "follow_up IS NOT NULL AND follow_up <> '' AND follow_up <= ? AND status NOT IN ('admitted','not_interested')"; $p[] = date('Y-m-d'); }
$W = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$sort = ['newest' => 'id DESC', 'oldest' => 'id ASC', 'followup' => "CASE WHEN follow_up IS NULL OR follow_up = '' THEN 1 ELSE 0 END, follow_up ASC", 'name' => 'parent_name ASC'][get('sort', 'newest')] ?? 'id DESC';

/* ---- CSV export */
if (get('export')) {
    $all = rows("SELECT * FROM leads $W ORDER BY id DESC", $p);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="leads-' . date('Y-m-d') . '.csv"');
    $o = fopen('php://output', 'w');
    fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['ID', 'Received', 'Parent', 'Mobile', 'Email', 'Child', 'Class', 'Locality', 'Message', 'Status', 'Follow-up', 'Page', 'UTM Source', 'UTM Medium', 'UTM Campaign']);
    foreach ($all as $r) fputcsv($o, [$r['id'], $r['created_at'], $r['parent_name'], $r['phone'], $r['email'], $r['child_name'], $r['grade'], $r['locality'], $r['message'], LEAD_STATUSES[$r['status']] ?? $r['status'], $r['follow_up'], $r['source_page'], $r['utm_source'], $r['utm_medium'], $r['utm_campaign']]);
    exit;
}

$per = 25; $page = max(1, (int)get('p', '1'));
$total = (int)val("SELECT COUNT(*) FROM leads $W", $p);
$list = rows("SELECT * FROM leads $W ORDER BY $sort LIMIT $per OFFSET " . (($page - 1) * $per), $p);
$counts = [];
foreach (rows('SELECT status, COUNT(*) n FROM leads GROUP BY status') as $r) $counts[$r['status']] = (int)$r['n'];
$locs = array_column(rows("SELECT DISTINCT locality FROM leads WHERE locality IS NOT NULL AND locality <> '' ORDER BY locality"), 'locality');

admin_header('Leads', 'leads');
?>
<div class="tabs">
  <a href="leads.php" class="<?= !get('status') && !get('due') ? 'on' : '' ?>">All <em><?= array_sum($counts) ?></em></a>
  <?php foreach (LEAD_STATUSES as $k => $v): ?><a href="leads.php?status=<?= $k ?>" class="<?= get('status') === $k ? 'on' : '' ?>"><?= e($v) ?> <em><?= $counts[$k] ?? 0 ?></em></a><?php endforeach; ?>
  <a href="leads.php?due=1" class="<?= get('due') ? 'on' : '' ?>">⏰ Follow-ups due</a>
</div>

<form class="filters card" method="get">
  <?php if (get('status')): ?><input type="hidden" name="status" value="<?= e(get('status')) ?>"><?php endif; ?>
  <input name="q" value="<?= e(get('q')) ?>" placeholder="Search name, mobile, email…">
  <select name="grade"><option value="">All classes</option><?php foreach (GRADES as $g): ?><option <?= get('grade') === $g ? 'selected' : '' ?>><?= e($g) ?></option><?php endforeach; ?></select>
  <select name="locality"><option value="">All localities</option><?php foreach ($locs as $x): ?><option <?= get('locality') === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select>
  <label class="inl">From <input type="date" name="from" value="<?= e(get('from')) ?>"></label>
  <label class="inl">To <input type="date" name="to" value="<?= e(get('to')) ?>"></label>
  <select name="sort"><option value="newest">Newest first</option><option value="oldest" <?= get('sort') === 'oldest' ? 'selected' : '' ?>>Oldest first</option><option value="followup" <?= get('sort') === 'followup' ? 'selected' : '' ?>>Follow-up date</option><option value="name" <?= get('sort') === 'name' ? 'selected' : '' ?>>Name A–Z</option></select>
  <button class="btn">Filter</button>
  <a class="btn ghost" href="leads.php">Reset</a>
  <span class="spacer"></span>
  <a class="btn" href="<?= e(admin_url_keep(['export' => 1])) ?>">⬇ Export CSV</a>
  <a class="btn primary" href="lead.php?new=1">+ Add lead</a>
</form>

<form method="post" class="card">
  <?= csrf_field() ?><input type="hidden" name="qs" value="<?= e(http_build_query($_GET)) ?>">
  <div class="card-head">
    <p class="muted"><?= $total ?> lead(s) found</p>
    <div class="bulk">With selected:
      <select name="bulk"><option value="">Choose action…</option><?php foreach (LEAD_STATUSES as $k => $v): ?><option value="<?= $k ?>">Mark as <?= e($v) ?></option><?php endforeach; ?><?php if ($me['role'] === 'admin'): ?><option value="delete">Delete</option><?php endif; ?></select>
      <button class="btn small" data-confirm-bulk>Apply</button>
    </div>
  </div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th><input type="checkbox" data-check-all></th><th>Parent / Mobile</th><th>Child · Class</th><th>Locality</th><th>Status</th><th>Follow-up</th><th>Received</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($list as $r): $late = $r['follow_up'] && $r['follow_up'] <= date('Y-m-d') && !in_array($r['status'], ['admitted', 'not_interested'], true); ?>
      <tr>
        <td><input type="checkbox" name="ids[]" value="<?= (int)$r['id'] ?>"></td>
        <td><a href="lead.php?id=<?= (int)$r['id'] ?>"><b><?= e($r['parent_name']) ?></b></a><br><a href="<?= e(tel($r['phone'])) ?>" class="small"><?= e(phone_fmt($r['phone'])) ?></a></td>
        <td><?= e($r['child_name'] ?: '—') ?><br><small class="muted"><?= e($r['grade']) ?></small></td>
        <td><?= e($r['locality'] ?: '—') ?></td>
        <td><?= status_badge($r['status']) ?></td>
        <td class="<?= $late ? 'late' : '' ?>"><?= $r['follow_up'] ? e(date('j M', strtotime($r['follow_up']))) : '—' ?></td>
        <td><small><?= e(date('j M Y, g:i a', strtotime($r['created_at']))) ?></small><?php if ($r['utm_source']): ?><br><span class="tag"><?= e($r['utm_source']) ?></span><?php endif; ?></td>
        <td class="nowrap"><a class="icon-btn" href="https://wa.me/91<?= e(phone_digits($r['phone'])) ?>" target="_blank" title="WhatsApp">💬</a> <a class="icon-btn" href="lead.php?id=<?= (int)$r['id'] ?>" title="Open">→</a></td>
      </tr>
    <?php endforeach; if (!$list): ?><tr><td colspan="8" class="muted center">No leads match these filters.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <?= pager($total, $per, $page) ?>
</form>
<?php admin_footer();
