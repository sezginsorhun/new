</main>
<footer class="site-footer">
  <div class="foot-col">
    <span class="label">Contact</span>
    <?php if (setting('email')): ?><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a><?php endif; ?>
  </div>
  <div class="foot-col">
    <span class="label">Instagram</span>
    <?php if (setting('instagram')): $ig = ltrim(setting('instagram'), '@'); ?><a href="https://instagram.com/<?= e(rawurlencode($ig)) ?>" target="_blank" rel="noopener">@<?= e($ig) ?></a><?php endif; ?>
  </div>
  <div class="foot-col">
    <span class="label"><?= e(setting('location_label', 'Basé à')) ?></span>
    <span><?= nl2br(e(setting('location')), false) ?></span>
  </div>
  <div class="foot-col foot-right">
    <span>© <?= date('Y') ?> <?= e(setting('title', 'Bilal Imren')) ?></span>
  </div>
</footer>
<div class="lightbox" id="lightbox" hidden aria-modal="true" role="dialog" aria-label="Image">
  <button class="lb-close" type="button" aria-label="Fermer">Fermer</button>
  <button class="lb-prev" type="button" aria-label="Précédente">←</button>
  <figure><img alt=""><figcaption></figcaption></figure>
  <button class="lb-next" type="button" aria-label="Suivante">→</button>
  <span class="lb-count"></span>
</div>
<script src="<?= e(url('assets/site.js')) ?>?v=3" defer></script>
</body>
</html>
