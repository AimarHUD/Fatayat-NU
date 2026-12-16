<?php
$agendaCardSpeakers = $agendaSpeakers[(int) $event['id']] ?? [];
$agendaCardLocation = $event['location_type'] === 'online'
    ? 'Online via Zoom'
    : implode(' · ', array_filter([(string) ($event['venue_name'] ?? ''), (string) ($event['address'] ?? '')]));
$agendaCardSpeaker = $agendaCardSpeakers
    ? $agendaCardSpeakers[0]['nama'] . (count($agendaCardSpeakers) > 1 ? ' +' . (count($agendaCardSpeakers) - 1) . ' lainnya' : '')
    : 'Tokoh belum diumumkan';
$registrationUrl = (string) ($event['registration_url'] ?? '');
if (!filter_var($registrationUrl, FILTER_VALIDATE_URL)
    || !in_array(strtolower((string) parse_url($registrationUrl, PHP_URL_SCHEME)), ['http', 'https'], true)
) {
    $registrationUrl = base_url('kontak.php');
}
?>
<article class="agenda-public-card">
  <a class="agenda-public-card-main" href="<?= e(base_url('detail-agenda.php?id=' . (int) $event['id'])) ?>" aria-label="Lihat detail agenda: <?= e($event['judul']) ?>">
    <div class="agenda-public-poster">
      <?php if (local_asset_exists((string) ($event['poster'] ?? ''))): ?>
        <img src="<?= e(base_url($event['poster'])) ?>" alt="Poster <?= e($event['judul']) ?>" loading="lazy">
      <?php else: ?>
        <span class="agenda-public-poster-placeholder"><i class="bi bi-calendar2-heart" aria-hidden="true"></i><span>Agenda Fatayat NU</span></span>
      <?php endif; ?>
      <span class="agenda-category-badge"><?= e($event['kategori'] ?: 'Lainnya') ?></span>
    </div>
    <div class="agenda-public-card-content">
      <h3><?= e($event['judul']) ?></h3>
      <ul class="agenda-public-info">
        <li><i class="bi bi-calendar3" aria-hidden="true"></i><span><?= e(tanggal_lengkap_indonesia($event['tanggal'])) ?></span></li>
        <li><i class="bi bi-clock" aria-hidden="true"></i><span><?= e(substr((string) $event['jam_mulai'], 0, 5)) ?> - <?= e($event['jam_selesai'] ? substr((string) $event['jam_selesai'], 0, 5) : 'selesai belum ditentukan') ?> WIB</span></li>
        <li><i class="bi <?= $event['location_type'] === 'online' ? 'bi-camera-video' : 'bi-geo-alt' ?>" aria-hidden="true"></i><span class="agenda-info-location"><?= e($agendaCardLocation ?: 'Lokasi belum ditentukan') ?></span></li>
        <li><i class="bi bi-people" aria-hidden="true"></i><span><?= e($agendaCardSpeaker) ?></span></li>
      </ul>
      <p class="agenda-public-description"><?= e($event['deskripsi']) ?></p>
    </div>
  </a>
  <?php if (!empty($agendaCardIsArchive)): ?>
    <a class="agenda-register-button" href="<?= e(base_url('detail-agenda.php?id=' . (int) $event['id'])) ?>">Lihat Detail Agenda</a>
  <?php else: ?>
    <a class="agenda-register-button" href="<?= e($registrationUrl) ?>" target="_blank" rel="noopener noreferrer">Daftar Sekarang</a>
  <?php endif; ?>
</article>
