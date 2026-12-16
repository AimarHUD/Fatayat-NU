<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$statement = $pdo->prepare('SELECT * FROM mitra WHERE slug = ? AND aktif = 1 LIMIT 1');
$statement->execute([$slug]);
$partner = $statement->fetch();
$settings = settings($pdo);
$activePage = 'mitra-detail';
$activePartnerSlug = $partner['slug'] ?? '';
$pageTitle = $partner ? $partner['nama'] . ' | ' . $settings['nama_organisasi'] : 'Mitra tidak ditemukan | ' . $settings['nama_organisasi'];
$pageDescription = $partner ? (string) ($partner['subjudul'] ?? '') : 'Halaman mitra yang diminta tidak tersedia.';
if (!$partner) {
    http_response_code(404);
}

$itemsByType = [];
if ($partner) {
    $itemStatement = $pdo->prepare('SELECT jenis, judul, isi, gambar, urutan FROM mitra_item WHERE mitra_id = ? ORDER BY jenis, urutan, id');
    $itemStatement->execute([(int) $partner['id']]);
    foreach ($itemStatement->fetchAll() as $item) {
        $itemsByType[$item['jenis']][] = $item;
    }
}
$items = static function (string $type) use (&$itemsByType): array {
    return array_values(array_filter(
        $itemsByType[$type] ?? [],
        static fn (array $item): bool => trim((string) $item['judul']) !== '' || trim((string) $item['isi']) !== '' || trim((string) $item['gambar']) !== ''
    ));
};
$renderLines = static function (string $text): string {
    $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', $text) ?: []), static fn (string $line): bool => $line !== ''));
    if (!$lines) {
        return '';
    }
    return '<ul class="partner-detail-bullets">' . implode('', array_map(
        static fn (string $line): string => '<li>' . e($line) . '</li>',
        $lines
    )) . '</ul>';
};
$renderText = static fn (string $text): string => nl2br(e($text));

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<?php if (!$partner): ?>
  <main id="main-content" class="section">
    <div class="container text-center">
      <div class="section-kicker">Kemitraan</div>
      <h1 class="section-title">Halaman mitra tidak ditemukan</h1>
      <p class="section-desc mx-auto">Mitra mungkin tidak tersedia atau sedang tidak aktif.</p>
      <a class="btn btn-primary-custom mt-3" href="<?= e(base_url('kemitraan.php')) ?>">Lihat semua mitra</a>
    </div>
  </main>
<?php else: ?>
  <?php
  $metrics = array_values(array_filter(
      $items('pencapaian'),
      static fn (array $item): bool => trim((string) $item['judul']) !== '' && trim((string) $item['isi']) !== ''
  ));
  $goals = $items('tujuan');
  $programs = $items('program');
  $strengths = $items('keunggulan');
  $structure = $items('struktur');
  $achievements = $items('pencapaian_penting');
  $cooperations = $items('kerjasama');
  $contacts = array_filter([
      'hotline' => trim((string) ($partner['kontak_hotline'] ?? '')),
      'email' => trim((string) ($partner['kontak_email'] ?? '')),
      'alamat' => trim((string) ($partner['kontak_alamat'] ?? '')),
  ]);
  ?>
  <header class="partner-detail-hero">
    <div class="container partner-detail-hero-inner">
      <?php if (local_asset_exists((string) ($partner['logo'] ?? ''))): ?>
        <img class="partner-detail-logo" src="<?= e(base_url($partner['logo'])) ?>" alt="Logo <?= e($partner['nama']) ?>">
      <?php else: ?>
        <span class="partner-detail-logo partner-detail-logo-placeholder" aria-hidden="true"><i class="bi bi-people"></i></span>
      <?php endif; ?>
      <div>
        <p class="partner-detail-kicker mb-1">Mitra Fatayat NU PC Kota Tangerang</p>
        <h1><?= e($partner['nama']) ?></h1>
        <?php if (trim((string) $partner['subjudul']) !== ''): ?>
          <p class="partner-detail-subtitle mb-0"><?= e($partner['subjudul']) ?></p>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main id="main-content" class="partner-detail">
    <?php if (trim((string) $partner['tentang']) !== '' || $metrics): ?>
      <section class="section partner-detail-section">
        <div class="container">
          <div class="row g-4 g-lg-5">
            <?php if (trim((string) $partner['tentang']) !== ''): ?>
              <div class="<?= $metrics ? 'col-lg-6' : 'col-12' ?>">
                <h2 class="partner-detail-heading"><i class="bi bi-shield-check" aria-hidden="true"></i><?= e($partner['judul_tentang'] ?: 'Tentang') ?></h2>
                <div class="partner-detail-copy"><?= $renderText((string) $partner['tentang']) ?></div>
              </div>
            <?php endif; ?>
            <?php if ($metrics): ?>
              <div class="<?= trim((string) $partner['tentang']) !== '' ? 'col-lg-6' : 'col-12' ?>">
                <h2 class="partner-detail-heading"><i class="bi bi-award" aria-hidden="true"></i><?= e($partner['judul_pencapaian'] ?: 'Pencapaian') ?></h2>
                <div class="partner-detail-metrics">
                  <?php foreach ($metrics as $metric): ?>
                    <div class="partner-detail-metric">
                      <strong><?= e($metric['isi']) ?></strong>
                      <span><?= e($metric['judul']) ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($goals): ?>
      <section class="section partner-detail-section partner-detail-section--compact">
        <div class="container">
          <h2 class="partner-detail-heading"><i class="bi bi-bullseye" aria-hidden="true"></i><?= e($partner['judul_tujuan'] ?: 'Tujuan Utama') ?></h2>
          <div class="row g-3">
            <?php foreach ($goals as $goal): ?>
              <div class="col-md-6 col-lg-4">
                <article class="partner-detail-goal">
                  <i class="bi bi-check2-circle" aria-hidden="true"></i>
                  <div>
                    <?php if (trim((string) $goal['judul']) !== ''): ?><h3><?= e($goal['judul']) ?></h3><?php endif; ?>
                    <?php if (trim((string) $goal['isi']) !== ''): ?><p><?= $renderText((string) $goal['isi']) ?></p><?php endif; ?>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($programs): ?>
      <section class="section partner-detail-section partner-detail-section--soft">
        <div class="container">
          <h2 class="partner-detail-heading"><i class="bi bi-award" aria-hidden="true"></i><?= e($partner['judul_program'] ?: 'Program Unggulan') ?></h2>
          <div class="row g-3">
            <?php foreach ($programs as $program): ?>
              <div class="col-md-6">
                <article class="partner-detail-program">
                  <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                  <div>
                    <?php if (trim((string) $program['judul']) !== ''): ?><h3><?= e($program['judul']) ?></h3><?php endif; ?>
                    <?= $renderLines((string) $program['isi']) ?>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($strengths || $structure): ?>
      <section class="section partner-detail-section">
        <div class="container">
          <div class="row g-4 g-lg-5">
            <?php if ($strengths): ?>
              <div class="<?= $structure ? 'col-lg-6' : 'col-12' ?>">
                <h2 class="partner-detail-heading"><i class="bi bi-check-circle" aria-hidden="true"></i><?= e($partner['judul_keunggulan'] ?: 'Keunggulan') ?></h2>
                <div class="partner-detail-strengths">
                  <?php foreach ($strengths as $strength): ?>
                    <article><i class="bi bi-arrow-repeat" aria-hidden="true"></i><div>
                      <?php if (trim((string) $strength['judul']) !== ''): ?><h3><?= e($strength['judul']) ?></h3><?php endif; ?>
                      <?php if (trim((string) $strength['isi']) !== ''): ?><p><?= $renderText((string) $strength['isi']) ?></p><?php endif; ?>
                    </div></article>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>
            <?php if ($structure): ?>
              <div class="<?= $strengths ? 'col-lg-6' : 'col-12' ?>">
                <h2 class="partner-detail-heading"><i class="bi bi-building" aria-hidden="true"></i><?= e($partner['judul_struktur'] ?: 'Struktur Organisasi') ?></h2>
                <div class="partner-detail-structure">
                  <?php foreach ($structure as $person): ?>
                    <article class="partner-detail-person">
                      <?php if (local_asset_exists((string) $person['gambar'])): ?>
                        <img src="<?= e(base_url($person['gambar'])) ?>" alt="<?= e($person['isi'] ?: $person['judul']) ?>">
                      <?php else: ?>
                        <span class="partner-detail-person-placeholder" aria-hidden="true"><i class="bi bi-person"></i></span>
                      <?php endif; ?>
                      <div>
                        <?php if (trim((string) $person['judul']) !== ''): ?><h3><?= e($person['judul']) ?></h3><?php endif; ?>
                        <?php if (trim((string) $person['isi']) !== ''): ?><p><?= e($person['isi']) ?></p><?php endif; ?>
                      </div>
                    </article>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($achievements || trim((string) $partner['visi_masa_depan']) !== ''): ?>
      <section class="section partner-detail-section partner-detail-section--soft">
        <div class="container">
          <div class="row g-4 g-lg-5">
            <?php if ($achievements): ?>
              <div class="<?= trim((string) $partner['visi_masa_depan']) !== '' ? 'col-lg-6' : 'col-12' ?>">
                <h2 class="partner-detail-heading"><i class="bi bi-award" aria-hidden="true"></i><?= e($partner['judul_pencapaian_penting'] ?: 'Pencapaian Penting') ?></h2>
                <ul class="partner-detail-achievements">
                  <?php foreach ($achievements as $achievement): ?>
                    <li><i class="bi bi-check-circle" aria-hidden="true"></i><span><?php if (trim((string) $achievement['judul']) !== ''): ?><strong><?= e($achievement['judul']) ?></strong> <?php endif; ?><?= $renderText((string) $achievement['isi']) ?></span></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
            <?php if (trim((string) $partner['visi_masa_depan']) !== ''): ?>
              <div class="<?= $achievements ? 'col-lg-6' : 'col-12' ?>">
                <h2 class="partner-detail-heading"><i class="bi bi-star" aria-hidden="true"></i><?= e($partner['judul_visi'] ?: 'Visi Masa Depan') ?></h2>
                <div class="partner-detail-copy"><?= $renderText((string) $partner['visi_masa_depan']) ?></div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($cooperations || $contacts): ?>
      <section class="section partner-detail-section partner-detail-section--soft">
        <div class="container">
          <div class="row g-4 g-lg-5">
            <?php if ($cooperations): ?>
              <div class="<?= $contacts ? 'col-lg-6' : 'col-12' ?>">
                <h2 class="partner-detail-heading"><i class="bi bi-building" aria-hidden="true"></i><?= e($partner['judul_kerjasama'] ?: 'Kerjasama Strategis') ?></h2>
                <ul class="partner-detail-cooperation"><?php foreach ($cooperations as $cooperation): ?>
                  <li><?= e(trim((string) $cooperation['judul']) !== '' ? $cooperation['judul'] : $cooperation['isi']) ?></li>
                <?php endforeach; ?></ul>
              </div>
            <?php endif; ?>
            <?php if ($contacts): ?>
              <div class="<?= $cooperations ? 'col-lg-6' : 'col-12' ?>">
                <h2 class="partner-detail-heading"><i class="bi bi-telephone" aria-hidden="true"></i><?= e($partner['judul_kontak'] ?: 'Kontak') ?></h2>
                <?php if (trim((string) $partner['kontak_pengantar']) !== ''): ?><p><?= e($partner['kontak_pengantar']) ?></p><?php endif; ?>
                <ul class="partner-detail-contact">
                  <?php if (!empty($contacts['hotline'])): ?><li><i class="bi bi-telephone" aria-hidden="true"></i><span><?= e($contacts['hotline']) ?></span></li><?php endif; ?>
                  <?php if (!empty($contacts['email'])): ?><li><i class="bi bi-envelope" aria-hidden="true"></i><span><?= e($contacts['email']) ?></span></li><?php endif; ?>
                  <?php if (!empty($contacts['alamat'])): ?><li><i class="bi bi-geo-alt" aria-hidden="true"></i><span><?= e($contacts['alamat']) ?></span></li><?php endif; ?>
                </ul>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php if (trim((string) $partner['kutipan']) !== ''): ?>
      <section class="partner-detail-quote">
        <div class="container"><blockquote>“<?= e($partner['kutipan']) ?>”</blockquote></div>
      </section>
    <?php endif; ?>
  </main>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
