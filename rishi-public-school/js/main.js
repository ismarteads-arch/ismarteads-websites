/* Rishi Public School — site script */
(function () {
  var WA_NUMBER = '919900647000';

  // mobile menu
  var burger = document.getElementById('burger');
  var menu = document.getElementById('menu');
  if (burger && menu) {
    burger.addEventListener('click', function () {
      var open = menu.classList.toggle('open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  // dropdown toggles (tap on mobile)
  document.querySelectorAll('.has-sub > button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var li = btn.parentElement;
      var open = li.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  // reveal on scroll
  var els = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.1 });
    els.forEach(function (el) { io.observe(el); });
  } else {
    els.forEach(function (el) { el.classList.add('in'); });
  }

  // photo slots: show a real photo only if the file exists
  document.querySelectorAll('.photo[data-img]').forEach(function (box) {
    var src = box.getAttribute('data-img');
    var img = new Image();
    img.onload = function () {
      var d = document.createElement('div');
      d.className = 'ph-img';
      d.style.backgroundImage = 'url(' + src + ')';
      box.insertBefore(d, box.firstChild);
      box.classList.add('has-img');
    };
    img.src = src;
  });

  // remember campaign parameters (utm_*) for the enquiry form
  try {
    var qs = new URLSearchParams(location.search);
    ['utm_source', 'utm_medium', 'utm_campaign'].forEach(function (k) { if (qs.get(k)) sessionStorage.setItem(k, qs.get(k)); });
  } catch (e) {}

  function postForm(url, fd) {
    return fetch(url, { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json().then(function (j) { j._status = r.status; return j; }); });
  }

  // enquiry forms -> saved as leads in the admin panel (falls back to WhatsApp)
  document.querySelectorAll('form.enq').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var q = function (n) { var el = f.querySelector('[name="' + n + '"]'); return el ? el.value.trim() : ''; };
      var err = f.querySelector('.err'), btn = f.querySelector('button[type=submit]');
      var name = q('parent'), phone = q('phone').replace(/\D/g, ''), grade = q('grade');
      if (!name) { err.textContent = 'Please enter your name.'; return; }
      if (!/^[6-9]\d{9}$/.test(phone)) { err.textContent = 'Please enter a valid 10-digit mobile number.'; return; }
      if (!grade) { err.textContent = 'Please select the class you are seeking.'; return; }
      err.textContent = '';
      var lines = ['*Admission Enquiry*', 'Parent: ' + name, 'Mobile: ' + phone];
      if (q('child')) lines.push('Child: ' + q('child'));
      lines.push('Class: ' + grade);
      if (q('area')) lines.push('Locality: ' + q('area'));
      if (q('message')) lines.push('Message: ' + q('message'));
      var card = f.closest('.form-card'), wa = card.querySelector('.wa-send');
      var waNum = f.getAttribute('data-wa') || '919900647000';
      wa.href = 'https://wa.me/' + waNum + '?text=' + encodeURIComponent(lines.join('\n'));
      if (f.getAttribute('data-redirect') === '0') wa.style.display = 'none';
      var fd = new FormData(f);
      try { ['utm_source', 'utm_medium', 'utm_campaign'].forEach(function (k) { var v = sessionStorage.getItem(k); if (v) fd.append(k, v); }); } catch (x) {}
      btn.disabled = true; btn.textContent = 'Sending…';
      postForm('api/lead.php', fd).then(function (j) {
        if (j.ok) {
          card.querySelector('.form-body').style.display = 'none';
          card.querySelector('.done').style.display = 'block';
          if (window.gtag) gtag('event', 'generate_lead', { form: 'admission_enquiry', grade: grade });
          if (window.fbq) fbq('track', 'Lead');
          if (window.dataLayer) dataLayer.push({ event: 'lead_submitted', grade: grade });
        } else { err.textContent = j.error || 'Something went wrong. Please call us.'; }
      }).catch(function () {
        // backend unreachable: let the parent send it on WhatsApp instead
        card.querySelector('.form-body').style.display = 'none';
        card.querySelector('.done').style.display = 'block';
        wa.style.display = '';
      }).finally(function () { btn.disabled = false; btn.textContent = 'Submit Enquiry →'; });
    });
  });

  // parent review form
  document.querySelectorAll('form.rev-form').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var err = f.querySelector('.err'), btn = f.querySelector('button[type=submit]');
      var v = function (n) { return (f.querySelector('[name="' + n + '"]') || {}).value || ''; };
      if (!v('name').trim() || !v('relation').trim()) { err.textContent = 'Please enter your name and relation to the school.'; return; }
      if (v('content').trim().length < 15) { err.textContent = 'Please write a few more words about your experience.'; return; }
      err.textContent = ''; btn.disabled = true; btn.textContent = 'Sending…';
      postForm('api/review.php', new FormData(f)).then(function (j) {
        if (j.ok) { var c = f.closest('.form-card'); c.querySelector('.form-body').style.display = 'none'; c.querySelector('.done').style.display = 'block'; }
        else err.textContent = j.error || 'Something went wrong. Please try again.';
      }).catch(function () { err.textContent = 'Could not send right now. Please try again later.'; })
        .finally(function () { btn.disabled = false; btn.textContent = 'Submit Review →'; });
    });
  });

  // footer year
  var y = document.getElementById('year');
  if (y) y.textContent = new Date().getFullYear();
})();

/* gallery filters + lightbox */
(function () {
  var filters = document.querySelectorAll('.filters button');
  var items = [].slice.call(document.querySelectorAll('[data-lb]'));
  filters.forEach(function (b) {
    b.addEventListener('click', function () {
      filters.forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');
      var c = b.getAttribute('data-cat');
      items.forEach(function (a) { a.classList.toggle('hide', c !== 'all' && a.getAttribute('data-cat') !== c); });
    });
  });
  if (!items.length) return;
  var lb = document.createElement('div');
  lb.className = 'lightbox';
  lb.innerHTML = '<button class="lb-close" aria-label="Close">✕</button><button class="lb-prev" aria-label="Previous">‹</button><img alt=""><button class="lb-next" aria-label="Next">›</button>';
  document.body.appendChild(lb);
  var img = lb.querySelector('img'), cur = 0;
  function visible() { return items.filter(function (a) { return !a.classList.contains('hide'); }); }
  function show(i) { var v = visible(); cur = (i + v.length) % v.length; img.src = v[cur].getAttribute('href'); img.alt = v[cur].querySelector('img').alt; lb.classList.add('open'); }
  items.forEach(function (a) { a.addEventListener('click', function (e) { e.preventDefault(); show(visible().indexOf(a)); }); });
  lb.querySelector('.lb-close').onclick = function () { lb.classList.remove('open'); };
  lb.querySelector('.lb-prev').onclick = function () { show(cur - 1); };
  lb.querySelector('.lb-next').onclick = function () { show(cur + 1); };
  lb.addEventListener('click', function (e) { if (e.target === lb) lb.classList.remove('open'); });
  document.addEventListener('keydown', function (e) {
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') lb.classList.remove('open');
    if (e.key === 'ArrowLeft') show(cur - 1);
    if (e.key === 'ArrowRight') show(cur + 1);
  });
})();

/* news type filter */
(function () {
  var bar = document.querySelector('[data-news-filter]');
  if (!bar) return;
  var btns = bar.querySelectorAll('button'), cards = document.querySelectorAll('.news-grid .event');
  btns.forEach(function (b) {
    b.addEventListener('click', function () {
      btns.forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');
      var c = b.getAttribute('data-cat');
      cards.forEach(function (el) { el.classList.toggle('hide', c !== 'all' && el.getAttribute('data-type') !== c); });
    });
  });
})();

/* announcement bar: show unless this exact message was dismissed */
(function () {
  var bar = document.getElementById('annBar');
  if (!bar) return;
  var key = 'rps-ann-' + bar.getAttribute('data-ann'), closed = false;
  try { closed = localStorage.getItem(key) === '1'; } catch (e) {}
  if (closed) bar.hidden = true;
  var x = bar.querySelector('[data-ann-close]');
  if (x) x.addEventListener('click', function () { bar.hidden = true; try { localStorage.setItem(key, '1'); } catch (e) {} });
})();
