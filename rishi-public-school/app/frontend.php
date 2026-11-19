<?php
/** Rendering helpers used by the public pages. */

const SOCIAL_PLATFORMS = [
    'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp',
    'x' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'google' => 'Google Business', 'threads' => 'Threads', 'pinterest' => 'Pinterest', 'website' => 'Other link',
];

function social_svg(string $p): string
{
    $paths = [
        'facebook' => 'M14 8h3V4h-3c-2.8 0-4 1.8-4 4.3V10H7v4h3v8h4v-8h3l1-4h-4V8.6c0-.4.3-.6.6-.6z',
        'instagram' => 'M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2A3.2 3.2 0 1 1 12 8.8a3.2 3.2 0 0 1 0 6.4zM17.3 5.4a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4zM21.9 7.1c-.1-1.6-.4-3-1.6-4.2S17.7 1.4 16.1 1.3C14.4 1.2 9.6 1.2 7.9 1.3 6.3 1.4 4.9 1.7 3.7 2.9S2.2 5.5 2.1 7.1c-.1 1.7-.1 6.5 0 8.2.1 1.6.4 3 1.6 4.2s2.6 1.5 4.2 1.6c1.7.1 6.5.1 8.2 0 1.6-.1 3-.4 4.2-1.6s1.5-2.6 1.6-4.2c.1-1.7.1-6.5 0-8.2z',
        'youtube' => 'M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12 31 31 0 0 0 1 16.8a3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8zM9.7 15.1V8.9l5.8 3.1z',
        'whatsapp' => 'M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.2-.3.2-.6.1a8.2 8.2 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.8.4 3.5 3.5 0 0 0-1.1 2.6 6.1 6.1 0 0 0 1.3 3.2 13.9 13.9 0 0 0 5.3 4.7c2 .8 2.7.9 3.7.8a3.1 3.1 0 0 0 2-1.4 2.5 2.5 0 0 0 .2-1.4c-.1-.2-.3-.3-.6-.4zM12 21.8a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.8 9.8 0 1 1 12 21.8zM12 0a12 12 0 0 0-10.3 18L0 24l6.2-1.6A12 12 0 1 0 12 0z',
        'x' => 'M18.2 2H21l-6.5 7.4L22 22h-6l-4.7-6.1L5.9 22H3l7-8L2 2h6.1l4.3 5.6zm-1 18h1.6L7 3.9H5.3z',
        'linkedin' => 'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zm7 0h3.8v1.7h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.7 4.8 6.1V21h-4v-5.4c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9V21h-4z',
        'google' => 'M21.6 12.2c0-.7-.1-1.4-.2-2H12v3.8h5.4a4.6 4.6 0 0 1-2 3v2.5h3.2c1.9-1.7 3-4.3 3-7.3zM12 22c2.7 0 5-.9 6.6-2.4l-3.2-2.5c-.9.6-2 1-3.4 1-2.6 0-4.8-1.8-5.6-4.1H3.1v2.6A10 10 0 0 0 12 22zm-5.6-8a6 6 0 0 1 0-3.9V7.5H3.1a10 10 0 0 0 0 9zm5.6-8a5.4 5.4 0 0 1 3.8 1.5l2.9-2.9A9.7 9.7 0 0 0 12 2 10 10 0 0 0 3.1 7.5l3.3 2.6C7.2 7.8 9.4 6 12 6z',
        'threads' => 'M16.7 11.1c-.1 0-.2-.1-.3-.1-.2-3-1.8-4.7-4.6-4.7-1.7 0-3.1.7-3.9 2l1.5 1c.6-.9 1.6-1.1 2.4-1.1 1 0 1.7.3 2.1.9.3.4.5 1 .6 1.7-.9-.1-1.8-.2-2.9-.1-2.9.2-4.7 1.8-4.6 4.1.1 1.2.7 2.2 1.7 2.8.8.6 1.9.8 3 .7 1.5-.1 2.6-.6 3.4-1.6.6-.8 1-1.8 1.1-3 .7.4 1.2 1 1.5 1.6.5 1.2.5 3.1-1 4.6-1.3 1.3-2.9 1.9-5.3 1.9-2.6 0-4.6-.9-6-2.6C4.6 17.4 4 15.1 4 12.3s.7-5.1 2-6.8C7.3 3.8 9.3 3 12 3c2.6 0 4.7.9 6.1 2.6.7.8 1.2 1.9 1.5 3.1l1.7-.5c-.4-1.5-1-2.8-1.9-3.8C17.6 2.1 15.1 1 12 1 8.8 1 6.3 2 4.7 4 3.2 5.9 2.4 8.6 2.4 12s.8 6 2.3 7.9c1.6 2 4.1 3.1 7.3 3.1 2.9 0 4.9-.8 6.6-2.4 2.2-2.2 2.1-5 1.4-6.6-.5-1.2-1.6-2.2-3.3-2.9zm-4.2 4.6c-1.3.1-2.6-.5-2.7-1.6-.1-.8.6-1.8 2.8-1.9h.7c.8 0 1.5.1 2.2.2-.3 2.6-1.5 3.2-3 3.3z',
        'pinterest' => 'M12 2a10 10 0 0 0-3.6 19.3c-.1-.8-.2-2.1 0-3l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.5 1.8-2.5.9 0 1.3.7 1.3 1.5 0 .9-.6 2.2-.9 3.5-.2 1.1.5 1.9 1.6 1.9 1.9 0 3.4-2 3.4-5 0-2.6-1.9-4.4-4.5-4.4-3.1 0-4.9 2.3-4.9 4.7 0 .9.4 1.9.8 2.5.1.1.1.2.1.3l-.3 1.2c0 .2-.2.2-.4.1-1.4-.6-2.2-2.6-2.2-4.2 0-3.4 2.5-6.6 7.2-6.6 3.8 0 6.7 2.7 6.7 6.3 0 3.7-2.4 6.8-5.6 6.8-1.1 0-2.2-.6-2.5-1.3l-.7 2.6c-.2 1-.9 2.2-1.4 2.9A10 10 0 1 0 12 2z',
        'website' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm6.9 6h-2.9a15.7 15.7 0 0 0-1.4-3.6A8 8 0 0 1 18.9 8zM12 4c.8 1.2 1.5 2.5 1.9 4h-3.8c.4-1.5 1.1-2.8 1.9-4zM4.3 14a8 8 0 0 1 0-4h3.4a16 16 0 0 0 0 4zm.8 2h2.9c.3 1.3.8 2.5 1.4 3.6A8 8 0 0 1 5.1 16zM8 8H5.1a8 8 0 0 1 4.3-3.6C8.8 5.5 8.3 6.7 8 8zm4 12c-.8-1.2-1.5-2.5-1.9-4h3.8c-.4 1.5-1.1 2.8-1.9 4zm2.3-6H9.7a14.6 14.6 0 0 1 0-4h4.6a14.6 14.6 0 0 1 0 4zm.3 5.6c.6-1.1 1.1-2.3 1.4-3.6h2.9a8 8 0 0 1-4.3 3.6zm1.7-5.6a16 16 0 0 0 0-4h3.4a8 8 0 0 1 0 4z',
    ];
    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . ($paths[$p] ?? $paths['website']) . '"/></svg>';
}

function social_links(): array
{
    static $l = null;
    if ($l === null) $l = rows('SELECT * FROM social_links WHERE active = 1 ORDER BY sort, id');
    return $l;
}
function social_icons(): string
{
    $out = '<div class="socials">';
    foreach (social_links() as $s) {
        $label = $s['label'] ?: (SOCIAL_PLATFORMS[$s['platform']] ?? 'Link');
        $out .= '<a href="' . e($s['url']) . '" target="_blank" rel="noopener" aria-label="' . e($label) . '">' . social_svg($s['platform']) . '</a>';
    }
    return $out . '</div>';
}

/* ---------------------------------------------------------------- SEO */
function seo_page(string $key): array
{
    return row('SELECT * FROM seo_pages WHERE page_key = ?', [$key]) ?? ['page_key' => $key, 'url' => $key . '.html', 'title' => '', 'description' => '', 'keywords' => '', 'og_image' => '', 'noindex' => 0, 'head_code' => ''];
}
function seo_head(string $key, array $fallback = []): string
{
    $p = seo_page($key);
    $title = year_tokens($p['title'] ?: ($fallback['title'] ?? setting('school_name')));
    if ($suf = setting('seo_title_suffix')) $title .= ' ' . $suf;
    $desc = year_tokens($p['description'] ?: ($fallback['description'] ?? ''));
    $url = site_url($key === 'index' ? '' : $p['url']);
    $og = $p['og_image'] ?: setting('seo_default_og', 'images/logo.png');
    $ogUrl = preg_match('~^https?://~', $og) ? $og : site_url(img_url($og));

    $h = '<title>' . e($title) . "</title>\n";
    $h .= '<meta name="description" content="' . e($desc) . "\">\n";
    if (!empty($p['keywords'])) $h .= '<meta name="keywords" content="' . e(year_tokens($p['keywords'])) . "\">\n";
    $h .= '<link rel="canonical" href="' . e($url) . "\">\n";
    if (!empty($p['noindex'])) $h .= "<meta name=\"robots\" content=\"noindex, follow\">\n";
    $h .= '<meta property="og:type" content="website"><meta property="og:site_name" content="' . e(setting('school_name')) . "\">\n";
    $h .= '<meta property="og:title" content="' . e($title) . '"><meta property="og:description" content="' . e($desc) . "\">\n";
    $h .= '<meta property="og:url" content="' . e($url) . '"><meta property="og:image" content="' . e($ogUrl) . "\">\n";
    $h .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
    if ($v = setting('gsc_verification')) $h .= '<meta name="google-site-verification" content="' . e($v) . "\">\n";
    if ($v = setting('bing_verification')) $h .= '<meta name="msvalidate.01" content="' . e($v) . "\">\n";
    if ($id = setting('gtm_id')) {
        $h .= "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer'," . json_encode($id) . ");</script>\n";
    }
    if ($id = setting('ga4_id')) {
        $h .= '<script async src="https://www.googletagmanager.com/gtag/js?id=' . e($id) . '"></script>';
        $h .= "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config'," . json_encode($id) . ");</script>\n";
    }
    if ($id = setting('meta_pixel_id')) {
        $h .= "<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init'," . json_encode($id) . ");fbq('track','PageView');</script>\n";
    }
    if ($key === 'index' && setting('schema_enabled', '1') === '1') $h .= schema_jsonld();
    $h .= setting('head_code') . "\n" . ($p['head_code'] ?? '') . "\n";
    return $h;
}
function body_open(): string
{
    $h = '';
    if ($id = setting('gtm_id')) $h .= '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . e($id) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';
    return $h . setting('body_code');
}
function schema_jsonld(): string
{
    $phones = array_values(array_filter([setting('phone1'), setting('phone2')]));
    $data = [
        '@context' => 'https://schema.org', '@type' => 'School', 'name' => setting('school_name'),
        'url' => site_url(), 'logo' => site_url('images/logo.png'), 'image' => site_url('images/campus-panorama.jpg'),
        'telephone' => array_map(fn($p) => '+91-' . phone_digits($p), $phones), 'email' => setting('email'),
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Jigani - Anekal Rd, Vinayaka Nagar, Anekal Rural', 'addressLocality' => 'Anekal',
            'addressRegion' => 'Karnataka', 'postalCode' => '562106', 'addressCountry' => 'IN'],
        'areaServed' => localities(),
        'sameAs' => array_values(array_map(fn($s) => $s['url'], array_filter(social_links(), fn($s) => $s['platform'] !== 'whatsapp'))),
    ];
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

/* ------------------------------------------------------------ gallery */
function gallery_categories(): array { return rows('SELECT * FROM gallery_categories ORDER BY sort, id'); }
function gallery_strip(int $n = 9): string
{
    $items = rows('SELECT * FROM gallery_items WHERE published = 1 ORDER BY featured DESC, sort, id LIMIT ' . (int)$n);
    if (!$items) return '';
    $h = '<div class="strip">';
    foreach ($items as $i) $h .= '<a href="gallery.html"><img src="' . e(img_url($i['thumb'] ?: $i['file'])) . '" alt="' . e($i['alt'] ?: $i['title']) . '" loading="lazy"></a>';
    return $h . '</div>';
}
function gallery_page(): string
{
    $cats = gallery_categories();
    $items = rows('SELECT g.*, c.slug FROM gallery_items g LEFT JOIN gallery_categories c ON c.id = g.category_id WHERE g.published = 1 ORDER BY c.sort, g.sort, g.id');
    $used = array_unique(array_column($items, 'slug'));
    $h = '<div class="filters"><button class="on" data-cat="all">All Photos</button>';
    foreach ($cats as $c) if (in_array($c['slug'], $used, true)) $h .= '<button data-cat="' . e($c['slug']) . '">' . e($c['name']) . '</button>';
    $h .= '</div><div class="gallery" style="text-align:left">';
    foreach ($items as $i) {
        $h .= '<a href="' . e(img_url($i['file'])) . '" data-lb data-cat="' . e($i['slug'] ?? '') . '"><img src="' . e(img_url($i['thumb'] ?: $i['file'])) . '" alt="' . e($i['alt'] ?: $i['title']) . '" loading="lazy"></a>';
    }
    if (!$items) $h .= '<p class="lead">Photos coming soon.</p>';
    return $h . '</div>';
}

/* ------------------------------------------------------- testimonials */
function stars(int $n): string { $n = max(1, min(5, $n)); return '<span class="stars" aria-label="' . $n . ' out of 5">' . str_repeat('★', $n) . '<span class="off">' . str_repeat('★', 5 - $n) . '</span></span>'; }
function testimonial_card(array $t): string
{
    $initials = strtoupper(implode('', array_map(fn($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($t['name'])), 0, 2))));
    $avatar = $t['photo'] ? '<img src="' . e(img_url($t['photo'])) . '" alt="' . e($t['name']) . '">' : '<span>' . e($initials) . '</span>';
    $src = $t['source'] === 'google' ? '<span class="t-src">Google review</span>' : '';
    return '<figure class="tcard reveal">' . stars((int)$t['rating']) . '<blockquote>' . nl2br(e($t['content'])) . '</blockquote>'
        . '<figcaption><div class="t-av">' . $avatar . '</div><div><b>' . e($t['name']) . '</b><small>' . e($t['relation']) . '</small></div>' . $src . '</figcaption></figure>';
}
function testimonials_section(int $limit = 6): string
{
    $list = rows('SELECT * FROM testimonials WHERE status = ? ORDER BY featured DESC, sort, id DESC LIMIT ' . (int)$limit, ['published']);
    if (!$list) return '';
    $cards = implode('', array_map('testimonial_card', $list));
    $g = setting('google_review_url');
    $btns = '<a href="reviews.html" class="btn btn-outline">Read All Reviews</a>' . ($g ? ' <a href="' . e($g) . '" target="_blank" rel="noopener" class="btn btn-blue">Review us on Google</a>' : '');
    return '<section class="bg-cream"><div class="wrap center"><span class="eyebrow">Parent Voices</span><h2>What parents say about Rishi</h2>'
        . '<div class="tgrid mt" style="text-align:left">' . $cards . '</div><div class="ctas" style="justify-content:center">' . $btns . '</div></div></section>';
}
function reviews_page(): string
{
    $list = rows('SELECT * FROM testimonials WHERE status = ? ORDER BY featured DESC, sort, id DESC', ['published']);
    $h = '';
    if ($list) $h .= '<div class="tgrid">' . implode('', array_map('testimonial_card', $list)) . '</div>';
    else $h .= '<p class="lead center" style="margin:0 auto">Be the first to share your experience with Rishi Public School.</p>';
    return $h;
}
function review_form(): string
{
    if (setting('reviews_public_form', '1') !== '1') return '';
    $g = setting('google_review_url');
    return '<div class="form-card" id="write-review"><div class="form-body"><h3>Share Your Experience</h3><p class="sub">Parents and students: tell us about your experience. Reviews appear after approval.</p>'
        . '<form class="rev-form" novalidate><div class="row2"><div class="field"><label>Your Name *</label><input name="name" required maxlength="80"></div>'
        . '<div class="field"><label>You are *</label><input name="relation" required maxlength="80" placeholder="e.g. Parent of Grade 3 student"></div></div>'
        . '<div class="field"><label>Rating *</label><div class="rate">' . implode('', array_map(fn($i) => '<input type="radio" name="rating" id="r' . $i . '" value="' . $i . '"' . ($i === 5 ? ' checked' : '') . '><label for="r' . $i . '" title="' . $i . ' stars">★</label>', [5, 4, 3, 2, 1])) . '</div></div>'
        . '<div class="field"><label>Your Review *</label><textarea name="content" rows="4" required maxlength="1200"></textarea></div>'
        . '<div class="field"><label>Mobile (optional, not shown publicly)</label><input name="phone" type="tel" maxlength="10" inputmode="numeric"></div>'
        . '<input type="text" name="website" class="hp" tabindex="-1" autocomplete="off"><input type="hidden" name="ts" value="' . time() . '">'
        . '<p class="err" role="alert"></p><button type="submit" class="btn btn-red">Submit Review →</button></form></div>'
        . '<div class="done"><div class="tick">✓</div><h3>Thank you!</h3><p>Your review has been received and will appear once approved.</p>'
        . ($g ? '<a class="btn btn-blue" href="' . e($g) . '" target="_blank" rel="noopener">Also review us on Google</a>' : '') . '</div></div>';
}

/* ------------------------------------------------------- enquiry form */
function enquiry_form(string $title = 'Admission Enquiry', string $sub = 'Share a few details and our admissions team will call you back.', bool $sticky = true, string $source = ''): string
{
    $grades = implode('', array_map(fn($g) => '<option>' . e($g) . '</option>', GRADES));
    $locs = implode('', array_map(fn($l) => '<option>' . e($l) . '</option>', localities()));
    $phones = e(phone_fmt(setting('phone1'))) . (setting('phone2') ? ' / ' . e(phone_fmt(setting('phone2'))) : '');
    return '<div class="form-card' . ($sticky ? ' sticky' : '') . '" id="enquire"><div class="form-body"><h3>' . e($title) . '</h3><p class="sub">' . e($sub) . '</p>'
        . '<form class="enq" novalidate data-wa="' . e(wa_number()) . '" data-redirect="' . e(setting('lead_whatsapp_redirect', '1')) . '">'
        . '<div class="row2"><div class="field"><label>Parent\'s Name *</label><input name="parent" required maxlength="100" placeholder="Your name" autocomplete="name"></div>'
        . '<div class="field"><label>Mobile Number *</label><input name="phone" type="tel" required placeholder="10-digit mobile" maxlength="10" inputmode="numeric" autocomplete="tel"></div></div>'
        . '<div class="row2"><div class="field"><label>Child\'s Name</label><input name="child" maxlength="100" placeholder="Child\'s name"></div>'
        . '<div class="field"><label>Class Seeking *</label><select name="grade" required><option value="">Select class</option>' . $grades . '</select></div></div>'
        . '<div class="field"><label>Your Locality</label><select name="area"><option value="">Select locality</option>' . $locs . '<option>Other</option></select></div>'
        . '<div class="field"><label>Message</label><textarea name="message" rows="3" maxlength="1000" placeholder="Preferred visit time or any questions"></textarea></div>'
        . '<input type="text" name="website" class="hp" tabindex="-1" autocomplete="off"><input type="hidden" name="ts" value="' . time() . '"><input type="hidden" name="source" value="' . e($source) . '">'
        . '<p class="err" role="alert"></p><button type="submit" class="btn btn-red">Submit Enquiry →</button></form></div>'
        . '<div class="done"><div class="tick">✓</div><h3>Thank you!</h3><p>Your enquiry has been received. Our admissions team will call you shortly.</p>'
        . '<a class="btn btn-wa wa-send" href="' . e(wa_link()) . '" target="_blank" rel="noopener">Also message us on WhatsApp</a>'
        . '<p class="alt">Or call us: <b>' . $phones . '</b></p></div></div>';
}

/* ------------------------------------------------------ announcement */
const ANN_STYLES = [
    'yellow' => ['Yellow', '#FFD60A', '#0b1f4a'], 'red' => ['Red (urgent)', '#D7141F', '#fff'], 'blue' => ['Royal blue', '#0B4DA8', '#fff'], 'gold' => ['Gold', '#F7A80F', '#0b1f4a'],
    'green' => ['Green', '#2f9a3a', '#fff'], 'purple' => ['Purple', '#8e24aa', '#fff'], 'navy' => ['Navy', '#0b1f4a', '#fff'],
];
/** Is the announcement live right now on this page? */
function announcement_active(string $page = ''): bool
{
    if (setting('ann_enabled') !== '1' || trim(setting('ann_text')) === '') return false;
    $today = date('Y-m-d');
    if (($s = setting('ann_start')) && $today < $s) return false;
    if (($e = setting('ann_end')) && $today > $e) return false;
    if (setting('ann_pages', 'all') === 'home' && $page !== 'index') return false;
    return true;
}
function announcement_html(bool $preview = false): string
{
    $st = ANN_STYLES[setting('ann_style', 'yellow')] ?? ANN_STYLES['yellow'];
    $text = year_tokens(setting('ann_text'));
    $link = setting('ann_link'); $label = year_tokens(setting('ann_link_label'));
    $id = substr(md5($text . $link . setting('ann_style')), 0, 10);
    $btn = $link && $label ? '<a class="ann-btn" href="' . e($link) . '"' . (preg_match('~^https?://~', $link) ? ' target="_blank" rel="noopener"' : '') . ' style="color:' . $st[1] . ';background:' . $st[2] . '">' . e($label) . ' →</a>' : '';
    $close = setting('ann_dismissible', '1') === '1' ? '<button class="ann-x" type="button" aria-label="Close announcement" data-ann-close>✕</button>' : '';
    return '<div class="ann-bar" id="annBar" data-ann="' . $id . '" role="region" aria-label="Announcement" style="background:' . $st[1] . ';color:' . $st[2] . '">'
        . '<div class="wrap ann-in"><p>' . e($text) . '</p>' . $btn . '</div>' . $close . '</div>';
}
function announcement_bar(): string
{
    $page = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php', '.php');
    return announcement_active($page) ? announcement_html() : '';
}
