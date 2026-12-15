<?php
$donationLabel = $donationLabel ?? 'Donasi';
$donationClass = $donationClass ?? '';
?>
<a class="donation-action <?= e($donationClass) ?>" href="<?= e(base_url('donasi.php')) ?>">
  <span><?= e($donationLabel) ?></span>
  <i class="bi bi-heart-fill" aria-hidden="true"></i>
</a>
