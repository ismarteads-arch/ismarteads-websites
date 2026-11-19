<?php require_once __DIR__ . '/app/bootstrap.php';  ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?= seo_head('facilities', json_decode('{"title": "Facilities | Smart Classrooms & School Bus | Rishi Public School Anekal", "description": "Facilities at Rishi Public School, Anekal: spacious classrooms, smart school, activity room, cyber yard and safe school bus within 15 km."}', true)) ?>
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
  <ul class="menu" id="menu"><li><a href="index.html">Home</a></li><li class="has-sub active"><button type="button" aria-expanded="false">About Us <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="about-school.html">About School</a></li><li><a href="academic-approach.html">Academic Approach</a></li><li><a href="facilities.html" class="current">Facilities</a></li><li><a href="child-safety.html">Child Safety</a></li><li><a href="mandatory-documents.html">Mandatory Documents</a></li><li><a href="rules-and-regulations.html">Rules & Regulations</a></li><li><a href="reviews.html">Parent Reviews</a></li></ul></li><li class="has-sub"><button type="button" aria-expanded="false">Admissions <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="admissions.html#selection-process">Selection Process</a></li><li><a href="admissions.html#age-eligibility">Age Eligibility</a></li><li><a href="admissions.html#guidelines">Guidelines & Documents</a></li></ul></li><li class="has-sub"><button type="button" aria-expanded="false">Academics <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="pre-school.html">Pre-School</a></li><li><a href="primary-school.html">Primary School</a></li><li><a href="middle-school.html">Middle School</a></li></ul></li><li><a href="https://www.rishipublicschool.in/_files/ugd/ecd116_9b58f8e916bf40ac9f6e828894cee6fe.pdf" target="_blank" rel="noopener">Student Diary</a></li><li><a href="news-and-events.html">News &amp; Events</a></li><li><a href="gallery.html">Gallery</a></li><li><a href="contact.html">Contact</a></li><li><a href="admissions.html#enquire" class="btn btn-red">Apply Now</a></li></ul>
</div></header>
<main id="main">
<section class="page-hero"><div class="wrap">
  <div class="crumbs"><a href="index.html">Home</a><span>›</span>About Us<span>›</span>Facilities</div>
  <h1>Facilities</h1>
  <p>Spacious, well-ventilated classrooms, digital learning and safe transport, designed for your child's physical, emotional and intellectual well-being.</p>
</div></section>
<section><div class="wrap">
  <div class="grid3">
    <div class="reveal"><div class="photo  reveal"><img src="images/facility-classroom.jpg" alt="Classrooms – Rishi Public School, Anekal" loading="lazy"><span class="cap">🏫 Classrooms</span></div><h3 style="margin-top:1.2rem">Classrooms</h3><p class="lead" style="font-size:.97rem">Spacious, well-organised and well-ventilated classrooms that make learning comfortable.</p></div>
    <div class="reveal"><div class="photo  reveal"><img src="images/facility-smart-class.jpg" alt="Computer lab – Rishi Public School, Anekal" loading="lazy"><span class="cap">🖥️ Computer lab</span></div><h3 style="margin-top:1.2rem">Smart School</h3><p class="lead" style="font-size:.97rem">Digital classrooms that bring lessons to life with visuals, videos and interactive content.</p></div>
    <div class="reveal"><div class="photo  reveal"><img src="images/facility-activity-room.jpg" alt="Hands-on maths lab – Rishi Public School, Anekal" loading="lazy"><span class="cap">📐 Hands-on maths lab</span></div><h3 style="margin-top:1.2rem">Activity Room</h3><p class="lead" style="font-size:.97rem">A dedicated space for hands-on activities, art, craft, music and play-based learning.</p></div>
  </div>
</div></section>

<section class="bg-sky"><div class="wrap split">
  <div class="reveal">
    <span class="eyebrow">Transport</span>
    <h2>Safe school bus service</h2>
    <p class="lead">Optional bus service for students from Nursery to Class IX, subject to seat availability.</p>
    <ul class="ticks" style="--c:var(--blue)"><li>Routes cover areas within a 15 km radius of the school</li><li>Routes planned to keep travel time short</li><li>Drivers trained in safe driving, bus hygiene and first aid</li><li>A matron accompanies students on every trip</li><li>Regular safety inspections of every vehicle through the year</li><li>Students board and alight only at their regular stop</li></ul>
  </div>
  <div class="photo  reveal"><img src="images/facility-bus.jpg" alt="Happy journeys to school – Rishi Public School, Anekal" loading="lazy"><span class="cap">🎒 Happy journeys to school</span></div>
</div></section>

<section><div class="wrap">
  <div class="grid3">
    <div class="reveal"><div class="photo  reveal"><img src="images/assembly.jpg" alt="Assembly ground – Rishi Public School, Anekal" loading="lazy"><span class="cap">🏟️ Assembly ground</span></div><h3 style="margin-top:1.2rem">Assembly &amp; Playground</h3><p class="lead" style="font-size:.97rem">A large open ground for morning assembly, drills, sports and events.</p></div>
    <div class="reveal"><div class="photo  reveal"><img src="images/sports.jpg" alt="School band &amp; drills – Rishi Public School, Anekal" loading="lazy"><span class="cap">🎺 School band &amp; drills</span></div><h3 style="margin-top:1.2rem">Sports &amp; Fitness</h3><p class="lead" style="font-size:.97rem">Yoga, martial arts, basketball, football and outdoor games.</p></div>
    <div class="reveal"><div class="photo  reveal"><img src="images/gallery/campus-1573.jpg" alt="Green campus – Rishi Public School, Anekal" loading="lazy"><span class="cap">🌳 Green campus</span></div><h3 style="margin-top:1.2rem">Green Campus</h3><p class="lead" style="font-size:.97rem">Tree-lined walkways and gardens that keep the campus calm and green.</p></div>
  </div>
</div></section>
<section class="bg-sky"><div class="wrap">
  <div class="center"><span class="eyebrow">More on Campus</span><h2>Spaces to learn, play and explore</h2></div>
  <div class="grid4 mt">
    <div class="fac reveal"><div class="ic" style="background:#eaf0ff">💻</div><h4>Cyber Yard</h4><p>Computer access for digital literacy and coding.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#ffeef0">🔬</div><h4>Science Learning</h4><p>Hands-on experiments for a scientific mindset.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#e9f7ee">⚽</div><h4>Sports &amp; Play</h4><p>Outdoor games and physical fitness.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#f6e9f8">🤖</div><h4>Robotics Club</h4><p>Early exposure to design and problem-solving.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#fff5e2">📚</div><h4>Library Programme</h4><p>Reading programme that builds lifelong readers.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#eaf0ff">📹</div><h4>CCTV Surveillance</h4><p>Campus monitored for students' safety.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#ffeef0">🎭</div><h4>Performing Arts</h4><p>Music, dance and drama on stage.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#e9f7ee">🧑‍⚕️</div><h4>Counselling</h4><p>Counsellors and special educators for support.</p></div>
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
