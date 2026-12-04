(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Apparition douce des images au défilement
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.work-item, .g-item').forEach(function (el) {
      el.classList.add('reveal'); io.observe(el);
    });
  }

  // Index : grande image fixe à droite, change au survol
  var idx = document.querySelector('[data-index]');
  if (idx) {
    var list = idx.querySelector('.index-list');
    var rows = idx.querySelectorAll('.index-row[data-i]');
    var imgs = idx.querySelectorAll('.ip-img');
    var count = idx.querySelector('.ip-count');
    var activate = function (i) {
      rows.forEach(function (r) { r.classList.toggle('is-active', r.dataset.i === i); });
      imgs.forEach(function (im) {
        var on = im.dataset.i === i;
        if (on) im.loading = 'eager';
        im.classList.toggle('is-active', on);
      });
      if (count) count.textContent = String(parseInt(i, 10) + 1).padStart(2, '0');
    };
    rows.forEach(function (r) {
      r.addEventListener('mouseenter', function () { list.classList.add('is-hovering'); activate(r.dataset.i); });
      r.addEventListener('focus', function () { activate(r.dataset.i); });
    });
    list.addEventListener('mouseleave', function () { list.classList.remove('is-hovering'); });
    // Précharger les images après le premier affichage
    window.addEventListener('load', function () { imgs.forEach(function (im) { im.loading = 'eager'; }); });
  }

  // Vidéo : chargée seulement au clic (pas de cookies YouTube avant)
  document.querySelectorAll('.video-frame[data-yt]').forEach(function (box) {
    var btn = box.querySelector('.video-play');
    btn.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(box.dataset.yt) + '?autoplay=1&rel=0';
      f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
      f.allowFullscreen = true;
      f.title = 'Vidéo';
      box.innerHTML = ''; box.appendChild(f);
    });
  });

  // Visionneuse plein écran
  var lb = document.getElementById('lightbox');
  var items = Array.prototype.slice.call(document.querySelectorAll('.zoom'));
  if (!lb || !items.length) return;
  var img = lb.querySelector('img'), cap = lb.querySelector('figcaption'), count = lb.querySelector('.lb-count');
  var cur = 0, opener = null;
  function show(i) {
    cur = (i + items.length) % items.length;
    var it = items[cur];
    img.src = it.dataset.full; img.alt = it.dataset.caption || '';
    cap.textContent = it.dataset.caption || '';
    count.textContent = (cur + 1) + ' / ' + items.length;
  }
  function open(i) { opener = document.activeElement; show(i); lb.hidden = false; document.body.classList.add('lb-open'); lb.querySelector('.lb-close').focus(); }
  function close() { lb.hidden = true; document.body.classList.remove('lb-open'); img.src = ''; if (opener) opener.focus(); }
  items.forEach(function (it, i) { it.addEventListener('click', function () { open(i); }); });
  lb.querySelector('.lb-close').addEventListener('click', close);
  lb.querySelector('.lb-prev').addEventListener('click', function () { show(cur - 1); });
  lb.querySelector('.lb-next').addEventListener('click', function () { show(cur + 1); });
  lb.querySelector('figure').addEventListener('click', function (e) { if (e.target === img) show(cur + 1); else close(); });
  document.addEventListener('keydown', function (e) {
    if (lb.hidden) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowRight') show(cur + 1);
    else if (e.key === 'ArrowLeft') show(cur - 1);
  });
  var sx = null;
  lb.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', function (e) {
    if (sx === null) return;
    var dx = e.changedTouches[0].clientX - sx; sx = null;
    if (Math.abs(dx) > 40) show(cur + (dx < 0 ? 1 : -1));
  });
})();
