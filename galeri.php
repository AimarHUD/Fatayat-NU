<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
$settings = settings($pdo);
$raker = require __DIR__ . '/config/raker.php';
$pkm = require __DIR__ . '/config/pkm.php';
$pageTitle = 'Galeri | ' . $settings['nama_organisasi'];
$pageDescription = 'Dokumentasi kegiatan Fatayat NU PC Kota Tangerang.';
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
$photos = array_merge($raker['photos'], $pkm['photos'], $pdo->query('SELECT * FROM galeri ORDER BY created_at DESC')->fetchAll());
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<?php require __DIR__ . '/includes/page-banner.php'; ?>
<main id="main-content" class="section"><div class="container">
  <div class="section-kicker">Dokumentasi Terverifikasi</div>
  <h2 class="section-title mb-4">Kegiatan Organisasi</h2>
  <p class="gallery-source-note">Dokumentasi Raker II PC Fatayat NU Kota Tangerang dan kegiatan PKM di Kecamatan Ciledug. <a href="<?= e($raker['source_url']) ?>" target="_blank" rel="noopener noreferrer">Sumber Raker II</a> · <a href="<?= e($pkm['source_url']) ?>" target="_blank" rel="noopener noreferrer">Sumber foto PKM</a>. Penyelenggara dan tanggal kegiatan PKM belum terkonfirmasi.</p>
  <?php if ($photos): ?>
    <div class="gallery-grid">
      <?php foreach ($photos as $photo): ?>
        <figure class="gallery-item">
          <?php if (local_asset_exists((string) $photo['foto'])): ?>
            <a class="gallery-photo-link" href="<?= e(base_url($photo['foto'])) ?>" data-lightbox="<?= e(base_url($photo['foto'])) ?>" data-title="<?= e($photo['judul']) ?>" data-bs-toggle="modal" data-bs-target="#galleryModal" aria-label="Lihat foto: <?= e($photo['judul']) ?>">
              <img src="<?= e(base_url($photo['foto'])) ?>" alt="<?= e($photo['judul']) ?>" width="640" height="480" loading="lazy">
            </a>
          <?php else: ?><span>TODO: file foto belum tersedia</span><?php endif; ?>
          <figcaption><?= e($photo['judul']) ?><?= !empty($photo['keterangan']) ? ' · ' . e($photo['keterangan']) : '' ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="content-box empty-state"><i class="bi bi-images" aria-hidden="true"></i><h3>Belum ada dokumentasi</h3><p>TODO: unggah foto kegiatan resmi dengan izin publikasi melalui dashboard administrator.</p></div>
  <?php endif; ?>
</div></main>
<div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="galleryModalTitle"></h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body text-center">
        <img src="" alt="" class="img-fluid" style="max-height:75vh">
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
