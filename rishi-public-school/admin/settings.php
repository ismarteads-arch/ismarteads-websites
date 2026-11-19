<?php
require __DIR__ . '/_init.php';
$me = require_login();
require_admin();
$tab = get('tab', 'general');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = (string)post('form');
    if ($f === 'general') {
        foreach (['school_name', 'tagline', 'years_excellence', 'site_url', 'phone1', 'phone2', 'whatsapp', 'email', 'address', 'map_url', 'office_hours', 'admission_year', 'admission_banner', 'admission_classes', 'student_diary_url', 'localities'] as $k) {
            save_setting($k, str_replace("\r", '', (string)post($k)));
        }
        flash('Settings saved.');
    } elseif ($f === 'leads') {
        save_setting('notify_email', (string)post('notify_email'));
        save_setting('notify_enabled', post('notify_enabled') ? '1' : '0');
        save_setting('lead_whatsapp_redirect', post('lead_whatsapp_redirect') ? '1' : '0');
        flash('Lead settings saved.');
    } elseif ($f === 'user_add') {
        $email = strtolower((string)post('email'));
        if ((string)post('name') === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string)post('password')) < 8) flash('Enter a name, a valid email and a password of at least 8 characters.', 'error');
        elseif (row('SELECT id FROM users WHERE email = ?', [$email])) flash('A user with that email already exists.', 'error');
        else {
            q('INSERT INTO users (name, email, password_hash, role, created_at) VALUES (?,?,?,?,?)', [(string)post('name'), $email, password_hash((string)post('password'), PASSWORD_DEFAULT), post('role') === 'admin' ? 'admin' : 'editor', now()]);
            flash('User added.');
        }
    } elseif ($f === 'user_update') {
        $id = (int)post('id');
        if (post('delete')) {
            if ($id === (int)$me['id']) flash('You cannot delete your own account.', 'error');
            else { q('DELETE FROM users WHERE id = ?', [$id]); flash('User deleted.'); }
        } else {
            $role = post('role') === 'admin' ? 'admin' : 'editor';
            if ($id === (int)$me['id'] && $role !== 'admin') flash('You cannot remove your own admin role.', 'error');
            else {
                q('UPDATE users SET role = ? WHERE id = ?', [$role, $id]);
                if (strlen((string)post('password')) >= 8) q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash((string)post('password'), PASSWORD_DEFAULT), $id]);
                flash('User updated.');
            }
        }
    }
    redirect('settings.php?tab=' . urlencode($tab));
}
admin_header('Settings', 'settings');
?>
<div class="tabs">
  <a href="settings.php" class="<?= $tab === 'general' ? 'on' : '' ?>">School &amp; Contact</a>
  <a href="settings.php?tab=leads" class="<?= $tab === 'leads' ? 'on' : '' ?>">Lead Notifications</a>
  <a href="settings.php?tab=users" class="<?= $tab === 'users' ? 'on' : '' ?>">Admin Users</a>
</div>

<?php if ($tab === 'leads'): ?>
<form method="post" action="settings.php?tab=leads" class="card narrow"><?= csrf_field() ?><input type="hidden" name="form" value="leads">
  <h2>When a parent submits the enquiry form</h2>
  <label class="check"><input type="checkbox" name="notify_enabled" value="1" <?= setting('notify_enabled', '1') === '1' ? 'checked' : '' ?>> Send an email notification</label>
  <div class="field"><label>Notification email(s)</label><input name="notify_email" value="<?= e(setting('notify_email')) ?>" placeholder="admissions@… , principal@…"><small>Separate several addresses with commas. Uses your hosting's email sending. Check the spam folder the first time.</small></div>
  <label class="check"><input type="checkbox" name="lead_whatsapp_redirect" value="1" <?= setting('lead_whatsapp_redirect', '1') === '1' ? 'checked' : '' ?>> After submitting, show parents a "Message us on WhatsApp" button</label>
  <button class="btn primary">Save</button>
</form>

<?php elseif ($tab === 'users'): $users = rows('SELECT * FROM users ORDER BY id'); ?>
<div class="grid-side">
  <div class="card">
    <h2>Users</h2>
    <p class="muted small"><b>Admin</b>: full access. <b>Editor</b>: leads, SEO text, gallery, reviews and social links; cannot delete leads, edit custom code or open Settings.</p>
    <table class="table"><thead><tr><th>Name</th><th>Role</th><th>Reset password</th><th>Last login</th><th></th></tr></thead><tbody>
    <?php foreach ($users as $u): ?>
      <tr><td><b><?= e($u['name']) ?></b><br><small><?= e($u['email']) ?></small></td>
        <td colspan="4"><form method="post" action="settings.php?tab=users" class="inline-form"><?= csrf_field() ?><input type="hidden" name="form" value="user_update"><input type="hidden" name="id" value="<?= $u['id'] ?>">
          <select name="role"><option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option><option value="editor" <?= $u['role'] === 'editor' ? 'selected' : '' ?>>Editor</option></select>
          <input type="password" name="password" placeholder="New password (optional)" autocomplete="new-password">
          <small class="muted"><?= $u['last_login'] ? e(date('j M Y', strtotime($u['last_login']))) : 'Never' ?></small>
          <button class="btn small">Save</button><?php if ((int)$u['id'] !== (int)$me['id']): ?> <button class="btn small danger" name="delete" value="1" data-confirm="Delete this user?">Delete</button><?php endif; ?>
        </form></td></tr>
    <?php endforeach; ?>
    </tbody></table>
  </div>
  <form method="post" action="settings.php?tab=users" class="card"><?= csrf_field() ?><input type="hidden" name="form" value="user_add">
    <h2>Add user</h2>
    <div class="field"><label>Name</label><input name="name" required></div>
    <div class="field"><label>Email</label><input type="email" name="email" required></div>
    <div class="field"><label>Password (min 8)</label><input type="password" name="password" required autocomplete="new-password"></div>
    <div class="field"><label>Role</label><select name="role"><option value="editor">Editor</option><option value="admin">Admin</option></select></div>
    <button class="btn primary block">Add user</button>
  </form>
</div>

<?php else: ?>
<form method="post" class="card narrow"><?= csrf_field() ?><input type="hidden" name="form" value="general">
  <h2>School</h2>
  <div class="grid2">
    <div class="field"><label>School name</label><input name="school_name" value="<?= e(setting('school_name')) ?>"></div>
    <div class="field"><label>Tagline</label><input name="tagline" value="<?= e(setting('tagline')) ?>"></div>
  </div>
  <div class="field" style="max-width:300px"><label>Years of excellence</label><input name="years_excellence" type="number" min="1" max="200" value="<?= e(setting('years_excellence', '9')) ?>"><small>Shown as "<?= e(setting('years_excellence', '9')) ?>+ Years of Excellence" on the home page and in About School.</small></div>
  <div class="field"><label>Website URL</label><input name="site_url" value="<?= e(setting('site_url')) ?>"><small>Used for canonical links, sharing and the sitemap.</small></div>
  <h2>Contact details (used across the whole website)</h2>
  <div class="grid3">
    <div class="field"><label>Phone 1</label><input name="phone1" value="<?= e(setting('phone1')) ?>"></div>
    <div class="field"><label>Phone 2</label><input name="phone2" value="<?= e(setting('phone2')) ?>"></div>
    <div class="field"><label>WhatsApp number</label><input name="whatsapp" value="<?= e(setting('whatsapp')) ?>"></div>
  </div>
  <div class="grid2">
    <div class="field"><label>Email</label><input name="email" value="<?= e(setting('email')) ?>"></div>
    <div class="field"><label>Google Maps link</label><input name="map_url" value="<?= e(setting('map_url')) ?>"></div>
  </div>
  <div class="field"><label>Address</label><input name="address" value="<?= e(setting('address')) ?>"></div>
  <div class="field"><label>Office hours (one per line)</label><textarea name="office_hours" rows="2"><?= e(setting('office_hours')) ?></textarea></div>
  <h2>Admissions</h2>
  <div class="grid3">
    <div class="field"><label>Admission year</label><input name="admission_year" value="<?= e(setting('admission_year')) ?>" placeholder="2027-28"><small>Updates every "{year}" across the site, SEO and announcement bar.</small></div>
    <div class="field"><label>Top bar badge text</label><input name="admission_banner" value="<?= e(setting('admission_banner')) ?>"><small><code>{year}</code> = academic year</small></div>
    <div class="field"><label>Classes open</label><input name="admission_classes" value="<?= e(setting('admission_classes')) ?>"></div>
  </div>
  <div class="field"><label>Student Diary PDF link</label><input name="student_diary_url" value="<?= e(setting('student_diary_url')) ?>"></div>
  <div class="field"><label>Localities (enquiry form dropdown, one per line)</label><textarea name="localities" rows="6"><?= e(setting('localities')) ?></textarea></div>
  <button class="btn primary">Save settings</button>
</form>
<?php endif; ?>
<?php admin_footer();
