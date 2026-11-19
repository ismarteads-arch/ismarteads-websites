<?php require_once __DIR__ . '/app/bootstrap.php';  ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?= seo_head('admissions', json_decode('{"title": "Admissions {year} | Rishi Public School, Anekal – CBSE", "description": "Admissions open {year} at Rishi Public School, Anekal for Nursery to Grade IX. Selection process, age eligibility, documents required. Call 99006 47000."}', true)) ?>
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
  <ul class="menu" id="menu"><li><a href="index.html">Home</a></li><li class="has-sub"><button type="button" aria-expanded="false">About Us <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="about-school.html">About School</a></li><li><a href="academic-approach.html">Academic Approach</a></li><li><a href="facilities.html">Facilities</a></li><li><a href="child-safety.html">Child Safety</a></li><li><a href="mandatory-documents.html">Mandatory Documents</a></li><li><a href="rules-and-regulations.html">Rules & Regulations</a></li><li><a href="reviews.html">Parent Reviews</a></li></ul></li><li class="has-sub active"><button type="button" aria-expanded="false">Admissions <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="admissions.html#selection-process">Selection Process</a></li><li><a href="admissions.html#age-eligibility">Age Eligibility</a></li><li><a href="admissions.html#guidelines">Guidelines & Documents</a></li></ul></li><li class="has-sub"><button type="button" aria-expanded="false">Academics <svg class="caret" viewBox="0 0 10 10"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button><ul class="sub"><li><a href="pre-school.html">Pre-School</a></li><li><a href="primary-school.html">Primary School</a></li><li><a href="middle-school.html">Middle School</a></li></ul></li><li><a href="https://www.rishipublicschool.in/_files/ugd/ecd116_9b58f8e916bf40ac9f6e828894cee6fe.pdf" target="_blank" rel="noopener">Student Diary</a></li><li><a href="news-and-events.html">News &amp; Events</a></li><li><a href="gallery.html">Gallery</a></li><li><a href="contact.html">Contact</a></li><li><a href="admissions.html#enquire" class="btn btn-red">Apply Now</a></li></ul>
</div></header>
<main id="main">
<section class="page-hero"><div class="wrap">
  <div class="crumbs"><a href="index.html">Home</a><span>›</span>Admissions</div>
  <h1>Admissions <?= e(setting('admission_year')) ?></h1>
  <p>Admissions are open from Nursery to Grade IX. Here's everything you need to know.</p>
</div></section>
<section><div class="wrap split top">
  <div>
    <div id="selection-process" class="reveal" style="scroll-margin-top:120px">
      <span class="eyebrow">Selection Process</span>
      <h2>Nursery to Grade 5</h2>
      <div class="steps">
        <div class="step"><div><h4>Apply</h4><p>Submit an enquiry online or collect the application form from the school office.</p></div></div>
        <div class="step"><div><h4>Submit Application</h4><p>Hand in the filled form with documents on the interaction day.</p></div></div>
        <div class="step"><div><h4>Interaction</h4><p>Parents and child meet the Principal/Coordinator. Please bring original documents.</p></div></div>
        <div class="step"><div><h4>Enrolment</h4><p>Submit the enrolment form and admission fee. Admission is confirmed after the Principal's approval and fee payment. Tuition fee details are shared afterwards.</p></div></div>
      </div>
      <h2 style="margin-top:2.6rem">Grade 6 and above</h2>
      <p class="lead">Same process as above, plus an entrance test before enrolment.</p>
      <div class="table-wrap" style="margin-top:1.2rem"><table>
        <tr><th>Entrance Test</th><th>Details</th></tr>
        <tr><td><b>Subjects</b></td><td>English, Mathematics, Science and 2nd Language</td></tr>
        <tr><td><b>Marks</b></td><td>100</td></tr>
        <tr><td><b>Duration</b></td><td>3 hours, on a scheduled date</td></tr>
        <tr><td><b>Syllabus</b></td><td>Available from the school office</td></tr>
      </table></div>
      <div class="note"><span>⚠️</span><span><b>Please note:</b> Submitting an application does not confirm admission. A campus visit by parents and child is mandatory.</span></div>
    </div>

    <div id="age-eligibility" class="reveal" style="margin-top:4rem;scroll-margin-top:120px">
      <span class="eyebrow">Age Eligibility</span>
      <h2>Minimum age for admission</h2>
      <p class="lead">Age is calculated as on 1st June of the academic year.</p>
      <div class="table-wrap" style="margin-top:1.2rem"><table>
        <tr><th>Class</th><th>Minimum Age</th></tr>
        <tr><td><b>Nursery</b></td><td>3 years</td></tr>
        <tr><td><b>LKG</b></td><td>4 years</td></tr>
        <tr><td><b>UKG</b></td><td>5 years</td></tr>
        <tr><td><b>Grade 1</b></td><td>6 years</td></tr>
      </table></div>
    </div>
  </div>
  <?= enquiry_form('Admission Enquiry', 'Share a few details and our admissions team will call you back.', true, basename($_SERVER["SCRIPT_NAME"], ".php")) ?>
</div></section>

<section class="bg-sky" id="guidelines" style="scroll-margin-top:100px"><div class="wrap">
  <div class="center"><span class="eyebrow">Guidelines</span><h2>Documents required</h2><p class="lead">Keep these ready to make your admission quick and smooth.</p></div>
  <div class="grid3 mt">
    <div class="panel accent reveal"><h3>At Registration</h3><ul class="ticks" style="--c:var(--blue)"><li>Filled application form</li><li>4 passport-size photos of the child</li><li>Child's birth certificate (copy)</li><li>Child's Aadhaar card (copy)</li><li>2 passport-size photos of each parent</li><li>Parents' / guardian's Aadhaar card (copies)</li></ul></div>
    <div class="panel accent reveal" style="border-top-color:var(--red)"><h3>Supporting Documents</h3><ul class="ticks" style="--c:var(--red)"><li>Residential address proof (copy)</li><li>Vaccination chart – Nursery to Std I</li><li>Previous report card – Class II to X</li><li>Caste certificate, if applicable</li><li>Parent's highest qualification certificate</li><li>PAN card, if applicable</li></ul></div>
    <div class="panel accent reveal" style="border-top-color:var(--green)"><h3>To Complete Admission</h3><ul class="ticks" style="--c:var(--green)"><li>Original Transfer Certificate (TC) from previous school</li><li>Student's SATS / STS ID from previous school</li></ul>
      <div class="note" style="margin-top:1.4rem"><span>🕘</span><span><b>Office hours:</b> Mon–Fri 9 AM–3 PM, Sat 9 AM–12 PM. Book an appointment to avoid waiting.</span></div></div>
  </div>
</div></section>

<section><div class="wrap center">
  <span class="eyebrow">Admission FAQ</span>
  <h2>Common questions</h2>
  <div class="faq-list">
    <details><summary>Up to which class are admissions open?</summary><p>Admissions for <?= e(setting('admission_year')) ?> are open from Nursery to Grade IX, subject to seat availability.</p></details>
    <details><summary>Is there an entrance test?</summary><p>Students seeking Grade 6 and above take a 100-mark entrance test (English, Maths, Science and 2nd language). Nursery to Grade 5 have an interaction only.</p></details>
    <details><summary>Where can I see the fee structure?</summary><p>The admission fee is paid at enrolment; tuition fee details are shared by the office. The approved fee structure is listed under <a href="mandatory-documents.html" style="color:var(--blue);font-weight:800">Mandatory Documents</a>.</p></details>
    <details><summary>Is transport available for new students?</summary><p>Yes, for Nursery to Class IX within a 15 km radius, depending on seat availability on the route.</p></details>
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
