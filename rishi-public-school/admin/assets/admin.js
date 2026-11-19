/* Rishi Public School – admin helpers */
(function () {
  // confirm destructive buttons
  document.querySelectorAll('[data-confirm]').forEach(function (b) {
    b.addEventListener('click', function (e) { if (!confirm(b.getAttribute('data-confirm'))) e.preventDefault(); });
  });
  document.querySelectorAll('[data-confirm-bulk]').forEach(function (b) {
    b.addEventListener('click', function (e) {
      var f = b.form, sel = f.querySelector('select[name=bulk]');
      var n = f.querySelectorAll('input[name="ids[]"]:checked').length;
      if (!n) { alert('Select at least one item first.'); e.preventDefault(); return; }
      if (!sel.value) { alert('Choose an action.'); e.preventDefault(); return; }
      if (sel.value === 'delete' && !confirm('Delete ' + n + ' item(s) permanently?')) e.preventDefault();
    });
  });
  // select all
  document.querySelectorAll('[data-check-all]').forEach(function (c) {
    c.addEventListener('change', function () { c.form.querySelectorAll('input[name="ids[]"]').forEach(function (x) { x.checked = c.checked; }); });
  });
  // SEO counters + live Google preview
  document.querySelectorAll('.counter').forEach(function (s) {
    var el = document.getElementById(s.getAttribute('data-for')), min = +s.getAttribute('data-min'), max = +s.getAttribute('data-max');
    function upd() { var n = el.value.length; s.textContent = n + ' chars'; s.style.color = n === 0 ? '#b4121c' : (n < min || n > max ? '#8a5a00' : '#1e7a2a'); }
    el.addEventListener('input', upd); upd();
  });
  var t = document.getElementById('t'), d = document.getElementById('d'), pt = document.getElementById('pt'), pd = document.getElementById('pd');
  if (t && pt) {
    var cut = function (s, n) { return s.length > n ? s.slice(0, n - 1) + '…' : s; };
    var y = (document.getElementById('seoYear') || {dataset:{}}).dataset.year || '';
    var yy = function (s) { return y ? s.split('{year}').join(y) : s; };
    var sync = function () { pt.textContent = cut(yy(t.value) || 'Page title', 62); pd.textContent = cut(yy(d.value) || 'Add a description to control the text Google shows.', 160); };
    t.addEventListener('input', sync); d.addEventListener('input', sync); sync();
  }
  // drag & drop upload hint
  document.querySelectorAll('.drop').forEach(function (z) {
    var inp = z.querySelector('input'), span = z.querySelector('span');
    ['dragenter', 'dragover'].forEach(function (ev) { z.addEventListener(ev, function () { z.classList.add('over'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { z.addEventListener(ev, function () { z.classList.remove('over'); }); });
    inp.addEventListener('change', function () { if (inp.files.length) span.innerHTML = '<b>' + inp.files.length + ' photo(s) selected</b><br><small>Click Upload to add them</small>'; });
  });
})();
