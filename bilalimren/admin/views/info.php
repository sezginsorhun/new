<?php require __DIR__ . '/_top.php'; $sections = $info['sections'] ?? []; ?>
<div class="head"><div><h1>Info sayfası</h1><p class="muted">Biyografi, portre, sergiler ve yayınlar.</p></div>
<a class="btn ghost" href="<?= e(url('info')) ?>" target="_blank" rel="noopener">Sayfayı gör ↗</a></div>
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <section class="card">
    <h2>Metin</h2>
    <div class="grid2">
      <label class="span2">Başlık <input name="heading" value="<?= e($info['heading'] ?? '') ?>"></label>
      <label class="span2">Biyografi
        <textarea name="bio" rows="12"><?= e($info['bio'] ?? '') ?></textarea>
        <small>Boş bir satır = yeni paragraf.</small>
      </label>
    </div>
  </section>
  <section class="card">
    <h2>Görsel</h2>
    <div class="imgpick">
      <?= thumb($info['portrait'] ?? '', 'thumb big') ?>
      <div>
        <label>Yeni görsel yükle <input type="file" name="portrait" accept="image/jpeg,image/png,image/webp"></label>
        <label>Görsel altyazısı <input name="portrait_caption" value="<?= e($info['portrait_caption'] ?? '') ?>"></label>
        <?php if (!empty($info['portrait'])): ?><label class="check danger-text"><input type="checkbox" name="remove_portrait" value="1"> Görseli kaldır</label><?php endif; ?>
      </div>
    </div>
  </section>
  <section class="card">
    <h2>Listeler (sergiler, yayınlar, ödüller…)</h2>
    <p class="muted">Her satır bir madde. Yılı ayırmak için <code>|</code> kullanın — örn. <code>2024 | Sergi adı — Yer</code></p>
    <div id="sections">
      <?php foreach ($sections as $i => $s): ?>
      <div class="sec">
        <label>Bölüm başlığı <input name="sections[<?= $i ?>][title]" value="<?= e($s['title']) ?>"></label>
        <label>Maddeler <textarea name="sections[<?= $i ?>][body]" rows="5"><?= e($s['body']) ?></textarea></label>
        <label class="check danger-text"><input type="checkbox" name="sections[<?= $i ?>][delete]" value="1"> Bu bölümü sil</label>
      </div>
      <?php endforeach; ?>
    </div>
    <template id="secTpl">
      <div class="sec">
        <label>Bölüm başlığı <input name="sections[__i__][title]"></label>
        <label>Maddeler <textarea name="sections[__i__][body]" rows="5"></textarea></label>
      </div>
    </template>
    <button type="button" class="btn ghost" id="addSec" data-next="<?= count($sections) + 1 ?>">+ Bölüm ekle</button>
  </section>
  <div class="savebar"><button class="btn">Kaydet</button></div>
</form>
<?php require __DIR__ . '/_bottom.php';
