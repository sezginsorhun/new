<?php
require __DIR__ . '/inc/bootstrap.php';
$slug = (string)($_GET['slug'] ?? '');
$p = find_project($slug);
if (!$p || empty($p['visible'])) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
$all = visible_projects();
$idx = 0;
foreach ($all as $k => $q) if ($q['slug'] === $p['slug']) $idx = $k;
$next = $all[($idx + 1) % count($all)];
$current = 'work';
$bodyClass = 'page-project';
$pageTitle = $p['title'];
$pageDesc = mb_substr(trim(preg_replace('~\s+~', ' ', $p['summary'] ?? '')), 0, 160);
$ogImage = $p['cover'] ?? '';
$yt = youtube_id($p['video'] ?? '');
require __DIR__ . '/inc/header.php';
?>
<article class="project">
  <header class="project-head">
    <div class="project-title">
      <span class="num"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?> / <?= str_pad((string)count($all), 2, '0', STR_PAD_LEFT) ?></span>
      <h1><?= e($p['title']) ?></h1>
      <p class="meta"><?= e(implode(' — ', array_filter([$p['year'] ?? '', $p['place'] ?? '']))) ?><?php if (!empty($p['context'])): ?><br><?= e($p['context']) ?><?php endif; ?></p>
    </div>
    <div class="project-text"><?= paragraphs($p['summary'] ?? '') ?></div>
  </header>

  <div class="gallery">
    <?php foreach ($p['images'] ?? [] as $k => $im): $size = in_array($im['size'] ?? '', ['full', 'half', 'third', 'quarter'], true) ? $im['size'] : 'full'; ?>
    <figure class="g-item g-<?= e($size) ?>">
      <button type="button" class="zoom" data-full="<?= e(img_url($im['file'])) ?>" data-caption="<?= e($im['caption'] ?? '') ?>" aria-label="Agrandir l'image">
        <?= img_tag($im['file'], ($im['caption'] ?? '') ?: $p['title'], '', $k > 1) ?>
      </button>
      <?php if (!empty($im['caption'])): ?><figcaption><?= e($im['caption']) ?></figcaption><?php endif; ?>
    </figure>
    <?php endforeach; ?>
  </div>

  <?php if ($yt): ?>
  <section class="video">
    <div class="video-frame" data-yt="<?= e($yt) ?>">
      <button type="button" class="video-play">
        <?php if (!empty($p['video_poster'])): ?><?= img_tag($p['video_poster'], '') ?><?php endif; ?>
        <span>▶ Lire la vidéo</span>
      </button>
    </div>
    <?php if (!empty($p['video_title'])): ?><p class="caption"><?= e($p['video_title']) ?></p><?php endif; ?>
  </section>
  <?php endif; ?>

  <?php if (count($all) > 1): ?>
  <nav class="project-next">
    <span class="label">Projet suivant</span>
    <a href="<?= e(project_url($next)) ?>"><?= e($next['title']) ?> →</a>
  </nav>
  <?php endif; ?>
</article>
<?php require __DIR__ . '/inc/footer.php';
