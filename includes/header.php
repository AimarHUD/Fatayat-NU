<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$logoAvailable = local_asset_exists((string) ($settings['logo_path'] ?? ''));
$donationDestination = getDonationDestination();
$appEnvironment = strtolower((string) (getenv('APP_ENV') ?: ''));
$requestHost = strtolower(explode(':', (string) ($_SERVER['HTTP_HOST'] ?? ''))[0]);
$isDevelopment = $appEnvironment === 'development'
    || in_array($requestHost, ['localhost', '127.0.0.1'], true)
    || str_ends_with($requestHost, '.test');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#087F46">
  <title><?= e($pageTitle ?? 'Fatayat NU PC Kabupaten Tangerang') ?></title>
  <meta name="description" content="<?= e($pageDescription ?? 'Informasi organisasi, berita, agenda, kegiatan, dan program pemberdayaan perempuan muda Fatayat NU PC Kabupaten Tangerang.') ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($pageTitle ?? 'Fatayat NU PC Kabupaten Tangerang') ?>">
  <meta property="og:description" content="<?= e($pageDescription ?? 'Informasi organisasi, berita, agenda, kegiatan, dan program pemberdayaan perempuan muda.') ?>">
  <?php if (!empty($settings['public_url'])): ?>
  <meta property="og:url" content="<?= e(rtrim($settings['public_url'], '/') . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">
  <link rel="canonical" href="<?= e(rtrim($settings['public_url'], '/') . '/' . ltrim((string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'), '/')) ?>">
  <?php endif; ?>
  <?php if ($logoAvailable && !empty($settings['public_url'])): ?>
  <meta property="og:image" content="<?= e(rtrim($settings['public_url'] ?? '', '/') . base_url($settings['logo_path'])) ?>">
  <?php endif; ?>
  <?php if ($logoAvailable): ?>
  <link rel="icon" href="<?= e(base_url($settings['logo_path'])) ?>">
  <?php endif; ?>
  <?php
  $organizationSchema = [
      '@context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => $settings['nama_organisasi'] ?? 'FATAYAT NU PC KABUPATEN TANGERANG',
  ];
  if (!empty($settings['public_url'])) {
      $organizationSchema['url'] = $settings['public_url'];
  }
  if ($logoAvailable && !empty($settings['public_url'])) {
      $organizationSchema['logo'] = rtrim($settings['public_url'], '/') . base_url($settings['logo_path']);
  }
  ?>
  <script type="application/ld+json"><?= json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link href="<?= e(base_url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body data-donation-configured="<?= $donationDestination !== null ? 'true' : 'false' ?>" data-development="<?= $isDevelopment ? 'true' : 'false' ?>">
<a class="skip-link" href="#main-content">Lewati ke konten utama</a>
<div class="page-loader"><span></span></div>
