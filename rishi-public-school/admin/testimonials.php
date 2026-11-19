<?php
require __DIR__ . '/_init.php';
$me = require_login();
const T_SOURCES = ['admin' => 'Added by school', 'website' => 'Website form', 'google' => 'Google review', 'other' => 'Other'];
const T_STATUS = ['pending' => 'Pending approval', 'published' => 'Published', 'rejected' => 'Rejected'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = (string)post('form');
    if ($f === 'quick') {
        $id = (int)post('id'); $a = (string)post('act');
        $t = row('SELECT * FROM testimonials WHERE id = ?', [$id]);
        if ($t) {
            if (isset(T_STATUS[$a])) q('UPDATE testimonials SET status = ? WHERE id = ?', [$a, $id]);
            elseif ($a === 'feature') q('UPDATE testimonials SET featured = 1 - featured WHERE id = ?', [$id]);
            elseif ($a === 'delete') { delete_upload($t['photo']); q('DELETE FROM testimonials WHERE id = ?', [$id]); }
            flash($a === 'delete' ? 'Review deleted.' : 'Review updated.');
        }
        redirect('testimonials.php?' . (string)post('qs'));
    }
    if ($f === 'edit') {
        $id = (int)post('id');
        $old = $id ? row('SELECT * FROM testimonials WHERE id = ?', [$id]) : null;
        $photo = $old['photo'] ?? null;
        if (!empty($_FILES['photo']['name'])) {
            try { [$newp] = save_upload_image($_FILES['photo'], 'testimonials', 400, 0); delete_upload($photo); $photo = $newp; }
            catch (RuntimeException $ex) { flash($ex->getMessage(), 'error'); redirect('testimonials.php?edit=' . ($id ?: 'new')); }
        }
        if (post('remove_photo')) { delete_upload($photo); $photo = null; }
        $d = [mb_substr((string)post('name'), 0, 150), mb_substr((string)post('relation'), 0, 150), max(1, min(5, (int)post('rating'))),
            (string)post('content'), $photo, isset(T_SOURCES[post('source')]) ? (string)post('source') : 'admin',
            isset(T_STATUS[post('status')]) ? (string)post('status') : 'published', post('featured') ? 1 : 0, (int)post('sort')];
        if ($d[0] === '' || trim($d[3]) === '') { flash('Name and review text are required.', 'error'); redirect('testimonials.php?edit=' . ($id ?: 'new')); }
        if ($old) q('UPDATE testimonials SET name=?, relation=?, rating=?, content=?, photo=?, source=?, status=?, featured=?, sort=? WHERE id=?', [...$d, $id]);
        else q('INSERT INTO testimonials (name, relation, rating, content, photo, source, status, featured, sort, created_at) VALUES (?,?,?,?,?,?,?,?,?,?)', [...$d, now()]);
        flash('Review saved.');
        redirect('testimonials.php');
    }
    if ($f === 'settings') {
        save_setting('google_review_url', (string)post('google_review_url'));
        save_setting('reviews_public_form', post('reviews_public_form') ? '1' : '0');
        flash('Review settings saved.');
        redirect('testimonials.php?tab=settings');
    }
}

admin_header('Reviews & Testimonials', 'testimonials');
$st = get('status');
$counts = [];
foreach (rows('SELECT status, COUNT(*) n FROM testimonials GROUP BY status') as $r) $counts[$r['status']] = (int)$r['n'];
?>
<div class="tabs">
  <a href="testimonials.php" class="<?= !$st && !get('edit') && !get('tab') ? 'on' : '' ?>">All <em><?= array_sum($counts) ?></em></a>
  <?php foreach (T_STATUS as $k => $v): ?><a href="testimonials.php?status=<?= $k ?>" class="<?= $st === $k ? 'on' : '' ?>"><?= e($v) ?> <em><?= $counts[$k] ?? 0 ?></em></a><?php endforeach; ?>
  <a href="testimonials.php?tab=settings" class="<?= get('tab') === 'settings' ? 'on' : '' ?>">Settings</a>
  <a href="testimonials.php?edit=new" class="btn primary small push">+ Add testimonial</a>
</div>

<?php if ($ed = get('edit')): $t = $ed === 'new' ? null : row('SELECT * FROM testimonials WHERE id = ?', [(int)$ed]);
    $T = $t ?? ['id' => 0, 'name' => '', 'relation' => '', 'rating' => 5, 'content' => '', 'photo' => '', 'source' => 'admin', 'status' => 'published', 'featured' => 0, 'sort' => 0]; ?>
<p><a href="testimonials.php" class="small">← All reviews</a></p>
<form method="post" enctype="multipart/form-data" class="card narrow"><?= csrf_field() ?><input type="hidden" name="form" value="edit"><input type="hidden" name="id" value="<?= (int)$T['id'] ?>">
  <h2><?= $t ? 'Edit testimonial' : 'Add testimonial' ?></h2>
  <div class="grid2">
    <div class="field"><label>Name *</label><input name="name" value="<?= e($T['name']) ?>" required></div>
    <div class="field"><label>Relation</label><input name="relation" value="<?= e($T['relation']) ?>" placeholder="e.g. Parent of Grade 4 student"></div>
  </div>
  <div class="field"><label>Review *</label><textarea name="content" rows="5" required><?= e($T['content']) ?></textarea></div>
  <div class="grid3">
    <div class="field"><label>Rating</label><select name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>" <?= (int)$T['rating'] === $i ? 'selected' : '' ?>><?= str_repeat('★', $i) ?> (<?= $i ?>)</option><?php endfor; ?></select></div>
    <div class="field"><label>Source</label><select name="source"><?php foreach (T_SOURCES as $k => $v): ?><option value="<?= $k ?>" <?= $T['source'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Status</label><select name="status"><?php foreach (T_STATUS as $k => $v): ?><option value="<?= $k ?>" <?= $T['status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="grid2">
    <div class="field"><label>Photo (optional, square)</label><?php if ($T['photo']): ?><img src="../<?= e(img_url($T['photo'])) ?>" class="avatar-lg" alt=""><label class="check small"><input type="checkbox" name="remove_photo" value="1"> Remove photo</label><?php endif; ?><input type="file" name="photo" accept="image/*"></div>
    <div class="field"><label>Sort order</label><input type="number" name="sort" value="<?= (int)$T['sort'] ?>"><label class="check"><input type="checkbox" name="featured" value="1" <?= $T['featured'] ? 'checked' : '' ?>> Featured (shown first on the home page)</label></div>
  </div>
  <p class="muted small">Only publish genuine reviews, with the parent's permission. Copying Google reviews word for word is fine when you credit them as "Google review".</p>
  <button class="btn primary">Save</button>
</form>

<?php elseif (get('tab') === 'settings'): ?>
<form method="post" class="card narrow"><?= csrf_field() ?><input type="hidden" name="form" value="settings">
  <h2>Review settings</h2>
  <div class="field"><label>Google review link</label><input name="google_review_url" value="<?= e(setting('google_review_url')) ?>" placeholder="https://g.page/r/XXXX/review"><small>In Google Business Profile, click "Ask for reviews" and paste the link. A "Review us on Google" button then appears on the website.</small></div>
  <label class="check"><input type="checkbox" name="reviews_public_form" value="1" <?= setting('reviews_public_form', '1') === '1' ? 'checked' : '' ?>> Let parents submit reviews on the website (they wait for your approval)</label>
  <button class="btn primary">Save</button>
</form>

<?php else:
    $list = rows('SELECT * FROM testimonials ' . ($st && isset(T_STATUS[$st]) ? 'WHERE status = ?' : '') . " ORDER BY CASE status WHEN 'pending' THEN 0 ELSE 1 END, featured DESC, sort, id DESC", $st && isset(T_STATUS[$st]) ? [$st] : []); ?>
<div class="tlist">
<?php foreach ($list as $t): ?>
  <div class="card titem st-<?= e($t['status']) ?>">
    <div class="t-top"><div><b><?= e($t['name']) ?></b> <small class="muted"><?= e($t['relation']) ?></small><br><span class="stars"><?= str_repeat('★', (int)$t['rating']) ?><span class="off"><?= str_repeat('★', 5 - (int)$t['rating']) ?></span></span></div>
      <div class="right"><span class="badge t-<?= e($t['status']) ?>"><?= e(T_STATUS[$t['status']] ?? $t['status']) ?></span><?= $t['featured'] ? ' <span class="badge t-featured">★ Featured</span>' : '' ?><br><small class="muted"><?= e(T_SOURCES[$t['source']] ?? $t['source']) ?> · <?= e(date('j M Y', strtotime($t['created_at']))) ?></small></div></div>
    <p><?= nl2br(e($t['content'])) ?></p>
    <?php if ($t['phone']): ?><p class="small muted">Mobile (private): <?= e(phone_fmt($t['phone'])) ?></p><?php endif; ?>
    <form method="post" class="row-btns"><?= csrf_field() ?><input type="hidden" name="form" value="quick"><input type="hidden" name="id" value="<?= $t['id'] ?>"><input type="hidden" name="qs" value="<?= e(http_build_query($_GET)) ?>">
      <?php if ($t['status'] !== 'published'): ?><button class="btn small primary" name="act" value="published">✓ Approve &amp; publish</button><?php endif; ?>
      <?php if ($t['status'] === 'published'): ?><button class="btn small" name="act" value="pending">Unpublish</button><?php endif; ?>
      <?php if ($t['status'] !== 'rejected'): ?><button class="btn small" name="act" value="rejected">Reject</button><?php endif; ?>
      <button class="btn small" name="act" value="feature"><?= $t['featured'] ? 'Unfeature' : '★ Feature' ?></button>
      <a class="btn small" href="testimonials.php?edit=<?= $t['id'] ?>">Edit</a>
      <button class="btn small danger" name="act" value="delete" data-confirm="Delete this review permanently?">Delete</button>
    </form>
  </div>
<?php endforeach; if (!$list): ?><div class="card"><p class="muted">No reviews yet. Add testimonials you have collected, or share <a href="../reviews.html#write-review" target="_blank">the review form</a> with parents on WhatsApp.</p></div><?php endif; ?>
</div>
<?php endif; ?>
<?php admin_footer();
