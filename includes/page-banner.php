<?php
$banner = $pageBanner ?? [];
$bannerTheme = (string) ($banner['theme'] ?? 'news');
$bannerThemes = ['news', 'agenda', 'gallery', 'cooperative', 'partnership', 'about'];
if (!in_array($bannerTheme, $bannerThemes, true)) {
    $bannerTheme = 'news';
}
?>
<header class="page-header page-banner page-banner--<?= e($bannerTheme) ?>">
  <div class="container page-banner-inner">
    <div class="page-banner-copy">
      <nav class="page-banner-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span aria-current="page"><?= e($banner['breadcrumb'] ?? '') ?></span>
      </nav>
      <div class="page-banner-kicker">
        <span class="page-banner-kicker-icon"><i class="bi <?= e($banner['kicker_icon'] ?? 'bi-stars') ?>" aria-hidden="true"></i></span>
        <span><?= e($banner['kicker'] ?? '') ?></span>
      </div>
      <h1><?= e($banner['title'] ?? '') ?></h1>
      <p><?= e($banner['description'] ?? '') ?></p>
    </div>

    <div class="page-banner-art" aria-hidden="true">
      <span class="page-banner-orbit page-banner-orbit--one"></span>
      <span class="page-banner-orbit page-banner-orbit--two"></span>
      <div class="page-banner-art-main">
        <span class="page-banner-art-icon"><i class="bi <?= e($banner['art_icon'] ?? 'bi-stars') ?>"></i></span>
        <span class="page-banner-art-lines"><i></i><i></i><i></i></span>
        <span class="page-banner-art-spark page-banner-art-spark--one"><i class="bi bi-stars"></i></span>
      </div>
      <span class="page-banner-art-float page-banner-art-float--left"><i class="bi <?= e($banner['float_icon_one'] ?? 'bi-flower1') ?>"></i></span>
      <span class="page-banner-art-float page-banner-art-float--right"><i class="bi <?= e($banner['float_icon_two'] ?? 'bi-heart-fill') ?>"></i></span>
      <div class="page-banner-art-label">
        <span class="page-banner-art-label-icon"><i class="bi <?= e($banner['label_icon'] ?? 'bi-check2-circle') ?>"></i></span>
        <span><?= e($banner['art_label'] ?? '') ?></span>
        <i class="bi bi-stars page-banner-label-spark"></i>
      </div>
      <span class="page-banner-art-dot page-banner-art-dot--one"></span>
      <span class="page-banner-art-dot page-banner-art-dot--two"></span>
    </div>
  </div>
</header>
