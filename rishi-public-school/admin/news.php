<?php
require __DIR__ . '/_init.php';
$me = require_login();

function news_slug(string $title, int $exceptId = 0): string
{
    $base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-') ?: 'item';
    $base = substr($base, 0, 80);
    $slug = $base; $i = 2;
    while (row('SELECT id FROM news_items WHERE slug = ? AND id <> ?', [$slug, $exceptId])) $slug = $base . '-' . $i++;
    return $slug;
}
function valid_date($d): ?string { return is_string($d) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : null; }
function remove_own_file(?string $rel): void { if ($rel && !str_starts_with($rel, 'images/') && !str_starts_with($rel, 'docs/')) delete_upload($rel); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = (string)post('form');
    if ($f === 'quick') {
        $id = (int)post('id'); $a = (string)post('act');
        $n = row('SELECT * FROM news_items WHERE id = ?', [$id]);
        if ($n) {
            if ($a === 'publish') q('UPDATE news_items SET published = 1 - published, updated_at = ? WHERE id = ?', [now(), $id]);
            elseif ($a === 'feature') q('UPDATE news_items SET featured = 1 - featured, updated_at = ? WHERE id = ?', [now(), $id]);
            elseif ($a === 'delete') { remove_own_file($n['image']); remove_own_file($n['thumb']); remove_own_file($n['attachment']); q('DELETE FROM news_items WHERE id = ?', [$id]); }
            flash($a === 'delete' ? 'Item deleted.' : 'Item updated.');
        }
        redirect('news.php?' . (string)post('qs'));
    }
    if ($f === 'edit') {
        $id = (int)post('id');
        $old = $id ? row('SELECT * FROM news_items WHERE id = ?', [$id]) : null;
        $title = trim(mb_substr((string)post('title'), 0, 255));
        $back = 'news.php?edit=' . ($id ?: 'new');
        if ($title === '') { flash('Title is required.', 'error'); redirect($back); }
        $type = isset(NEWS_TYPES[post('type')]) ? (string)post('type') : 'news';
        $date = valid_date(post('event_date'));
        if ($type === 'event' && !$date) { flash('Events need a date.', 'error'); redirect($back); }
        $image = $old['image'] ?? null; $thumb = $old['thumb'] ?? null; $att = $old['attachment'] ?? null;
        try {
            if (!empty($_FILES['image']['name'])) { [$ni, $nt] = save_upload_image($_FILES['image'], 'news'); remove_own_file($image); remove_own_file($thumb); [$image, $thumb] = [$ni, $nt]; }
            if (!empty($_FILES['attachment']['name'])) { $na = save_upload_pdf($_FILES['attachment']); remove_own_file($att); $att = $na; }
        } catch (RuntimeException $ex) { flash($ex->getMessage(), 'error'); redirect($back); }
        if (post('remove_image')) { remove_own_file($image); remove_own_file($thumb); $image = $thumb = null; }
        if (post('remove_attachment')) { remove_own_file($att); $att = null; }
        if (!$att && ($link = trim((string)post('attachment_link'))) && filter_var($link, FILTER_VALIDATE_URL)) $att = $link;

        $slugIn = trim((string)post('slug'));
        $slug = news_slug($slugIn !== '' ? $slugIn : $title, $id);
        $d = [$slug, $type, $title, mb_substr((string)post('summary'), 0, 400), (string)post('content'), $image, $thumb, $att,
            mb_substr((string)post('attachment_label'), 0, 120) ?: null, $date, valid_date(post('end_date')), mb_substr((string)post('event_time'), 0, 60) ?: null,
            mb_substr((string)post('location'), 0, 190) ?: null, mb_substr((string)post('seo_title'), 0, 255) ?: null, (string)post('seo_description') ?: null,
            post('published') ? 1 : 0, post('featured') ? 1 : 0, (int)post('sort'), now()];
        if ($old) {
            q('UPDATE news_items SET slug=?, type=?, title=?, summary=?, content=?, image=?, thumb=?, attachment=?, attachment_label=?, event_date=?, end_date=?, event_time=?, location=?, seo_title=?, seo_description=?, published=?, featured=?, sort=?, updated_at=? WHERE id=?', [...$d, $id]);
        } else {
            q('INSERT INTO news_items (slug, type, title, summary, content, image, thumb, attachment, attachment_label, event_date, end_date, event_time, location, seo_title, seo_description, published, featured, sort, updated_at, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [...$d, now()]);
            $id = (int)db()->lastInsertId();
        }
        flash('"' . $title . '" saved.');
        redirect('news.php?edit=' . $id);
    }
}

admin_header('News & Events', 'news');
$type = get('type');
$counts = [];
foreach (rows('SELECT type, COUNT(*) n FROM news_items GROUP BY type') as $r) $counts[$r['type']] = (int)$r['n'];
?>
<div class="tabs">
  <a href="news.php" class="<?= !$type && !get('edit') ? 'on' : '' ?>">All <em><?= array_sum($counts) ?></em></a>
  <?php foreach (NEWS_TYPES as $k => $v): ?><a href="news.php?type=<?= $k ?>" class="<?= $type === $k ? 'on' : '' ?>"><?= e($v) ?> <em><?= $counts[$k] ?? 0 ?></em></a><?php endforeach; ?>
  <a href="../news-and-events.html" target="_blank">View page ↗</a>
  <a href="news.php?edit=new" class="btn primary small push">+ Add news / event</a>
</div>

<?php if ($ed = get('edit')):
    $n = $ed === 'new' ? null : row('SELECT * FROM news_items WHERE id = ?', [(int)$ed]);
    $N = $n ?? ['id' => 0, 'slug' => '', 'type' => get('t', 'news'), 'title' => '', 'summary' => '', 'content' => '', 'image' => '', 'thumb' => '', 'attachment' => '', 'attachment_label' => '',
        'event_date' => '', 'end_date' => '', 'event_time' => '', 'location' => '', 'seo_title' => '', 'seo_description' => '', 'published' => 1, 'featured' => 0, 'sort' => 0]; ?>
<p><a href="news.php" class="small">← All news &amp; events</a></p>
<form method="post" enctype="multipart/form-data" class="grid-side"><?= csrf_field() ?><input type="hidden" name="form" value="edit"><input type="hidden" name="id" value="<?= (int)$N['id'] ?>">
  <div>
    <div class="card">
      <div class="card-head"><h2><?= $n ? 'Edit' : 'New' ?> item</h2><?php if ($n && $n['published']): ?><a class="small" href="../news/<?= e($n['slug']) ?>" target="_blank">View on website ↗</a><?php endif; ?></div>
      <div class="grid2">
        <div class="field"><label>Type</label><select name="type" id="ntype"><?php foreach (NEWS_TYPES as $k => $v): ?><option value="<?= $k ?>" <?= $N['type'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label>Sort order</label><input type="number" name="sort" value="<?= (int)$N['sort'] ?>"><small>Lower numbers first (within featured / date order).</small></div>
      </div>
      <div class="field"><label>Title *</label><input name="title" value="<?= e($N['title']) ?>" required maxlength="255" placeholder="e.g. Annual Day 2026"></div>
      <div class="field"><label>Short summary</label><textarea name="summary" rows="2" maxlength="400" placeholder="One or two lines shown on cards and in Google"><?= e($N['summary']) ?></textarea></div>
      <div class="field"><label>Full content</label><textarea name="content" rows="10" placeholder="Write the full story here."><?= e($N['content']) ?></textarea>
        <small>Leave a blank line between paragraphs. Start a line with "- " for a bullet point. Use **bold** for bold text. Web links become clickable automatically.</small></div>
    </div>
    <div class="card">
      <h2>Date &amp; place <small class="muted">(required for events)</small></h2>
      <div class="grid2">
        <div class="field"><label>Date</label><input type="date" name="event_date" value="<?= e($N['event_date']) ?>"></div>
        <div class="field"><label>End date (multi-day)</label><input type="date" name="end_date" value="<?= e($N['end_date']) ?>"></div>
        <div class="field"><label>Time</label><input name="event_time" value="<?= e($N['event_time']) ?>" placeholder="e.g. 10:00 AM – 1:00 PM"></div>
        <div class="field"><label>Venue</label><input name="location" value="<?= e($N['location']) ?>" placeholder="e.g. School auditorium"></div>
      </div>
      <p class="muted small">Upcoming events (today or later) appear in the "Upcoming events" list and get Event markup for Google.</p>
    </div>
    <div class="card">
      <h2>SEO <small class="muted">(optional)</small></h2>
      <div class="field"><label>Web address</label><div class="slug-row"><span class="muted">/news/</span><input name="slug" value="<?= e($N['slug']) ?>" placeholder="auto from title"></div></div>
      <div class="field"><label>SEO title <span class="counter" data-for="t" data-min="30" data-max="60"></span></label><input id="t" name="seo_title" value="<?= e($N['seo_title']) ?>" placeholder="Defaults to: Title | <?= e(setting('school_name')) ?>, Anekal"></div>
      <div class="field"><label>SEO description <span class="counter" data-for="d" data-min="120" data-max="160"></span></label><textarea id="d" name="seo_description" rows="2" placeholder="Defaults to the summary"><?= e($N['seo_description']) ?></textarea></div>
    </div>
  </div>
  <div>
    <div class="card">
      <h2>Publish</h2>
      <label class="check"><input type="checkbox" name="published" value="1" <?= $N['published'] ? 'checked' : '' ?>> Published on the website</label>
      <label class="check"><input type="checkbox" name="featured" value="1" <?= $N['featured'] ? 'checked' : '' ?>> Featured (pinned first, and shown on the home page)</label>
      <button class="btn primary block">Save</button>
    </div>
    <div class="card">
      <h2>Cover photo</h2>
      <?php if ($N['image']): ?><img src="../<?= e(img_url($N['thumb'] ?: $N['image'])) ?>" class="full-img" alt=""><label class="check small"><input type="checkbox" name="remove_image" value="1"> Remove photo</label><?php endif; ?>
      <div class="field"><input type="file" name="image" accept="image/*"><small>Landscape works best. Resized automatically.</small></div>
    </div>
    <div class="card">
      <h2>Attachment (PDF)</h2>
      <?php if ($N['attachment']): ?><p class="small"><a href="../<?= e(file_url($N['attachment'])) ?>" target="_blank">📄 Current file ↗</a></p><label class="check small"><input type="checkbox" name="remove_attachment" value="1"> Remove attachment</label><?php endif; ?>
      <div class="field"><input type="file" name="attachment" accept="application/pdf,.pdf"><small>Circulars, results, forms (up to 15 MB).</small></div>
      <div class="field"><label>…or a link to a file</label><input name="attachment_link" placeholder="https://drive.google.com/…"></div>
      <div class="field"><label>Button text</label><input name="attachment_label" value="<?= e($N['attachment_label']) ?>" placeholder="Download (PDF)"></div>
    </div>
  </div>
</form>

<?php else:
    $list = rows('SELECT * FROM news_items ' . ($type && isset(NEWS_TYPES[$type]) ? 'WHERE type = ?' : '') . " ORDER BY featured DESC, COALESCE(NULLIF(event_date,''), substr(created_at,1,10)) DESC, sort, id DESC", $type && isset(NEWS_TYPES[$type]) ? [$type] : []); ?>
<div class="card">
  <div class="table-wrap"><table class="table">
    <thead><tr><th></th><th>Title</th><th>Type</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($list as $n): $past = $n['type'] === 'event' && $n['event_date'] && ($n['end_date'] ?: $n['event_date']) < date('Y-m-d'); ?>
      <tr>
        <td style="width:84px"><?php if ($n['image']): ?><img src="../<?= e(img_url($n['thumb'] ?: $n['image'])) ?>" class="thumb-sm" alt=""><?php else: ?><span class="thumb-sm ph"><?= $n['attachment'] ? '📄' : '📰' ?></span><?php endif; ?></td>
        <td><a href="news.php?edit=<?= $n['id'] ?>"><b><?= e($n['title']) ?></b></a><br><small class="muted"><?= e(mb_strimwidth((string)$n['summary'], 0, 90, '…')) ?></small></td>
        <td><span class="badge"><?= e(NEWS_TYPES[$n['type']] ?? $n['type']) ?></span></td>
        <td class="nowrap"><?= $n['event_date'] ? e(news_date_label($n)) : '<span class="muted">—</span>' ?><?= $past ? '<br><small class="muted">past</small>' : ($n['type'] === 'event' && $n['event_date'] ? '<br><small style="color:var(--green);font-weight:700">upcoming</small>' : '') ?></td>
        <td><?= $n['published'] ? '<span class="badge t-published">Published</span>' : '<span class="badge t-rejected">Hidden</span>' ?><?= $n['featured'] ? ' <span class="badge t-featured">★</span>' : '' ?></td>
        <td class="nowrap"><form method="post" class="row-btns" style="margin:0"><?= csrf_field() ?><input type="hidden" name="form" value="quick"><input type="hidden" name="id" value="<?= $n['id'] ?>"><input type="hidden" name="qs" value="<?= e(http_build_query($_GET)) ?>">
          <a class="btn small" href="news.php?edit=<?= $n['id'] ?>">Edit</a>
          <button class="btn small" name="act" value="publish"><?= $n['published'] ? 'Hide' : 'Publish' ?></button>
          <button class="btn small" name="act" value="feature"><?= $n['featured'] ? 'Unpin' : '★ Pin' ?></button>
          <button class="btn small danger" name="act" value="delete" data-confirm="Delete &quot;<?= e($n['title']) ?>&quot; permanently?">Delete</button>
        </form></td>
      </tr>
    <?php endforeach; if (!$list): ?><tr><td colspan="6" class="muted center">Nothing here yet. <a href="news.php?edit=new">Add the first item →</a></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php endif; ?>
<?php admin_footer();
