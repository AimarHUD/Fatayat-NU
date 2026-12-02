<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
$settings = settings($pdo);
$pageTitle = 'Galeri | ' . $settings['nama_organisasi'];
$pageDescription = 'Dokumentasi kegiatan Fatayat NU PC Kabupaten Tangerang.';
$pageBanner = [
    'theme' => 'gallery',
    'breadcrumb' => 'Galeri',
    'kicker' => 'Cerita dalam bingkai',
    'kicker_icon' => 'bi-camera',
    'title' => 'Galeri Kegiatan',
    'description' => 'Dokumentasi visual yang menyimpan cerita kebersamaan dan kegiatan organisasi.',
    'art_icon' => 'bi-images',
    'float_icon_one' => 'bi-camera',
    'float_icon_two' => 'bi-stars',
    'label_icon' => 'bi-image',
    'art_label' => 'Momen kebersamaan',
];
$photos = $pdo->query('SELECT * FROM galeri ORDER BY created_at DESC')->fetchAll();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<?php require __DIR__ . '/includes/page-banner.php'; ?>
<main id="main-content" class="section"><div class="container">
  <div class="section-kicker">Dokumentasi Terverifikasi</div>
  <h2 class="section-title mb-4">Kegiatan Organisasi</h2>
  <?php if ($photos): ?>
    <div class="gallery-grid">
      <?php foreach ($photos as $photo): ?>
        <figure class="gallery-item">
          <?php if (local_asset_exists((string) $photo['foto'])): ?><img src="<?= e(base_url($photo['foto'])) ?>" alt="<?= e($photo['judul']) ?>" width="640" height="480" loading="lazy"><?php else: ?><span>TODO: file foto belum tersedia</span><?php endif; ?>
          <figcaption><?= e($photo['judul']) ?><?= $photo['keterangan'] ? ' · ' . e($photo['keterangan']) : '' ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="content-box empty-state"><i class="bi bi-images" aria-hidden="true"></i><h3>Belum ada dokumentasi</h3><p>TODO: unggah foto kegiatan resmi dengan izin publikasi melalui dashboard administrator.</p></div>
  <?php endif; ?>
</div></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
