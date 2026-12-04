<?php
if (!defined('ROOT')) require __DIR__ . '/inc/bootstrap.php';
http_response_code(404);
$pageTitle = 'Page introuvable';
$bodyClass = 'page-404';
require __DIR__ . '/inc/header.php';
?>
<section class="notfound">
  <h1>Page introuvable</h1>
  <p><a href="<?= e(url('')) ?>">← Retour aux travaux</a></p>
</section>
<?php require __DIR__ . '/inc/footer.php';
