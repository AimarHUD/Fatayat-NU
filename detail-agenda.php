<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';

$settings = settings($pdo);
$agendaId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$statement = $pdo->prepare('SELECT * FROM agenda WHERE id = ?');
$statement->execute([$agendaId ?: 0]);
$event = $statement->fetch();

if (!$event) {
    http_response_code(404);
    $pageTitle = 'Agenda tidak ditemukan | ' . $settings['nama_organisasi'];
    $pageDescription = 'Agenda yang diminta tidak ditemukan.';
    require __DIR__ . '/includes/header.php';
    require __DIR__ . '/includes/navbar.php';
    ?>
    <main id="main-content" class="section">
      <div class="container">
        <div class="content-box empty-state">
          <i class="bi bi-calendar2-x" aria-hidden="true"></i>
          <h1 class="h3 fw-bold">Agenda tidak ditemukan</h1>
          <p>Agenda mungkin telah dihapus atau tautannya tidak valid.</p>
          <a class="btn btn-primary-custom mt-2" href="<?= e(base_url('agenda.php')) ?>">Kembali ke Agenda</a>
        </div>
      </div>
    </main>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$statement = $pdo->prepare('SELECT * FROM agenda_tokoh WHERE agenda_id = ? ORDER BY urutan, id');
$statement->execute([(int) $event['id']]);
$speakers = $statement->fetchAll();
$registrationUrl = (string) ($event['registration_url'] ?? '');
if (!filter_var($registrationUrl, FILTER_VALIDATE_URL)
    || !in_array(strtolower((string) parse_url($registrationUrl, PHP_URL_SCHEME)), ['http', 'https'], true)
) {
    $registrationUrl = base_url('kontak.php');
}
$pageTitle = $event['judul'] . ' | Agenda | ' . $settings['nama_organisasi'];
$pageDescription = mb_strimwidth(strip_tags((string) ($event['deskripsi'] ?? '')), 0, 160, '...');
$pageBanner = [
    'theme' => 'agenda',
    'breadcrumb' => 'Agenda / Detail',
    'kicker' => $event['kategori'],
    'kicker_icon' => 'bi-calendar2-heart',
    'title' => $event['judul'],
    'description' => 'Informasi lengkap agenda kegiatan Fatayat NU PC Kota Tangerang.',
    'art_icon' => 'bi-calendar2-week',
    'float_icon_one' => 'bi-clock',
    'float_icon_two' => 'bi-geo-alt',
    'label_icon' => 'bi-calendar-check',
    'art_label' => 'Detail agenda',
];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<?php require __DIR__ . '/includes/page-banner.php'; ?>
<main id="main-content" class="section agenda-detail">
  <div class="container">
    <div class="agenda-detail-layout">
      <article class="agenda-detail-main">
        <?php if (local_asset_exists((string) $event['poster'])): ?>
          <img class="agenda-detail-poster" src="<?= e(base_url($event['poster'])) ?>" alt="Poster <?= e($event['judul']) ?>">
        <?php else: ?>
          <div class="agenda-detail-poster agenda-detail-poster--empty"><i class="bi bi-calendar2-heart" aria-hidden="true"></i><span>Agenda Fatayat NU</span></div>
        <?php endif; ?>
        <div class="agenda-detail-copy">
          <span class="agenda-category-badge"><?= e($event['kategori']) ?></span>
          <h2><?= e($event['judul']) ?></h2>
          <div class="agenda-detail-facts">
            <span><i class="bi bi-calendar3" aria-hidden="true"></i><?= e(tanggal_lengkap_indonesia($event['tanggal'])) ?></span>
            <span><i class="bi bi-clock" aria-hidden="true"></i><?= e(substr((string) $event['jam_mulai'], 0, 5)) ?> - <?= e($event['jam_selesai'] ? substr((string) $event['jam_selesai'], 0, 5) : 'selesai belum ditentukan') ?> WIB</span>
          </div>
          <section class="agenda-detail-section">
            <h3>Deskripsi Agenda</h3>
            <p class="agenda-full-description"><?= nl2br(e($event['deskripsi'])) ?></p>
          </section>
          <section class="agenda-detail-section">
            <h3>Lokasi</h3>
            <?php if ($event['location_type'] === 'online'): ?>
              <p><i class="bi bi-camera-video agenda-detail-icon" aria-hidden="true"></i> Online via Zoom</p>
              <?php if ($event['zoom_meeting_id']): ?><p><strong>Meeting ID:</strong> <?= e($event['zoom_meeting_id']) ?></p><?php endif; ?>
              <?php if ($event['zoom_passcode']): ?><p><strong>Passcode:</strong> <?= e($event['zoom_passcode']) ?></p><?php endif; ?>
              <?php if (filter_var($event['zoom_link'], FILTER_VALIDATE_URL)
                  && in_array(strtolower((string) parse_url($event['zoom_link'], PHP_URL_SCHEME)), ['http', 'https'], true)
              ): ?>
                <a class="btn btn-primary-custom mt-2" href="<?= e($event['zoom_link']) ?>" target="_blank" rel="noopener noreferrer"><i class="bi bi-camera-video me-2" aria-hidden="true"></i>Gabung Zoom</a>
              <?php endif; ?>
            <?php else: ?>
              <p><i class="bi bi-geo-alt agenda-detail-icon" aria-hidden="true"></i> <strong><?= e($event['venue_name']) ?></strong></p>
              <p><?= nl2br(e($event['address'])) ?></p>
              <?php $mapQuery = trim((string) $event['venue_name'] . ' ' . (string) $event['address']); ?>
              <?php if ($mapQuery !== ''): ?>
                <a class="btn btn-outline-success mt-2" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode($mapQuery)) ?>" target="_blank" rel="noopener noreferrer"><i class="bi bi-map me-2" aria-hidden="true"></i>Buka di Google Maps</a>
              <?php endif; ?>
            <?php endif; ?>
          </section>
          <section class="agenda-detail-section">
            <h3>Tokoh yang Hadir</h3>
            <?php if ($speakers): ?>
              <div class="agenda-speaker-cards">
                <?php foreach ($speakers as $speaker): ?>
                  <article class="agenda-speaker-card">
                    <?php if (local_asset_exists((string) $speaker['foto'])): ?>
                      <img src="<?= e(base_url($speaker['foto'])) ?>" alt="<?= e($speaker['nama']) ?>" loading="lazy">
                    <?php else: ?>
                      <span class="agenda-speaker-avatar"><i class="bi bi-person" aria-hidden="true"></i></span>
                    <?php endif; ?>
                    <div><h4><?= e($speaker['nama']) ?></h4><?php if ($speaker['jabatan']): ?><p><?= e($speaker['jabatan']) ?></p><?php endif; ?></div>
                  </article>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <p class="text-secondary">Informasi tokoh yang hadir belum tersedia.</p>
            <?php endif; ?>
          </section>
          <a class="btn btn-primary-custom agenda-detail-register" href="<?= e($registrationUrl) ?>" target="_blank" rel="noopener noreferrer">Daftar Sekarang</a>
        </div>
      </article>
      <aside class="agenda-detail-aside">
        <h2>Ringkasan Agenda</h2>
        <p><i class="bi bi-tag" aria-hidden="true"></i><?= e($event['kategori']) ?></p>
        <p><i class="bi bi-calendar3" aria-hidden="true"></i><?= e(tanggal_lengkap_indonesia($event['tanggal'])) ?></p>
        <p><i class="bi bi-clock" aria-hidden="true"></i><?= e(substr((string) $event['jam_mulai'], 0, 5)) ?> - <?= e($event['jam_selesai'] ? substr((string) $event['jam_selesai'], 0, 5) : 'selesai belum ditentukan') ?> WIB</p>
        <a href="<?= e(base_url('agenda.php')) ?>" class="btn btn-outline-success w-100 mt-2">Kembali ke Agenda</a>
      </aside>
    </div>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
