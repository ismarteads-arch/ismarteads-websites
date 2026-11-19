<?php require_once __DIR__ . '/app/bootstrap.php';  ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?= seo_head('primary-school', json_decode('{"title": "Primary School (Grades 1–5) | CBSE | Rishi Public School, Anekal", "description": "CBSE primary school (Grades 1–5) in Anekal: NEP-aligned STREAM curriculum, reading programme and activities at Rishi Public School."}', true)) ?>
<meta name="theme-color" content="#0B4DA8">
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="icon" type="image/png" href="images/favicon-48.png">
<link rel="apple-touch-icon" href="images/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?= body_open() ?>
<?= announcement_bar() ?>
<div class="topbar"><div class="wrap">
  <div class="tb-left">
    <a href="<?= e(tel(setting('phone1'))) ?>">📞 <?= e(phone_fmt(setting('phone1'))) ?></a>
    <?php if (setting('phone2')): ?><a href="<?= e(tel(setting('phone2'))) ?>">📞 <?= e(phone_fmt(setting('phone2'))) ?></a><?php endif; ?>
    <a class="tb-mail" href="<?= e('mailto:' . setting('email')) ?>">✉ <?= e(setting('email')) ?></a>
  </div>
  <a class="pill" href="admissions.html"><?= e(year_tokens(setting('admission_banner', 'ADMISSIONS OPEN {year}'))) ?> →</a>
</div></div>
<header class="site-header"><div class="wrap nav">
  <a href="index.html" class="brand" aria-label="<?= e(setting('school_name')) ?> – Home"><img src="images/logo.png" alt="<?= e(setting('school_name')) ?> – Affiliated to CBSE, New Delhi" width="350" height="107"></a>
  <button class="burger" id="burger" aria-label="Open menu" aria-expanded="false"><span></span><span></span><span></span></button>
  <ul class="menu" id="menu"><li><a href="index.html">Home</a></li><li class="has-sub"><button type="button" aria-expanded="false">About Us <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="about-school.html">About School</a></li><li><a href="academic-approach.html">Academic Approach</a></li><li><a href="facilities.html">Facilities</a></li><li><a href="child-safety.html">Child Safety</a></li><li><a href="mandatory-documents.html">Mandatory Documents</a></li><li><a href="rules-and-regulations.html">Rules & Regulations</a></li><li><a href="reviews.html">Parent Reviews</a></li></ul></li><li class="has-sub"><button type="button" aria-expanded="false">Admissions <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="admissions.html#selection-process">Selection Process</a></li><li><a href="admissions.html#age-eligibility">Age Eligibility</a></li><li><a href="admissions.html#guidelines">Guidelines & Documents</a></li></ul></li><li class="has-sub active"><button type="button" aria-expanded="false">Academics <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="pre-school.html">Pre-School</a></li><li><a href="primary-school.html" class="current">Primary School</a></li><li><a href="middle-school.html">Middle School</a></li></ul></li><li><a href="https://www.rishipublicschool.in/_files/ugd/ecd116_9b58f8e916bf40ac9f6e828894cee6fe.pdf" target="_blank" rel="noopener">Student Diary</a></li><li><a href="news-and-events.html">News &amp; Events</a></li><li><a href="gallery.html">Gallery</a></li><li><a href="contact.html">Contact</a></li><li><a href="admissions.html#enquire" class="btn btn-red">Apply Now</a></li></ul>
</div></header>
<main id="main">
<section class="page-hero"><div class="wrap">
  <div class="crumbs"><a href="index.html">Home</a><span>›</span>Academics<span>›</span>Primary School</div>
  <h1>Primary School</h1>
  <p>Grades 1 to 5: building strong foundations for children aged 6 years and above.</p>
</div></section>
<section><div class="wrap split">
  <div class="reveal">
    <span class="eyebrow">Grades 1 – 5</span>
    <h2>Strong foundations, curious minds</h2>
    <p class="lead">Following the National Education Policy (NEP), our STREAM-based curriculum (Science, Technology, Reading, Engineering, Arts and Maths) builds on what children already know to help them reach and exceed grade-level expectations.</p>
    <ul class="ticks" style="--c:var(--blue)"><li>Special focus on reading and writing, with extra support where needed</li><li>STREAM-based curriculum</li><li>Maths and science enrichment beyond the textbook</li><li>Group work that builds social skills</li><li>Read-aloud sessions and a library reading programme</li><li>Field trips and hands-on learning</li><li>Exposure to many art forms and sports</li></ul>
  </div>
  <div class="photo  reveal"><img src="images/primary-school.jpg" alt="Primary School – Rishi Public School, Anekal" loading="lazy"><span class="cap">📘 Primary School</span></div>
</div></section>
<section class="bg-sky"><div class="wrap">
  <div class="center"><span class="eyebrow">Learning Experiences</span><h2>Confidence on and off the stage</h2></div>
  <div class="grid4 mt"><div class="fac reveal"><div class="ic" style="background:#f4f6fb">🎤</div><h4>Inter-school Events</h4><p>Public speaking and communication.</p></div><div class="fac reveal"><div class="ic" style="background:#f4f6fb">🗓️</div><h4>Theme Assemblies</h4><p>Health, friendship and values.</p></div><div class="fac reveal"><div class="ic" style="background:#f4f6fb">🎨</div><h4>Artist Visits</h4><p>Performances and visiting artists.</p></div><div class="fac reveal"><div class="ic" style="background:#f4f6fb">✍️</div><h4>Meet the Author</h4><p>Meetings with authors to inspire reading.</p></div><div class="fac reveal"><div class="ic" style="background:#f4f6fb">🇮🇳</div><h4>Independence Day</h4><p>Celebrating our nation together.</p></div><div class="fac reveal"><div class="ic" style="background:#f4f6fb">🧒</div><h4>Children's Day</h4><p>A day dedicated to our students.</p></div><div class="fac reveal"><div class="ic" style="background:#f4f6fb">🎭</div><h4>Annual Day</h4><p>Every child on stage.</p></div><div class="fac reveal"><div class="ic" style="background:#f4f6fb">🏃</div><h4>Sports Day</h4><p>Fitness, teamwork and fun.</p></div></div>
  <div class="center" style="margin-top:2.4rem"><a href="admissions.html#enquire" class="btn btn-red">Enquire for Primary School →</a></div>
</div></section>
</main>
<section class="band"><div class="wrap">
  <div><h2>Admissions open for <?= e(setting('admission_year')) ?></h2><p><?= e(setting('admission_classes')) ?> · Book a campus visit today.</p></div>
  <div class="btns"><a href="admissions.html#enquire" class="btn btn-white">Enquire Now</a><a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa">WhatsApp Us</a></div>
</div></section>
<footer class="site-footer"><div class="wrap"><div class="fgrid">
  <div>
    <a href="index.html" class="flogo"><img src="images/logo.png" alt="<?= e(setting('school_name')) ?> – Affiliated to CBSE, New Delhi" width="236" height="72"></a>
    <p>A CBSE school in Anekal, Bengaluru. <?= e(setting('tagline')) ?> through academics, values and life skills.</p>
    <?= social_icons() ?>
  </div>
  <div><h5>About Us</h5><ul><li><a href="about-school.html">About School</a></li><li><a href="academic-approach.html">Academic Approach</a></li><li><a href="facilities.html">Facilities</a></li><li><a href="child-safety.html">Child Safety</a></li><li><a href="mandatory-documents.html">Mandatory Documents</a></li><li><a href="rules-and-regulations.html">Rules & Regulations</a></li><li><a href="reviews.html">Parent Reviews</a></li></ul></div>
  <div><h5>Academics &amp; Admissions</h5><ul><li><a href="pre-school.html">Pre-School</a></li><li><a href="primary-school.html">Primary School</a></li><li><a href="middle-school.html">Middle School</a></li><li><a href="admissions.html">Admissions <?= e(setting('admission_year')) ?></a></li><li><a href="<?= e(setting('student_diary_url')) ?>" target="_blank" rel="noopener">Student Diary (PDF)</a></li><li><a href="news-and-events.html">News &amp; Events</a></li><li><a href="gallery.html">Photo Gallery</a></li></ul></div>
  <div><h5>Reach Us</h5><ul>
    <li><?= e(setting('address')) ?></li>
    <li><a href="<?= e(tel(setting('phone1'))) ?>"><?= e(phone_fmt(setting('phone1'))) ?></a><?php if (setting('phone2')): ?> / <a href="<?= e(tel(setting('phone2'))) ?>"><?= e(phone_fmt(setting('phone2'))) ?></a><?php endif; ?></li>
    <li><a href="<?= e('mailto:' . setting('email')) ?>"><?= e(setting('email')) ?></a></li>
    <li><?= nl2br(e(setting('office_hours'))) ?></li>
  </ul></div>
</div></div>
<div class="wrap copy"><span>© <?= date('Y') ?> <?= e(setting('school_name')) ?>, Anekal. All rights reserved.</span><span>Affiliated to CBSE, New Delhi</span></div>
</footer>
<div class="fab">
  <a class="wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= social_svg('whatsapp') ?></a>
  <a class="ph" href="<?= e(tel(setting('phone1'))) ?>" aria-label="Call the school"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15.2 15.2 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.2 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .6 3.6 1 1 0 0 1-.3 1z"/></svg></a>
</div>
<script src="js/main.js"></script>
</body>
</html>
