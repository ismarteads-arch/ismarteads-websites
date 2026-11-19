<?php
require __DIR__ . '/_init.php';
$u = require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $full = row('SELECT * FROM users WHERE id = ?', [$u['id']]);
    $name = (string)post('name');
    $email = strtolower((string)post('email'));
    if (!password_verify((string)post('current'), $full['password_hash'])) flash('Your current password is incorrect.', 'error');
    elseif ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) flash('Enter a valid name and email.', 'error');
    elseif (row('SELECT id FROM users WHERE email = ? AND id <> ?', [$email, $u['id']])) flash('That email is used by another account.', 'error');
    else {
        q('UPDATE users SET name = ?, email = ? WHERE id = ?', [$name, $email, $u['id']]);
        $new = (string)post('new');
        if ($new !== '') {
            if (strlen($new) < 8) { flash('New password must be at least 8 characters.', 'error'); redirect('profile.php'); }
            if ($new !== post('confirm')) { flash('New passwords do not match.', 'error'); redirect('profile.php'); }
            q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $u['id']]);
            session_regenerate_id(true);
        }
        flash('Account updated.');
    }
    redirect('profile.php');
}
admin_header('My Account');
?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <h2>Profile</h2>
  <div class="grid2">
    <div class="field"><label>Name</label><input name="name" value="<?= e($u['name']) ?>" required></div>
    <div class="field"><label>Email (login)</label><input type="email" name="email" value="<?= e($u['email']) ?>" required></div>
  </div>
  <h2>Change password</h2>
  <div class="grid2">
    <div class="field"><label>New password</label><input type="password" name="new" autocomplete="new-password"><small>Leave blank to keep your current password.</small></div>
    <div class="field"><label>Confirm new password</label><input type="password" name="confirm" autocomplete="new-password"></div>
  </div>
  <div class="field"><label>Current password (required to save)</label><input type="password" name="current" required autocomplete="current-password"></div>
  <button class="btn primary">Save changes</button>
</form>
<?php admin_footer();
