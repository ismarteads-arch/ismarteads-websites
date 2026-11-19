<?php
/** Shared setup for every admin page: auth guard, flash messages, layout. */
require dirname(__DIR__) . '/app/bootstrap.php';
start_session();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Robots-Tag: noindex, nofollow');

function user(): ?array
{
    static $u = false;
    if ($u === false) $u = !empty($_SESSION['uid']) ? row('SELECT id, name, email, role FROM users WHERE id = ?', [$_SESSION['uid']]) : null;
    return $u;
}
function require_login(): array
{
    $u = user();
    if (!$u) redirect('login.php');
    if (time() - ($_SESSION['seen'] ?? 0) > 60 * 60 * 8) { session_destroy(); redirect('login.php?expired=1'); }
    $_SESSION['seen'] = time();
    return $u;
}
function require_admin(): void { if ((user()['role'] ?? '') !== 'admin') { http_response_code(403); admin_header('Access denied'); echo '<div class="card"><p>Only administrators can open this page.</p></div>'; admin_footer(); exit; } }
function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'][] = [$type, $msg]; }
function flashes(): string
{
    $h = '';
    foreach ($_SESSION['flash'] ?? [] as [$t, $m]) $h .= '<div class="alert ' . e($t) . '">' . e($m) . '</div>';
    unset($_SESSION['flash']);
    return $h;
}
function status_badge(string $s): string { return '<span class="badge s-' . e($s) . '">' . e(LEAD_STATUSES[$s] ?? ucfirst($s)) . '</span>'; }
function admin_url_keep(array $over): string { return '?' . http_build_query(array_merge($_GET, $over)); }

function admin_header(string $title, string $active = ''): void
{
    $u = user();
    $pending = $u ? (int)val('SELECT COUNT(*) FROM testimonials WHERE status = ?', ['pending']) : 0;
    $newLeads = $u ? (int)val('SELECT COUNT(*) FROM leads WHERE status = ?', ['new']) : 0;
    $nav = [
        ['index.php', 'dashboard', 'Dashboard', '<path d="M3 13h8V3H3zm0 8h8v-6H3zm10 0h8V11h-8zm0-18v6h8V3z"/>', 0],
        ['leads.php', 'leads', 'Leads', '<path d="M16 11c1.7 0 3-1.3 3-3s-1.3-3-3-3-3 1.3-3 3 1.3 3 3 3zm-8 0c1.7 0 3-1.3 3-3S9.7 5 8 5 5 6.3 5 8s1.3 3 3 3zm0 2c-2.3 0-7 1.2-7 3.5V19h14v-2.5C15 14.2 10.3 13 8 13zm8 0h-1c1.2.8 2 2 2 3.5V19h6v-2.5c0-2.3-4.7-3.5-7-3.5z"/>', $newLeads],
        ['announcement.php', 'announcement', 'Announcement Bar', '<path d="M18 11v2h4v-2zm-2 6.6 3.2 2.4 1.2-1.6-3.2-2.4zM20.4 5.6 19.2 4 16 6.4l1.2 1.6zM4 9a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h1v4h2v-4h1l5 3V6L8 9zm11.5 3A4.5 4.5 0 0 0 13 8v8a4.5 4.5 0 0 0 2.5-4z"/>', 0],
        ['seo.php', 'seo', 'SEO', '<path d="M15.5 14h-.8l-.3-.3A6.5 6.5 0 1 0 9.5 16a6.5 6.5 0 0 0 4.2-1.6l.3.3v.8l5 5 1.5-1.5zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9z"/>', 0],
        ['gallery.php', 'gallery', 'Gallery', '<path d="M21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2zM8.5 13.5l2.5 3 3.5-4.5 4.5 6H5z"/>', 0],
        ['news.php', 'news', 'News & Events', '<path d="M20 3H4a1 1 0 0 0-1 1v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V4a1 1 0 0 0-1-1zm-9 14H6v-2h5zm7-4H6v-2h12zm0-4H6V6h12z"/>', 0],
        ['documents.php', 'documents', 'Mandatory Docs', '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zm-1 7V3.5L18.5 9zM8 13h8v2H8zm0 4h8v2H8z"/>', $u ? count(array_filter(rows('SELECT * FROM documents WHERE published = 1'), fn($d) => !doc_available($d))) : 0],
        ['testimonials.php', 'testimonials', 'Reviews', '<path d="M12 17.3 18.2 21l-1.6-7L22 9.2l-7.2-.6L12 2 9.2 8.6 2 9.2 7.5 14l-1.7 7z"/>', $pending],
        ['social.php', 'social', 'Social Links', '<path d="M18 16.1c-.8 0-1.4.3-2 .8l-7.1-4.2c.1-.2.1-.5.1-.7s0-.5-.1-.7L16 7.2A3 3 0 1 0 15 5c0 .2 0 .5.1.7L8 9.8A3 3 0 1 0 8 14.2l7.1 4.2c-.1.2-.1.4-.1.6a2.9 2.9 0 1 0 3-2.9z"/>', 0],
        ['integrations.php', 'integrations', 'Integrations / API', '<path d="M8.6 16.6 4 12l4.6-4.6L7.2 6 1.2 12l6 6zm6.8 0L20 12l-4.6-4.6L16.8 6l6 6-6 6z"/>', 0],
        ['settings.php', 'settings', 'Settings', '<path d="M19.4 13c0-.3.1-.6.1-1s0-.7-.1-1l2.1-1.6c.2-.2.2-.4.1-.6l-2-3.5c-.1-.2-.4-.3-.6-.2l-2.5 1a7 7 0 0 0-1.7-1l-.4-2.6c0-.2-.2-.4-.5-.4h-4c-.3 0-.5.2-.5.4l-.4 2.6c-.6.3-1.2.6-1.7 1l-2.5-1c-.2-.1-.5 0-.6.2l-2 3.5c-.1.2-.1.5.1.6L4.6 11c0 .3-.1.6-.1 1s0 .7.1 1l-2.1 1.6c-.2.2-.2.4-.1.6l2 3.5c.1.2.4.3.6.2l2.5-1c.5.4 1.1.7 1.7 1l.4 2.6c0 .2.2.4.5.4h4c.3 0 .5-.2.5-.4l.4-2.6c.6-.3 1.2-.6 1.7-1l2.5 1c.2.1.5 0 .6-.2l2-3.5c.1-.2.1-.5-.1-.6zM12 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7z"/>', 0],
    ];
    ?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> · <?= e(setting('school_name', 'Admin')) ?> Admin</title>
<link rel="icon" href="../favicon.ico"><link rel="stylesheet" href="assets/admin.css"></head>
<body>
<aside class="side" id="side">
  <a href="index.php" class="side-logo"><img src="../images/logo.png" alt="<?= e(setting('school_name')) ?>"></a>
  <nav>
  <?php foreach ($nav as [$href, $key, $label, $icon, $count]): ?>
    <a href="<?= $href ?>" class="<?= $active === $key ? 'on' : '' ?>"><svg viewBox="0 0 24 24"><?= $icon ?></svg><?= e($label) ?><?php if ($count): ?><em><?= $count ?></em><?php endif; ?></a>
  <?php endforeach; ?>
  </nav>
  <div class="side-foot"><a href="../index.html" target="_blank">↗ View website</a></div>
</aside>
<div class="main">
  <header class="top">
    <button class="menu-btn" onclick="document.getElementById('side').classList.toggle('open')" aria-label="Menu">☰</button>
    <h1><?= e($title) ?></h1>
    <div class="who"><span><?= e($u['name'] ?? '') ?></span><a href="profile.php">My account</a><a href="logout.php">Log out</a></div>
  </header>
  <div class="content"><?= flashes() ?>
<?php
}
function admin_footer(): void
{
    echo '</div></div><script src="assets/admin.js"></script></body></html>';
}
function pager(int $total, int $per, int $page): string
{
    $pages = (int)ceil($total / $per);
    if ($pages <= 1) return '';
    $h = '<div class="pager">';
    for ($i = 1; $i <= $pages; $i++) {
        if ($pages > 9 && $i > 2 && $i < $pages - 1 && abs($i - $page) > 2) { if (!str_ends_with($h, '…')) $h .= '…'; continue; }
        $h .= $i === $page ? '<b>' . $i . '</b>' : '<a href="' . e(admin_url_keep(['p' => $i])) . '">' . $i . '</a>';
    }
    return $h . '</div>';
}
