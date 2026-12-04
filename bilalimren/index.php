<?php
require __DIR__ . '/inc/bootstrap.php';
$projects = visible_projects();
$view = ($_GET['view'] ?? '') === 'index' ? 'index' : 'work';
$current = $view;
$bodyClass = 'page-' . $view;
$pageTitle = $view === 'index' ? setting('nav_index', 'Index') : '';
require __DIR__ . '/inc/header.php';
?>
<?php if ($view === 'work'): ?>
  <?php if (setting('hero_image')): ?>
  <section class="hero">
    <?= img_tag(setting('hero_image'), setting('hero_caption') ?: setting('title'), '', false) ?>
    <?php if (setting('hero_caption') || setting('intro')): ?>
    <div class="hero-meta">
      <p class="intro"><?= e(setting('intro')) ?></p>
      <span class="caption"><?= e(setting('hero_caption')) ?></span>
    </div>
    <?php endif; ?>
  </section>
  <?php endif; ?>

  <section class="work-grid" aria-label="<?= e(setting('nav_work', 'Travaux')) ?>">
    <?php foreach ($projects as $i => $p): ?>
    <a class="work-item" href="<?= e(project_url($p)) ?>">
      <div class="work-img"><?= img_tag($p['cover'] ?? ($p['images'][0]['file'] ?? ''), $p['title'], '', $i > 1) ?></div>
      <div class="work-meta">
        <span class="num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <span class="title"><?= e($p['title']) ?></span>
        <span class="year"><?= e($p['year'] ?? '') ?></span>
      </div>
    </a>
    <?php endforeach; ?>
  </section>
<?php else: ?>
  <section class="index" data-index>
    <div class="index-list">
      <div class="index-row index-head" aria-hidden="true">
        <span class="num">N°</span><span class="title">Titre</span><span class="place">Lieu</span><span class="year">Année</span>
      </div>
      <?php foreach ($projects as $i => $p): $cov = $p['cover'] ?? ($p['images'][0]['file'] ?? ''); ?>
      <a class="index-row<?= $i === 0 ? ' is-active' : '' ?>" href="<?= e(project_url($p)) ?>" data-i="<?= $i ?>">
        <span class="num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <span class="title"><?= e($p['title']) ?><?php if (!empty($p['context'])): ?><small><?= e($p['context']) ?></small><?php endif; ?></span>
        <span class="place"><?= e($p['place'] ?? '') ?></span>
        <span class="year"><?= e($p['year'] ?? '') ?></span>
        <span class="row-thumb"><?= img_tag($cov, '') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <aside class="index-preview" aria-hidden="true">
      <div class="ip-frame">
        <?php foreach ($projects as $i => $p): $cov = $p['cover'] ?? ($p['images'][0]['file'] ?? ''); if (!$cov) continue; ?>
        <img class="ip-img<?= $i === 0 ? ' is-active' : '' ?>" data-i="<?= $i ?>" src="<?= e(img_url($cov)) ?>" alt="" <?= $i > 0 ? 'loading="lazy" ' : '' ?>decoding="async">
        <?php endforeach; ?>
      </div>
      <p class="ip-cap"><span class="ip-count"><?= count($projects) ? '01' : '' ?></span> / <?= str_pad((string)count($projects), 2, '0', STR_PAD_LEFT) ?></p>
    </aside>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/inc/footer.php';
