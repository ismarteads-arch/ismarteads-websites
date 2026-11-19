<?php require_once __DIR__ . '/app/bootstrap.php';  ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?= seo_head('about-school', json_decode('{"title": "About Us | Rishi Public School, Anekal – CBSE School", "description": "Learn about Rishi Public School, a CBSE school in Vinayaka Nagar, Anekal: our vision, mission, core values and principal\'s message."}', true)) ?>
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
  <ul class="menu" id="menu"><li><a href="index.html">Home</a></li><li class="has-sub active"><button type="button" aria-expanded="false">About Us <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="about-school.html" class="current">About School</a></li><li><a href="academic-approach.html">Academic Approach</a></li><li><a href="facilities.html">Facilities</a></li><li><a href="child-safety.html">Child Safety</a></li><li><a href="mandatory-documents.html">Mandatory Documents</a></li><li><a href="rules-and-regulations.html">Rules & Regulations</a></li><li><a href="reviews.html">Parent Reviews</a></li></ul></li><li class="has-sub"><button type="button" aria-expanded="false">Admissions <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="admissions.html#selection-process">Selection Process</a></li><li><a href="admissions.html#age-eligibility">Age Eligibility</a></li><li><a href="admissions.html#guidelines">Guidelines & Documents</a></li></ul></li><li class="has-sub"><button type="button" aria-expanded="false">Academics <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="pre-school.html">Pre-School</a></li><li><a href="primary-school.html">Primary School</a></li><li><a href="middle-school.html">Middle School</a></li></ul></li><li><a href="https://www.rishipublicschool.in/_files/ugd/ecd116_9b58f8e916bf40ac9f6e828894cee6fe.pdf" target="_blank" rel="noopener">Student Diary</a></li><li><a href="news-and-events.html">News &amp; Events</a></li><li><a href="gallery.html">Gallery</a></li><li><a href="contact.html">Contact</a></li><li><a href="admissions.html#enquire" class="btn btn-red">Apply Now</a></li></ul>
</div></header>
<main id="main">
<section class="page-hero"><div class="wrap">
  <div class="crumbs"><a href="index.html">Home</a><span>›</span>About Us<span>›</span>About School</div>
  <h1>About Our School</h1>
  <p>A community of empowered and diverse learners, prepared for academic, social and personal success.</p>
</div></section>
<section><div class="wrap split">
  <div class="reveal">
    <div class="logo-feature" style="margin-bottom:1.6rem"><img src="images/logo.png" alt="Rishi Public School – Affiliated to CBSE, New Delhi"></div><br>
    <span class="eyebrow">Who We Are</span>
    <h2>Rooted in values, ready for the world</h2>
    <p class="lead">Rishi Public School is a CBSE-affiliated school in Vinayaka Nagar, Anekal. For over <?= e(setting('years_excellence', '9')) ?> years we have helped children grow into responsible, dedicated and hardworking young adults who understand their environment and work to make it better.</p>
    <p class="lead">We use positive reinforcement and mutual respect between students and teachers to support both moral and intellectual growth. Our goal is to develop well-rounded, global-minded Indians who are proud of their identity.</p>
  </div>
  <div class="photo  reveal"><img src="images/about-school.jpg" alt="Our teaching team – Rishi Public School, Anekal" loading="lazy"><span class="cap">👩‍🏫 Our teaching team</span></div>
</div></section>

<section style="padding-top:0"><div class="wrap"><div class="panorama reveal"><img src="images/campus-panorama.jpg" alt="Rishi Public School campus building, Vinayaka Nagar, Anekal" loading="lazy"><span class="cap">🏫 Our campus on Jigani–Anekal Road</span></div></div></section>
<section class="bg-sky"><div class="wrap">
  <div class="grid2">
    <div class="panel accent reveal"><span class="eyebrow">Our Vision</span><h3>Empowered, diverse learners</h3><p class="lead" style="margin-top:.6rem">To prepare every student for academic, social and personal success, building a community of empowered and diverse learners.</p></div>
    <div class="panel accent reveal" style="border-top-color:var(--red)"><span class="eyebrow">Our Mission</span><h3>Responsible young citizens</h3><p class="lead" style="margin-top:.6rem">To build responsible, dedicated and hardworking young adults who understand their environment and strive to improve it.</p></div>
  </div>
</div></section>

<section><div class="wrap center">
  <span class="eyebrow">Core Values</span>
  <h2>What we stand for</h2>
  <div class="grid3 mt" style="text-align:left">
    <div class="acard reveal" style="--c:var(--gold)"><div class="ico">😊</div><h3>Happiness</h3><p style="margin-top:.5rem">Children learn best when they feel safe, valued and happy at school.</p></div>
    <div class="acard reveal" style="--c:var(--blue)"><div class="ico">💡</div><h3>Wisdom over Knowledge</h3><p style="margin-top:.5rem">We teach children to understand and apply what they learn, not just remember it.</p></div>
    <div class="acard reveal" style="--c:var(--green)"><div class="ico">🌱</div><h3>Independent Individuals</h3><p style="margin-top:.5rem">We encourage self-belief, initiative and the confidence to think for oneself.</p></div>
  </div>
</div></section>

<section class="bg-cream"><div class="wrap split">
  <div class="photo reveal" style="aspect-ratio:1;max-width:420px;justify-self:center;width:100%"><img src="images/principal.jpg" alt="Principal, Rishi Public School" loading="lazy"><span class="cap">Principal</span></div>
  <div class="reveal">
    <span class="eyebrow">Principal's Message</span>
    <h2>Education that builds character</h2>
    <p class="lead">Education should do more than prepare students for a job. It should shape moral and ethical values that guide them for life. At Rishi, discipline, self-control and respect for teachers are at the heart of everything we do.</p>
    <p class="lead">We see parents, students and staff as partners in each child's growth, and we warmly invite every parent to work with us in this journey.</p>
    <p style="margin-top:1.2rem;font-weight:800;color:var(--navy)">— Principal, Rishi Public School</p>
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
