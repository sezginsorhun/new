(function () {
  'use strict';
  // Silme onayı
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-confirm]');
    if (b && !window.confirm(b.getAttribute('data-confirm'))) e.preventDefault();
  });

  // Sürükle-bırak sıralama + ↑ ↓ düğmeleri
  var dragged = null;
  document.querySelectorAll('.sortable').forEach(function (list) {
    list.addEventListener('dragstart', function (e) {
      var li = e.target.closest('li'); if (!li) return;
      if (/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement && document.activeElement.tagName)) { e.preventDefault(); return; }
      dragged = li; li.classList.add('dragging'); e.dataTransfer.effectAllowed = 'move';
      try { e.dataTransfer.setData('text/plain', ''); } catch (x) {}
    });
    list.addEventListener('dragend', function () {
      if (dragged) dragged.classList.remove('dragging'); dragged = null;
      list.querySelectorAll('.drop-target').forEach(function (n) { n.classList.remove('drop-target'); });
      markDirty();
    });
    list.addEventListener('dragover', function (e) {
      if (!dragged) return; e.preventDefault();
      var li = e.target.closest('li'); if (!li || li === dragged || li.parentNode !== list) return;
      var r = li.getBoundingClientRect();
      list.insertBefore(dragged, (e.clientY - r.top) > r.height / 2 ? li.nextSibling : li);
    });
    list.addEventListener('click', function (e) {
      var up = e.target.closest('.move-up'), down = e.target.closest('.move-down');
      if (!up && !down) return;
      var li = e.target.closest('li');
      if (up && li.previousElementSibling) list.insertBefore(li, li.previousElementSibling);
      if (down && li.nextElementSibling) list.insertBefore(li.nextElementSibling, li);
      markDirty();
    });
  });
  // Metin kutularına tıklarken satır sürüklenmesin
  document.querySelectorAll('.sortable input, .sortable textarea, .sortable select').forEach(function (el) {
    el.addEventListener('mousedown', function () { var li = el.closest('li'); if (li) li.draggable = false; });
    el.addEventListener('blur', function () { var li = el.closest('li'); if (li) li.draggable = true; });
  });

  // Silinecek görseli kırmızı göster
  document.querySelectorAll('.imgrow input[name$="[delete]"]').forEach(function (cb) {
    cb.addEventListener('change', function () { cb.closest('.imgrow').classList.toggle('marked', cb.checked); });
  });

  // Seçilen dosya adlarını göster
  document.querySelectorAll('.drop input[type=file]').forEach(function (inp) {
    var drop = inp.closest('.drop'), out = drop.querySelector('.filenames');
    inp.addEventListener('change', function () {
      var n = Array.prototype.map.call(inp.files, function (f) { return f.name; });
      out.textContent = n.length ? n.length + ' dosya seçildi: ' + n.join(', ') : '';
      if (n.length) markDirty();
    });
    ['dragenter', 'dragover'].forEach(function (t) { drop.addEventListener(t, function () { drop.classList.add('over'); }); });
    ['dragleave', 'drop'].forEach(function (t) { drop.addEventListener(t, function () { drop.classList.remove('over'); }); });
  });

  // Info: yeni bölüm ekle
  var add = document.getElementById('addSec');
  if (add) add.addEventListener('click', function () {
    var i = parseInt(add.dataset.next, 10) || 100;
    add.dataset.next = i + 1;
    var html = document.getElementById('secTpl').innerHTML.replace(/__i__/g, String(i));
    document.getElementById('sections').insertAdjacentHTML('beforeend', html);
  });

  // Kaydedilmemiş değişiklik uyarısı
  var dirty = false;
  function markDirty() { dirty = true; }
  document.querySelectorAll('form input, form textarea, form select').forEach(function (el) {
    el.addEventListener('input', markDirty); el.addEventListener('change', markDirty);
  });
  document.querySelectorAll('form').forEach(function (f) { f.addEventListener('submit', function () { dirty = false; }); });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
})();
