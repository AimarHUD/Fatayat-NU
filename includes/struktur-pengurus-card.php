<?php
$cardName = (string) ($pengurusCard['nama'] ?? '');
$cardRole = (string) ($pengurusCard['jabatan'] ?? '');
$cardPhoto = (string) ($pengurusCard['foto'] ?? '');
$cardTone = (string) ($pengurusCard['warna'] ?? 'leadership');
$cardSize = (string) ($pengurusCard['ukuran'] ?? '');
?>
<article class="structure-person-card structure-person-card--<?= e($cardTone) ?><?= $cardSize !== '' ? ' structure-person-card--' . e($cardSize) : '' ?>" tabindex="0">
  <figure class="structure-person-photo">
    <?php if ($cardPhoto !== '' && local_asset_exists($cardPhoto)): ?>
      <img src="<?= e(base_url($cardPhoto)) ?>" alt="Foto <?= e($cardName) ?>" width="180" height="180" loading="lazy">
    <?php else: ?>
      <span class="structure-avatar" role="img" aria-label="Foto belum tersedia untuk <?= e($cardName) ?>">
        <i class="bi bi-person-fill" aria-hidden="true"></i>
      </span>
    <?php endif; ?>
  </figure>
  <div class="structure-person-plaque">
    <strong><?= e($cardRole) ?></strong>
    <span><?= e($cardName) ?></span>
  </div>
</article>
