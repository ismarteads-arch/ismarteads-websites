<?php
require __DIR__ . '/_init.php';
$me = require_login();

function own_doc(?string $f): bool { return $f && !str_starts_with($f, 'docs/') && !preg_match('~^https?://~', $f); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $form = (string)post('form');

    if ($form === 'upload') {                       // upload / replace one document's PDF
        $id = (int)post('id');
        $d = row('SELECT * FROM documents WHERE id = ?', [$id]);
        if ($d && !empty($_FILES['file']['name'])) {
            try {
                $new = save_upload_pdf($_FILES['file']);
                if (own_doc($d['file'])) delete_upload($d['file']);
                q('UPDATE documents SET file = ?, updated_at = ? WHERE id = ?', [$new, now(), $id]);
                flash('"' . $d['title'] . '" uploaded.');
            } catch (RuntimeException $ex) { flash($d['title'] . ': ' . $ex->getMessage(), 'error'); }
        } else flash('Choose a PDF file first.', 'error');
        redirect('documents.php#doc-' . $id);
    }

    if ($form === 'edit') {                         // add or edit a document
        $id = (int)post('id');
        $old = $id ? row('SELECT * FROM documents WHERE id = ?', [$id]) : null;
        $title = trim(mb_substr((string)post('title'), 0, 190));
        if ($title === '') { flash('Document name is required.', 'error'); redirect('documents.php?edit=' . ($id ?: 'new')); }
        $file = $old['file'] ?? null;
        try {
            if (!empty($_FILES['file']['name'])) { $new = save_upload_pdf($_FILES['file']); if (own_doc($file)) delete_upload($file); $file = $new; }
        } catch (RuntimeException $ex) { flash($ex->getMessage(), 'error'); redirect('documents.php?edit=' . ($id ?: 'new')); }
        if (($link = trim((string)post('link'))) !== '') {
            if (!filter_var($link, FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $link)) { flash('The link must start with https://', 'error'); redirect('documents.php?edit=' . ($id ?: 'new')); }
            if (own_doc($file)) delete_upload($file);
            $file = $link;
        }
        if (post('remove_file')) { if (own_doc($file)) delete_upload($file); $file = null; }
        $sec = isset(DOC_SECTIONS[post('section')]) ? (string)post('section') : 'documents';
        $vals = [$sec, $title, mb_substr((string)post('note'), 0, 255) ?: null, $file, post('published') ? 1 : 0, (int)post('sort'), now()];
        if ($old) q('UPDATE documents SET section=?, title=?, note=?, file=?, published=?, sort=?, updated_at=? WHERE id=?', [...$vals, $id]);
        else q('INSERT INTO documents (section, title, note, file, published, sort, updated_at) VALUES (?,?,?,?,?,?,?)', $vals);
        flash('"' . $title . '" saved.');
        redirect('documents.php');
    }

    if ($form === 'quick') {
        $id = (int)post('id'); $a = (string)post('act');
        $d = row('SELECT * FROM documents WHERE id = ?', [$id]);
        if ($d) {
            if ($a === 'toggle') q('UPDATE documents SET published = 1 - published, updated_at = ? WHERE id = ?', [now(), $id]);
            elseif ($a === 'remove_file') { if (own_doc($d['file'])) delete_upload($d['file']); q('UPDATE documents SET file = NULL, updated_at = ? WHERE id = ?', [now(), $id]); }
            elseif ($a === 'delete') { if ($me['role'] !== 'admin') { flash('Only administrators can delete documents.', 'error'); redirect('documents.php'); } if (own_doc($d['file'])) delete_upload($d['file']); q('DELETE FROM documents WHERE id = ?', [$id]); }
            flash('Document updated.');
        }
        redirect('documents.php');
    }

    if ($form === 'info') {                         // General Information table
        $out = [];
        $labels = (array)($_POST['label'] ?? []); $values = (array)($_POST['value'] ?? []);
        foreach ($labels as $i => $l) {
            $l = trim(mb_substr((string)$l, 0, 150));
            if ($l !== '') $out[] = [$l, trim(mb_substr((string)($values[$i] ?? ''), 0, 500))];
        }
        save_setting('disclosure_info', json_encode($out, JSON_UNESCAPED_UNICODE));
        flash('General information saved.');
        redirect('documents.php?tab=info');
    }
}

admin_header('Mandatory Documents', 'documents');
$tab = get('tab');
$all = rows('SELECT * FROM documents ORDER BY sort, id');
$missing = count(array_filter($all, fn($d) => $d['published'] && !doc_available($d)));
?>
<div class="tabs">
  <a href="documents.php" class="<?= !$tab && !get('edit') ? 'on' : '' ?>">Documents <em><?= count($all) ?></em></a>
  <a href="documents.php?tab=info" class="<?= $tab === 'info' ? 'on' : '' ?>">General Information</a>
  <a href="../mandatory-documents.html" target="_blank">View public page ↗</a>
  <a href="documents.php?edit=new" class="btn primary small push">+ Add document</a>
</div>

<?php if ($ed = get('edit')):
    $d = $ed === 'new' ? null : row('SELECT * FROM documents WHERE id = ?', [(int)$ed]);
    $D = $d ?? ['id' => 0, 'section' => 'documents', 'title' => '', 'note' => '', 'file' => '', 'published' => 1, 'sort' => count($all)]; ?>
<p><a href="documents.php" class="small">← All documents</a></p>
<form method="post" enctype="multipart/form-data" class="card narrow"><?= csrf_field() ?><input type="hidden" name="form" value="edit"><input type="hidden" name="id" value="<?= (int)$D['id'] ?>">
  <h2><?= $d ? 'Edit document' : 'Add document' ?></h2>
  <div class="grid2">
    <div class="field"><label>Document name *</label><input name="title" value="<?= e($D['title']) ?>" required placeholder="e.g. Fire Safety Certificate"></div>
    <div class="field"><label>Section</label><select name="section"><?php foreach (DOC_SECTIONS as $k => $v): ?><option value="<?= $k ?>" <?= $D['section'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="field"><label>Note (optional)</label><input name="note" value="<?= e($D['note']) ?>" placeholder="e.g. Valid till March 2027"><small>Shown under the document name. Defaults to "Mandatory public disclosure".</small></div>
  <div class="grid2">
    <div class="field"><label>PDF file</label>
      <?php if ($D['file']): ?><p class="small"><a href="../<?= e(file_url($D['file'])) ?>" target="_blank">📄 Current file ↗</a><?= doc_available($D) ? '' : ' <span class="badge s-new">file missing on server</span>' ?></p><label class="check small"><input type="checkbox" name="remove_file" value="1"> Remove file</label><?php endif; ?>
      <input type="file" name="file" accept="application/pdf,.pdf"><small>PDF up to 15 MB.</small></div>
    <div class="field"><label>…or link to the file</label><input name="link" placeholder="https://drive.google.com/…"><small>e.g. a public Google Drive link. This replaces any uploaded file.</small></div>
  </div>
  <div class="grid2">
    <div class="field"><label>Sort order</label><input type="number" name="sort" value="<?= (int)$D['sort'] ?>"></div>
    <div class="field"><label>&nbsp;</label><label class="check"><input type="checkbox" name="published" value="1" <?= $D['published'] ? 'checked' : '' ?>> Show on the website</label></div>
  </div>
  <button class="btn primary">Save document</button>
</form>

<?php elseif ($tab === 'info'): $info = disclosure_info(); for ($i = 0; $i < 4; $i++) $info[] = ['', '']; ?>
<form method="post" class="card narrow"><?= csrf_field() ?><input type="hidden" name="form" value="info">
  <h2>General Information table</h2>
  <p class="muted small">Shown at the top of the Mandatory Documents page, as in the CBSE mandatory public disclosure format. Fill in the affiliation number, school code and principal details. Clear a label to remove that row.</p>
  <table class="table"><thead><tr><th style="width:40%">Information</th><th>Details</th></tr></thead><tbody>
  <?php foreach ($info as [$k, $v]): ?>
    <tr><td><input name="label[]" value="<?= e($k) ?>" placeholder="New row label"></td><td><input name="value[]" value="<?= e($v) ?>"></td></tr>
  <?php endforeach; ?>
  </tbody></table>
  <p class="muted small">Need more rows? Save, and 4 new empty rows appear.</p>
  <button class="btn primary">Save</button>
</form>

<?php else: ?>
<?php if ($missing): ?><div class="alert warn">⚠ <?= $missing ?> document(s) have no file yet, so they are hidden from the public page. Click <b>Upload PDF</b> next to each one.</div><?php else: ?><div class="alert success">✓ All published documents have files and are live on the website.</div><?php endif; ?>
<?php foreach (DOC_SECTIONS as $sk => $sl): $list = array_filter($all, fn($d) => $d['section'] === $sk); if (!$list) continue; ?>
<div class="card">
  <h2><?= e($sl) ?></h2>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Document</th><th>File</th><th>Status</th><th>Updated</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($list as $d): $ok = doc_available($d); ?>
      <tr id="doc-<?= $d['id'] ?>">
        <td><b><?= e($d['title']) ?></b><?= $d['note'] ? '<br><small class="muted">' . e($d['note']) . '</small>' : '' ?></td>
        <td><?php if ($ok): ?><a href="../<?= e(file_url($d['file'])) ?>" target="_blank" class="small">📄 View ↗</a><?php else: ?><span class="badge s-new">No file</span><?php endif; ?></td>
        <td><?= !$d['published'] ? '<span class="badge t-rejected">Hidden</span>' : ($ok ? '<span class="badge t-published">Live</span>' : '<span class="badge t-pending">Waiting for file</span>') ?></td>
        <td><small><?= e(date('j M Y', strtotime($d['updated_at']))) ?></small></td>
        <td>
          <form method="post" enctype="multipart/form-data" class="inline-form"><?= csrf_field() ?><input type="hidden" name="form" value="upload"><input type="hidden" name="id" value="<?= $d['id'] ?>">
            <label class="btn small file-btn"><?= $ok ? '↻ Replace PDF' : '⬆ Upload PDF' ?><input type="file" name="file" accept="application/pdf,.pdf" onchange="this.form.submit()"></label>
          </form>
          <form method="post" class="inline-form" style="margin-top:.35rem"><?= csrf_field() ?><input type="hidden" name="form" value="quick"><input type="hidden" name="id" value="<?= $d['id'] ?>">
            <a class="btn small" href="documents.php?edit=<?= $d['id'] ?>">Edit</a>
            <button class="btn small" name="act" value="toggle"><?= $d['published'] ? 'Hide' : 'Show' ?></button>
            <?php if ($me['role'] === 'admin'): ?><button class="btn small danger" name="act" value="delete" data-confirm="Delete &quot;<?= e($d['title']) ?>&quot;?">Delete</button><?php endif; ?>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php endforeach; ?>
<p class="muted small">Grade X board results are managed in <a href="news.php?type=result">News &amp; Events → Board Result</a> and also appear on this page.</p>
<?php endif; ?>
<?php admin_footer();
