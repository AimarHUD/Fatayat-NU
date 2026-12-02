<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
$settings = settings($pdo);
$pageTitle = 'Struktur Organisasi | ' . $settings['nama_organisasi'];
$pageDescription = 'Susunan pengurus Fatayat NU PC Kabupaten Tangerang.';
$board = $pdo->query('SELECT * FROM pengurus ORDER BY id')->fetchAll();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<header class="page-header"><div class="container"><div class="breadcrumb-custom mb-2">Beranda / Tentang Kami / Struktur Organisasi</div><h1>Struktur Organisasi</h1></div></header>
<main id="main-content" class="section"><div class="container">
  <div class="section-kicker">Kepengurusan</div>
  <h2 class="section-title mb-4">Pengurus Organisasi</h2>
  <?php if ($board): ?>
    <div class="row g-4">
      <?php foreach ($board as $person): ?>
        <div class="col-6 col-lg-3"><article class="program-card text-center">
          <div class="portrait mb-3 board-portrait">
            <?php if (local_asset_exists((string) ($person['foto'] ?? ''))): ?><img src="<?= e(base_url($person['foto'])) ?>" alt="Foto <?= e($person['nama']) ?>" width="320" height="320" loading="lazy"><?php else: ?><i class="bi bi-person" aria-hidden="true"></i><span>Foto belum tersedia</span><?php endif; ?>
          </div>
          <h3><?= e($person['nama']) ?></h3><p><?= e($person['jabatan']) ?></p>
          <?php if (!empty($person['bidang'])): ?><small class="text-success"><?= e($person['bidang']) ?></small><?php endif; ?>
        </article></div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="content-box empty-state"><i class="bi bi-person-badge" aria-hidden="true"></i><h3>Data pengurus belum tersedia</h3><p>TODO: isi nama dan jabatan pengurus resmi melalui dashboard administrator.</p></div>
  <?php endif; ?>
</div></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
