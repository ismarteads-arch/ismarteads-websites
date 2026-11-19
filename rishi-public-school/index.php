<?php require_once __DIR__ . '/app/bootstrap.php';  ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?= seo_head('index', json_decode('{"title": "Rishi Public School | Best CBSE School in Anekal, Bengaluru", "description": "Rishi Public School – CBSE-affiliated school on Jigani–Anekal Road, Vinayaka Nagar, Anekal. Nursery to Grade X. Admissions open {year}. Call 99006 47000."}', true)) ?>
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
  <ul class="menu" id="menu"><li class="active"><a href="index.html">Home</a></li><li class="has-sub"><button type="button" aria-expanded="false">About Us <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="about-school.html">About School</a></li><li><a href="academic-approach.html">Academic Approach</a></li><li><a href="facilities.html">Facilities</a></li><li><a href="child-safety.html">Child Safety</a></li><li><a href="mandatory-documents.html">Mandatory Documents</a></li><li><a href="rules-and-regulations.html">Rules & Regulations</a></li><li><a href="reviews.html">Parent Reviews</a></li></ul></li><li class="has-sub"><button type="button" aria-expanded="false">Admissions <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="admissions.html#selection-process">Selection Process</a></li><li><a href="admissions.html#age-eligibility">Age Eligibility</a></li><li><a href="admissions.html#guidelines">Guidelines & Documents</a></li></ul></li><li class="has-sub"><button type="button" aria-expanded="false">Academics <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="pre-school.html">Pre-School</a></li><li><a href="primary-school.html">Primary School</a></li><li><a href="middle-school.html">Middle School</a></li></ul></li><li><a href="https://www.rishipublicschool.in/_files/ugd/ecd116_9b58f8e916bf40ac9f6e828894cee6fe.pdf" target="_blank" rel="noopener">Student Diary</a></li><li><a href="news-and-events.html">News &amp; Events</a></li><li><a href="gallery.html">Gallery</a></li><li><a href="contact.html">Contact</a></li><li><a href="admissions.html#enquire" class="btn btn-red">Apply Now</a></li></ul>
</div></header>
<main id="main">

<section class="hero">
  <div class="wrap">
    <div>
      <span class="hero-tag">⭐ Best CBSE School in Anekal</span>
      <h1>Empowering Minds,<br><em>Nurturing Talents.</em></h1>
      <p>Rishi Public School is a CBSE-affiliated school on Jigani–Anekal Road, Vinayaka Nagar. Through a holistic approach, we nurture every child's intellectual, emotional and social growth in a safe and caring campus.</p>
      <div class="ctas">
        <a href="admissions.html#enquire" class="btn btn-red">Apply for <?= e(setting('admission_year')) ?> →</a>
        <a href="<?= e(tel(setting('phone1'))) ?>" class="btn btn-ghost">📞 Call <?= e(phone_fmt(setting('phone1'))) ?></a>
      </div>
      <div class="badge-row">
        <div><i>✓</i>CBSE Curriculum</div><div><i>✓</i>Digital Classrooms</div><div><i>✓</i>CCTV-Secured Campus</div><div><i>✓</i>School Bus</div>
      </div>
    </div>
    <div class="hero-art" aria-hidden="true">
      <div class="ring"></div>
      <div class="disc"><img src="images/emblem.png" alt=""></div>
      <div class="float f1"><b><?= e(setting('years_excellence', '9')) ?>+</b>Years of<br>Excellence</div>
      <div class="float f2"><b>50+</b>Dedicated<br>Educators</div>
      <div class="float f3">🎓 Nursery to Grade X</div>
    </div>
  </div>
  <svg class="wave" viewBox="0 0 1440 90" preserveAspectRatio="none"><path fill="#fff" d="M0 60 C240 100 480 10 720 40 C960 70 1200 90 1440 40 L1440 90 L0 90Z"/></svg>
</section>

<section class="stats"><div class="wrap"><div class="grid reveal">
  <div class="stat"><b><?= e(setting('years_excellence', '9')) ?>+</b><span>Years of Excellence</span></div>
  <div class="stat"><b>50+</b><span>Dedicated Educators</span></div>
  <div class="stat"><b>CBSE</b><span>Affiliated, New Delhi</span></div>
  <div class="stat"><b>15 km</b><span>School Bus Coverage</span></div>
</div></div></section>

<section><div class="wrap split">
  <div class="photo wide reveal"><img src="images/home-campus.jpg" alt="Happy learners at Rishi – Rishi Public School, Anekal" loading="lazy"><span class="cap">😊 Happy learners at Rishi</span></div>
  <div class="reveal">
    <span class="eyebrow">Welcome to Rishi</span>
    <h2>A leading CBSE school in Anekal, built around the whole child</h2>
    <p class="lead">We believe education is more than marks. Our aim is to raise responsible, hardworking young people with strong values who are proud of who they are, balancing academics with life skills and plenty of room to discover their talents.</p>
    <div class="grid2 mt" style="margin-top:1.6rem">
      <div class="value"><div class="dot" style="background:var(--red)">😊</div><div><h4>Happiness</h4><p>A joyful, positive place to learn.</p></div></div>
      <div class="value"><div class="dot" style="background:var(--blue)">💡</div><div><h4>Wisdom over Knowledge</h4><p>Understanding, not just memorising.</p></div></div>
      <div class="value"><div class="dot" style="background:var(--green)">🌱</div><div><h4>Independent Individuals</h4><p>Confident, self-driven learners.</p></div></div>
      <div class="value"><div class="dot" style="background:var(--purple)">🤝</div><div><h4>Mutual Respect</h4><p>Between students, teachers and parents.</p></div></div>
    </div>
    <div class="ctas" style="margin-top:1.6rem"><a href="about-school.html" class="btn btn-blue">About Our School →</a></div>
  </div>
</div></section>

<section class="bg-sky"><div class="wrap center">
  <span class="eyebrow">Academics</span>
  <h2>Learning that grows with your child</h2>
  <p class="lead">CBSE curriculum aligned with NEP, balancing academics, co-curricular activities and life skills at every stage.</p>
  <div class="grid3 mt" style="text-align:left">
    <a href="pre-school.html" class="acard reveal" style="--c:var(--green)"><div class="ico">🧸</div><h3>Pre-School</h3><span class="grades">Nursery · LKG · UKG</span><p>Play-based, sensory learning that builds language, numbers, motor skills and confidence.</p><span class="more">Explore Pre-School →</span></a>
    <a href="primary-school.html" class="acard reveal" style="--c:var(--blue)"><div class="ico">📘</div><h3>Primary School</h3><span class="grades">Grades 1 – 5</span><p>Strong reading, writing and maths foundations through a STREAM-based curriculum.</p><span class="more">Explore Primary →</span></a>
    <a href="middle-school.html" class="acard reveal" style="--c:var(--red)"><div class="ico">🔬</div><h3>Middle School</h3><span class="grades">Grades 6 – 10</span><p>Experiential learning, critical thinking and guidance through the board years.</p><span class="more">Explore Middle School →</span></a>
  </div>
</div></section>

<section><div class="wrap">
  <div class="center"><span class="eyebrow">Why Parents Choose Rishi</span><h2>Everything a growing learner needs</h2></div>
  <div class="grid4 mt">
    <div class="fac reveal"><div class="ic" style="background:#eaf0ff">🖥️</div><h4>Digital Classrooms</h4><p>Smart boards that make lessons visual and interactive.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#ffeef0">🛡️</div><h4>Safe Campus</h4><p>Single monitored entrance, CCTV and visitor ID checks.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#e9f7ee">🚌</div><h4>School Bus</h4><p>Routes within 15 km with trained drivers and a matron on board.</p></div>
    <div class="fac reveal"><div class="ic" style="background:#f6e9f8">🧑‍🏫</div><h4>Personal Attention</h4><p>Special educators and counsellors with individual learning plans.</p></div>
  </div>
  <div class="center" style="margin-top:2rem"><a href="facilities.html" class="btn btn-outline">View All Facilities</a></div>
</div></section>

<section class="dark"><div class="wrap center">
  <span class="eyebrow">Beyond the Classroom</span>
  <h2>Every talent gets a stage</h2>
  <p class="lead">Sports, arts and clubs build teamwork, leadership and confidence.</p>
  <div class="chips">
    <div class="chip"><span>🏏</span>Sports</div><div class="chip"><span>🎵</span>Music</div><div class="chip"><span>💃</span>Dance</div>
    <div class="chip"><span>🎭</span>Drama</div><div class="chip"><span>🎨</span>Art</div><div class="chip"><span>🤖</span>Robotics Club</div>
    <div class="chip"><span>🎤</span>Debate Club</div><div class="chip"><span>🧪</span>Science Club</div>
  </div>
</div></section>

<section><div class="wrap center">
  <span class="eyebrow">Life at Rishi</span>
  <h2>A glimpse of our school</h2>
  <p class="lead">Classrooms, sports, celebrations and trips: moments from everyday life on campus.</p>
  <?= gallery_strip(9) ?>
  <div style="margin-top:2rem"><a href="gallery.html" class="btn btn-outline">View Full Gallery →</a></div>
</div></section>

<section class="bg-sky"><div class="wrap split top">
  <div class="reveal">
    <span class="eyebrow">Admissions <?= e(setting('admission_year')) ?></span>
    <h2>Joining Rishi is simple</h2>
    <p class="lead">Admissions are open from Nursery to Grade IX.</p>
    <div class="steps">
      <div class="step"><div><h4>Apply / Enquire</h4><p>Fill the enquiry form, call <?= e(phone_fmt(setting('phone1'))) ?> or message us on WhatsApp.</p></div></div>
      <div class="step"><div><h4>Campus Visit &amp; Interaction</h4><p>Parents and child meet the Principal/Coordinator. Bring original documents.</p></div></div>
      <div class="step"><div><h4>Entrance Test (Grade 6+)</h4><p>English, Maths, Science and 2nd language, 100 marks.</p></div></div>
      <div class="step"><div><h4>Enrol</h4><p>Submit the enrolment form and admission fee to confirm the seat.</p></div></div>
    </div>
    <div class="ctas"><a href="admissions.html" class="btn btn-blue">Full Admission Details →</a></div>
  </div>
  <?= enquiry_form('Admission Enquiry', 'Share a few details and our admissions team will call you back.', true, basename($_SERVER["SCRIPT_NAME"], ".php")) ?>
</div></section>

<section class="bg-cream"><div class="wrap center">
  <span class="eyebrow">Neighbourhoods We Serve</span>
  <h2>Trusted by families across Anekal taluk</h2>
  <p class="lead">Conveniently located on Jigani–Anekal Road, within easy reach of:</p>
  <div class="area-list"><span>Anekal Town</span><span>Vinayaka Nagar</span><span>Jigani Road</span><span>Chandapura</span><span>Marsur</span><span>Hennagara</span><span>Hebbagodi</span><span>Bommasandra</span><span>Attibele</span><span>Hulimangala</span><span>Kammasandra</span><span>Dommasandra</span></div>
</div></section>

<?= news_home_section() ?>
<?= testimonials_section() ?>

<section><div class="wrap center">
  <span class="eyebrow">FAQ</span>
  <h2>Questions parents often ask</h2>
  <div class="faq-list">
    <details><summary>Which board is Rishi Public School affiliated to?</summary><p>The school is affiliated to the Central Board of Secondary Education (CBSE), New Delhi, and follows the CBSE curriculum aligned with the National Education Policy (NEP).</p></details>
    <details><summary>Which classes are admissions open for in <?= e(setting('admission_year')) ?>?</summary><p>Admissions are open from Nursery to Grade IX. Call <?= e(phone_fmt(setting('phone1'))) ?> to check seat availability.</p></details>
    <details><summary>What is the minimum age for Nursery and Grade 1?</summary><p>Nursery: 3 years, LKG: 4 years, UKG: 5 years and Grade 1: 6 years. See <a href="admissions.html#age-eligibility" style="color:var(--blue);font-weight:800">Age Eligibility</a> for details.</p></details>
    <details><summary>Is school transport available?</summary><p>Yes. Buses serve areas within a 15 km radius for students from Nursery to Class IX, subject to seat availability. A matron travels on every trip.</p></details>
    <details><summary>What activities are offered besides academics?</summary><p>Sports, music, dance, drama, art, and robotics, debate and science clubs, along with competitions, excursions and cultural events.</p></details>
    <details><summary>What are the office hours?</summary><p>Monday to Friday 9:00 AM – 3:00 PM and Saturday 9:00 AM – 12:00 PM. A prior appointment reduces waiting time.</p></details>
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
