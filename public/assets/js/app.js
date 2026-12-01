// Küçük etkileşimler. Site JavaScript olmadan da çalışır; bunlar yalnızca deneyimi iyileştirir.
(function () {
  // Kaydırınca header alt çizgisi
  var header = document.querySelector('.header');
  if (header) {
    var onScroll = function () { header.classList.toggle('scrolled', window.scrollY > 8); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // Mobil menü
  var btn = document.querySelector('.menu-btn');
  var nav = document.getElementById('nav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var open = !nav.classList.contains('open');
      nav.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', String(open));
    });
  }

  // Proje platform filtresi
  document.querySelectorAll('[data-filter-for]').forEach(function (group) {
    var grid = document.getElementById(group.getAttribute('data-filter-for'));
    var empty = grid && grid.parentNode.querySelector('[data-empty]');
    if (!grid) return;
    group.addEventListener('click', function (e) {
      var b = e.target.closest('button[data-filter]');
      if (!b) return;
      var f = b.getAttribute('data-filter');
      group.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      var shown = 0;
      grid.querySelectorAll('[data-platforms]').forEach(function (card) {
        var ok = f === 'Tümü' || card.getAttribute('data-platforms').split(' ').indexOf(f) !== -1;
        card.hidden = !ok;
        if (ok) shown++;
      });
      grid.hidden = shown === 0;
      if (empty) empty.hidden = shown !== 0;
    });
  });

  // Form gönderilirken butonu kilitle (çift gönderimi önler)
  document.querySelectorAll('.contact form').forEach(function (form) {
    form.addEventListener('submit', function () {
      var submit = form.querySelector('[type=submit]');
      if (submit) { submit.disabled = true; submit.textContent = 'Gönderiliyor…'; }
    });
  });
})();
