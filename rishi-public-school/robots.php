<?php
/** robots.txt (served at /robots.txt via .htaccess). Edit in Admin → SEO → Global. */
require __DIR__ . '/app/bootstrap.php';
header('Content-Type: text/plain; charset=utf-8');
echo rtrim(str_replace("\r", '', setting('robots_txt', "User-agent: *\nAllow: /"))) . "\n\nSitemap: " . site_url('sitemap.xml') . "\n";
