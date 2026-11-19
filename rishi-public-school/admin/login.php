<?php
require __DIR__ . '/_init.php';
if (user()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (too_many('login', 5, 15)) {
        $error = 'Too many failed attempts. Please wait 15 minutes and try again.';
    } else {
        $u = row('SELECT * FROM users WHERE email = ?', [strtolower((string)post('email'))]);
        if ($u && password_verify((string)post('password'), $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)$u['id'];
            $_SESSION['seen'] = time();
            q('UPDATE users SET last_login = ? WHERE id = ?', [now(), $u['id']]);
            if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash((string)post('password'), PASSWORD_DEFAULT), $u['id']]);
            redirect('index.php');
        }
        hit('login');
        $error = 'Incorrect email or password.';
    }
}
?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>Admin Login · <?= e(setting('school_name')) ?></title><link rel="icon" href="../favicon.ico"><link rel="stylesheet" href="assets/admin.css"></head>
<body class="auth">
<form class="auth-card" method="post">
  <img src="../images/logo.png" alt="<?= e(setting('school_name')) ?>" class="auth-logo">
  <h1>Admin Login</h1>
  <?php if (get('expired')): ?><div class="alert warn">Your session expired. Please log in again.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <div class="field"><label>Email</label><input type="email" name="email" required autofocus value="<?= e(post('email')) ?>"></div>
  <div class="field"><label>Password</label><input type="password" name="password" required></div>
  <button class="btn primary block">Log in</button>
  <p class="muted center small"><a href="../index.html">← Back to website</a></p>
</form>
</body></html>
