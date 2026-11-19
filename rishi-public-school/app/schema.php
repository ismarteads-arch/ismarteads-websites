<?php
/** Database schema + default content. Used by install.php only. */

function schema_sql(string $driver): array
{
    $pk = $driver === 'sqlite' ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY';
    $txt = $driver === 'sqlite' ? 'TEXT' : 'MEDIUMTEXT';
    $end = $driver === 'sqlite' ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    return [
        "CREATE TABLE users (id $pk, name VARCHAR(120) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(20) NOT NULL DEFAULT 'admin', last_login VARCHAR(19) NULL, created_at VARCHAR(19) NOT NULL)$end",
        "CREATE TABLE settings (skey VARCHAR(80) NOT NULL PRIMARY KEY, svalue $txt NULL)$end",
        "CREATE TABLE seo_pages (page_key VARCHAR(60) NOT NULL PRIMARY KEY, label VARCHAR(120) NOT NULL, url VARCHAR(190) NOT NULL,
            title VARCHAR(255) NULL, description $txt NULL, keywords $txt NULL, og_image VARCHAR(255) NULL, noindex TINYINT NOT NULL DEFAULT 0,
            head_code $txt NULL, sort INT NOT NULL DEFAULT 0, updated_at VARCHAR(19) NULL)$end",
        "CREATE TABLE leads (id $pk, parent_name VARCHAR(150) NOT NULL, phone VARCHAR(20) NOT NULL, email VARCHAR(190) NULL,
            child_name VARCHAR(150) NULL, grade VARCHAR(40) NULL, locality VARCHAR(120) NULL, message $txt NULL,
            source_page VARCHAR(120) NULL, utm_source VARCHAR(120) NULL, utm_medium VARCHAR(120) NULL, utm_campaign VARCHAR(120) NULL,
            status VARCHAR(30) NOT NULL DEFAULT 'new', follow_up VARCHAR(10) NULL, assigned_to INT NULL,
            ip VARCHAR(45) NULL, user_agent VARCHAR(255) NULL, created_at VARCHAR(19) NOT NULL, updated_at VARCHAR(19) NOT NULL)$end",
        "CREATE INDEX idx_leads_status ON leads (status)",
        "CREATE INDEX idx_leads_created ON leads (created_at)",
        "CREATE TABLE lead_activity (id $pk, lead_id INT NOT NULL, user_id INT NULL, note $txt NOT NULL, created_at VARCHAR(19) NOT NULL)$end",
        "CREATE INDEX idx_activity_lead ON lead_activity (lead_id)",
        "CREATE TABLE gallery_categories (id $pk, slug VARCHAR(60) NOT NULL UNIQUE, name VARCHAR(120) NOT NULL, sort INT NOT NULL DEFAULT 0)$end",
        "CREATE TABLE gallery_items (id $pk, category_id INT NULL, file VARCHAR(255) NOT NULL, thumb VARCHAR(255) NULL, title VARCHAR(190) NULL,
            alt VARCHAR(255) NULL, featured TINYINT NOT NULL DEFAULT 0, published TINYINT NOT NULL DEFAULT 1, sort INT NOT NULL DEFAULT 0,
            created_at VARCHAR(19) NOT NULL)$end",
        "CREATE TABLE testimonials (id $pk, name VARCHAR(150) NOT NULL, relation VARCHAR(150) NULL, rating TINYINT NOT NULL DEFAULT 5,
            content $txt NOT NULL, photo VARCHAR(255) NULL, phone VARCHAR(20) NULL, source VARCHAR(20) NOT NULL DEFAULT 'admin',
            status VARCHAR(20) NOT NULL DEFAULT 'pending', featured TINYINT NOT NULL DEFAULT 0, sort INT NOT NULL DEFAULT 0,
            ip VARCHAR(45) NULL, created_at VARCHAR(19) NOT NULL)$end",
        "CREATE TABLE social_links (id $pk, platform VARCHAR(30) NOT NULL, label VARCHAR(80) NULL, url VARCHAR(255) NOT NULL,
            sort INT NOT NULL DEFAULT 0, active TINYINT NOT NULL DEFAULT 1)$end",
        "CREATE TABLE throttle (id $pk, bucket VARCHAR(30) NOT NULL, ip VARCHAR(45) NOT NULL, created_at VARCHAR(19) NOT NULL)$end",
        "CREATE INDEX idx_throttle ON throttle (bucket, ip, created_at)",
    ];
}

function seed_defaults(string $siteUrl): void
{
    $settings = [
        'school_name' => 'Rishi Public School',
        'tagline' => 'Empowering Minds, Nurturing Talents',
        'site_url' => $siteUrl,
        'phone1' => '9900647000',
        'phone2' => '9900657000',
        'whatsapp' => '9900647000',
        'email' => 'rishipublicschool1@gmail.com',
        'address' => 'Jigani - Anekal Rd, Vinayaka Nagar, Anekal, Anekal Rural, Karnataka 562106',
        'map_url' => 'https://maps.app.goo.gl/ZEM2EdERkaFiDVfQ6',
        'office_hours' => "Mon – Fri: 9:00 AM – 3:00 PM\nSaturday: 9:00 AM – 12:00 PM",
        'years_excellence' => '9',
        'admission_year' => '2027-28',
        'admission_banner' => 'ADMISSIONS OPEN {year}',
        'admission_classes' => 'Nursery to Grade IX',
        'student_diary_url' => 'https://www.rishipublicschool.in/_files/ugd/ecd116_9b58f8e916bf40ac9f6e828894cee6fe.pdf',
        'google_review_url' => '',
        'notify_email' => 'rishipublicschool1@gmail.com',
        'notify_enabled' => '1',
        'lead_whatsapp_redirect' => '1',
        'reviews_public_form' => '1',
        'localities' => "Anekal Town\nVinayaka Nagar\nJigani Road\nChandapura\nMarsur\nHennagara\nHebbagodi\nBommasandra\nAttibele\nHulimangala\nKammasandra\nDommasandra",
        // SEO globals
        'seo_title_suffix' => '',
        'seo_default_og' => 'images/logo.png',
        'ga4_id' => '', 'gtm_id' => '', 'meta_pixel_id' => '',
        'gsc_verification' => '', 'bing_verification' => '',
        'head_code' => '', 'body_code' => '',
        'robots_txt' => "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/\nDisallow: /app/",
        'schema_enabled' => '1',
        // Announcement bar
        'ann_enabled' => '1',
        'ann_text' => '🎓 Admissions Open for {year} — Nursery to Grade IX. Limited seats available!',
        'ann_link' => 'admissions.html#enquire',
        'ann_link_label' => 'Apply Now',
        'ann_style' => 'yellow',
        'ann_dismissible' => '1',
        'ann_pages' => 'all',
        'ann_start' => '', 'ann_end' => '',
    ];
    foreach ($settings as $k => $v) q('INSERT INTO settings (skey, svalue) VALUES (?, ?)', [$k, $v]);

    $pages = [
        ['index', 'Home', 'index.html', 'Rishi Public School | Best CBSE School in Anekal, Bengaluru', 'Rishi Public School – CBSE-affiliated school on Jigani–Anekal Road, Vinayaka Nagar, Anekal. Nursery to Grade X. Admissions open {year}. Call 99006 47000.', 'CBSE school in Anekal, best school in Anekal, schools near Jigani Road, CBSE school Chandapura, school admissions Anekal {year}'],
        ['about-school', 'About School', 'about-school.html', 'About Us | Rishi Public School, Anekal – CBSE School', 'Learn about Rishi Public School, a CBSE school in Vinayaka Nagar, Anekal: our vision, mission, core values and principal\'s message.', ''],
        ['academic-approach', 'Academic Approach', 'academic-approach.html', 'Academic Approach | Rishi Public School, Anekal', 'Grounded Education at Rishi Public School: learn-by-doing, digital classrooms, personalised learning and the Five Pillars framework.', ''],
        ['facilities', 'Facilities', 'facilities.html', 'Facilities | Smart Classrooms & School Bus | Rishi Public School Anekal', 'Facilities at Rishi Public School, Anekal: spacious classrooms, smart school, activity room, sports, cyber yard and safe school bus within 15 km.', ''],
        ['child-safety', 'Child Safety', 'child-safety.html', 'Child Safety | Rishi Public School, Anekal', 'Child safety at Rishi Public School, Anekal: monitored single entrance, CCTV surveillance, visitor ID and safe transport.', ''],
        ['mandatory-documents', 'Mandatory Documents', 'mandatory-documents.html', 'Mandatory Public Disclosure | Rishi Public School, Anekal', 'CBSE mandatory public disclosure documents of Rishi Public School, Anekal: affiliation, safety certificates, fee structure and academic calendar.', ''],
        ['rules-and-regulations', 'Rules & Regulations', 'rules-and-regulations.html', 'Rules & Regulations | Rishi Public School, Anekal', 'School rules and regulations at Rishi Public School, Anekal: uniform, punctuality, conduct, discipline and co-curricular participation.', ''],
        ['admissions', 'Admissions', 'admissions.html', 'Admissions {year} | Rishi Public School, Anekal – CBSE', 'Admissions open {year} at Rishi Public School, Anekal for Nursery to Grade IX. Selection process, age eligibility, documents required. Call 99006 47000.', 'school admission Anekal, nursery admission Anekal, CBSE admission {year} Bangalore'],
        ['pre-school', 'Pre-School', 'pre-school.html', 'Pre-School (Nursery, LKG, UKG) | Rishi Public School, Anekal', 'Play-based pre-school in Anekal for children aged 3+: Nursery, LKG and UKG at Rishi Public School, a CBSE school on Jigani–Anekal Road.', 'preschool in Anekal, nursery school Anekal, LKG UKG admission Anekal'],
        ['primary-school', 'Primary School', 'primary-school.html', 'Primary School (Grades 1–5) | CBSE | Rishi Public School, Anekal', 'CBSE primary school (Grades 1–5) in Anekal: NEP-aligned STREAM curriculum, reading programme and activities at Rishi Public School.', ''],
        ['middle-school', 'Middle School', 'middle-school.html', 'Middle School (Grades 6–10) | CBSE | Rishi Public School, Anekal', 'CBSE middle and secondary school (Grades 6–10) in Anekal: experiential learning, career guidance and board exam preparation at Rishi Public School.', ''],
        ['news-and-events', 'News & Events', 'news-and-events.html', 'News & Events | Rishi Public School, Anekal', 'News, events, celebrations and Grade X AISSE results from Rishi Public School, a CBSE school in Anekal, Bengaluru.', ''],
        ['gallery', 'Gallery', 'gallery.html', 'Photo Gallery | Rishi Public School, Anekal', 'Photo gallery of Rishi Public School, Anekal: campus, classrooms, sports, events, celebrations and educational trips.', ''],
        ['reviews', 'Parent Reviews', 'reviews.html', 'Parent Reviews & Testimonials | Rishi Public School, Anekal', 'Read what parents say about Rishi Public School, Anekal, and share your own experience.', ''],
        ['contact', 'Contact', 'contact.html', 'Contact Us | Rishi Public School, Anekal – 99006 47000', 'Contact Rishi Public School, Jigani–Anekal Road, Vinayaka Nagar, Anekal 562106. Call 99006 47000 / 99006 57000 or email rishipublicschool1@gmail.com.', ''],
    ];
    foreach ($pages as $i => $p) {
        q('INSERT INTO seo_pages (page_key, label, url, title, description, keywords, og_image, noindex, head_code, sort, updated_at) VALUES (?,?,?,?,?,?,?,0,?,?,?)',
            [$p[0], $p[1], $p[2], $p[3], $p[4], $p[5], '', '', $i, now()]);
    }

    $social = [
        ['facebook', 'Facebook', 'https://www.facebook.com/profile.php?id=100057428290230'],
        ['instagram', 'Instagram', 'https://www.instagram.com/rishi_public_school_/'],
        ['youtube', 'YouTube', 'https://www.youtube.com/@rishipublicschoolanekal5042'],
        ['whatsapp', 'WhatsApp', 'https://wa.me/919900647000'],
    ];
    foreach ($social as $i => $s) q('INSERT INTO social_links (platform, label, url, sort, active) VALUES (?,?,?,?,1)', [$s[0], $s[1], $s[2], $i]);

    $cats = ['campus' => 'Campus', 'classrooms' => 'Classrooms', 'sports' => 'Sports & Fitness', 'activities' => 'Activities & Arts', 'events' => 'Events & Celebrations', 'trips' => 'Excursions'];
    $catId = [];
    $i = 0;
    foreach ($cats as $slug => $name) {
        q('INSERT INTO gallery_categories (slug, name, sort) VALUES (?,?,?)', [$slug, $name, $i++]);
        $catId[$slug] = (int)db()->lastInsertId();
    }
    // Existing photos shipped with the site
    $featured = ['classrooms-1195.jpg', 'classrooms-0910.jpg', 'sports-1211.jpg', 'activities-1568.jpg', 'classrooms-1127.jpg', 'classrooms-1249.jpg', 'events-0876.jpg', 'classrooms-1186.jpg', 'activities-1517.jpg', 'activities-1558.jpg'];
    $files = glob(ROOT . '/images/gallery/*.jpg') ?: [];
    sort($files);
    $n = 0;
    foreach ($files as $f) {
        $b = basename($f);
        if (str_starts_with($b, 't-')) continue;
        $slug = explode('-', $b)[0];
        if (!isset($catId[$slug])) continue;
        $fi = array_search($b, $featured, true);
        q('INSERT INTO gallery_items (category_id, file, thumb, title, alt, featured, published, sort, created_at) VALUES (?,?,?,?,?,?,1,?,?)', [
            $catId[$slug], 'images/gallery/' . $b, 'images/gallery/t-' . $b, $cats[$slug],
            $cats[$slug] . ' – Rishi Public School, Anekal', $fi === false ? 0 : 1, $fi === false ? 100 + $n : $fi, now()]);
        $n++;
    }
}
