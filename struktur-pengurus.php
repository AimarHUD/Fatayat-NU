<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';

$settings = settings($pdo);
$board = require __DIR__ . '/data/struktur-pengurus.php';
$pageTitle = 'Susunan Kepengurusan | ' . $settings['nama_organisasi'];
$pageDescription = 'Susunan Kepengurusan Pimpinan Cabang Fatayat Nahdlatul Ulama Kota Tangerang periode 2025–2030.';
$periodLabel = str_replace(' - ', '–', $board['periode']);
$logoPath = 'assets/images/logo.svg';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main id="main-content" class="structure-page">
  <header class="structure-heading">
    <div class="container">
      <div class="structure-heading-ornament" aria-hidden="true"><span></span><i class="bi bi-stars"></i><span></span></div>
      <div class="structure-heading-row">
        <img src="<?= e(base_url($logoPath)) ?>" alt="Logo Fatayat NU Kota Tangerang" width="72" height="72">
        <div class="structure-heading-copy">
          <p class="structure-heading-kicker">Struktur Kepengurusan</p>
          <h1>Susunan Kepengurusan</h1>
          <p class="structure-heading-subtitle">Pimpinan Cabang Fatayat Nahdlatul Ulama Kota Tangerang — Periode <?= e($periodLabel) ?></p>
        </div>
        <img src="<?= e(base_url($logoPath)) ?>" alt="Logo Fatayat NU Kota Tangerang" width="72" height="72">
      </div>
      <div class="structure-heading-ornament structure-heading-ornament--bottom" aria-hidden="true"><span></span><i class="bi bi-stars"></i><span></span></div>
    </div>
  </header>

  <div class="container structure-content">
    <section class="structure-councils" aria-label="Penasihat, dewan pembina, dan dewan kehormatan">
      <section class="structure-council-group" aria-labelledby="structure-advisors-title" data-aos="fade-up">
        <h2 id="structure-advisors-title">Penasehat</h2>
        <div class="structure-advisory-plaques">
          <?php foreach ($board['penasehat'] as $office): ?>
            <article class="structure-advisory-plaque" tabindex="0"><?= e($office) ?></article>
          <?php endforeach; ?>
        </div>
      </section>
      <section class="structure-council-group" aria-labelledby="structure-pembina-title" data-aos="fade-up">
        <h2 id="structure-pembina-title">Dewan Pembina</h2>
        <div class="structure-council-people">
          <?php foreach ($board['dewanPembina'] as $person): ?>
            <?php $pengurusCard = ['jabatan' => 'Dewan Pembina', 'nama' => $person['nama'], 'foto' => $person['foto'] ?? '', 'warna' => 'support']; ?>
            <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
      <section class="structure-council-group" aria-labelledby="structure-honor-title" data-aos="fade-up">
        <h2 id="structure-honor-title">Dewan Kehormatan</h2>
        <div class="structure-council-people">
          <?php foreach ($board['dewanKehormatan'] as $person): ?>
            <?php $pengurusCard = ['jabatan' => 'Dewan Kehormatan', 'nama' => $person['nama'], 'foto' => $person['foto'] ?? '', 'warna' => 'support']; ?>
            <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
    </section>

    <div class="structure-main-connector" aria-hidden="true"></div>
    <section class="structure-chair" aria-labelledby="structure-chair-title" data-aos="fade-up">
      <h2 class="visually-hidden" id="structure-chair-title">Ketua</h2>
      <?php $pengurusCard = $board['pimpinanHarian']['ketua'] + ['warna' => 'chair', 'ukuran' => 'featured']; ?>
      <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
    </section>

    <div class="structure-chair-connector" aria-hidden="true"></div>
    <section class="structure-deputies" aria-labelledby="structure-deputies-title">
      <h2 class="visually-hidden" id="structure-deputies-title">Wakil Ketua</h2>
      <?php foreach ($board['pimpinanHarian']['wakilKetua'] as $person): ?>
        <div class="structure-deputy" data-aos="fade-up">
          <?php $pengurusCard = $person + ['warna' => 'leadership']; ?>
          <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
        </div>
      <?php endforeach; ?>
    </section>

    <div class="structure-officer-connector" aria-hidden="true"></div>
    <section class="structure-officer-groups" aria-label="Sekretaris dan bendahara">
      <section class="structure-officer-group" aria-labelledby="structure-secretary-title" data-aos="fade-up">
        <h2 id="structure-secretary-title">Sekretaris</h2>
        <div class="structure-officer-list">
          <?php foreach ($board['pimpinanHarian']['sekretaris'] as $person): ?>
            <?php $pengurusCard = $person + ['warna' => 'leadership']; ?>
            <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
      <section class="structure-officer-group" aria-labelledby="structure-treasurer-title" data-aos="fade-up">
        <h2 id="structure-treasurer-title">Bendahara</h2>
        <div class="structure-officer-list">
          <?php foreach ($board['pimpinanHarian']['bendahara'] as $person): ?>
            <?php $pengurusCard = $person + ['warna' => 'leadership']; ?>
            <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
    </section>

    <section class="structure-section" aria-labelledby="structure-fields-title">
      <div class="structure-section-ornament" aria-hidden="true"><span></span><i class="bi bi-stars"></i><span></span></div>
      <div class="structure-section-heading">
        <p class="structure-heading-kicker">Bidang Kerja</p>
        <h2 id="structure-fields-title">Bidang</h2>
      </div>
      <div class="structure-field-grid">
        <?php foreach ($board['bidang'] as $index => $field): ?>
          <details class="structure-detail-card structure-field-card" data-board-accordion<?= $index === 0 ? ' open' : '' ?> data-aos="fade-up">
            <summary><span><?= e($field['nama']) ?></span><i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
            <div class="structure-detail-content">
              <h3 class="structure-highlight-label">Koordinator</h3>
              <?php $pengurusCard = ['jabatan' => 'Koordinator', 'nama' => $field['koordinator']['nama'], 'foto' => $field['koordinator']['foto'] ?? '', 'warna' => 'field']; ?>
              <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
              <h3 class="structure-list-heading">Anggota</h3>
              <ul class="structure-member-list">
                <?php foreach ($field['anggota'] as $member): ?><li><?= e($member) ?></li><?php endforeach; ?>
              </ul>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="structure-section structure-institutions" aria-labelledby="structure-institutions-title">
      <div class="structure-section-ornament" aria-hidden="true"><span></span><i class="bi bi-stars"></i><span></span></div>
      <div class="structure-section-heading">
        <p class="structure-heading-kicker">Perangkat Organisasi</p>
        <h2 id="structure-institutions-title">Lembaga-Lembaga</h2>
      </div>
      <div class="structure-institution-grid">
        <?php foreach ($board['lembaga'] as $institution): ?>
          <details class="structure-detail-card structure-institution-card" data-board-accordion open data-aos="fade-up">
            <summary><span><?= e($institution['nama']) ?></span><i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
            <div class="structure-detail-content">
              <h3 class="structure-highlight-label">Ketua</h3>
              <?php $pengurusCard = ['jabatan' => 'Ketua', 'nama' => $institution['ketua']['nama'], 'foto' => $institution['ketua']['foto'] ?? '', 'warna' => 'field']; ?>
              <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
              <ul class="structure-institution-members">
                <?php foreach ($institution['anggota'] as $member): ?>
                  <li><span><?= e($member['jabatan']) ?></span><strong><?= e($member['nama']) ?></strong></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    </section>

    <footer class="structure-contact" aria-labelledby="structure-contact-title">
      <div class="structure-section-ornament" aria-hidden="true"><span></span><i class="bi bi-stars"></i><span></span></div>
      <h2 id="structure-contact-title">Kontak</h2>
      <address>
        <span><i class="bi bi-geo-alt" aria-hidden="true"></i><?= e($board['kontak']['alamat']) ?></span>
        <a href="mailto:<?= e($board['kontak']['email']) ?>"><i class="bi bi-envelope" aria-hidden="true"></i><?= e($board['kontak']['email']) ?></a>
      </address>
    </footer>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
