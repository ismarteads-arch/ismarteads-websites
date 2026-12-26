<?php
/**
 * iSmart eAds — front controller. All requests (except real files) come here via .htaccess.
 */
require __DIR__ . '/app/bootstrap.php';

if (!$CONFIG) { header('Location: /install.php'); exit; }

$path = current_path();

// Normalise trailing slashes / index.php
if ($path !== '/' && str_ends_with($_SERVER['REQUEST_URI'] ?? '', '/') && !str_contains($_SERVER['REQUEST_URI'], '?')) redirect($path);

// ---- Admin & API ----
if ($path === '/admin' || str_starts_with($path, '/admin/')) { require ROOT . '/admin/router.php'; exit; }
if (str_starts_with($path, '/api/')) { require APP . '/api.php'; exit; }

require APP . '/controllers.php';
require APP . '/agent.php';

// ---- Agent endpoints ----
if ($path === '/mcp') agent_mcp();
if ($path === '/.well-known/mcp/server-card.json') agent_server_card();
if ($path === '/llms.txt') agent_llms();
if ($path === '/') agent_home();
if ($path === '/robots.txt') agent_robots();

$routes = [
    '/about' => 'about',
    '/contact' => 'contact',
    '/blog' => 'blog',
    '/courses' => 'courses',
    '/careers' => 'careers',
    '/faqs' => 'faqs',
    '/client-onboarding' => 'onboarding',
    '/products' => 'products',
    '/ismart-crm' => 'crm',
    '/school-admission-calculator' => 'calculator',
    '/guide' => 'guide',
    '/assessment' => 'assessment',
    '/sitemap.xml' => 'sitemap',
    '/thank-you' => 'thanks',
];

if (isset($routes[$path])) { ('c_' . $routes[$path])(); }
if (preg_match('#^/services/([a-z0-9-]+)$#', $path, $m)) c_service($m[1]);
if (preg_match('#^/blog/([a-z0-9-]+)$#', $path, $m)) c_post($m[1]);
if (preg_match('#^/courses/([a-z0-9-]+)$#', $path, $m)) c_course($m[1]);
if (preg_match('#^/products/([a-z0-9-]+)$#', $path, $m)) c_product($m[1]);
if (preg_match('#^/checkout/(course|product)/([a-z0-9-]+)$#', $path, $m)) c_checkout($m[1], $m[2]);
if (preg_match('#^/order/(\d+)-([a-f0-9]{16})$#', $path, $m)) c_order((int)$m[1], $m[2]);
if (preg_match('#^/certificate/([A-Z0-9-]+)$#', $path, $m)) c_certificate($m[1]);
if ($path === '/services') redirect('/#services');

// Course landing pages and CMS pages at the root (e.g. /digital-marketing-ai-course, /privacy-policy)
$slug = ltrim($path, '/');
if (preg_match('#^[a-z0-9-]+$#', $slug)) {
    if (row('SELECT id FROM courses WHERE slug=? AND active=1', [$slug])) c_course($slug);
    if ($p = row('SELECT * FROM pages WHERE slug=?', [$slug])) c_cms($p);
}
not_found();
