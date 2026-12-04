<?php require __DIR__ . '/_top.php'; $v = fn($k) => e($site[$k] ?? ''); ?>
<div class="head"><div><h1>Site ayarları</h1><p class="muted">İsim, iletişim bilgileri, ana sayfa görseli ve menü yazıları.</p></div></div>
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <section class="card">
    <h2>Genel</h2>
    <div class="grid2">
      <label>İsim / site adı <input name="title" value="<?= $v('title') ?>"></label>
      <label>Unvan <input name="tagline" value="<?= $v('tagline') ?>" placeholder="Artiste-photographe"></label>
      <label class="span2">Google açıklaması (SEO) <textarea name="meta_description" rows="2" maxlength="300"><?= $v('meta_description') ?></textarea><small>Arama sonuçlarında görünen 1–2 cümle.</small></label>
      <label>Site dili <select name="lang"><?php foreach (['fr' => 'Fransızca', 'en' => 'İngilizce', 'tr' => 'Türkçe'] as $k => $l): ?><option value="<?= $k ?>"<?= ($site['lang'] ?? 'fr') === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
    </div>
  </section>
  <section class="card">
    <h2>Ana sayfa</h2>
    <div class="imgpick">
      <?= thumb($site['hero_image'] ?? '', 'thumb big') ?>
      <div>
        <label>Büyük açılış görseli <input type="file" name="hero" accept="image/jpeg,image/png,image/webp"></label>
        <?php if (!empty($site['hero_image'])): ?><label class="check danger-text"><input type="checkbox" name="remove_hero" value="1"> Görseli kaldır</label><?php endif; ?>
      </div>
    </div>
    <div class="grid2">
      <label class="span2">Görsel altındaki kısa metin <textarea name="intro" rows="2"><?= $v('intro') ?></textarea></label>
      <label class="span2">Görsel altyazısı (sağda) <input name="hero_caption" value="<?= $v('hero_caption') ?>"></label>
    </div>
  </section>
  <section class="card">
    <h2>İletişim</h2>
    <div class="grid2">
      <label>E-posta <input type="email" name="email" value="<?= $v('email') ?>"></label>
      <label>Instagram kullanıcı adı <input name="instagram" value="<?= $v('instagram') ?>" placeholder="bilalimren"></label>
      <label>Konum etiketi <input name="location_label" value="<?= $v('location_label') ?>" placeholder="Basé à"></label>
      <label>Konum <textarea name="location" rows="2"><?= $v('location') ?></textarea></label>
    </div>
  </section>
  <section class="card">
    <h2>Menü yazıları</h2>
    <div class="grid3">
      <label>Projeler <input name="nav_work" value="<?= $v('nav_work') ?>"></label>
      <label>Liste <input name="nav_index" value="<?= $v('nav_index') ?>"></label>
      <label>Hakkında <input name="nav_info" value="<?= $v('nav_info') ?>"></label>
    </div>
  </section>
  <div class="savebar"><button class="btn">Kaydet</button></div>
</form>
<?php require __DIR__ . '/_bottom.php';
