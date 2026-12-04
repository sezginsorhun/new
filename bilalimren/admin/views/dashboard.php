<?php require __DIR__ . '/_top.php'; $ps = $c['projects'] ?? []; ?>
<div class="head">
  <div>
    <h1>Projeler</h1>
    <p class="muted">Sırayı değiştirmek için satırları tutup sürükleyin (veya ↑ ↓ oklarını kullanın), sonra “Sıralamayı kaydet”e basın. Ana sayfada bu sırayla görünürler.</p>
  </div>
  <a class="btn" href="<?= e(url('admin/?p=project')) ?>">+ Yeni proje</a>
</div>

<form method="post" id="orderForm">
  <?= csrf_field() ?><input type="hidden" name="action" value="order">
  <ol class="plist sortable">
    <?php foreach ($ps as $p): ?>
    <li class="prow<?= empty($p['visible']) ? ' hidden-row' : '' ?>" draggable="true">
      <input type="hidden" name="order[]" value="<?= e($p['id']) ?>">
      <span class="grip" title="Sürükle">⋮⋮</span>
      <?= thumb($p['cover'] ?? '') ?>
      <div class="pinfo">
        <a class="ptitle" href="<?= e(url('admin/?p=project&id=' . urlencode($p['id']))) ?>"><?= e($p['title']) ?></a>
        <span class="muted"><?= e(implode(' · ', array_filter([$p['year'] ?? '', $p['place'] ?? '', count($p['images'] ?? []) . ' görsel']))) ?></span>
      </div>
      <span class="badge <?= empty($p['visible']) ? 'off' : 'on' ?>"><?= empty($p['visible']) ? 'Gizli' : 'Yayında' ?></span>
      <div class="pactions">
        <button type="button" class="icon move-up" title="Yukarı">↑</button>
        <button type="button" class="icon move-down" title="Aşağı">↓</button>
        <a class="btn small ghost" href="<?= e(url('admin/?p=project&id=' . urlencode($p['id']))) ?>">Düzenle</a>
        <button class="btn small ghost" form="act-<?= e($p['id']) ?>" name="action" value="toggle"><?= empty($p['visible']) ? 'Yayınla' : 'Gizle' ?></button>
        <button class="btn small danger" form="act-<?= e($p['id']) ?>" name="action" value="delete" data-confirm="“<?= e($p['title']) ?>” projesi ve görselleri kalıcı olarak silinsin mi?">Sil</button>
        <?php if (!empty($p['visible'])): ?><a class="small" href="<?= e(project_url($p)) ?>" target="_blank" rel="noopener">↗</a><?php endif; ?>
      </div>
    </li>
    <?php endforeach; ?>
  </ol>
  <?php if (!$ps): ?><p class="empty-note">Henüz proje yok. “+ Yeni proje” ile başlayın.</p><?php endif; ?>
  <div class="savebar"><button class="btn">Sıralamayı kaydet</button></div>
</form>
<?php foreach ($ps as $p): ?>
<form method="post" id="act-<?= e($p['id']) ?>" hidden><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($p['id']) ?>"></form>
<?php endforeach; ?>

<section class="card tips">
  <h2>Yedek</h2>
  <p class="muted">Tüm yazılar ve ayarlar tek bir dosyada durur. Arada bir yedek almanız önerilir.</p>
  <a class="btn ghost" href="<?= e(url('admin/?p=backup')) ?>">İçerik yedeğini indir (.json)</a>
</section>
<?php require __DIR__ . '/_bottom.php';
