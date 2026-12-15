<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
$settings = settings($pdo);
$pageTitle = 'Agenda | ' . $settings['nama_organisasi'];
$pageDescription = 'Jadwal kegiatan resmi Fatayat NU PC Kota Tangerang.';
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
$events = $pdo->query('SELECT * FROM agenda ORDER BY tanggal ASC, jam_mulai ASC')->fetchAll();
$agendaSpeakers = agenda_tokoh_per_agenda($pdo, array_column($events, 'id'));
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<?php require __DIR__ . '/includes/page-banner.php'; ?>
<main id="main-content" class="section"><div class="container">
  <div class="section-kicker">Informasi Resmi</div>
  <h2 class="section-title mb-4">Agenda Kegiatan</h2>
  <?php if ($events): ?>
    <div class="agenda-card-grid">
      <?php foreach ($events as $event): ?>
        <?php require __DIR__ . '/includes/agenda-card.php'; ?>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="content-box empty-state"><i class="bi bi-calendar2-event" aria-hidden="true"></i><h3>Belum ada agenda</h3><p>Agenda yang sudah ditambahkan pengurus akan tampil di sini.</p></div>
  <?php endif; ?>
</div></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
