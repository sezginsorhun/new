<?php require __DIR__ . '/_top.php';
$sizes = ['full' => 'Tam genişlik', 'half' => 'Yarım (1/2)', 'third' => 'Üçte bir (1/3)', 'quarter' => 'Çeyrek (1/4)'];
?>
<div class="head">
  <div>
    <a class="back" href="<?= e(url('admin/')) ?>">← Projeler</a>
    <h1><?= e($project['id'] ? $project['title'] : 'Yeni proje') ?></h1>
  </div>
  <?php if ($project['id'] && !empty($project['visible'])): ?><a class="btn ghost" href="<?= e(project_url($project)) ?>" target="_blank" rel="noopener">Sayfayı gör ↗</a><?php endif; ?>
</div>

<form method="post" enctype="multipart/form-data" class="pform">
  <?= csrf_field() ?>
  <section class="card">
    <h2>Bilgiler</h2>
    <div class="grid2">
      <label class="span2">Başlık * <input name="title" value="<?= e($project['title']) ?>" required maxlength="200"></label>
      <label>Yıl <input name="year" value="<?= e($project['year']) ?>" placeholder="2025"></label>
      <label>Yer <input name="place" value="<?= e($project['place']) ?>" placeholder="Istanbul, Turquie"></label>
      <label class="span2">Bağlam / alt başlık <input name="context" value="<?= e($project['context']) ?>" placeholder="Exposition collective, publication…"></label>
      <label class="span2">Açıklama metni
        <textarea name="summary" rows="9"><?= e($project['summary']) ?></textarea>
        <small>Boş bir satır bırakınca yeni paragraf başlar.</small>
      </label>
      <label>Sayfa adresi
        <span class="prefix"><span><?= e(url('work/')) ?></span><input name="slug" value="<?= e($project['slug']) ?>" placeholder="başlıktan otomatik"></span>
      </label>
      <label class="check"><input type="checkbox" name="visible" value="1" <?= !empty($project['visible']) ? 'checked' : '' ?>> Sitede yayında</label>
    </div>
  </section>

  <section class="card">
    <h2>Fotoğraflar</h2>
    <p class="muted">Sürükleyerek sıralayın. “Kapak” ana sayfada görünen görseldir. Boyut, proje sayfasındaki genişliği belirler (yan yana dizilirler: ör. iki “yarım” = bir satır).</p>
    <ol class="imglist sortable">
      <?php foreach ($project['images'] as $i => $im): ?>
      <li class="imgrow" draggable="true">
        <input type="hidden" name="images[<?= $i ?>][file]" value="<?= e($im['file']) ?>">
        <span class="grip" title="Sürükle">⋮⋮</span>
        <a href="<?= e(img_url($im['file'])) ?>" target="_blank" rel="noopener"><?= thumb($im['file'], 'thumb big') ?></a>
        <div class="imgfields">
          <input name="images[<?= $i ?>][caption]" value="<?= e($im['caption'] ?? '') ?>" placeholder="Altyazı (isteğe bağlı)">
          <div class="row">
            <select name="images[<?= $i ?>][size]"><?php foreach ($sizes as $k => $l): ?><option value="<?= $k ?>"<?= ($im['size'] ?? 'full') === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
            <label class="check"><input type="radio" name="cover" value="<?= e($im['file']) ?>" <?= ($project['cover'] ?? '') === $im['file'] ? 'checked' : '' ?>> Kapak</label>
            <label class="check danger-text"><input type="checkbox" name="images[<?= $i ?>][delete]" value="1"> Sil</label>
            <span class="arrows"><button type="button" class="icon move-up">↑</button><button type="button" class="icon move-down">↓</button></span>
          </div>
        </div>
      </li>
      <?php endforeach; ?>
    </ol>
    <div class="upload">
      <label class="drop">
        <input type="file" name="new_images[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
        <span><strong>+ Fotoğraf ekle</strong> — birden fazla seçebilirsiniz. Büyük dosyalar otomatik küçültülür.</span>
        <span class="filenames muted"></span>
      </label>
      <label class="inline">Yeni fotoğrafların boyutu
        <select name="new_size"><?php foreach ($sizes as $k => $l): ?><option value="<?= $k ?>"<?= $k === 'half' ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
      </label>
      <small class="muted">Sunucu sınırı: <?= e(upload_limit()) ?></small>
    </div>
  </section>

  <section class="card">
    <h2>Video (isteğe bağlı)</h2>
    <div class="grid2">
      <label class="span2">YouTube linki <input name="video" value="<?= e($project['video']) ?>" placeholder="https://www.youtube.com/watch?v=…"></label>
      <label>Video başlığı <input name="video_title" value="<?= e($project['video_title']) ?>"></label>
      <label>Kapak görseli
        <select name="video_poster"><option value="">— Yok (siyah) —</option>
          <?php foreach ($project['images'] as $n => $im): ?><option value="<?= e($im['file']) ?>"<?= ($project['video_poster'] ?? '') === $im['file'] ? ' selected' : '' ?>>Fotoğraf <?= $n + 1 ?><?= !empty($im['caption']) ? ' — ' . e(mb_substr($im['caption'], 0, 40)) : '' ?></option><?php endforeach; ?>
        </select>
      </label>
    </div>
  </section>

  <div class="savebar"><button class="btn">Kaydet</button></div>
</form>
<?php require __DIR__ . '/_bottom.php';
