<?php
/**
 * Rishi Public School CMS – bootstrap
 * Loads config, opens the database, starts the session and defines helpers
 * shared by the public site, the admin panel and the API.
 */
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', __DIR__);
define('UPLOADS', ROOT . '/uploads');

if (!is_file(APP . '/config.php')) {
    $base = (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false || strpos($_SERVER['SCRIPT_NAME'] ?? '', '/api/') !== false) ? '../' : '';
    header('Location: ' . $base . 'install.php');
    exit;
}
$CONFIG = require APP . '/config.php';

date_default_timezone_set($CONFIG['timezone'] ?? 'Asia/Kolkata');
error_reporting(E_ALL);
ini_set('display_errors', !empty($CONFIG['debug']) ? '1' : '0');

/* ------------------------------------------------------------------ DB */
function db(): PDO
{
    static $pdo = null;
    global $CONFIG;
    if ($pdo) return $pdo;
    $c = $CONFIG['db'];
    if ($c['driver'] === 'sqlite') {
        $pdo = new PDO('sqlite:' . $c['path']);
        $pdo->exec('PRAGMA foreign_keys = ON');
    } else {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'], (int)($c['port'] ?? 3306), $c['name']);
        $pdo = new PDO($dsn, $c['user'], $c['pass']);
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }
function row(string $sql, array $p = []): ?array { $r = q($sql, $p)->fetch(); return $r ?: null; }
function rows(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }
function val(string $sql, array $p = []) { $v = q($sql, $p)->fetchColumn(); return $v === false ? null : $v; }
function now(): string { return date('Y-m-d H:i:s'); }

/* ------------------------------------------------------------ session */
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('RPSSESS');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => $secure]);
    session_start();
}

/* ------------------------------------------------------------ helpers */
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function client_ip(): string { return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45); }
function redirect(string $to): void { header('Location: ' . $to); exit; }
function post(string $k, $d = '') { return isset($_POST[$k]) ? (is_string($_POST[$k]) ? trim($_POST[$k]) : $_POST[$k]) : $d; }
function get(string $k, $d = '') { return isset($_GET[$k]) && is_string($_GET[$k]) ? trim($_GET[$k]) : $d; }

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void
{
    start_session();
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $t)) {
        http_response_code(419);
        exit('Session expired. Please go back, refresh the page and try again.');
    }
}

/* ----------------------------------------------------------- settings */
function settings(bool $reload = false): array
{
    static $s = null;
    if ($s === null || $reload) {
        $s = [];
        foreach (rows('SELECT skey, svalue FROM settings') as $r) $s[$r['skey']] = $r['svalue'];
    }
    return $s;
}
function setting(string $k, string $d = ''): string { $s = settings(); return isset($s[$k]) && $s[$k] !== '' ? $s[$k] : $d; }
/** Replaces {year} with the admission year from Settings (used in SEO text, banner and announcement). */
function year_tokens(string $s): string { return str_replace('{year}', setting('admission_year', '2027-28'), $s); }
function save_setting(string $k, string $v): void
{
    if (row('SELECT skey FROM settings WHERE skey = ?', [$k])) q('UPDATE settings SET svalue = ? WHERE skey = ?', [$v, $k]);
    else q('INSERT INTO settings (skey, svalue) VALUES (?, ?)', [$k, $v]);
    settings(true);
}
function site_url(string $path = ''): string { return rtrim(setting('site_url', 'https://www.rishipublicschool.in'), '/') . '/' . ltrim($path, '/'); }
function phone_digits(string $p): string { return preg_replace('/\D+/', '', $p); }
function phone_fmt(string $p): string { $d = phone_digits($p); return strlen($d) === 10 ? substr($d, 0, 5) . ' ' . substr($d, 5) : $p; }
function tel(string $p): string { $d = phone_digits($p); return 'tel:+' . (strlen($d) === 10 ? '91' . $d : $d); }
function wa_number(): string { $d = phone_digits(setting('whatsapp', setting('phone1', '9900647000'))); return strlen($d) === 10 ? '91' . $d : $d; }
function wa_link(string $text = ''): string
{
    $text = $text ?: 'Hi, I\'d like to know about admissions ' . setting('admission_year', '2027-28') . ' at ' . setting('school_name', 'Rishi Public School') . '.';
    return 'https://wa.me/' . wa_number() . '?text=' . rawurlencode($text);
}

/* --------------------------------------------------------------- lead */
const LEAD_STATUSES = [
    'new' => 'New', 'contacted' => 'Contacted', 'visit_scheduled' => 'Visit Scheduled', 'visited' => 'Campus Visited',
    'applied' => 'Application Submitted', 'admitted' => 'Admitted', 'not_interested' => 'Not Interested',
];
const GRADES = ['Nursery', 'LKG', 'UKG', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9'];
function localities(): array { return array_values(array_filter(array_map('trim', explode("\n", setting('localities'))))); }

/* ------------------------------------------------------- rate limiting */
function too_many(string $bucket, int $max, int $minutes): bool
{
    $since = date('Y-m-d H:i:s', time() - $minutes * 60);
    $n = (int)val('SELECT COUNT(*) FROM throttle WHERE bucket = ? AND ip = ? AND created_at > ?', [$bucket, client_ip(), $since]);
    return $n >= $max;
}
function hit(string $bucket): void
{
    q('INSERT INTO throttle (bucket, ip, created_at) VALUES (?, ?, ?)', [$bucket, client_ip(), now()]);
    if (random_int(1, 50) === 1) q('DELETE FROM throttle WHERE created_at < ?', [date('Y-m-d H:i:s', time() - 86400)]);
}

/* ------------------------------------------------------------- images */
/**
 * Validates an uploaded image, re-encodes it with GD (strips anything that
 * is not image data), and writes a resized copy plus an optional thumbnail.
 * Returns [file, thumb] relative to /uploads.
 */
function save_upload_image(array $f, string $dir, int $max = 1600, int $thumb = 600): array
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed (code ' . ($f['error'] ?? '?') . ').');
    if ($f['size'] > 12 * 1024 * 1024) throw new RuntimeException('Image is larger than 12 MB.');
    $info = @getimagesize($f['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) throw new RuntimeException('Only JPG, PNG, WEBP or GIF images are allowed.');
    $src = match ($info[2]) {
        IMAGETYPE_JPEG => imagecreatefromjpeg($f['tmp_name']),
        IMAGETYPE_PNG => imagecreatefrompng($f['tmp_name']),
        IMAGETYPE_WEBP => imagecreatefromwebp($f['tmp_name']),
        IMAGETYPE_GIF => imagecreatefromgif($f['tmp_name']),
    };
    if (!$src) throw new RuntimeException('Could not read the image.');
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $exif = @exif_read_data($f['tmp_name']);
        $o = $exif['Orientation'] ?? 1;
        if ($o == 3) $src = imagerotate($src, 180, 0); elseif ($o == 6) $src = imagerotate($src, -90, 0); elseif ($o == 8) $src = imagerotate($src, 90, 0);
    }
    @mkdir(UPLOADS . '/' . $dir, 0755, true);
    $name = date('Ymd') . '-' . bin2hex(random_bytes(6));
    $file = $dir . '/' . $name . '.jpg';
    write_resized($src, UPLOADS . '/' . $file, $max, 82);
    $t = '';
    if ($thumb) { $t = $dir . '/t-' . $name . '.jpg'; write_resized($src, UPLOADS . '/' . $t, $thumb, 74); }
    imagedestroy($src);
    return [$file, $t];
}
function write_resized($src, string $path, int $max, int $quality): void
{
    $w = imagesx($src); $h = imagesy($src);
    $s = min(1, $max / max($w, $h));
    $nw = (int)round($w * $s); $nh = (int)round($h * $s);
    $dst = imagecreatetruecolor($nw, $nh);
    imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    imageinterlace($dst, true);
    imagejpeg($dst, $path, $quality);
    imagedestroy($dst);
}
function delete_upload(?string $rel): void
{
    if (!$rel) return;
    $p = realpath(UPLOADS . '/' . $rel);
    if ($p && str_starts_with($p, realpath(UPLOADS)) && is_file($p)) @unlink($p);
}
function img_url(string $rel): string { return str_starts_with($rel, 'images/') ? $rel : 'uploads/' . $rel; }

/** Validates an uploaded PDF (extension, MIME type and file signature) and stores it under /uploads/files. */
function save_upload_pdf(array $f): string
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException('PDF upload failed (code ' . ($f['error'] ?? '?') . ').');
    if ($f['size'] > 15 * 1024 * 1024) throw new RuntimeException('PDF is larger than 15 MB.');
    if (strtolower(pathinfo((string)$f['name'], PATHINFO_EXTENSION)) !== 'pdf') throw new RuntimeException('Only PDF files can be attached.');
    $mime = function_exists('finfo_open') ? finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f['tmp_name']) : 'application/pdf';
    if ($mime !== 'application/pdf' || file_get_contents($f['tmp_name'], false, null, 0, 5) !== '%PDF-') throw new RuntimeException('That file is not a valid PDF.');
    @mkdir(UPLOADS . '/files', 0755, true);
    $base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(pathinfo((string)$f['name'], PATHINFO_FILENAME))), '-') ?: 'document';
    $rel = 'files/' . substr($base, 0, 50) . '-' . bin2hex(random_bytes(4)) . '.pdf';
    if (!move_uploaded_file($f['tmp_name'], UPLOADS . '/' . $rel)) throw new RuntimeException('Could not save the PDF.');
    return $rel;
}
function file_url(string $rel): string { return (str_starts_with($rel, 'docs/') || str_starts_with($rel, 'images/') || preg_match('~^https?://~', $rel)) ? $rel : 'uploads/' . $rel; }

require APP . '/frontend.php';
require APP . '/migrations.php';
if ((int)setting('db_version', '1') < DB_VERSION) run_migrations($CONFIG['db']['driver'], (int)setting('db_version', '1'));
require APP . '/news.php';
require APP . '/documents.php';
require APP . '/integrations.php';
