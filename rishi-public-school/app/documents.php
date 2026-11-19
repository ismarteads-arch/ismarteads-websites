<?php
/** Mandatory Public Disclosure: public rendering. */

function disclosure_info(): array
{
    $rows = json_decode(setting('disclosure_info', '[]'), true);
    return is_array($rows) ? array_values(array_filter($rows, fn($r) => is_array($r) && trim((string)($r[0] ?? '')) !== '')) : [];
}

function doc_available(array $d): bool
{
    if (empty($d['file'])) return false;
    if (preg_match('~^https?://~', $d['file'])) return true;
    return is_file(ROOT . '/' . file_url($d['file']));
}

function documents_page(): string
{
    $h = '';
    $info = disclosure_info();
    if ($info) {
        $h .= '<div class="table-wrap reveal" style="max-width:900px;margin:0 auto 2.8rem"><table><tr><th colspan="2">General Information</th></tr>';
        foreach ($info as [$k, $v]) $h .= '<tr><td><b>' . e($k) . '</b></td><td>' . (trim((string)$v) !== '' ? e($v) : '<span style="color:var(--muted)">—</span>') . '</td></tr>';
        $h .= '</table></div>';
    }
    $docs = array_filter(rows('SELECT * FROM documents WHERE published = 1 ORDER BY sort, id'), 'doc_available');
    $by = [];
    foreach ($docs as $d) $by[$d['section']][] = $d;
    // board results posted under News & Events → Board Result
    $results = rows("SELECT * FROM news_items WHERE published = 1 AND type = 'result' AND attachment IS NOT NULL AND attachment <> '' ORDER BY sort, id DESC");
    $shown = count($docs);
    foreach ($results as $r) {
        if (doc_available(['file' => $r['attachment']])) { $by['academics'][] = ['title' => $r['title'], 'note' => 'Board examination result', 'file' => $r['attachment']]; $shown++; }
    }
    foreach (DOC_SECTIONS as $key => $label) {
        if (empty($by[$key])) continue;
        $h .= '<h3 class="doc-sec">' . e($label) . '</h3><div class="grid3">';
        foreach ($by[$key] as $d) {
            $h .= '<a class="doc reveal" href="' . e(file_url($d['file'])) . '" target="_blank" rel="noopener"><span class="pdf">PDF</span><span>' . e($d['title'])
                . '<small>' . e($d['note'] ?: 'Mandatory public disclosure') . '</small></span><span class="arrow">↗</span></a>';
        }
        $h .= '</div>';
    }
    if (!$shown) $h .= '<p class="lead center" style="margin:0 auto">Documents are being updated. Please contact the school office for copies.</p>';
    return $h;
}
