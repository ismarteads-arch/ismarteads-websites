<?php
/**
 * Database upgrades. Each version runs once; the current version is stored in
 * settings.db_version. Used by install.php (fresh install) and bootstrap.php
 * (upgrading an existing site after new files are uploaded).
 */
const DB_VERSION = 8;

function news_schema_sql(string $driver): array
{
    $pk = $driver === 'sqlite' ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY';
    $txt = $driver === 'sqlite' ? 'TEXT' : 'MEDIUMTEXT';
    $end = $driver === 'sqlite' ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    return [
        "CREATE TABLE news_items (id $pk, slug VARCHAR(190) NOT NULL UNIQUE, type VARCHAR(20) NOT NULL DEFAULT 'news',
            title VARCHAR(255) NOT NULL, summary $txt NULL, content $txt NULL, image VARCHAR(255) NULL, thumb VARCHAR(255) NULL,
            attachment VARCHAR(255) NULL, attachment_label VARCHAR(120) NULL,
            event_date VARCHAR(10) NULL, end_date VARCHAR(10) NULL, event_time VARCHAR(60) NULL, location VARCHAR(190) NULL,
            seo_title VARCHAR(255) NULL, seo_description $txt NULL,
            published TINYINT NOT NULL DEFAULT 1, featured TINYINT NOT NULL DEFAULT 0, sort INT NOT NULL DEFAULT 0,
            created_at VARCHAR(19) NOT NULL, updated_at VARCHAR(19) NOT NULL)$end",
        "CREATE INDEX idx_news_type ON news_items (type, published)",
    ];
}

function seed_news(): void
{
    $t = date('Y-m-d H:i:s');
    $items = [
        ['admissions-open', 'news', 'Admissions Open for 2027-28', 'Admissions are open from Nursery to Grade IX. Book a campus visit today.',
            "Admissions for the 2027-28 academic year are now open from Nursery to Grade IX.\n\nParents can fill the enquiry form on our website, call 99006 47000, or visit the school office (Mon–Fri 9 AM–3 PM, Sat 9 AM–12 PM).\n\n- Nursery to Grade 5: interaction with the Principal/Coordinator\n- Grade 6 and above: entrance test in English, Maths, Science and 2nd language",
            'images/gallery/activities-1558.jpg', 1],
        ['cultural-celebrations', 'news', 'Cultural Celebrations', 'Students celebrate festivals and state and national days with performances on campus.', '', 'images/gallery/events-0876.jpg', 0],
        ['colour-days', 'news', 'Colour Days', 'Theme days such as Blue Day make early learning fun for our youngest learners.', '', 'images/gallery/activities-1546.jpg', 0],
        ['save-water-campaign', 'news', 'Save Water Campaign', 'Students spread awareness about conserving water and caring for the environment.', '', 'images/gallery/campus-1573.jpg', 0],
        ['educational-trips', 'news', 'Educational Trips', 'Field trips and excursions connect classroom learning to the real world.', '', 'images/gallery/activities-1568.jpg', 0],
        ['student-achievements', 'achievement', 'Student Achievements', 'Celebrating our students\' certificates and awards.', '', 'images/gallery/classrooms-1195.jpg', 0],
        ['sports-and-martial-arts', 'news', 'Sports & Martial Arts', 'Martial arts, yoga and games build fitness, focus and teamwork.', '', 'images/gallery/sports-1240.jpg', 0],
        ['fancy-dress-and-festivals', 'news', 'Fancy Dress & Festivals', 'Our little ones dress up and celebrate India\'s culture.', '', 'images/gallery/activities-1529.jpg', 0],
        ['parents-and-teachers', 'news', 'Parents & Teachers', 'Events that bring our school community together.', '', 'images/gallery/events-1505.jpg', 0],
    ];
    foreach ($items as $i => [$slug, $type, $title, $sum, $content, $img, $feat]) {
        q('INSERT INTO news_items (slug, type, title, summary, content, image, thumb, published, featured, sort, created_at, updated_at) VALUES (?,?,?,?,?,?,?,1,?,?,?,?)',
            [$slug, $type, $title, $sum, $content, $img, str_replace('gallery/', 'gallery/t-', $img), $feat, $i, $t, $t]);
    }
    foreach ([['aisse-result-2020-21', 'Grade X AISSE Result 2020-21', 'docs/aisse-result-2020-21.pdf', 100], ['aisse-result-2019-20', 'Grade X AISSE Result 2019-20', 'docs/aisse-result-2019-20.pdf', 101]] as [$slug, $title, $file, $sort]) {
        q('INSERT INTO news_items (slug, type, title, summary, attachment, attachment_label, published, featured, sort, created_at, updated_at) VALUES (?,?,?,?,?,?,1,0,?,?,?)',
            [$slug, 'result', $title, 'CBSE Class X board examination results.', $file, 'Download result (PDF)', $sort, $t, $t]);
    }
}

function docs_schema_sql(string $driver): array
{
    $pk = $driver === 'sqlite' ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY';
    $end = $driver === 'sqlite' ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    return [
        "CREATE TABLE documents (id $pk, section VARCHAR(40) NOT NULL DEFAULT 'documents', title VARCHAR(190) NOT NULL,
            note VARCHAR(255) NULL, file VARCHAR(255) NULL, published TINYINT NOT NULL DEFAULT 1, sort INT NOT NULL DEFAULT 0,
            updated_at VARCHAR(19) NOT NULL)$end",
    ];
}

const DOC_SECTIONS = [
    'documents' => 'Documents & Information', 'academics' => 'Results & Academics', 'staff' => 'Staff (Teaching)', 'infrastructure' => 'School Infrastructure', 'other' => 'Other Documents',
];

function seed_documents(): void
{
    $docs = [
        ['documents', 'Affiliation Copy', 'affiliation-copy'], ['documents', 'Trust Deed', 'trust-deed'], ['documents', 'Recognition Document', 'recognition-document'],
        ['documents', 'NOC Document', 'noc-document'], ['documents', 'Self Certification', 'self-certification'], ['documents', 'Building Safety Certificate', 'building-safety-certificate'],
        ['documents', 'Fire Safety Certificate', 'fire-safety-certificate'], ['documents', 'Water, Health & Sanitary Certificate', 'water-health-sanitary-certificate'],
        ['documents', 'Certificate of Land', 'certificate-of-land'], ['documents', 'Mandatory Declaration', 'mandatory-declaration'], ['documents', 'Affidavit', 'affidavit'],
        ['academics', 'Fee Structure', 'fee-structure'], ['academics', 'Annual Academic Calendar', 'annual-academic-calendar'],
        ['academics', 'School Management Committee (SMC)', 'smc'], ['academics', 'Parent Teacher Association (PTA)', 'pta'],
        ['infrastructure', 'Infrastructure Details', 'infrastructure-details'],
    ];
    $t = date('Y-m-d H:i:s');
    foreach ($docs as $i => [$sec, $title, $slug]) {
        // Files already placed in /docs (from the old website) are linked automatically
        $file = is_file(ROOT . '/docs/' . $slug . '.pdf') ? 'docs/' . $slug . '.pdf' : null;
        q('INSERT INTO documents (section, title, note, file, published, sort, updated_at) VALUES (?,?,?,?,1,?,?)', [$sec, $title, null, $file, $i, $t]);
    }
    q('INSERT INTO settings (skey, svalue) VALUES (?, ?)', ['disclosure_info', json_encode([
        ['Name of the School', 'Rishi Public School'],
        ['Affiliation No.', ''],
        ['School Code', ''],
        ['Complete Address with Pin Code', 'Jigani - Anekal Rd, Vinayaka Nagar, Anekal, Anekal Rural, Karnataka 562106'],
        ['Principal Name', ''],
        ['Principal Qualification', ''],
        ['School Email ID', 'rishipublicschool1@gmail.com'],
        ['Contact Details (Landline/Mobile)', '99006 47000 / 99006 57000'],
    ], JSON_UNESCAPED_UNICODE)]);
}

function integrations_schema_sql(string $driver): array
{
    $pk = $driver === 'sqlite' ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY';
    $txt = $driver === 'sqlite' ? 'TEXT' : 'MEDIUMTEXT';
    $end = $driver === 'sqlite' ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    return [
        "CREATE TABLE api_keys (id $pk, name VARCHAR(120) NOT NULL, key_prefix VARCHAR(20) NOT NULL, key_hash CHAR(64) NOT NULL UNIQUE,
            scopes VARCHAR(120) NOT NULL DEFAULT 'leads:read', revoked TINYINT NOT NULL DEFAULT 0, last_used_at VARCHAR(19) NULL,
            last_ip VARCHAR(45) NULL, uses INT NOT NULL DEFAULT 0, created_by INT NULL, created_at VARCHAR(19) NOT NULL)$end",
        "CREATE TABLE webhooks (id $pk, name VARCHAR(120) NOT NULL, url VARCHAR(500) NOT NULL, secret VARCHAR(80) NOT NULL,
            events VARCHAR(120) NOT NULL DEFAULT 'lead.created', format VARCHAR(10) NOT NULL DEFAULT 'json', active TINYINT NOT NULL DEFAULT 1,
            last_status INT NULL, last_error VARCHAR(255) NULL, last_sent_at VARCHAR(19) NULL, created_at VARCHAR(19) NOT NULL)$end",
        "CREATE TABLE webhook_log (id $pk, webhook_id INT NOT NULL, event VARCHAR(40) NOT NULL, lead_id INT NULL, status_code INT NULL,
            error VARCHAR(255) NULL, duration_ms INT NULL, created_at VARCHAR(19) NOT NULL)$end",
        "CREATE INDEX idx_wlog ON webhook_log (webhook_id, id)",
    ];
}

/** Upgrade an existing database to DB_VERSION. */
function run_migrations(string $driver, int $from): void
{
    if ($from < 2) {
        foreach (news_schema_sql($driver) as $sql) db()->exec($sql);
        if (!(int)val('SELECT COUNT(*) FROM news_items')) seed_news();
        if (!row('SELECT page_key FROM seo_pages WHERE page_key = ?', ['news-and-events'])) {
            q('INSERT INTO seo_pages (page_key, label, url, title, description, keywords, og_image, noindex, head_code, sort, updated_at) VALUES (?,?,?,?,?,?,?,0,?,?,?)',
                ['news-and-events', 'News & Events', 'news-and-events.html', 'News & Events | Rishi Public School, Anekal', 'News, events, celebrations and Grade X AISSE results from Rishi Public School, a CBSE school in Anekal, Bengaluru.', '', '', '', 11, now()]);
        }
    }
    if ($from < 3) {
        foreach (docs_schema_sql($driver) as $sql) db()->exec($sql);
        if (!(int)val('SELECT COUNT(*) FROM documents')) {
            if (row('SELECT skey FROM settings WHERE skey = ?', ['disclosure_info'])) q('DELETE FROM settings WHERE skey = ?', ['disclosure_info']);
            seed_documents();
        }
    }
    if ($from < 4) {
        // Admission year 2027-28 + {year} tokens so future year changes update the whole site
        if (in_array(setting('admission_year'), ['', '2026-27'], true)) save_setting('admission_year', '2027-28');
        if (preg_match('/ADMISSIONS OPEN 20\\d\\d-\\d\\d/i', setting('admission_banner')) || setting('admission_banner') === '') save_setting('admission_banner', 'ADMISSIONS OPEN {year}');
        foreach (rows('SELECT page_key, title, description, keywords FROM seo_pages') as $p) {
            q('UPDATE seo_pages SET title = ?, description = ?, keywords = ? WHERE page_key = ?', [
                str_replace('2026-27', '{year}', (string)$p['title']), str_replace('2026-27', '{year}', (string)$p['description']),
                str_replace('2026-27', '{year}', (string)$p['keywords']), $p['page_key']]);
        }
        if (!row('SELECT id FROM news_items WHERE slug = ?', ['admissions-open'])) {
            q("UPDATE news_items SET slug = 'admissions-open', title = 'Admissions Open for 2027-28', content = REPLACE(content, '2026-27', '2027-28'), updated_at = ? WHERE slug = 'admissions-open-2026-27'", [now()]);
        }
        $defaults = ['ann_enabled' => '1', 'ann_text' => '🎓 Admissions Open for {year} — Nursery to Grade IX. Limited seats available!', 'ann_link' => 'admissions.html#enquire',
            'ann_link_label' => 'Apply Now', 'ann_style' => 'yellow', 'ann_dismissible' => '1', 'ann_pages' => 'all', 'ann_start' => '', 'ann_end' => ''];
        foreach ($defaults as $k => $v) if (!row('SELECT skey FROM settings WHERE skey = ?', [$k])) save_setting($k, $v);
    }
    if ($from < 5 && in_array(setting('ann_style'), ['', 'red'], true)) save_setting('ann_style', 'yellow');
    if ($from < 6 && in_array(setting('years_excellence'), ['', '7'], true)) save_setting('years_excellence', '9');
    if ($from < 7) foreach (integrations_schema_sql($driver) as $sql) db()->exec($sql);
    if ($from < 8) refresh_shipped_photos();
    save_setting('db_version', (string)DB_VERSION);
}

/** v8: the shipped photo set was replaced. Drop gallery rows / news images that point at photos no longer on disk
 *  and register the new shipped gallery photos. Uploaded photos (uploads/...) are never touched. */
function refresh_shipped_photos(): void
{
    foreach (rows("SELECT id, file FROM gallery_items WHERE file LIKE 'images/gallery/%'") as $g) {
        if (!is_file(ROOT . '/' . $g['file'])) q('DELETE FROM gallery_items WHERE id = ?', [$g['id']]);
    }
    $cats = [];
    foreach (rows('SELECT id, slug, name FROM gallery_categories') as $c) $cats[$c['slug']] = $c;
    $have = array_flip(array_column(rows('SELECT file FROM gallery_items'), 'file'));
    $files = glob(ROOT . '/images/gallery/*.jpg') ?: [];
    sort($files);
    $n = (int)val('SELECT COUNT(*) FROM gallery_items');
    foreach ($files as $f) {
        $b = basename($f);
        if (str_starts_with($b, 't-') || isset($have['images/gallery/' . $b])) continue;
        $slug = explode('-', $b)[0];
        if (!isset($cats[$slug])) continue;
        q('INSERT INTO gallery_items (category_id, file, thumb, title, alt, featured, published, sort, created_at) VALUES (?,?,?,?,?,0,1,?,?)', [
            $cats[$slug]['id'], 'images/gallery/' . $b, 'images/gallery/t-' . $b, $cats[$slug]['name'],
            $cats[$slug]['name'] . ' – Rishi Public School, Anekal', 100 + $n++, now()]);
    }
    if (!(int)val('SELECT COUNT(*) FROM gallery_items WHERE featured = 1')) {
        foreach (['classrooms-1195', 'classrooms-0910', 'sports-1211', 'activities-1568', 'classrooms-1127', 'classrooms-1249', 'events-0876', 'classrooms-1186', 'activities-1517', 'activities-1558'] as $i => $b)
            q('UPDATE gallery_items SET featured = 1, sort = ? WHERE file = ?', [$i, 'images/gallery/' . $b . '.jpg']);
    }
    $map = ['admissions-open' => 'activities-1558', 'cultural-celebrations' => 'events-0876', 'colour-days' => 'activities-1546',
        'save-water-campaign' => 'campus-1573', 'educational-trips' => 'activities-1568', 'student-achievements' => 'classrooms-1195',
        'sports-and-martial-arts' => 'sports-1240', 'fancy-dress-and-festivals' => 'activities-1529', 'parents-and-teachers' => 'events-1505'];
    foreach (rows("SELECT id, slug, image FROM news_items WHERE image LIKE 'images/gallery/%'") as $it) {
        if (is_file(ROOT . '/' . $it['image'])) continue;
        $new = isset($map[$it['slug']]) ? 'images/gallery/' . $map[$it['slug']] . '.jpg' : null;
        q('UPDATE news_items SET image = ?, thumb = ? WHERE id = ?', [$new, $new ? str_replace('gallery/', 'gallery/t-', $new) : null, $it['id']]);
    }
}
