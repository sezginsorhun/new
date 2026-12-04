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
    document.querySelectorAll('.work-item, .g-item, .index-row:not(.index-head)').forEach(function (el) {
      el.classList.add('reveal'); io.observe(el);
    });
  }

  // Index : aperçu de l'image qui suit le curseur
  var preview = document.querySelector('.index-preview');
  if (preview) {
    document.querySelectorAll('.index-row[data-preview]').forEach(function (row) {
      row.addEventListener('mouseenter', function () {
        if (!row.dataset.preview) return;
        preview.src = row.dataset.preview; preview.classList.add('on');
      });
      row.addEventListener('mouseleave', function () { preview.classList.remove('on'); });
    });
    document.addEventListener('mousemove', function (e) {
      preview.style.left = e.clientX + 'px'; preview.style.top = e.clientY + 'px';
    });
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
