<?php require __DIR__ . '/_top.php'; ?>
<div class="login">
  <h1><?= e(setting('title', 'Site')) ?></h1>
  <p class="muted">Yönetim paneli</p>
  <?php if ($error): ?><div class="flash flash-err"><?= e($error) ?></div><?php endif; ?>
  <?php if (!is_file(AUTH_FILE)): ?>
    <div class="flash flash-err">Şifre dosyası (data/auth.json) bulunamadı. Kurulum talimatlarına bakın.</div>
  <?php endif; ?>
  <form method="post" action="<?= e(url('admin/?p=login')) ?>">
    <?= csrf_field() ?>
    <label>Şifre <input type="password" name="password" autocomplete="current-password" required autofocus></label>
    <button class="btn">Giriş yap</button>
  </form>
</div>
<?php require __DIR__ . '/_bottom.php';
