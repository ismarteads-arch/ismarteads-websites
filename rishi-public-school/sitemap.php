<?php
/** Dynamic XML sitemap (served at /sitemap.xml via .htaccess). Skips pages marked noindex. */
require __DIR__ . '/app/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach (rows('SELECT * FROM seo_pages WHERE noindex = 0 ORDER BY sort') as $p) {
    $loc = site_url($p['page_key'] === 'index' ? '' : $p['url']);
    $mod = $p['updated_at'] ? substr($p['updated_at'], 0, 10) : date('Y-m-d');
    $pri = in_array($p['page_key'], ['index', 'admissions'], true) ? '1.0' : '0.8';
    echo "  <url><loc>" . e($loc) . "</loc><lastmod>$mod</lastmod><priority>$pri</priority></url>\n";
}
foreach (rows("SELECT slug, type, updated_at FROM news_items WHERE published = 1 AND type <> 'result' ORDER BY id DESC") as $n) {
    echo '  <url><loc>' . e(site_url('news/' . $n['slug'])) . '</loc><lastmod>' . substr($n['updated_at'], 0, 10) . "</lastmod><priority>0.6</priority></url>\n";
}
echo '</urlset>';
