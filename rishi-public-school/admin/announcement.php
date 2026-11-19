<?php
require __DIR__ . '/_init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $date = fn($d) => is_string($d) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : '';
    $link = trim((string)post('ann_link'));
    if ($link !== '' && !preg_match('~^(https?://|[a-z0-9-]+\.html(#[\w-]*)?$|news/[a-z0-9-]+$|#[\w-]+$|tel:|mailto:)~i', $link)) {
        flash('Link must be a page like admissions.html, or a full address starting with https://', 'error');
        redirect('announcement.php');
    }
    save_setting('ann_enabled', post('ann_enabled') ? '1' : '0');
    save_setting('ann_text', mb_substr(trim((string)post('ann_text')), 0, 220));
    save_setting('ann_link', $link);
    save_setting('ann_link_label', mb_substr(trim((string)post('ann_link_label')), 0, 40));
    save_setting('ann_style', isset(ANN_STYLES[post('ann_style')]) ? (string)post('ann_style') : 'yellow');
    save_setting('ann_dismissible', post('ann_dismissible') ? '1' : '0');
    save_setting('ann_pages', post('ann_pages') === 'home' ? 'home' : 'all');
    save_setting('ann_start', $date(post('ann_start')));
    save_setting('ann_end', $date(post('ann_end')));
    flash('Announcement bar saved. It is now ' . (announcement_active('index') ? 'LIVE on the website.' : 'not showing (switched off, empty, or outside its dates).'));
    redirect('announcement.php');
}

$live = announcement_active('index');
$sched = '';
if (setting('ann_enabled') === '1') {
    if (($s = setting('ann_start')) && date('Y-m-d') < $s) $sched = 'Scheduled – starts ' . date('j M Y', strtotime($s));
    elseif (($e = setting('ann_end')) && date('Y-m-d') > $e) $sched = 'Ended on ' . date('j M Y', strtotime($e));
}
admin_header('Announcement Bar', 'announcement');
?>
<div class="card">
  <div class="card-head"><h2>Live preview</h2>
    <?= $live ? '<span class="badge t-published">● Live on website</span>' : '<span class="badge t-rejected">' . e($sched ?: 'Not showing') . '</span>' ?></div>
  <div class="ann-preview" id="annPreview">
    <div class="ann-p-bar" id="pBar"><span id="pText"></span><a id="pBtn"></a><i id="pX">✕</i></div>
    <div class="ann-p-site"><img src="../images/logo.png" alt=""><span></span><span></span><span></span></div>
  </div>
  <p class="muted small">This is the strip shown above the top bar of the website. It updates as you type.</p>
</div>

<form method="post" class="card narrow" id="annForm"><?= csrf_field() ?>
  <label class="check big"><input type="checkbox" name="ann_enabled" value="1" <?= setting('ann_enabled') === '1' ? 'checked' : '' ?>> <b>Show the announcement bar on the website</b></label>
  <div class="field"><label>Message <span class="counter" data-for="annText" data-min="20" data-max="120"></span></label>
    <input id="annText" name="ann_text" maxlength="220" value="<?= e(setting('ann_text')) ?>" placeholder="🎓 Admissions Open for {year} — Nursery to Grade IX">
    <small>Keep it short (under 120 characters looks best on phones). <code>{year}</code> is replaced with the admission year from Settings (now <b><?= e(setting('admission_year')) ?></b>). Emojis are fine.</small></div>
  <div class="grid2">
    <div class="field"><label>Button text (optional)</label><input id="annLabel" name="ann_link_label" maxlength="40" value="<?= e(setting('ann_link_label')) ?>" placeholder="Apply Now"></div>
    <div class="field"><label>Button link</label><input id="annLink" name="ann_link" value="<?= e(setting('ann_link')) ?>" list="annLinks" placeholder="admissions.html#enquire">
      <datalist id="annLinks"><option value="admissions.html#enquire"><option value="admissions.html"><option value="news-and-events.html"><option value="contact.html"><option value="gallery.html"><option value="reviews.html#write-review"><option value="mandatory-documents.html"></datalist>
      <small>Pick a page from the list, use <code>news/item-name</code> for a news item, or paste a full https:// address.</small></div>
  </div>
  <div class="field"><label>Colour</label>
    <div class="swatches">
      <?php foreach (ANN_STYLES as $k => [$name, $bg, $fg]): ?>
        <label class="sw"><input type="radio" name="ann_style" value="<?= $k ?>" data-bg="<?= $bg ?>" data-fg="<?= $fg ?>" <?= setting('ann_style', 'yellow') === $k ? 'checked' : '' ?>><span style="background:<?= $bg ?>;color:<?= $fg ?>"><?= e($name) ?></span></label>
      <?php endforeach; ?>
    </div></div>
  <div class="grid3">
    <div class="field"><label>Show from (optional)</label><input type="date" name="ann_start" value="<?= e(setting('ann_start')) ?>"></div>
    <div class="field"><label>Show until (optional)</label><input type="date" name="ann_end" value="<?= e(setting('ann_end')) ?>"></div>
    <div class="field"><label>Show on</label><select name="ann_pages"><option value="all">All pages</option><option value="home" <?= setting('ann_pages') === 'home' ? 'selected' : '' ?>>Home page only</option></select></div>
  </div>
  <p class="muted small">Leave the dates empty to show it until you switch it off. With dates set, it starts and stops by itself, which is useful for exam notices, holidays or event reminders.</p>
  <label class="check"><input type="checkbox" id="annDis" name="ann_dismissible" value="1" <?= setting('ann_dismissible', '1') === '1' ? 'checked' : '' ?>> Visitors can close it (✕). If you change the message, it shows again for everyone.</label>
  <button class="btn primary">Save announcement</button>
</form>

<div class="card narrow">
  <h2>Ready-made messages</h2>
  <p class="muted small">Click one to fill in the message, then Save.</p>
  <div class="presets">
    <?php foreach ([
        ['🎓 Admissions Open for {year} — Nursery to Grade IX. Limited seats available!', 'Apply Now', 'admissions.html#enquire', 'yellow'],
        ['🏫 Book a campus visit this Saturday, 9 AM – 12 PM. Meet our teachers!', 'Book Visit', 'contact.html', 'blue'],
        ['📢 School remains closed on [date] for [holiday]. Classes resume on [date].', '', '', 'gold'],
        ['🎉 Annual Day on [date] — all parents are warmly invited!', 'Details', 'news-and-events.html', 'purple'],
        ['⭐ Happy with Rishi? Share your experience and help other parents.', 'Write a Review', 'reviews.html#write-review', 'green'],
    ] as [$t, $l, $u, $c]): ?>
      <button type="button" class="preset" data-text="<?= e($t) ?>" data-label="<?= e($l) ?>" data-link="<?= e($u) ?>" data-style="<?= $c ?>"><?= e(year_tokens($t)) ?></button>
    <?php endforeach; ?>
  </div>
</div>

<script>
(function () {
  var year = <?= json_encode(setting('admission_year')) ?>;
  var f = document.getElementById('annForm'), bar = document.getElementById('pBar');
  function upd() {
    var r = f.querySelector('input[name=ann_style]:checked');
    bar.style.background = r ? r.dataset.bg : '#FFD60A'; bar.style.color = r ? r.dataset.fg : '#0b1f4a';
    document.getElementById('pText').textContent = (document.getElementById('annText').value || 'Your message…').split('{year}').join(year);
    var b = document.getElementById('pBtn'), lab = document.getElementById('annLabel').value;
    b.textContent = lab ? lab.split('{year}').join(year) + ' →' : ''; b.style.display = lab && document.getElementById('annLink').value ? '' : 'none';
    b.style.color = r ? r.dataset.bg : '#FFD60A'; b.style.background = r ? r.dataset.fg : '#0b1f4a';
    document.getElementById('pX').style.display = document.getElementById('annDis').checked ? '' : 'none';
    bar.style.opacity = f.querySelector('[name=ann_enabled]').checked ? 1 : .35;
  }
  f.addEventListener('input', upd); f.addEventListener('change', upd); upd();
  document.querySelectorAll('.preset').forEach(function (p) {
    p.addEventListener('click', function () {
      document.getElementById('annText').value = p.dataset.text; document.getElementById('annLabel').value = p.dataset.label;
      document.getElementById('annLink').value = p.dataset.link;
      var r = f.querySelector('input[name=ann_style][value=' + p.dataset.style + ']'); if (r) r.checked = true;
      f.querySelector('[name=ann_enabled]').checked = true; upd(); document.getElementById('annText').dispatchEvent(new Event('input'));
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });
})();
</script>
<?php admin_footer();
