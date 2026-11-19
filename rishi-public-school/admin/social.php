<?php
require __DIR__ . '/_init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (post('form') === 'add') {
        $url = (string)post('url');
        if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $url)) flash('Enter a full link starting with https://', 'error');
        else {
            $pl = isset(SOCIAL_PLATFORMS[post('platform')]) ? (string)post('platform') : 'website';
            q('INSERT INTO social_links (platform, label, url, sort, active) VALUES (?,?,?,?,1)', [$pl, mb_substr((string)post('label'), 0, 80) ?: SOCIAL_PLATFORMS[$pl], $url, (int)val('SELECT COALESCE(MAX(sort),0)+1 FROM social_links')]);
            flash('Link added.');
        }
    } elseif (post('form') === 'save') {
        foreach ((array)($_POST['s'] ?? []) as $id => $s) {
            $url = trim((string)($s['url'] ?? ''));
            if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $url)) { flash('Skipped an invalid link: ' . $url, 'error'); continue; }
            q('UPDATE social_links SET platform=?, label=?, url=?, sort=?, active=? WHERE id=?', [
                isset(SOCIAL_PLATFORMS[$s['platform'] ?? '']) ? $s['platform'] : 'website', mb_substr(trim((string)($s['label'] ?? '')), 0, 80), $url,
                (int)($s['sort'] ?? 0), !empty($s['active']) ? 1 : 0, (int)$id]);
        }
        if ($d = (int)post('delete')) { q('DELETE FROM social_links WHERE id = ?', [$d]); flash('Link deleted.'); }
        else flash('Social links saved.');
    }
    redirect('social.php');
}
$links = rows('SELECT * FROM social_links ORDER BY sort, id');
admin_header('Social Links', 'social');
?>
<div class="grid-side">
  <form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="form" value="save">
    <h2>Your social profiles</h2>
    <p class="muted small">These icons appear in the website footer and are added to Google's School data (sameAs) on the home page.</p>
    <div class="table-wrap"><table class="table">
      <thead><tr><th></th><th>Platform</th><th>Label</th><th>Link</th><th>Order</th><th>Show</th><th></th></tr></thead><tbody>
      <?php foreach ($links as $l): ?>
        <tr>
          <td class="soc-ico"><?= social_svg($l['platform']) ?></td>
          <td><select name="s[<?= $l['id'] ?>][platform]"><?php foreach (SOCIAL_PLATFORMS as $k => $v): ?><option value="<?= $k ?>" <?= $l['platform'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></td>
          <td><input name="s[<?= $l['id'] ?>][label]" value="<?= e($l['label']) ?>"></td>
          <td><input name="s[<?= $l['id'] ?>][url]" value="<?= e($l['url']) ?>" style="min-width:260px"></td>
          <td style="width:80px"><input type="number" name="s[<?= $l['id'] ?>][sort]" value="<?= (int)$l['sort'] ?>"></td>
          <td><input type="checkbox" name="s[<?= $l['id'] ?>][active]" value="1" <?= $l['active'] ? 'checked' : '' ?>></td>
          <td><button class="btn small danger" name="delete" value="<?= $l['id'] ?>" data-confirm="Delete this link?">✕</button></td>
        </tr>
      <?php endforeach; if (!$links): ?><tr><td colspan="7" class="muted">No links yet.</td></tr><?php endif; ?>
      </tbody></table></div>
    <button class="btn primary">Save changes</button>
  </form>
  <form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="form" value="add">
    <h2>Add a link</h2>
    <div class="field"><label>Platform</label><select name="platform"><?php foreach (SOCIAL_PLATFORMS as $k => $v): ?><option value="<?= $k ?>"><?= e($v) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Label (optional)</label><input name="label" placeholder="e.g. Instagram"></div>
    <div class="field"><label>Link *</label><input name="url" required placeholder="https://"></div>
    <button class="btn primary block">Add link</button>
  </form>
</div>
<?php admin_footer();
