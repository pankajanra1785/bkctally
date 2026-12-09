function qs(sel, ctx) { return (ctx || document).querySelector(sel); }
function qsa(sel, ctx) { return Array.from((ctx || document).querySelectorAll(sel)); }

document.addEventListener('DOMContentLoaded', function () {
  qsa('.section-bar').forEach(function (bar) {
    bar.addEventListener('click', function () {
      var body = bar.nextElementSibling;
      if (body && body.classList.contains('section-body')) {
        body.classList.toggle('collapsed');
        var chev = bar.querySelector('.chev');
        if (chev) chev.textContent = body.classList.contains('collapsed') ? '▾' : '▴';
      }
    });
  });

  qsa('[data-modal]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      var id = btn.getAttribute('data-modal');
      var m = qs('#' + id);
      if (m) m.classList.add('show');
    });
  });
  qsa('.modal-backdrop .close, [data-close-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var m = btn.closest('.modal-backdrop');
      if (m) m.classList.remove('show');
    });
  });
  qsa('.modal-backdrop').forEach(function (bd) {
    bd.addEventListener('click', function (e) {
      if (e.target === bd) bd.classList.remove('show');
    });
  });

  var officeSame = qs('#office_same_as_permanent');
  if (officeSame) {
    var syncOffice = function () {
      var disabled = officeSame.checked;
      ['office_address', 'office_pincode', 'office_state', 'office_city'].forEach(function (id) {
        var el = qs('#' + id);
        if (!el) return;
        el.disabled = disabled;
        if (disabled) {
          var src = id.replace('office_', 'permanent_');
          var s = qs('#' + src);
          if (s) el.value = s.value;
        }
      });
    };
    officeSame.addEventListener('change', syncOffice);
    syncOffice();
  }

  qsa('[data-countdown]').forEach(function (el) {
    var end = new Date(el.getAttribute('data-countdown')).getTime();
    var tick = function () {
      var now = Date.now();
      var diff = Math.max(0, end - now);
      if (diff <= 0) {
        el.textContent = 'Ended';
        return;
      }
      var s = Math.floor(diff / 1000);
      var d = Math.floor(s / 86400); s %= 86400;
      var h = Math.floor(s / 3600); s %= 3600;
      var m = Math.floor(s / 60); s %= 60;
      el.textContent = (d > 0 ? d + 'd ' : '') +
        String(h).padStart(2, '0') + 'h ' +
        String(m).padStart(2, '0') + 'm ' +
        String(s).padStart(2, '0') + 's';
      requestAnimationFrame(function () { setTimeout(tick, 250); });
    };
    tick();
  });

  // Clickable table rows → open detail page
  qsa('tr.row-clickable[data-href]').forEach(function (row) {
    row.style.cursor = 'pointer';
    row.addEventListener('click', function (e) {
      if (e.target.closest('a, button, input, select, textarea, label, form')) return;
      var href = row.getAttribute('data-href');
      if (href) window.location.href = href;
    });
  });

  // LMS / admin nav dropdown
  qsa('.nav-dropdown').forEach(function (dd) {
    var btn = dd.querySelector('.nav-drop-btn');
    if (!btn) return;
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      qsa('.nav-dropdown.open').forEach(function (o) {
        if (o !== dd) o.classList.remove('open');
      });
      dd.classList.toggle('open');
    });
  });
  document.addEventListener('click', function () {
    qsa('.nav-dropdown.open').forEach(function (o) { o.classList.remove('open'); });
  });
});

function confirmDelete(msg) {
  return confirm(msg || 'Are you sure?');
}
