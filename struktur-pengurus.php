<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';

$settings = settings($pdo);
$board = require __DIR__ . '/data/struktur-pengurus.php';
$members = $pdo->query('SELECT * FROM pengurus ORDER BY kategori, urutan, id')->fetchAll();
$people = [];
foreach ($members as $member) {
    if ($member['kategori'] === 'ketua'
        && $member['nama'] === 'Frida Amarilis, S.H.I.'
        && !local_asset_exists((string) ($member['foto'] ?? ''))
        && local_asset_exists('assets/images/ketua-frida-amarilis.png')
    ) {
        $member['foto'] = 'assets/images/ketua-frida-amarilis.png';
    }
    $people[$member['kategori']][] = $member;
}
$groupMembers = static function (array $records): array {
    $groups = [];
    foreach ($records as $record) {
        $groups[$record['kelompok']][] = $record;
    }

    return $groups;
};
$fieldGroups = $groupMembers($people['bidang'] ?? []);
$institutionGroups = $groupMembers($people['lembaga'] ?? []);
$pageTitle = 'Susunan Kepengurusan | ' . $settings['nama_organisasi'];
$pageDescription = 'Susunan Kepengurusan ' . $board['organisasi'] . ' periode 2025–2030.';
$activePage = 'struktur-pengurus';
$periodLabel = str_replace(' - ', '–', $board['periode']);
$logoPath = 'assets/images/logo-fatayat-nu.png';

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
          <p class="structure-heading-subtitle"><?= e($board['organisasi']) ?> — Periode <?= e($periodLabel) ?></p>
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
          <?php foreach ($people['penasehat'] ?? [] as $person): ?>
            <article class="structure-person-card structure-person-card--support structure-advisory-card" tabindex="0">
              <figure class="structure-person-photo">
              <?php if (!empty($person['foto']) && local_asset_exists((string) $person['foto'])): ?>
                  <img src="<?= e(base_url($person['foto'])) ?>" alt="Foto <?= e($person['nama']) ?>" width="100" height="100" loading="lazy">
                <?php else: ?>
                  <span class="structure-avatar" role="img" aria-label="Foto belum tersedia untuk <?= e($person['nama']) ?>">
                    <i class="bi bi-person-fill" aria-hidden="true"></i>
                  </span>
              <?php endif; ?>
              </figure>
              <div class="structure-person-plaque">
                <span><?= e($person['nama']) ?></span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
      <section class="structure-council-group" aria-labelledby="structure-pembina-title" data-aos="fade-up">
        <h2 id="structure-pembina-title">Dewan Pembina</h2>
        <div class="structure-council-people">
          <?php foreach ($people['dewan_pembina'] ?? [] as $person): ?>
            <?php $pengurusCard = $person + ['warna' => 'support']; ?>
            <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
      <section class="structure-council-group" aria-labelledby="structure-honor-title" data-aos="fade-up">
        <h2 id="structure-honor-title">Dewan Kehormatan</h2>
        <div class="structure-council-people">
          <?php foreach ($people['dewan_kehormatan'] ?? [] as $person): ?>
            <?php $pengurusCard = $person + ['warna' => 'support']; ?>
            <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
    </section>

    <div class="structure-main-connector" aria-hidden="true"></div>
    <section class="structure-chair" aria-labelledby="structure-chair-title" data-aos="fade-up">
      <h2 class="visually-hidden" id="structure-chair-title">Ketua</h2>
      <?php if (!empty($people['ketua'])): ?>
        <?php $pengurusCard = $people['ketua'][0] + ['warna' => 'chair', 'ukuran' => 'featured']; ?>
        <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
      <?php endif; ?>
    </section>

    <div class="structure-chair-connector" aria-hidden="true"></div>
    <section class="structure-deputies" aria-labelledby="structure-deputies-title">
      <h2 class="visually-hidden" id="structure-deputies-title">Wakil Ketua</h2>
      <?php foreach ($people['wakil_ketua'] ?? [] as $person): ?>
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
          <?php foreach ($people['sekretaris'] ?? [] as $person): ?>
            <?php $pengurusCard = $person + ['warna' => 'leadership']; ?>
            <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
      <section class="structure-officer-group" aria-labelledby="structure-treasurer-title" data-aos="fade-up">
        <h2 id="structure-treasurer-title">Bendahara</h2>
        <div class="structure-officer-list">
          <?php foreach ($people['bendahara'] ?? [] as $person): ?>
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
        <?php foreach ($fieldGroups as $fieldPeople): ?>
          <?php
            $fieldName = (string) ($fieldPeople[0]['kelompok'] ?? '');
            $coordinator = null;
            foreach ($fieldPeople as $fieldPerson) {
                if ($fieldPerson['jabatan'] === 'Koordinator') {
                    $coordinator = $fieldPerson;
                    break;
                }
            }
            $fieldMembers = array_values(array_filter(
                $fieldPeople,
                static fn (array $fieldPerson): bool => $fieldPerson['jabatan'] !== 'Koordinator'
            ));
          ?>
          <details class="structure-detail-card structure-field-card" data-board-accordion open data-aos="fade-up">
            <summary><span><?= e($fieldName) ?></span><i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
            <div class="structure-detail-content">
              <?php if ($coordinator): ?>
                <h3 class="structure-highlight-label"><?= e($coordinator['jabatan']) ?></h3>
                <?php $pengurusCard = $coordinator + ['warna' => 'field']; ?>
                <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
              <?php endif; ?>
              <?php if ($fieldMembers): ?>
                <h3 class="structure-list-heading">Anggota</h3>
                <div class="structure-field-member-grid">
                  <?php foreach ($fieldMembers as $member): ?>
                    <?php $pengurusCard = $member + ['warna' => 'field', 'ukuran' => 'member']; ?>
                    <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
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
        <?php foreach ($institutionGroups as $institutionPeople): ?>
          <?php
            $institutionName = (string) ($institutionPeople[0]['kelompok'] ?? '');
            $institutionChair = null;
            foreach ($institutionPeople as $institutionPerson) {
                if ($institutionPerson['jabatan'] === 'Ketua') {
                    $institutionChair = $institutionPerson;
                    break;
                }
            }
            $institutionMembers = array_values(array_filter(
                $institutionPeople,
                static fn (array $institutionPerson): bool => $institutionPerson['jabatan'] !== 'Ketua'
            ));
          ?>
          <details class="structure-detail-card structure-institution-card" data-board-accordion open data-aos="fade-up">
            <summary><span><?= e($institutionName) ?></span><i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
            <div class="structure-detail-content">
              <?php if ($institutionChair): ?>
                <h3 class="structure-highlight-label"><?= e($institutionChair['jabatan']) ?></h3>
                <?php $pengurusCard = $institutionChair + ['warna' => 'field']; ?>
                <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
              <?php endif; ?>
              <?php if ($institutionMembers): ?>
                <div class="structure-field-member-grid">
                  <?php foreach ($institutionMembers as $member): ?>
                    <?php $pengurusCard = $member + ['warna' => 'field', 'ukuran' => 'member']; ?>
                    <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    </section>

    <?php if (!empty($people['lainnya'])): ?>
      <section class="structure-section" aria-labelledby="structure-other-title">
        <div class="structure-section-heading">
          <h2 id="structure-other-title">Pengurus Lainnya</h2>
        </div>
        <div class="structure-officer-list">
          <?php foreach ($people['lainnya'] as $person): ?>
            <?php $pengurusCard = $person + ['warna' => 'leadership']; ?>
            <?php require __DIR__ . '/includes/struktur-pengurus-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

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
