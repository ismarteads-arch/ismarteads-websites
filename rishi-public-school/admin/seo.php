<?php
require __DIR__ . '/_init.php';
$me = require_login();
$isAdmin = $me['role'] === 'admin';
$tab = get('tab', 'pages');
$key = get('page');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (post('form') === 'page') {
        $pg = row('SELECT * FROM seo_pages WHERE page_key = ?', [(string)post('page_key')]);
        if (!$pg) redirect('seo.php');
        $og = (string)post('og_image');
        if (!empty($_FILES['og_upload']['name'])) {
            try { [$og] = save_upload_image($_FILES['og_upload'], 'seo', 1200, 0); }
            catch (RuntimeException $ex) { flash($ex->getMessage(), 'error'); redirect('seo.php?page=' . urlencode($pg['page_key'])); }
        }
        if (post('remove_og')) $og = '';
        q('UPDATE seo_pages SET title=?, description=?, keywords=?, og_image=?, noindex=?, head_code=?, updated_at=? WHERE page_key=?', [
            mb_substr((string)post('title'), 0, 255), (string)post('description'), (string)post('keywords'), $og,
            post('noindex') ? 1 : 0, $isAdmin ? (string)post('head_code') : $pg['head_code'], now(), $pg['page_key']]);
        flash('SEO for "' . $pg['label'] . '" saved.');
        redirect('seo.php?page=' . urlencode($pg['page_key']));
    }
    if (post('form') === 'global') {
        $fields = ['seo_title_suffix', 'seo_default_og', 'ga4_id', 'gtm_id', 'meta_pixel_id', 'gsc_verification', 'bing_verification'];
        if ($isAdmin) $fields = array_merge($fields, ['head_code', 'body_code', 'robots_txt']);
        foreach ($fields as $f) save_setting($f, (string)post($f));
        save_setting('schema_enabled', post('schema_enabled') ? '1' : '0');
        flash('Global SEO & tracking settings saved.');
        redirect('seo.php?tab=global');
    }
}

function len_badge(string $s, int $min, int $max): string
{
    $n = mb_strlen($s);
    $c = $n === 0 ? 'bad' : ($n < $min || $n > $max ? 'warn' : 'ok');
    return '<span class="len ' . $c . '">' . $n . '</span>';
}

admin_header('SEO', 'seo');
?>
<div class="tabs">
  <a href="seo.php" class="<?= $tab === 'pages' && !$key ? 'on' : '' ?>">Page SEO</a>
  <a href="seo.php?tab=global" class="<?= $tab === 'global' ? 'on' : '' ?>">Global, Analytics &amp; Tracking</a>
  <a href="../sitemap.xml" target="_blank">Sitemap ↗</a>
  <a href="../robots.txt" target="_blank">robots.txt ↗</a>
</div>

<?php if ($key && ($pg = row('SELECT * FROM seo_pages WHERE page_key = ?', [$key]))): ?>
<p><a href="seo.php" class="small">← All pages</a></p>
<form method="post" enctype="multipart/form-data" class="grid-side"><?= csrf_field() ?><input type="hidden" name="form" value="page"><input type="hidden" name="page_key" value="<?= e($pg['page_key']) ?>">
  <div class="card">
    <div class="card-head"><h2><?= e($pg['label']) ?></h2><a class="small" href="../<?= e($pg['url']) ?>" target="_blank">View page ↗</a></div>
    <div class="field"><label>Meta title <span class="counter" data-for="t" data-min="30" data-max="60"></span></label><input id="t" name="title" value="<?= e($pg['title']) ?>" maxlength="255"><small>Best: 30–60 characters. Put the main keyword and "Anekal" first. <code>{year}</code> = admission year (<?= e(setting('admission_year')) ?>).</small></div>
    <div class="field"><label>Meta description <span class="counter" data-for="d" data-min="120" data-max="160"></span></label><textarea id="d" name="description" rows="3"><?= e($pg['description']) ?></textarea><small>Best: 120–160 characters, with a call to action (e.g. "Call 99006 47000").</small></div>
    <div class="field"><label>Focus keywords</label><input name="keywords" value="<?= e($pg['keywords']) ?>"><small>Comma-separated. For your own reference and the keywords meta tag.</small></div>
    <div class="field"><label class="check"><input type="checkbox" name="noindex" value="1" <?= $pg['noindex'] ? 'checked' : '' ?>> Hide this page from Google (noindex)</label></div>
    <?php if ($isAdmin): ?><div class="field"><label>Extra &lt;head&gt; code for this page only</label><textarea name="head_code" rows="4" class="code" placeholder="e.g. extra schema JSON-LD or a conversion tag"><?= e($pg['head_code']) ?></textarea></div><?php endif; ?>
    <button class="btn primary">Save SEO</button>
  </div>
  <div>
    <div class="card">
      <h2>Google preview</h2><span id="seoYear" data-year="<?= e(setting('admission_year')) ?>" hidden></span>
      <div class="serp"><cite><?= e(site_url($pg['page_key'] === 'index' ? '' : $pg['url'])) ?></cite><h3 id="pt"></h3><p id="pd"></p></div>
    </div>
    <div class="card">
      <h2>Social share image</h2>
      <?php $og = $pg['og_image'] ?: setting('seo_default_og', 'images/logo.png'); ?>
      <img src="../<?= e(img_url($og)) ?>" class="og-prev" alt="">
      <p class="muted small"><?= $pg['og_image'] ? 'Custom image for this page.' : 'Using the default share image.' ?> Recommended 1200 × 630 px.</p>
      <input type="hidden" name="og_image" value="<?= e($pg['og_image']) ?>">
      <div class="field"><input type="file" name="og_upload" accept="image/*"></div>
      <?php if ($pg['og_image']): ?><label class="check small"><input type="checkbox" name="remove_og" value="1"> Remove custom image</label><?php endif; ?>
    </div>
  </div>
</form>

<?php elseif ($tab === 'global'): ?>
<form method="post" class="card narrow"><?= csrf_field() ?><input type="hidden" name="form" value="global">
  <h2>Analytics &amp; tracking</h2>
  <div class="grid2">
    <div class="field"><label>Google Analytics 4 – Measurement ID</label><input name="ga4_id" value="<?= e(setting('ga4_id')) ?>" placeholder="G-XXXXXXXXXX"></div>
    <div class="field"><label>Google Tag Manager – Container ID</label><input name="gtm_id" value="<?= e(setting('gtm_id')) ?>" placeholder="GTM-XXXXXXX"><small>Use GTM <em>or</em> GA4 directly, not both for the same tag.</small></div>
    <div class="field"><label>Meta (Facebook) Pixel ID</label><input name="meta_pixel_id" value="<?= e(setting('meta_pixel_id')) ?>" placeholder="123456789012345"></div>
  </div>
  <h2>Search engine verification</h2>
  <div class="grid2">
    <div class="field"><label>Google Search Console code</label><input name="gsc_verification" value="<?= e(setting('gsc_verification')) ?>" placeholder="content value of the meta tag"></div>
    <div class="field"><label>Bing Webmaster code</label><input name="bing_verification" value="<?= e(setting('bing_verification')) ?>"></div>
  </div>
  <h2>Defaults</h2>
  <div class="grid2">
    <div class="field"><label>Title suffix (optional)</label><input name="seo_title_suffix" value="<?= e(setting('seo_title_suffix')) ?>" placeholder="e.g. | Rishi Public School"><small>Added to the end of every page title.</small></div>
    <div class="field"><label>Default share image path</label><input name="seo_default_og" value="<?= e(setting('seo_default_og')) ?>"></div>
  </div>
  <div class="field"><label class="check"><input type="checkbox" name="schema_enabled" value="1" <?= setting('schema_enabled', '1') === '1' ? 'checked' : '' ?>> Add School structured data (schema.org) to the home page, built from your contact settings and social links</label></div>
  <?php if ($isAdmin): ?>
  <h2>Custom code</h2>
  <div class="field"><label>Code before &lt;/head&gt; (all pages)</label><textarea name="head_code" rows="4" class="code"><?= e(setting('head_code')) ?></textarea></div>
  <div class="field"><label>Code after &lt;body&gt; (all pages)</label><textarea name="body_code" rows="3" class="code"><?= e(setting('body_code')) ?></textarea></div>
  <div class="field"><label>robots.txt</label><textarea name="robots_txt" rows="5" class="code"><?= e(setting('robots_txt')) ?></textarea><small>The sitemap line is added automatically.</small></div>
  <?php endif; ?>
  <button class="btn primary">Save settings</button>
</form>

<?php else: $pages = rows('SELECT * FROM seo_pages ORDER BY sort'); ?>
<div class="card">
  <p class="muted">Edit the title and description Google shows for each page. Green = ideal length, amber = adjust, red = missing.</p>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Page</th><th>Meta title</th><th>Title</th><th>Desc.</th><th>Index</th><th>Updated</th><th></th></tr></thead><tbody>
    <?php foreach ($pages as $pg): ?>
      <tr class="click" onclick="location='seo.php?page=<?= e(urlencode($pg['page_key'])) ?>'">
        <td><b><?= e($pg['label']) ?></b><br><small class="muted">/<?= e($pg['url']) ?></small></td>
        <td class="clip"><?= e(year_tokens((string)$pg['title'])) ?></td>
        <td><?= len_badge(year_tokens((string)$pg['title']), 30, 60) ?></td>
        <td><?= len_badge(year_tokens((string)$pg['description']), 120, 160) ?></td>
        <td><?= $pg['noindex'] ? '<span class="badge s-not_interested">noindex</span>' : '<span class="badge s-admitted">index</span>' ?></td>
        <td><small><?= $pg['updated_at'] ? e(date('j M Y', strtotime($pg['updated_at']))) : '—' ?></small></td>
        <td>→</td>
      </tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php endif; ?>
<?php admin_footer();
