<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$settings = settings($pdo);
$raker = require __DIR__ . '/config/raker.php';
$pkm = require __DIR__ . '/config/pkm.php';
$pageTitle = 'Fatayat NU PC Kota Tangerang';
$pageDescription = 'Informasi organisasi, berita, agenda, kegiatan, dan program pemberdayaan perempuan muda Fatayat NU PC Kota Tangerang.';
$news = $pdo->query("SELECT b.*, k.nama kategori FROM berita b LEFT JOIN kategori_berita k ON k.id=b.kategori_id WHERE b.status='publikasi' ORDER BY b.created_at DESC LIMIT 3")->fetchAll();
$databaseGallery = $pdo->query('SELECT * FROM galeri ORDER BY created_at DESC, id DESC LIMIT 9')->fetchAll();
$gallery = $databaseGallery;
$partners = $pdo->query('SELECT * FROM mitra WHERE aktif = 1 ORDER BY urutan, id LIMIT 8')->fetchAll();
$agendaColumns = $pdo->query('SHOW COLUMNS FROM agenda')->fetchAll(PDO::FETCH_COLUMN);
$usesCurrentAgendaSchema = in_array('tanggal', $agendaColumns, true) && in_array('jam_mulai', $agendaColumns, true);
$usesLegacyAgendaSchema = in_array('tanggal_mulai', $agendaColumns, true) && in_array('status', $agendaColumns, true);
$showingPastAgenda = false;
if ($usesCurrentAgendaSchema) {
    $events = $pdo->query('SELECT * FROM agenda WHERE tanggal >= CURDATE() ORDER BY tanggal ASC, jam_mulai ASC LIMIT 3')->fetchAll();
    if (!$events) {
        $events = $pdo->query('SELECT * FROM agenda ORDER BY created_at DESC, tanggal DESC LIMIT 3')->fetchAll();
        $showingPastAgenda = (bool) $events;
    }
    $agendaSpeakers = agenda_tokoh_per_agenda($pdo, array_column($events, 'id'));
} elseif ($usesLegacyAgendaSchema) {
    $events = $pdo->query("SELECT * FROM agenda WHERE status='publikasi' AND tanggal_mulai >= NOW() ORDER BY tanggal_mulai ASC LIMIT 3")->fetchAll();
    if (!$events) {
        $events = $pdo->query("SELECT * FROM agenda WHERE status='publikasi' ORDER BY tanggal_mulai DESC LIMIT 3")->fetchAll();
        $showingPastAgenda = (bool) $events;
    }
    $agendaSpeakers = [];
} else {
    throw new RuntimeException('Tabel agenda tidak memiliki kolom tanggal yang didukung.');
}
$boardRoster = require __DIR__ . '/data/struktur-pengurus.php';
$dailyLeadership = $boardRoster['pimpinanHarian'];
$dailyLeadershipCount = 1
    + count($dailyLeadership['wakilKetua'])
    + count($dailyLeadership['sekretaris'])
    + count($dailyLeadership['bendahara']);
$rosterPeopleCount = count($boardRoster['dewanPembina'])
    + count($boardRoster['dewanKehormatan'])
    + $dailyLeadershipCount;
foreach ($boardRoster['bidang'] as $field) {
    $rosterPeopleCount += 1 + count($field['anggota']);
}
foreach ($boardRoster['lembaga'] as $institution) {
    $rosterPeopleCount += 1 + count($institution['anggota']);
}
$curatedHeroPhotos = array_slice($raker['hero_photos'], 0, 2);
$curatedHeroPhotos = array_merge($curatedHeroPhotos, $pkm['hero_photos']);
$curatedPhotoPaths = array_column(array_merge($raker['photos'], $pkm['photos']), 'foto');
$additionalHeroPhotos = array_values(array_filter(
    $databaseGallery,
    static fn (array $photo): bool => !in_array($photo['foto'], $curatedPhotoPaths, true)
));
$heroSlides = array_slice(array_merge($curatedHeroPhotos, $additionalHeroPhotos), 0, 5);
$slidePlaceholders = [
    'TODO: unggah foto kegiatan resmi Fatayat NU PC Kota Tangerang.',
    'TODO: tambahkan dokumentasi kegiatan organisasi yang telah diverifikasi.',
    'TODO: gunakan foto kegiatan dengan izin publikasi.',
];
for ($i = count($heroSlides); $i < 3; $i++) {
    $heroSlides[] = ['placeholder' => true, 'judul' => $slidePlaceholders[($i - count($gallery) + 3) % count($slidePlaceholders)]];
}
$hasSlidePlaceholders = false;
foreach ($heroSlides as $slide) {
    if (empty($slide['placeholder']) && !empty($slide['foto']) && local_asset_exists((string) $slide['foto'])) {
        continue;
    }
    $hasSlidePlaceholders = true;
    break;
}
$speechParagraphs = preg_split('/\R{2,}/', trim((string) ($settings['ketua_sambutan'] ?? ''))) ?: [];
$needsSpeechReview = str_starts_with((string) ($settings['ketua_nama'] ?? ''), 'TODO')
    || str_starts_with((string) ($settings['ketua_periode'] ?? ''), 'TODO')
    || str_contains((string) ($settings['ketua_sambutan'] ?? ''), 'Draf sambutan ini perlu ditinjau');
$statDefinitions = [
    ['value' => $rosterPeopleCount, 'label' => 'Pengurus Terdata', 'icon' => 'bi-person-hearts'],
    ['value' => $dailyLeadershipCount, 'label' => 'Pimpinan Harian', 'icon' => 'bi-people'],
    ['value' => count($boardRoster['bidang']), 'label' => 'Bidang Kerja', 'icon' => 'bi-diagram-3'],
    ['value' => count($boardRoster['lembaga']), 'label' => 'Lembaga', 'icon' => 'bi-calendar2-check'],
];
$whatsapp = format_nomor_whatsapp((string) ($settings['whatsapp'] ?? ''));
$membershipUrl = $whatsapp !== ''
    ? 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode('Assalamu\'alaikum, saya ingin mengetahui informasi keanggotaan Fatayat NU PC Kota Tangerang.')
    : base_url('kontak.php?subjek=' . rawurlencode('Informasi Keanggotaan'));

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main id="main-content">
  <section class="hero" aria-labelledby="hero-title">
    <div class="container hero-grid">
      <div class="hero-content" data-aos="fade-up">
        <div class="hero-badge"><i class="bi bi-flower1" aria-hidden="true"></i> Perempuan muda berdaya</div>
        <h1 id="hero-title">FATAYAT <span>NAHDLATUL ULAMA</span></h1>
        <p>Pimpinan Cabang Kota Tangerang. Berjuang menghadirkan perempuan muda yang berilmu, berakhlak, mandiri, dan berdampak bagi umat serta bangsa.</p>
        <div class="hero-actions">
          <a class="btn btn-primary-custom" href="<?= e($membershipUrl) ?>">Gabung Jadi Anggota <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
          <a class="btn btn-outline-custom" href="<?= e(base_url('tentang-kami.php')) ?>">Kenali Kami</a>
          <a class="btn btn-outline-custom" href="#kegiatan">Lihat Kegiatan</a>
          <?php $donationLabel = 'Donasi'; $donationClass = 'donation-action--hero'; require __DIR__ . '/includes/donation-link.php'; ?>
        </div>
      </div>

      <div class="hero-slider" data-hero-slider role="region" aria-roledescription="carousel" aria-label="Dokumentasi kegiatan">
        <div class="hero-slides" aria-live="polite">
          <?php foreach ($heroSlides as $index => $slide): ?>
            <figure class="hero-slide<?= $index === 0 ? ' is-active' : '' ?>" data-hero-slide role="group" aria-roledescription="slide" aria-label="Slide <?= $index + 1 ?> dari <?= count($heroSlides) ?>" <?= $index === 0 ? '' : 'hidden' ?> aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>">
              <?php if (empty($slide['placeholder']) && !empty($slide['foto']) && local_asset_exists((string) $slide['foto'])): ?>
                <img
                  src="<?= e(base_url($slide['foto'])) ?>"
                  alt="<?= e($slide['judul']) ?>"
                  width="720" height="560"
                  <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                <figcaption><?= e($slide['judul']) ?></figcaption>
              <?php else: ?>
                <div class="hero-slide-placeholder">
                  <i class="bi bi-image" aria-hidden="true"></i>
                  <span>TODO Foto Kegiatan</span>
                  <small><?= e($slide['judul']) ?></small>
                </div>
              <?php endif; ?>
            </figure>
          <?php endforeach; ?>
        </div>
        <div class="hero-slider-controls">
          <button type="button" class="hero-slider-arrow" data-slide-prev aria-label="Slide sebelumnya"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
          <div class="hero-slider-dots" role="group" aria-label="Pilih slide">
            <?php foreach ($heroSlides as $index => $_slide): ?>
              <button type="button" data-slide-to="<?= $index ?>" aria-label="Tampilkan slide <?= $index + 1 ?>" <?= $index === 0 ? 'aria-current="true"' : '' ?>></button>
            <?php endforeach; ?>
          </div>
          <button type="button" class="hero-slider-arrow" data-slide-next aria-label="Slide berikutnya"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
          <button type="button" class="hero-slider-arrow" data-slide-toggle aria-label="Jeda perpindahan slide" aria-pressed="false"><i class="bi bi-pause-fill" aria-hidden="true"></i></button>
        </div>
        <?php if ($hasSlidePlaceholders): ?><span class="hero-slider-note">TODO: dokumentasi akan diisi dengan foto kegiatan terverifikasi.</span><?php endif; ?>
      </div>
    </div>
  </section>

  <section class="section welcome-section" aria-labelledby="welcome-title">
    <div class="container welcome-grid">
      <figure class="welcome-photo-wrap" data-aos="fade-right">
        <div class="welcome-photo">
          <?php if (local_asset_exists((string) ($settings['ketua_foto'] ?? ''))): ?>
            <img src="<?= e(base_url($settings['ketua_foto'])) ?>" alt="Foto <?= e($settings['ketua_nama']) ?>" width="520" height="640" loading="lazy">
          <?php else: ?>
            <div class="photo-placeholder" role="img" aria-label="Foto ketua belum tersedia">
              <i class="bi bi-person-hearts" aria-hidden="true"></i>
              <span>TODO: Foto Ketua</span>
            </div>
          <?php endif; ?>
        </div>
        <figcaption class="welcome-person">
          <strong><?= e($settings['ketua_nama'] ?? 'TODO: isi nama ketua PC') ?></strong>
          <span><?= e($settings['ketua_jabatan'] ?? 'Ketua PC Fatayat NU Kota Tangerang') ?></span>
          <small><?= e($settings['ketua_periode'] ?? 'TODO: isi periode kepengurusan') ?></small>
        </figcaption>
      </figure>
      <div class="welcome-card" data-aos="fade-left">
        <div class="section-kicker">Sambutan Ketua</div>
        <h2 class="section-title" id="welcome-title">Merawat Semangat, Menguatkan Perempuan Muda</h2>
        <?php if ($needsSpeechReview): ?>
          <p class="draft-notice"><i class="bi bi-info-circle" aria-hidden="true"></i> Identitas dan sambutan ketua masih berupa draf, mohon diverifikasi sebelum dipublikasikan.</p>
        <?php endif; ?>
        <div class="welcome-copy">
          <?php foreach ($speechParagraphs as $paragraph): ?>
            <?php if (trim($paragraph) !== ''): ?><p><?= nl2br(e(trim($paragraph))) ?></p><?php endif; ?>
          <?php endforeach; ?>
        </div>
        <a href="<?= e(base_url('tentang-kami.php')) ?>" class="btn btn-primary-custom mt-2">Tentang Organisasi <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
      </div>
    </div>
  </section>

  <section class="section stats-section" aria-labelledby="stats-title">
    <div class="container">
      <div class="text-center mx-auto section-heading" data-aos="fade-up">
        <div class="section-kicker">Fatayat NU dalam Angka</div>
        <h2 class="section-title" id="stats-title">Tumbuh Bersama Kader dan Masyarakat</h2>
        <p class="section-desc">Ringkasan jumlah berdasarkan susunan pengurus PC Kota Tangerang periode 2025–2030.</p>
      </div>
      <div class="stats-grid">
        <?php foreach ($statDefinitions as $stat): ?>
          <?php $value = (string) $stat['value']; ?>
          <article class="stat-card" data-aos="fade-up">
            <i class="bi <?= e($stat['icon']) ?>" aria-hidden="true"></i>
            <strong data-count="<?= e($value) ?>"><?= e($value) ?></strong>
            <span><?= e($stat['label']) ?></span>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-soft" id="program">
    <div class="container">
      <div class="text-center mx-auto section-heading" data-aos="fade-up">
        <div class="section-kicker">Program Unggulan</div>
        <h2 class="section-title">Aksi Nyata untuk Kader dan Masyarakat</h2>
      </div>
      <div class="row g-4">
        <?php
        $programs = [
          ['bi-person-check', 'Pemberdayaan Perempuan', 'Penguatan kapasitas dan kepemimpinan kader perempuan.'],
          ['bi-mortarboard', 'Pendidikan dan Pengkaderan', 'Meningkatkan ilmu, karakter, dan wawasan kebangsaan.'],
          ['bi-heart-pulse', 'Kesehatan', 'Edukasi kesehatan dan gerakan peduli keluarga.'],
          ['bi-people-fill', 'Sosial dan Keagamaan', 'Pelayanan sosial serta penguatan nilai keislaman.'],
          ['bi-shop', 'Ekonomi dan Kewirausahaan', 'Pendampingan UMKM dan ekosistem ekonomi kader.'],
          ['bi-shield-check', 'Advokasi Perempuan dan Anak', 'Pencegahan kekerasan dan perlindungan keluarga.'],
        ];
        foreach ($programs as $index => $program): ?>
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $index * 60 ?>">
            <article class="program-card">
              <div class="program-icon"><i class="bi <?= e($program[0]) ?>" aria-hidden="true"></i></div>
              <h3><?= e($program[1]) ?></h3>
              <p><?= e($program[2]) ?></p>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section" id="kegiatan" aria-labelledby="news-title">
    <div class="container">
      <div class="section-topline">
        <div><div class="section-kicker">Berita Terbaru</div><h2 class="section-title" id="news-title">Informasi dan Kegiatan</h2></div>
        <a href="<?= e(base_url('berita.php')) ?>" class="btn btn-outline-success">Semua Berita <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
      </div>
      <div class="row g-4">
        <?php if (!$news): ?>
          <div class="col-12"><div class="content-box empty-state"><i class="bi bi-newspaper" aria-hidden="true"></i><h3>Belum ada berita terverifikasi</h3><p>Berita akan ditampilkan setelah diterbitkan oleh administrator.</p></div></div>
        <?php else: foreach ($news as $index => $item): ?>
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $index * 60 ?>">
            <article class="news-card">
              <div class="news-thumb">
                <?php if (!empty($item['thumbnail'])): ?>
                  <img src="<?= e(base_url($item['thumbnail'])) ?>" alt="<?= e($item['judul']) ?>" width="640" height="420" loading="lazy">
                <?php else: ?>
                  <div class="news-placeholder"><i class="bi bi-newspaper" aria-hidden="true"></i><span>Ilustrasi berita</span></div>
                <?php endif; ?>
              </div>
              <div class="news-body">
                <div class="news-meta"><span><?= e($item['kategori'] ?: 'Berita') ?></span><time datetime="<?= e(date('Y-m-d', strtotime($item['created_at']))) ?>"><?= e(tanggal_indonesia($item['created_at'])) ?></time></div>
                <h3><?= e($item['judul']) ?></h3>
                <p class="text-secondary small"><?= e(mb_strimwidth($item['ringkasan'] ?: strip_tags($item['isi']), 0, 120, '...')) ?></p>
                <a href="<?= e(base_url('detail-berita.php?slug=' . urlencode($item['slug']))) ?>" class="fw-bold text-success">Baca Selengkapnya <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
              </div>
            </article>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </section>

  <section class="section section-soft" id="agenda" aria-labelledby="agenda-title">
    <div class="container">
      <div class="section-topline">
        <div><div class="section-kicker">Agenda</div><h2 class="section-title" id="agenda-title"><?= $showingPastAgenda ? 'Agenda Terbaru' : 'Kegiatan Mendatang' ?></h2></div>
        <a href="<?= e(base_url('agenda.php')) ?>" class="btn btn-outline-success">Semua Agenda <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
      </div>
      <?php if ($events): ?>
        <?php if ($usesLegacyAgendaSchema): ?>
          <div class="agenda-list">
            <?php foreach ($events as $event): ?>
              <article class="agenda-card">
                <div class="agenda-date"><strong><?= e(date('d', strtotime($event['tanggal_mulai']))) ?></strong><span><?= e(strtoupper(substr((explode(' ', tanggal_indonesia($event['tanggal_mulai']))[1] ?? ''), 0, 3))) ?></span></div>
                <div class="agenda-details"><h3><?= e($event['judul']) ?></h3><p><?= e($event['deskripsi']) ?></p><div><span><i class="bi bi-calendar3" aria-hidden="true"></i> <?= e(tanggal_indonesia($event['tanggal_mulai'], true)) ?></span><?php if ($event['lokasi']): ?><span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($event['lokasi']) ?></span><?php endif; ?></div></div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="agenda-card-grid agenda-card-grid--home">
            <?php foreach ($events as $event): ?>
              <?php $agendaCardIsArchive = $showingPastAgenda; ?>
              <?php require __DIR__ . '/includes/agenda-card.php'; ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="content-box empty-state"><i class="bi bi-calendar2-event" aria-hidden="true"></i><h3>Belum ada agenda</h3><p>Informasi agenda akan diperbarui setelah jadwal resmi tersedia.</p></div>
      <?php endif; ?>
    </div>
  </section>

  <section class="section donation-section" aria-labelledby="donation-hero-title">
    <div class="container donation-layout">
      <div class="donation-content">
        <div class="section-kicker"><i class="bi bi-heart-fill" aria-hidden="true"></i> BERBAGI KEBAIKAN</div>
        <h2 class="section-title" id="donation-hero-title">Mari Berdonasi untuk Perempuan dan Anak</h2>
        <p class="donation-intro">Setiap donasi Anda membantu program sosial Fatayat NU untuk perempuan dan anak. Salurkan kebaikan Anda melalui rekening resmi di bawah ini.</p>
        <div class="donation-cta">
          <a class="donation-action donation-action--primary" href="<?= e(base_url('donasi.php')) ?>">
            <span>Donasi Sekarang</span>
            <i class="bi bi-heart-fill" aria-hidden="true"></i>
          </a>
          <p class="donation-note">Anda akan diarahkan ke informasi rekening donasi resmi.</p>
        </div>
        <ul class="donation-checklist" aria-label="Informasi donasi">
          <li><i class="bi bi-shield-check" aria-hidden="true"></i><span>Rekening resmi atas nama organisasi</span></li>
          <li><i class="bi bi-people" aria-hidden="true"></i><span>Periksa kembali nama penerima sebelum transfer</span></li>
          <li><i class="bi bi-clipboard2-check" aria-hidden="true"></i><span>Simpan bukti transfer Anda</span></li>
        </ul>
      </div>
      <div class="donation-art" aria-hidden="true">
        <span class="donation-art-orbit donation-art-orbit--one"></span>
        <span class="donation-art-orbit donation-art-orbit--two"></span>
        <div class="donation-art-card">
          <span class="donation-art-heart"><i class="bi bi-heart-fill"></i></span>
          <span class="donation-art-leaf donation-art-leaf--one"><i class="bi bi-flower1"></i></span>
          <span class="donation-art-leaf donation-art-leaf--two"><i class="bi bi-stars"></i></span>
          <span class="donation-art-line donation-art-line--one"></span>
          <span class="donation-art-line donation-art-line--two"></span>
          <span class="donation-art-line donation-art-line--three"></span>
        </div>
        <span class="donation-art-caption"><i class="bi bi-heart" aria-hidden="true"></i> Kebaikan untuk sesama</span>
        <span class="donation-art-dot donation-art-dot--one"></span>
        <span class="donation-art-dot donation-art-dot--two"></span>
      </div>
    </div>
  </section>

  <section class="cta-section" aria-labelledby="membership-cta-title">
    <div class="container cta-content">
      <div class="cta-copy">
        <div class="cta-kicker"><i class="bi bi-stars" aria-hidden="true"></i> Mari Bertumbuh Bersama</div>
        <h2 id="membership-cta-title">Bergabung dan berkontribusi untuk perempuan muda yang berdaya.</h2>
        <p>Hubungi kami untuk mendapatkan informasi keanggotaan.</p>
      </div>
      <a href="<?= e($membershipUrl) ?>" class="btn btn-light px-4 py-3 fw-bold">Gabung Jadi Anggota <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
    </div>
  </section>

  <section class="section section-soft" aria-labelledby="gallery-title">
    <div class="container">
      <div class="section-topline">
        <div><div class="section-kicker">Dokumentasi</div><h2 class="section-title" id="gallery-title">Galeri Kegiatan</h2></div>
        <a href="<?= e(base_url('galeri.php')) ?>" class="btn btn-outline-success">Lihat Galeri <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
      </div>
      <?php if ($gallery): ?>
        <div class="gallery-grid">
          <?php foreach ($gallery as $index => $photo): ?>
            <figure class="gallery-item" data-aos="zoom-in" data-aos-delay="<?= ($index % 4) * 60 ?>">
              <?php if (local_asset_exists((string) $photo['foto'])): ?>
                <a class="gallery-photo-link" href="<?= e(base_url($photo['foto'])) ?>" data-lightbox="<?= e(base_url($photo['foto'])) ?>" data-title="<?= e($photo['judul']) ?>" data-bs-toggle="modal" data-bs-target="#galleryModal" aria-label="Lihat foto: <?= e($photo['judul']) ?>">
                  <img src="<?= e(base_url($photo['foto'])) ?>" alt="<?= e($photo['judul']) ?>" width="640" height="480" loading="lazy">
                </a>
              <?php else: ?><span>TODO: foto dokumentasi tidak tersedia</span><?php endif; ?>
              <figcaption><?= e($photo['judul']) ?></figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="content-box empty-state"><i class="bi bi-images" aria-hidden="true"></i><h3>Dokumentasi belum tersedia</h3><p>TODO: unggah foto kegiatan resmi yang telah memperoleh izin publikasi.</p></div>
      <?php endif; ?>
    </div>
  </section>

  <section class="section" aria-labelledby="partners-title">
    <div class="container">
      <div class="text-center mb-5"><div class="section-kicker">Kemitraan</div><h2 class="section-title" id="partners-title">Bersama Mitra untuk Dampak Lebih Luas</h2></div>
      <?php if (!$partners): ?>
        <div class="content-box empty-state"><i class="bi bi-people" aria-hidden="true"></i><h3>Informasi mitra belum tersedia</h3><p>TODO: tambahkan nama dan logo mitra setelah mendapatkan persetujuan.</p></div>
      <?php else: ?>
        <div class="row g-3">
          <?php foreach ($partners as $partner): ?>
            <?php
            $partnerSlug = trim((string) ($partner['slug'] ?? ''));
            $partnerUrl = $partnerSlug !== ''
                ? base_url('mitra-detail.php?slug=' . rawurlencode($partnerSlug))
                : base_url('kemitraan.php');
            ?>
            <div class="col-6 col-md-3"><a class="partner-card partner-card-link" href="<?= e($partnerUrl) ?>" aria-label="Lihat profil mitra <?= e($partner['nama']) ?>">
              <div class="partner-logo"><?php if ($partner['logo']): ?><img src="<?= e(base_url($partner['logo'])) ?>" alt="" width="240" height="120" loading="lazy"><?php else: ?><span><?= e($partner['nama']) ?></span><?php endif; ?></div>
              <h3><?= e($partner['nama']) ?></h3>
            </a></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/gallery-modal.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
