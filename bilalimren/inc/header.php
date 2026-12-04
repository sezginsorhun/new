<?php
/** @var string $pageTitle @var string $pageDesc @var string $bodyClass @var string $ogImage */
$siteTitle = setting('title', 'Bilal Imren');
$fullTitle = isset($pageTitle) && $pageTitle !== '' ? $pageTitle . ' — ' . $siteTitle : $siteTitle . ' — ' . setting('tagline');
$desc = $pageDesc ?? setting('meta_description');
$og = $ogImage ?? setting('hero_image');
$current = $current ?? '';
?><!DOCTYPE html>
<html lang="<?= e(setting('lang', 'fr')) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="website">
<?php if ($og): ?><meta property="og:image" content="<?= e((isset($_SERVER['HTTP_HOST']) ? 'https://' . $_SERVER['HTTP_HOST'] : '') . img_url($og)) ?>"><?php endif; ?>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' fill='%23111'/></svg>">
<link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>?v=3">
</head>
<body class="<?= e($bodyClass ?? '') ?>">
<a class="skip" href="#main">Aller au contenu</a>
<header class="site-header">
  <a class="brand" href="<?= e(url('')) ?>"><?= e($siteTitle) ?><span class="brand-tag"><?= e(setting('tagline')) ?></span></a>
  <nav class="nav" aria-label="Navigation principale">
    <a href="<?= e(url('')) ?>"<?= $current === 'work' ? ' aria-current="page"' : '' ?>><?= e(setting('nav_work', 'Travaux')) ?></a>
    <a href="<?= e(url('index')) ?>"<?= $current === 'index' ? ' aria-current="page"' : '' ?>><?= e(setting('nav_index', 'Index')) ?></a>
    <a href="<?= e(url('info')) ?>"<?= $current === 'info' ? ' aria-current="page"' : '' ?>><?= e(setting('nav_info', 'Info')) ?></a>
  </nav>
</header>
<main id="main">
