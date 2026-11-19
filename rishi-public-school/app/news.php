<?php
/** News & Events: types, formatting and public rendering. */

const NEWS_TYPES = [
    'news' => 'News', 'event' => 'Event', 'achievement' => 'Achievement', 'circular' => 'Circular / Notice', 'result' => 'Board Result',
];

function news_url(array $n): string { return 'news/' . $n['slug']; }
function news_img(array $n, bool $thumb = true): string { $f = $thumb && $n['thumb'] ? $n['thumb'] : $n['image']; return $f ? img_url($f) : ''; }

function news_date_label(array $n): string
{
    if (empty($n['event_date'])) return '';
    $s = date('j M Y', strtotime($n['event_date']));
    if (!empty($n['end_date']) && $n['end_date'] !== $n['event_date']) $s = date('j M', strtotime($n['event_date'])) . ' – ' . date('j M Y', strtotime($n['end_date']));
    return $s;
}

/** Safe mini-formatting: blank line = paragraph, "- " = bullet, **bold**, URLs become links. */
function news_format(string $text): string
{
    $text = str_replace("\r", '', trim($text));
    if ($text === '') return '';
    $html = '';
    foreach (preg_split("/\n{2,}/", $text) as $block) {
        $lines = explode("\n", $block);
        $isList = count(array_filter($lines, fn($l) => preg_match('/^\s*[-*•]\s+/', $l))) === count($lines);
        $fmt = function (string $l): string {
            $l = e($l);
            $l = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $l);
            return preg_replace('~(https?://[^\s<]+)~', '<a href="$1" target="_blank" rel="noopener">$1</a>', $l);
        };
        if ($isList) $html .= '<ul>' . implode('', array_map(fn($l) => '<li>' . $fmt(preg_replace('/^\s*[-*•]\s+/', '', $l)) . '</li>', $lines)) . '</ul>';
        else $html .= '<p>' . implode('<br>', array_map($fmt, $lines)) . '</p>';
    }
    return $html;
}

function news_card(array $n): string
{
    $img = news_img($n);
    $date = news_date_label($n);
    $icon = ['event' => '📅', 'achievement' => '🏆', 'circular' => '📄', 'result' => '🎓'][$n['type']] ?? '📰';
    $top = $img ? '<img src="' . e($img) . '" alt="' . e($n['title']) . '" loading="lazy">' : '<span class="ph-ico">' . $icon . '</span>';
    return '<a class="event reveal" href="' . e(news_url($n)) . '" data-type="' . e($n['type']) . '"><div class="top">' . $top . '</div><div class="body"><span class="tag">'
        . e(NEWS_TYPES[$n['type']] ?? 'News') . ($date ? ' · ' . e($date) : '') . '</span><h4>' . e($n['title']) . '</h4><p>' . e($n['summary']) . '</p><span class="more">Read more →</span></div></a>';
}

function upcoming_events(int $limit = 6): array
{
    return rows("SELECT * FROM news_items WHERE published = 1 AND type = 'event' AND COALESCE(NULLIF(end_date,''), event_date) >= ? ORDER BY event_date LIMIT " . (int)$limit, [date('Y-m-d')]);
}

function news_page(): string
{
    $h = '';
    // upcoming events
    $up = upcoming_events(6);
    if ($up) {
        $h .= '<section class="bg-sky"><div class="wrap"><div class="center"><span class="eyebrow">Upcoming</span><h2>Upcoming events</h2></div><div class="evlist mt">';
        foreach ($up as $n) {
            $d = strtotime($n['event_date']);
            $h .= '<a class="evrow reveal" href="' . e(news_url($n)) . '"><div class="evdate"><b>' . date('j', $d) . '</b><span>' . date('M', $d) . '</span></div><div class="evinfo"><h4>' . e($n['title']) . '</h4><p>'
                . e(trim(news_date_label($n) . ($n['event_time'] ? ' · ' . $n['event_time'] : '') . ($n['location'] ? ' · ' . $n['location'] : ''), ' ·')) . '</p>'
                . ($n['summary'] ? '<p class="muted">' . e($n['summary']) . '</p>' : '') . '</div><span class="evgo">→</span></a>';
        }
        $h .= '</div></div></section>';
    }
    // news grid with type filter
    $list = rows("SELECT * FROM news_items WHERE published = 1 AND type IN ('news','event','achievement','circular') ORDER BY featured DESC, COALESCE(NULLIF(event_date,''), substr(created_at,1,10)) DESC, sort, id DESC");
    $types = array_unique(array_column($list, 'type'));
    $h .= '<section><div class="wrap center"><span class="eyebrow">Latest</span><h2>News, events &amp; achievements</h2>';
    if (count($types) > 1) {
        $h .= '<div class="filters" data-news-filter><button class="on" data-cat="all">All</button>';
        foreach (NEWS_TYPES as $k => $v) if (in_array($k, $types, true)) $h .= '<button data-cat="' . $k . '">' . e($v) . '</button>';
        $h .= '</div>';
    }
    $h .= '<div class="grid3 mt news-grid" style="text-align:left">' . implode('', array_map('news_card', $list)) . '</div>';
    if (!$list) $h .= '<p class="lead">News will be posted here soon.</p>';
    $h .= '</div></section>';
    // results & downloads
    $avail = fn($n) => !empty($n['attachment']) && doc_available(['file' => $n['attachment']]);
    $res = array_filter(rows("SELECT * FROM news_items WHERE published = 1 AND type = 'result' ORDER BY sort, id DESC"), $avail);
    $circ = array_filter(rows("SELECT * FROM news_items WHERE published = 1 AND type = 'circular' AND attachment IS NOT NULL AND attachment <> '' ORDER BY id DESC LIMIT 10"), $avail);
    if ($res || $circ) {
        $h .= '<section class="bg-sky"><div class="wrap center"><span class="eyebrow">Downloads</span><h2>Board results &amp; circulars</h2><div class="grid2 mt" style="max-width:820px;margin-inline:auto;text-align:left">';
        foreach (array_merge($res, $circ) as $n) {
            $href = file_url($n['attachment']);
            $h .= '<a class="doc reveal" href="' . e($href) . '" target="_blank" rel="noopener"><span class="pdf">PDF</span><span>' . e($n['title']) . '<small>' . e($n['summary'] ?: (NEWS_TYPES[$n['type']] ?? '')) . '</small></span><span class="arrow">↗</span></a>';
        }
        $h .= '</div></div></section>';
    }
    return $h;
}

function news_home_section(int $n = 3): string
{
    $items = rows("SELECT * FROM news_items WHERE published = 1 AND type <> 'result' ORDER BY featured DESC, COALESCE(NULLIF(event_date,''), substr(created_at,1,10)) DESC, id DESC LIMIT " . (int)$n);
    if (!$items) return '';
    return '<section><div class="wrap center"><span class="eyebrow">News &amp; Events</span><h2>What\'s happening at Rishi</h2><div class="grid3 mt" style="text-align:left">'
        . implode('', array_map('news_card', $items)) . '</div><div style="margin-top:2rem"><a href="news-and-events.html" class="btn btn-outline">All News &amp; Events →</a></div></div></section>';
}

function news_event_schema(array $n): string
{
    if ($n['type'] !== 'event' || empty($n['event_date'])) return '';
    $data = [
        '@context' => 'https://schema.org', '@type' => 'Event', 'name' => $n['title'], 'description' => $n['summary'] ?: $n['title'],
        'startDate' => $n['event_date'], 'endDate' => $n['end_date'] ?: $n['event_date'],
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode', 'eventStatus' => 'https://schema.org/EventScheduled',
        'location' => ['@type' => 'Place', 'name' => $n['location'] ?: setting('school_name'), 'address' => setting('address')],
        'organizer' => ['@type' => 'Organization', 'name' => setting('school_name'), 'url' => site_url()],
    ];
    if ($n['image']) $data['image'] = [site_url(img_url($n['image']))];
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

/** <head> tags for a single news item (replaces seo_head on the detail page). */
function news_head(array $n): string
{
    $title = ($n['seo_title'] ?: $n['title'] . ' | ' . setting('school_name') . ', Anekal') . (setting('seo_title_suffix') ? ' ' . setting('seo_title_suffix') : '');
    $desc = $n['seo_description'] ?: ($n['summary'] ?: mb_substr(strip_tags((string)$n['content']), 0, 160));
    $url = site_url(news_url($n));
    $img = $n['image'] ? site_url(img_url($n['image'])) : site_url(img_url(setting('seo_default_og', 'images/logo.png')));
    $h = '<title>' . e($title) . "</title>\n<meta name=\"description\" content=\"" . e($desc) . "\">\n<link rel=\"canonical\" href=\"" . e($url) . "\">\n";
    $h .= '<meta property="og:type" content="article"><meta property="og:title" content="' . e($n['title']) . '"><meta property="og:description" content="' . e($desc) . '"><meta property="og:url" content="' . e($url) . '"><meta property="og:image" content="' . e($img) . "\">\n<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
    // reuse global verification/analytics/custom code from the standard head, minus its page-specific tags
    $global = seo_head('news-and-events');
    $global = preg_replace('~<title>.*?</title>\s*|<meta name="description"[^>]*>\s*|<meta name="keywords"[^>]*>\s*|<link rel="canonical"[^>]*>\s*|<meta name="robots"[^>]*>\s*|<meta property="og:[^>]*>\s*|<meta name="twitter:card"[^>]*>\s*~s', '', $global);
    return $h . $global . news_event_schema($n);
}
