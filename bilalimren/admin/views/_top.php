<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title ?? 'Panel') ?> · Yönetim</title>
<link rel="stylesheet" href="<?= e(url('admin/admin.css')) ?>?v=3">
</head>
<body class="admin">
<?php if (logged_in()): ?>
<header class="bar">
  <a class="logo" href="<?= e(url('admin/')) ?>"><?= e(setting('title', 'Site')) ?> <small>yönetim</small></a>
  <nav>
    <a href="<?= e(url('admin/')) ?>" class="<?= in_array($page, ['dashboard', 'project'], true) ? 'on' : '' ?>">Projeler</a>
    <a href="<?= e(url('admin/?p=info')) ?>" class="<?= $page === 'info' ? 'on' : '' ?>">Info sayfası</a>
    <a href="<?= e(url('admin/?p=settings')) ?>" class="<?= $page === 'settings' ? 'on' : '' ?>">Site ayarları</a>
    <a href="<?= e(url('admin/?p=password')) ?>" class="<?= $page === 'password' ? 'on' : '' ?>">Şifre</a>
  </nav>
  <div class="bar-right">
    <a href="<?= e(url('')) ?>" target="_blank" rel="noopener">Siteyi gör ↗</a>
    <form method="post" action="<?= e(url('admin/?p=logout')) ?>"><?= csrf_field() ?><button class="link">Çıkış</button></form>
  </div>
</header>
<?php endif; ?>
<main class="wrap">
<?php foreach (flash() as [$t, $m]): ?><div class="flash flash-<?= e($t) ?>"><?= e($m) ?></div><?php endforeach; ?>
