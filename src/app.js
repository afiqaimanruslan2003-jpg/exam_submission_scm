(function () {
  // Toasts: success fades after 5s, errors stay until dismissed
  document.querySelectorAll('[data-toast]').forEach(function (t) {
    t.querySelector('[data-dismiss]').onclick = function () { t.remove(); };
    if (!t.classList.contains('err')) setTimeout(function () { t.remove(); }, 5000);
  });

  // Confirmation dialog for delete / accept / reject
  var dlg = document.getElementById('confirm');
  document.querySelectorAll('form.js-confirm').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!dlg || !dlg.showModal) return;           // no dialog support: submit normally
      e.preventDefault();
      document.getElementById('cf-title').textContent = f.dataset.title;
      document.getElementById('cf-msg').textContent = f.dataset.msg;
      var ok = document.getElementById('cf-ok');
      ok.textContent = f.dataset.ok;
      ok.className = 'btn' + (f.dataset.tone === 'danger' ? ' danger' : '');
      dlg.returnValue = '';
      dlg.onclose = function () { if (dlg.returnValue === 'ok') f.submit(); };
      dlg.showModal();
    });
  });

  // Filter + search on the records table
  var table = document.getElementById('rec');
  if (table) {
    var status = '', q = '';
    var rows = table.querySelectorAll('tbody tr');
    var none = document.getElementById('no-match');
    var apply = function () {
      var shown = 0;
      rows.forEach(function (r) {
        var ok = (!status || r.dataset.status === status) && (!q || r.textContent.toLowerCase().indexOf(q) > -1);
        r.hidden = !ok; if (ok) shown++;
      });
      none.hidden = shown > 0; table.parentNode.hidden = shown === 0;
    };
    document.querySelectorAll('[data-filter]').forEach(function (b) {
      b.onclick = function () {
        document.querySelectorAll('[data-filter]').forEach(function (x) { x.setAttribute('aria-pressed', 'false'); });
        b.setAttribute('aria-pressed', 'true'); status = b.dataset.filter; apply();
      };
    });
    document.getElementById('q').addEventListener('input', function (e) { q = e.target.value.trim().toLowerCase(); apply(); });
  }

  // Login: show/hide password + caps lock warning
  var pwBtn = document.querySelector('[data-toggle-pw]');
  if (pwBtn) {
    var pw = document.getElementById('password');
    pwBtn.onclick = function () {
      var show = pw.type === 'password'; pw.type = show ? 'text' : 'password'; pwBtn.textContent = show ? 'Hide' : 'Show';
    };
    pw.addEventListener('keyup', function (e) {
      document.querySelector('.caps').hidden = !(e.getModifierState && e.getModifierState('CapsLock'));
    });
  }

  // Form helpers
  var up = document.querySelector('[data-upper]');
  if (up) up.addEventListener('input', function () { up.value = up.value.toUpperCase(); });

  var cnt = document.querySelector('[data-count]');
  if (cnt) {
    var h = document.getElementById(cnt.id + '-h'), base = h.textContent;
    var upd = function () { h.textContent = base + ' (' + cnt.value.length + '/' + cnt.dataset.count + ')'; };
    cnt.addEventListener('input', upd); upd();
  }

  var gen = document.querySelector('[data-gen-ref]');
  if (gen) gen.onclick = function () {
    var r = document.getElementById('submission_ref');
    r.value = 'SUB-' + new Date().getFullYear() + '-' + String(Math.floor(Math.random() * 9000) + 1000);
    r.focus();
  };

  // Prevent double submits and move focus to the first problem
  document.querySelectorAll('form button[data-busy]').forEach(function (b) {
    b.form.addEventListener('submit', function () { b.disabled = true; b.textContent = b.dataset.busy; });
  });
  var first = document.querySelector('[aria-invalid="true"]');
  if (first) first.focus();
})();
