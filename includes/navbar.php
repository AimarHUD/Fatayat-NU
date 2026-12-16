<nav class="navbar navbar-expand-xl fixed-top site-navbar" id="mainNavbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(base_url('index.php')) ?>">
      <?php if (local_asset_exists((string) ($siteLogoPath ?? ''))): ?>
        <img class="brand-logo" src="<?= e(base_url($siteLogoPath)) ?>" alt="Logo <?= e($settings['nama_organisasi'] ?? 'Fatayat NU') ?>" width="48" height="48">
      <?php else: ?>
        <span class="brand-mark brand-mark-placeholder" aria-hidden="true"><i class="bi bi-stars"></i></span>
      <?php endif; ?>
      <div class="brand-copy">
        <strong>FATAYAT NU</strong>
        <span>PC Kota Tangerang</span>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-expanded="false" aria-controls="mainNav" aria-label="Buka navigasi">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <button class="nav-close btn" type="button" aria-label="Tutup navigasi"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="<?= e(base_url('index.php')) ?>">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(base_url('berita.php')) ?>">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(base_url('agenda.php')) ?>">Agenda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(base_url('galeri.php')) ?>">Galeri</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(base_url('koperasi.php')) ?>">Koperasi</a></li>
        <?php
        $partnerLinks = $pdo->query("SELECT nama, slug FROM mitra WHERE aktif = 1 AND slug IS NOT NULL AND slug <> '' ORDER BY urutan, id")->fetchAll();
        $partnershipActive = in_array($activePage ?? '', ['kemitraan', 'mitra-detail'], true);
        ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle<?= $partnershipActive ? ' active' : '' ?>" href="<?= e(base_url('kemitraan.php')) ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false"<?= $partnershipActive ? ' aria-current="page"' : '' ?>>Kemitraan</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item<?= ($activePage ?? '') === 'kemitraan' ? ' active' : '' ?>" href="<?= e(base_url('kemitraan.php')) ?>"<?= ($activePage ?? '') === 'kemitraan' ? ' aria-current="page"' : '' ?>>Semua Mitra &amp; Pengajuan</a></li>
            <?php foreach ($partnerLinks as $partnerLink): ?>
              <?php $partnerLinkActive = ($activePartnerSlug ?? '') === $partnerLink['slug']; ?>
              <?php $partnerLinkLabel = ['ihf' => 'IHF', 'lkp3a' => 'LKP3A', 'fordaf' => 'FORDAF'][$partnerLink['slug']] ?? $partnerLink['nama']; ?>
              <li><a class="dropdown-item<?= $partnerLinkActive ? ' active' : '' ?>" href="<?= e(base_url('mitra-detail.php?slug=' . rawurlencode($partnerLink['slug']))) ?>"<?= $partnerLinkActive ? ' aria-current="page"' : '' ?>><?= e($partnerLinkLabel) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle<?= ($activePage ?? '') === 'struktur-pengurus' ? ' active' : '' ?>" href="<?= e(base_url('tentang-kami.php')) ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">Tentang Kami</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= e(base_url('tentang-kami.php')) ?>">Profil Organisasi</a></li>
            <li><a class="dropdown-item" href="<?= e(base_url('tentang-kami.php#visi-misi')) ?>">Visi &amp; Misi</a></li>
            <li><a class="dropdown-item<?= ($activePage ?? '') === 'struktur-pengurus' ? ' active' : '' ?>" href="<?= e(base_url('struktur-pengurus.php')) ?>"<?= ($activePage ?? '') === 'struktur-pengurus' ? ' aria-current="page"' : '' ?>>Struktur Pengurus</a></li>
          </ul>
        </li>
        <li class="nav-item donation-nav-item">
          <?php $donationLabel = 'Donasi'; $donationClass = 'donation-action--nav'; require __DIR__ . '/donation-link.php'; ?>
        </li>
        <li class="nav-item ms-lg-3"><a class="btn btn-primary-custom btn-sm" href="<?= e(base_url('kontak.php')) ?>">Hubungi Kami</a></li>
      </ul>
    </div>
  </div>
</nav>
