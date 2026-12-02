<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
$settings = settings($pdo);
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
<?php require __DIR__ . '/includes/footer.php'; ?>
