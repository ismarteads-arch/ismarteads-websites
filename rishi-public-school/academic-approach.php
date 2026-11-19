<?php require_once __DIR__ . '/app/bootstrap.php';  ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?= seo_head('academic-approach', json_decode('{"title": "Academic Approach | Rishi Public School, Anekal", "description": "Grounded Education at Rishi Public School: learn-by-doing, digital classrooms, personalised learning and the Five Pillars framework."}', true)) ?>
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
  <ul class="menu" id="menu"><li><a href="index.html">Home</a></li><li class="has-sub active"><button type="button" aria-expanded="false">About Us <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="about-school.html">About School</a></li><li><a href="academic-approach.html" class="current">Academic Approach</a></li><li><a href="facilities.html">Facilities</a></li><li><a href="child-safety.html">Child Safety</a></li><li><a href="mandatory-documents.html">Mandatory Documents</a></li><li><a href="rules-and-regulations.html">Rules & Regulations</a></li><li><a href="reviews.html">Parent Reviews</a></li></ul></li><li class="has-sub"><button type="button" aria-expanded="false">Admissions <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="admissions.html#selection-process">Selection Process</a></li><li><a href="admissions.html#age-eligibility">Age Eligibility</a></li><li><a href="admissions.html#guidelines">Guidelines & Documents</a></li></ul></li><li class="has-sub"><button type="button" aria-expanded="false">Academics <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="pre-school.html">Pre-School</a></li><li><a href="primary-school.html">Primary School</a></li><li><a href="middle-school.html">Middle School</a></li></ul></li><li><a href="https://www.rishipublicschool.in/_files/ugd/ecd116_9b58f8e916bf40ac9f6e828894cee6fe.pdf" target="_blank" rel="noopener">Student Diary</a></li><li><a href="news-and-events.html">News &amp; Events</a></li><li><a href="gallery.html">Gallery</a></li><li><a href="contact.html">Contact</a></li><li><a href="admissions.html#enquire" class="btn btn-red">Apply Now</a></li></ul>
</div></header>
<main id="main">
<section class="page-hero"><div class="wrap">
  <div class="crumbs"><a href="index.html">Home</a><span>›</span>About Us<span>›</span>Academic Approach</div>
  <h1>Academic Approach</h1>
  <p>"Grounded Education": rooted in the five elements of nature and in Indian culture, designed for the 21st century.</p>
</div></section>
<section><div class="wrap split">
  <div class="photo  reveal"><img src="images/academic-approach.jpg" alt="Learning by doing – Rishi Public School, Anekal" loading="lazy"><span class="cap">📚 Learning by doing</span></div>
  <div class="reveal">
    <span class="eyebrow">How We Teach</span>
    <h2>Learn by doing, think for yourself</h2>
    <p class="lead">Our whole-child approach supports creativity, new ideas and different kinds of intelligence. Lessons connect knowledge to practical use, and open dialogue between students, teachers and families keeps every child on track.</p>
    <ul class="ticks" style="--c:var(--blue)"><li>Short, focused lessons with group work and peer learning</li><li>Classwork and homework that build inquiry and a scientific mindset</li><li>Teaching practices drawn from India's cultural heritage</li><li>Digital classrooms and personalised learning</li><li>Regular tracking of each student's progress</li><li>Moral education woven into daily learning</li></ul>
  </div>
</div></section>

<section class="dark"><div class="wrap center">
  <span class="eyebrow">Our Framework</span>
  <h2>The Five Pillars</h2>
  <p class="lead">Five pillars guide the values and decisions of our school.</p>
  <div class="pillars">
    <div class="pillar reveal"><span>🏫</span><b>Campus</b><p>A safe, inspiring place to learn and grow.</p></div>
    <div class="pillar reveal"><span>👨‍👩‍👧</span><b>Community</b><p>Students, parents and staff as partners.</p></div>
    <div class="pillar reveal"><span>🇮🇳</span><b>Civic</b><p>Responsibility towards society and nation.</p></div>
    <div class="pillar reveal"><span>📖</span><b>Curriculum</b><p>CBSE learning aligned with NEP.</p></div>
    <div class="pillar reveal"><span>🪔</span><b>Culture</b><p>Pride in Indian heritage and values.</p></div>
  </div>
</div></section>

<section><div class="wrap">
  <div class="center"><span class="eyebrow">21st-Century Skills</span><h2>Learning beyond the textbook</h2></div>
  <div class="grid4 mt">
    <div class="fac reveal"><div class="ic" style="background:#eaf0ff">🗣️</div><h4>Communication</h4><p>Public speaking, debates and presentations.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#e9f7ee">🤝</div><h4>Collaboration</h4><p>Group projects and peer learning.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#fff5e2">🏆</div><h4>Competitions &amp; Events</h4><p>Cultural events, competitions and excursions.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#ffeef0">🌍</div><h4>Community &amp; Environment</h4><p>Community service and environmental programmes.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#f6e9f8">🎨</div><h4>Visual &amp; Performing Arts</h4><p>Art, music, dance and drama.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#eaf0ff">🔤</div><h4>Language Courses</h4><p>Strong English and language skills.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#e9f7ee">🧑‍⚕️</div><h4>Special Educators</h4><p>Counsellors and individual learning plans.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#fff5e2">👩‍🏫</div><h4>Workshops</h4><p>Workshops and conferences for students and teachers.</p></div>
  </div>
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
