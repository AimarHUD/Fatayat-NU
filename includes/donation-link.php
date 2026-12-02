<?php
$donationLabel = $donationLabel ?? 'Donasi';
$donationClass = $donationClass ?? '';
$donationDestination = $donationDestination ?? null;
if (is_array($donationDestination) && !empty($donationDestination['url'])): ?>
  <a
    class="donation-action <?= e($donationClass) ?>"
    href="<?= e($donationDestination['url']) ?>"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="<?= e($donationLabel) ?> (membuka situs donasi di tab baru)">
    <span><?= e($donationLabel) ?></span>
    <i class="bi bi-heart-fill" aria-hidden="true"></i>
  </a>
<?php else: ?>
  <span
    class="donation-action is-disabled <?= e($donationClass) ?>"
    aria-disabled="true"
    aria-label="<?= e($donationLabel) ?>. Kanal donasi segera tersedia">
    <span><?= e($donationLabel) ?></span>
    <i class="bi bi-heart-fill" aria-hidden="true"></i>
  </span>
<?php endif; ?>
