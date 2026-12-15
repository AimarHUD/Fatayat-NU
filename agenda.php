<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
$settings = settings($pdo);
$raker = require __DIR__ . '/config/raker.php';
$pkm = require __DIR__ . '/config/pkm.php';
$pageTitle = 'Agenda | ' . $settings['nama_organisasi'];
$pageDescription = 'Jadwal kegiatan resmi Fatayat NU PC Kabupaten Tangerang.';
$pageBanner = [
    'theme' => 'agenda',
    'breadcrumb' => 'Agenda',
    'kicker' => 'Waktu untuk bergerak',
    'kicker_icon' => 'bi-calendar2-heart',
    'title' => 'Agenda Kegiatan',
    'description' => 'Lihat jadwal kegiatan yang menjadi ruang belajar, silaturahmi, dan pengabdian.',
    'art_icon' => 'bi-calendar2-week',
    'float_icon_one' => 'bi-clock-history',
    'float_icon_two' => 'bi-geo-alt',
    'label_icon' => 'bi-calendar-check',
    'art_label' => 'Catat waktunya',
];
$events = $pdo->query("SELECT * FROM agenda WHERE status='publikasi' AND tanggal_mulai >= NOW() ORDER BY tanggal_mulai ASC")->fetchAll();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<?php require __DIR__ . '/includes/page-banner.php'; ?>
<main id="main-content" class="section"><div class="container">
  <div class="section-kicker">Informasi Resmi</div>
  <h2 class="section-title mb-4">Jadwal Mendatang</h2>
  <?php if ($events): ?>
    <div class="agenda-list">
      <?php foreach ($events as $event): ?>
        <article class="agenda-card">
          <div class="agenda-date"><strong><?= e(date('d', strtotime($event['tanggal_mulai']))) ?></strong><span><?= e(strtoupper(substr((explode(' ', tanggal_indonesia($event['tanggal_mulai']))[1] ?? ''), 0, 3))) ?></span></div>
          <div class="agenda-details">
            <h3><?= e($event['judul']) ?></h3>
            <p><?= e($event['deskripsi']) ?></p>
            <div><span><i class="bi bi-calendar3" aria-hidden="true"></i> <?= e(tanggal_indonesia($event['tanggal_mulai'], true)) ?></span><?php if ($event['lokasi']): ?><span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($event['lokasi']) ?></span><?php endif; ?></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="content-box empty-state"><i class="bi bi-calendar2-event" aria-hidden="true"></i><h3>Belum ada agenda mendatang</h3><p>Jadwal resmi akan ditampilkan setelah dikonfirmasi oleh pengurus.</p></div>
  <?php endif; ?>
</div></main>
<section class="section section-soft" aria-labelledby="archive-title">
  <div class="container">
    <div class="section-kicker">Arsip Kegiatan</div>
    <h2 class="section-title mb-3" id="archive-title">Dokumentasi Kegiatan</h2>
    <article class="agenda-archive-card" id="raker-ii">
      <div class="agenda-archive-heading">
        <div>
          <h3><?= e($raker['title']) ?></h3>
          <p><?= e($raker['description']) ?></p>
        </div>
        <div class="agenda-archive-meta">
          <span><i class="bi bi-calendar3" aria-hidden="true"></i> <?= e($raker['date_label']) ?></span>
          <span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($raker['location']) ?></span>
        </div>
      </div>
      <div class="gallery-grid agenda-archive-gallery">
        <?php foreach ($raker['photos'] as $photo): ?>
          <figure class="gallery-item">
            <img src="<?= e(base_url($photo['foto'])) ?>" alt="<?= e($photo['judul']) ?>" width="640" height="480" loading="lazy">
            <figcaption><?= e($photo['judul']) ?></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
      <p class="gallery-source-note"><?= e($raker['disclosure']) ?> <a href="<?= e($raker['source_url']) ?>" target="_blank" rel="noopener noreferrer">Sumber dokumentasi Raker II PC Fatayat NU Kota Tangerang</a>.</p>
    </article>
    <article class="agenda-archive-card agenda-archive-card--secondary" id="pkm-ciledug">
      <div class="agenda-archive-heading">
        <div>
          <h3><?= e($pkm['title']) ?></h3>
          <p><?= e($pkm['description']) ?></p>
        </div>
        <div class="agenda-archive-meta">
          <span><i class="bi bi-calendar3" aria-hidden="true"></i> <?= e($pkm['date_label']) ?></span>
          <span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($pkm['location']) ?></span>
        </div>
      </div>
      <div class="gallery-grid agenda-archive-gallery">
        <?php foreach ($pkm['photos'] as $photo): ?>
          <figure class="gallery-item">
            <img src="<?= e(base_url($photo['foto'])) ?>" alt="<?= e($photo['judul']) ?>" width="640" height="480" loading="lazy">
            <figcaption><?= e($photo['judul']) ?></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
      <p class="gallery-source-note">Penyelenggara dan tanggal kegiatan belum terkonfirmasi. <a href="<?= e($pkm['source_url']) ?>" target="_blank" rel="noopener noreferrer">Sumber foto PKM</a>.</p>
    </article>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
