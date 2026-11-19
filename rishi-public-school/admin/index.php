<?php
require __DIR__ . '/_init.php';
require_login();

$total = (int)val('SELECT COUNT(*) FROM leads');
$new = (int)val('SELECT COUNT(*) FROM leads WHERE status = ?', ['new']);
$week = (int)val('SELECT COUNT(*) FROM leads WHERE created_at >= ?', [date('Y-m-d 00:00:00', strtotime('-6 days'))]);
$month = (int)val('SELECT COUNT(*) FROM leads WHERE created_at >= ?', [date('Y-m-01 00:00:00')]);
$admitted = (int)val('SELECT COUNT(*) FROM leads WHERE status = ?', ['admitted']);
$conv = $total ? round($admitted / $total * 100, 1) : 0;
$due = (int)val("SELECT COUNT(*) FROM leads WHERE follow_up IS NOT NULL AND follow_up <> '' AND follow_up <= ? AND status NOT IN ('admitted','not_interested')", [date('Y-m-d')]);
$pending = (int)val('SELECT COUNT(*) FROM testimonials WHERE status = ?', ['pending']);
$photos = (int)val('SELECT COUNT(*) FROM gallery_items WHERE published = 1');

// last 30 days
$days = [];
for ($i = 29; $i >= 0; $i--) $days[date('Y-m-d', strtotime("-$i days"))] = 0;
foreach (rows('SELECT substr(created_at,1,10) d, COUNT(*) n FROM leads WHERE created_at >= ? GROUP BY substr(created_at,1,10)', [array_key_first($days) . ' 00:00:00']) as $r) {
    if (isset($days[$r['d']])) $days[$r['d']] = (int)$r['n'];
}
$max = max(1, max($days));

function breakdown(string $col, int $limit = 8): array
{
    return rows("SELECT COALESCE(NULLIF($col, ''), '—') k, COUNT(*) n FROM leads GROUP BY COALESCE(NULLIF($col, ''), '—') ORDER BY n DESC LIMIT $limit");
}
function bars(array $data, array $labels = []): string
{
    if (!$data) return '<p class="muted">No leads yet.</p>';
    $m = max(array_column($data, 'n'));
    $h = '<div class="hbars">';
    foreach ($data as $r) {
        $w = $m ? round($r['n'] / $m * 100) : 0;
        $h .= '<div class="hb"><span>' . e($labels[$r['k']] ?? $r['k']) . '</span><div><i style="width:' . $w . '%"></i></div><b>' . (int)$r['n'] . '</b></div>';
    }
    return $h . '</div>';
}
$byStatus = rows('SELECT status k, COUNT(*) n FROM leads GROUP BY status ORDER BY n DESC');
$recent = rows('SELECT * FROM leads ORDER BY id DESC LIMIT 8');
$followups = rows("SELECT * FROM leads WHERE follow_up IS NOT NULL AND follow_up <> '' AND status NOT IN ('admitted','not_interested') ORDER BY follow_up LIMIT 6");

$docsMissing = count(array_filter(rows('SELECT * FROM documents WHERE published = 1'), fn($d) => !doc_available($d)));
admin_header('Dashboard', 'dashboard');
?>
<?php if ($docsMissing): ?><div class="alert warn">⚠ <?= $docsMissing ?> mandatory disclosure document(s) still need a PDF. <a href="documents.php">Upload them now →</a></div><?php endif; ?>
<div class="kpis">
  <a class="kpi" href="leads.php"><span>Total leads</span><b><?= $total ?></b><small><?= $month ?> this month</small></a>
  <a class="kpi red" href="leads.php?status=new"><span>New – not contacted</span><b><?= $new ?></b><small>Call these first</small></a>
  <a class="kpi" href="leads.php?from=<?= date('Y-m-d', strtotime('-6 days')) ?>"><span>Last 7 days</span><b><?= $week ?></b><small>enquiries</small></a>
  <a class="kpi green" href="leads.php?status=admitted"><span>Admitted</span><b><?= $admitted ?></b><small><?= $conv ?>% conversion</small></a>
  <a class="kpi gold" href="leads.php?due=1"><span>Follow-ups due</span><b><?= $due ?></b><small>today or overdue</small></a>
  <a class="kpi purple" href="testimonials.php?status=pending"><span>Reviews to approve</span><b><?= $pending ?></b><small><?= $photos ?> gallery photos live</small></a>
</div>

<div class="card">
  <div class="card-head"><h2>Enquiries – last 30 days</h2><a class="btn small" href="leads.php?export=1">⬇ Export all leads (CSV)</a></div>
  <div class="vbars">
    <?php foreach ($days as $d => $n): ?>
      <div class="vb" title="<?= e(date('D, j M', strtotime($d))) ?>: <?= $n ?> lead(s)"><i style="height:<?= max(2, round($n / $max * 100)) ?>%"></i><?php if ($n): ?><b><?= $n ?></b><?php endif; ?><span><?= date('j', strtotime($d)) ?></span></div>
    <?php endforeach; ?>
  </div>
</div>

<div class="grid3">
  <div class="card"><h2>Pipeline</h2><?= bars($byStatus, LEAD_STATUSES) ?></div>
  <div class="card"><h2>By class</h2><?= bars(breakdown('grade')) ?></div>
  <div class="card"><h2>By locality</h2><?= bars(breakdown('locality')) ?></div>
</div>
<div class="grid2">
  <div class="card"><h2>Lead source (UTM)</h2><?= bars(breakdown('utm_source')) ?><p class="muted small">Add <code>?utm_source=google&amp;utm_campaign=admissions</code> to ad links to track campaigns.</p></div>
  <div class="card"><h2>Form page</h2><?= bars(breakdown('source_page')) ?></div>
</div>

<div class="grid2">
  <div class="card">
    <div class="card-head"><h2>Latest enquiries</h2><a href="leads.php" class="small">View all →</a></div>
    <table class="table"><thead><tr><th>Parent</th><th>Class</th><th>Status</th><th>Received</th></tr></thead><tbody>
    <?php foreach ($recent as $l): ?>
      <tr onclick="location='lead.php?id=<?= (int)$l['id'] ?>'" class="click"><td><b><?= e($l['parent_name']) ?></b><br><small><?= e(phone_fmt($l['phone'])) ?></small></td><td><?= e($l['grade']) ?></td><td><?= status_badge($l['status']) ?></td><td><small><?= e(date('j M, g:i a', strtotime($l['created_at']))) ?></small></td></tr>
    <?php endforeach; if (!$recent): ?><tr><td colspan="4" class="muted">No enquiries yet. They will appear here as soon as parents submit the website form.</td></tr><?php endif; ?>
    </tbody></table>
  </div>
  <div class="card">
    <div class="card-head"><h2>Upcoming follow-ups</h2><a href="leads.php?due=1" class="small">Due now →</a></div>
    <table class="table"><thead><tr><th>Parent</th><th>Follow-up</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($followups as $l): $late = $l['follow_up'] < date('Y-m-d'); ?>
      <tr onclick="location='lead.php?id=<?= (int)$l['id'] ?>'" class="click"><td><b><?= e($l['parent_name']) ?></b><br><small><?= e(phone_fmt($l['phone'])) ?></small></td><td class="<?= $late ? 'late' : '' ?>"><?= e(date('j M Y', strtotime($l['follow_up']))) ?><?= $late ? ' · overdue' : '' ?></td><td><?= status_badge($l['status']) ?></td></tr>
    <?php endforeach; if (!$followups): ?><tr><td colspan="3" class="muted">No follow-ups scheduled.</td></tr><?php endif; ?>
    </tbody></table>
  </div>
</div>
<?php admin_footer();
