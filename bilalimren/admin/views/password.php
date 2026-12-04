<?php require __DIR__ . '/_top.php'; ?>
<div class="head"><div><h1>Şifre değiştir</h1><p class="muted">En az 10 karakter. Değiştirince diğer cihazlardaki oturumlar kapanır.</p></div></div>
<form method="post" class="card narrow">
  <?= csrf_field() ?>
  <label>Mevcut şifre <input type="password" name="current" autocomplete="current-password" required></label>
  <label>Yeni şifre <input type="password" name="new" autocomplete="new-password" minlength="10" required></label>
  <label>Yeni şifre (tekrar) <input type="password" name="repeat" autocomplete="new-password" minlength="10" required></label>
  <button class="btn">Şifreyi değiştir</button>
</form>
<?php require __DIR__ . '/_bottom.php';
