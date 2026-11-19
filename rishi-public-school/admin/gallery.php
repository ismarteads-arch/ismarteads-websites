<?php
require __DIR__ . '/_init.php';
$me = require_login();
$cats = rows('SELECT c.*, (SELECT COUNT(*) FROM gallery_items g WHERE g.category_id = c.id) n FROM gallery_categories c ORDER BY sort, id');
$catName = array_column($cats, 'name', 'id');

function slugify(string $s): string { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-') ?: 'album'; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = (string)post('form');
    if ($f === 'upload') {
        $cid = (int)post('category_id') ?: null;
        $files = $_FILES['photos'] ?? null;
        $ok = 0; $errs = [];
        if ($files && is_array($files['name'])) {
            $maxSort = (int)val('SELECT COALESCE(MAX(sort),0) FROM gallery_items');
            foreach ($files['name'] as $i => $n) {
                if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                try {
                    [$file, $thumb] = save_upload_image(['name' => $n, 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i]], 'gallery');
                    $title = trim((string)post('title')) ?: ucwords(str_replace(['-', '_'], ' ', pathinfo($n, PATHINFO_FILENAME)));
                    $alt = ($catName[$cid] ?? 'Photo') . ' – ' . setting('school_name') . ', Anekal';
                    q('INSERT INTO gallery_items (category_id, file, thumb, title, alt, featured, published, sort, created_at) VALUES (?,?,?,?,?,0,1,?,?)',
                        [$cid, $file, $thumb, mb_substr($title, 0, 190), $alt, ++$maxSort, now()]);
                    $ok++;
                } catch (RuntimeException $ex) { $errs[] = $n . ': ' . $ex->getMessage(); }
            }
        }
        if ($ok) flash("$ok photo(s) uploaded.");
        foreach ($errs as $er) flash($er, 'error');
        if (!$ok && !$errs) flash('Choose at least one photo.', 'error');
        redirect('gallery.php' . ($cid ? '?cat=' . $cid : ''));
    }
    if ($f === 'item') {
        $id = (int)post('id');
        $it = row('SELECT * FROM gallery_items WHERE id = ?', [$id]);
        if ($it && post('delete')) {
            if (!str_starts_with($it['file'], 'images/')) { delete_upload($it['file']); delete_upload($it['thumb']); }
            q('DELETE FROM gallery_items WHERE id = ?', [$id]);
            flash('Photo deleted.'); redirect('gallery.php');
        }
        if ($it) {
            q('UPDATE gallery_items SET category_id=?, title=?, alt=?, featured=?, published=?, sort=? WHERE id=?', [
                (int)post('category_id') ?: null, mb_substr((string)post('title'), 0, 190), mb_substr((string)post('alt'), 0, 255),
                post('featured') ? 1 : 0, post('published') ? 1 : 0, (int)post('sort'), $id]);
            flash('Photo updated.');
        }
        redirect('gallery.php?edit=' . $id);
    }
    if ($f === 'bulk') {
        $ids = array_values(array_filter(array_map('intval', (array)($_POST['ids'] ?? []))));
        $a = (string)post('bulk');
        foreach ($ids as $id) {
            if ($a === 'publish') q('UPDATE gallery_items SET published = 1 WHERE id = ?', [$id]);
            elseif ($a === 'hide') q('UPDATE gallery_items SET published = 0 WHERE id = ?', [$id]);
            elseif ($a === 'feature') q('UPDATE gallery_items SET featured = 1 WHERE id = ?', [$id]);
            elseif ($a === 'unfeature') q('UPDATE gallery_items SET featured = 0 WHERE id = ?', [$id]);
            elseif (str_starts_with($a, 'move:')) q('UPDATE gallery_items SET category_id = ? WHERE id = ?', [(int)substr($a, 5), $id]);
            elseif ($a === 'delete') {
                $it = row('SELECT * FROM gallery_items WHERE id = ?', [$id]);
                if ($it && !str_starts_with($it['file'], 'images/')) { delete_upload($it['file']); delete_upload($it['thumb']); }
                q('DELETE FROM gallery_items WHERE id = ?', [$id]);
            }
        }
        if ($ids) flash(count($ids) . ' photo(s) updated.');
        redirect('gallery.php?' . (string)post('qs'));
    }
    if ($f === 'cat_add') {
        $name = trim((string)post('name'));
        if ($name !== '') {
            $slug = slugify($name); $base = $slug; $i = 2;
            while (row('SELECT id FROM gallery_categories WHERE slug = ?', [$slug])) $slug = $base . '-' . $i++;
            q('INSERT INTO gallery_categories (slug, name, sort) VALUES (?,?,?)', [$slug, mb_substr($name, 0, 120), count($cats)]);
            flash('Album "' . $name . '" created.');
        }
        redirect('gallery.php?tab=albums');
    }
    if ($f === 'cats') {
        foreach ((array)($_POST['cat'] ?? []) as $id => $c) {
            q('UPDATE gallery_categories SET name = ?, sort = ? WHERE id = ?', [mb_substr(trim((string)$c['name']), 0, 120) ?: 'Album', (int)$c['sort'], (int)$id]);
        }
        if ($del = (int)post('delete_cat')) {
            q('UPDATE gallery_items SET category_id = NULL WHERE category_id = ?', [$del]);
            q('DELETE FROM gallery_categories WHERE id = ?', [$del]);
            flash('Album deleted. Its photos are now "Uncategorised".');
        } else flash('Albums saved.');
        redirect('gallery.php?tab=albums');
    }
}

admin_header('Gallery', 'gallery');
$tab = get('tab');
?>
<div class="tabs">
  <a href="gallery.php" class="<?= !$tab && !get('edit') ? 'on' : '' ?>">Photos</a>
  <a href="gallery.php?tab=albums" class="<?= $tab === 'albums' ? 'on' : '' ?>">Albums</a>
  <a href="../gallery.html" target="_blank">View gallery page ↗</a>
</div>

<?php if ($eid = (int)get('edit')): $it = row('SELECT * FROM gallery_items WHERE id = ?', [$eid]); if ($it): ?>
<p><a href="gallery.php" class="small">← All photos</a></p>
<form method="post" class="grid-side"><?= csrf_field() ?><input type="hidden" name="form" value="item"><input type="hidden" name="id" value="<?= $eid ?>">
  <div class="card"><img src="../<?= e(img_url($it['file'])) ?>" class="full-img" alt=""></div>
  <div class="card">
    <h2>Photo details</h2>
    <div class="field"><label>Title</label><input name="title" value="<?= e($it['title']) ?>"></div>
    <div class="field"><label>Alt text (for Google &amp; screen readers)</label><input name="alt" value="<?= e($it['alt']) ?>"><small>Describe the photo, e.g. "Students in the science lab at Rishi Public School, Anekal".</small></div>
    <div class="field"><label>Album</label><select name="category_id"><option value="">Uncategorised</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= (int)$it['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Sort order</label><input type="number" name="sort" value="<?= (int)$it['sort'] ?>"><small>Lower numbers show first.</small></div>
    <label class="check"><input type="checkbox" name="published" value="1" <?= $it['published'] ? 'checked' : '' ?>> Published</label>
    <label class="check"><input type="checkbox" name="featured" value="1" <?= $it['featured'] ? 'checked' : '' ?>> Featured on the home page "Life at Rishi" strip</label>
    <div class="row-btns"><button class="btn primary">Save</button><button class="btn danger" name="delete" value="1" data-confirm="Delete this photo permanently?">Delete</button></div>
  </div>
</form>
<?php endif; ?>

<?php elseif ($tab === 'albums'): ?>
<div class="grid2">
  <form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="form" value="cats">
    <h2>Albums</h2>
    <table class="table"><thead><tr><th>Name</th><th>Order</th><th>Photos</th><th></th></tr></thead><tbody>
    <?php foreach ($cats as $c): ?>
      <tr><td><input name="cat[<?= $c['id'] ?>][name]" value="<?= e($c['name']) ?>"></td><td style="width:90px"><input type="number" name="cat[<?= $c['id'] ?>][sort]" value="<?= (int)$c['sort'] ?>"></td><td><?= (int)$c['n'] ?></td>
      <td><button class="btn small danger" name="delete_cat" value="<?= $c['id'] ?>" data-confirm="Delete album &quot;<?= e($c['name']) ?>&quot;? Photos are kept.">Delete</button></td></tr>
    <?php endforeach; ?>
    </tbody></table>
    <button class="btn primary">Save albums</button>
  </form>
  <form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="form" value="cat_add">
    <h2>New album</h2>
    <div class="field"><label>Album name</label><input name="name" required placeholder="e.g. Annual Day 2026"></div>
    <button class="btn primary">Create album</button>
  </form>
</div>

<?php else:
    $cf = (int)get('cat'); $pf = get('show');
    $w = []; $p = [];
    if ($cf) { $w[] = 'category_id = ?'; $p[] = $cf; }
    if ($pf === 'hidden') $w[] = 'published = 0';
    if ($pf === 'featured') $w[] = 'featured = 1';
    $items = rows('SELECT * FROM gallery_items ' . ($w ? 'WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY featured DESC, sort, id DESC', $p);
?>
<form method="post" enctype="multipart/form-data" class="card upload-card"><?= csrf_field() ?><input type="hidden" name="form" value="upload">
  <h2>Upload photos</h2>
  <div class="upload-row">
    <label class="drop"><input type="file" name="photos[]" accept="image/*" multiple required><span>📷 <b>Choose photos</b> or drag them here<br><small>JPG, PNG, WEBP · up to 12 MB each · resized automatically</small></span></label>
    <div>
      <div class="field"><label>Album</label><select name="category_id"><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $cf === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Title (optional, for all)</label><input name="title" placeholder="e.g. Annual Day 2026"></div>
      <button class="btn primary block">Upload</button>
    </div>
  </div>
</form>

<form method="get" class="filters card">
  <select name="cat" onchange="this.form.submit()"><option value="">All albums</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $cf === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?> (<?= (int)$c['n'] ?>)</option><?php endforeach; ?></select>
  <select name="show" onchange="this.form.submit()"><option value="">All photos</option><option value="featured" <?= $pf === 'featured' ? 'selected' : '' ?>>Featured on home</option><option value="hidden" <?= $pf === 'hidden' ? 'selected' : '' ?>>Hidden</option></select>
  <span class="muted"><?= count($items) ?> photo(s)</span>
</form>

<form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="form" value="bulk"><input type="hidden" name="qs" value="<?= e(http_build_query($_GET)) ?>">
  <div class="card-head"><label class="check"><input type="checkbox" data-check-all> Select all</label>
    <div class="bulk">With selected:
      <select name="bulk"><option value="">Choose…</option><option value="publish">Publish</option><option value="hide">Hide</option><option value="feature">Feature on home</option><option value="unfeature">Remove from home</option>
        <?php foreach ($cats as $c): ?><option value="move:<?= $c['id'] ?>">Move to: <?= e($c['name']) ?></option><?php endforeach; ?><option value="delete">Delete</option></select>
      <button class="btn small" data-confirm-bulk>Apply</button></div>
  </div>
  <div class="pgrid">
    <?php foreach ($items as $it): ?>
      <div class="pitem <?= $it['published'] ? '' : 'hidden' ?>">
        <input type="checkbox" name="ids[]" value="<?= $it['id'] ?>">
        <a href="gallery.php?edit=<?= $it['id'] ?>"><img src="../<?= e(img_url($it['thumb'] ?: $it['file'])) ?>" alt="" loading="lazy"></a>
        <div class="pmeta"><span><?= e($catName[$it['category_id']] ?? 'Uncategorised') ?></span><?= $it['featured'] ? '<b title="Featured on home">★</b>' : '' ?><?= $it['published'] ? '' : '<i>Hidden</i>' ?></div>
      </div>
    <?php endforeach; if (!$items): ?><p class="muted">No photos here yet.</p><?php endif; ?>
  </div>
</form>
<?php endif; ?>
<?php admin_footer();
