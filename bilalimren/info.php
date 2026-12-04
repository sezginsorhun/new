<?php
require __DIR__ . '/inc/bootstrap.php';
$info = content()['info'] ?? [];
$current = 'info';
$bodyClass = 'page-info';
$pageTitle = setting('nav_info', 'Info');
$ogImage = $info['portrait'] ?? '';
require __DIR__ . '/inc/header.php';
?>
<section class="info">
  <div class="info-img">
    <?php if (!empty($info['portrait'])): ?><?= img_tag($info['portrait'], $info['portrait_caption'] ?? '', '', false) ?>
    <?php if (!empty($info['portrait_caption'])): ?><p class="caption"><?= e($info['portrait_caption']) ?></p><?php endif; endif; ?>
  </div>
  <div class="info-body">
    <h1><?= e($info['heading'] ?? setting('title')) ?></h1>
    <div class="bio"><?= paragraphs($info['bio'] ?? '') ?></div>

    <?php foreach ($info['sections'] ?? [] as $s): if (empty($s['title']) && empty($s['body'])) continue; ?>
    <div class="info-section">
      <h2><?= e($s['title'] ?? '') ?></h2>
      <ul>
        <?php foreach (preg_split("/\r?\n/", trim($s['body'] ?? '')) as $line): if (trim($line) === '') continue;
            $parts = array_map('trim', explode('|', $line, 2)); ?>
        <li><?php if (count($parts) === 2): ?><span class="yr"><?= e($parts[0]) ?></span><span><?= e($parts[1]) ?></span><?php else: ?><span><?= e($parts[0]) ?></span><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>

    <div class="info-section">
      <h2>Contact</h2>
      <ul>
        <?php if (setting('email')): ?><li><span class="yr">E-mail</span><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li><?php endif; ?>
        <?php if (setting('instagram')): $ig = ltrim(setting('instagram'), '@'); ?><li><span class="yr">Instagram</span><a href="https://instagram.com/<?= e(rawurlencode($ig)) ?>" target="_blank" rel="noopener">@<?= e($ig) ?></a></li><?php endif; ?>
        <?php if (setting('location')): ?><li><span class="yr">Basé à</span><span><?= nl2br(e(setting('location')), false) ?></span></li><?php endif; ?>
      </ul>
    </div>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
