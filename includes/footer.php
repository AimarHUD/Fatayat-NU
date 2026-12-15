<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <?php if (local_asset_exists((string) ($settings['logo_path'] ?? ''))): ?>
          <img class="brand-logo brand-logo-footer" src="<?= e(base_url($settings['logo_path'])) ?>" alt="Logo <?= e($settings['nama_organisasi'] ?? 'Fatayat NU') ?>" width="48" height="48">
          <?php else: ?>
          <span class="brand-mark brand-mark-light brand-mark-placeholder" aria-hidden="true">TODO</span>
          <?php endif; ?>
          <div><strong class="footer-brand"><?= e($settings['nama_organisasi'] ?? 'FATAYAT NU') ?></strong></div>
        </div>
        <p><?= e($settings['tentang_singkat'] ?? '') ?></p>
        <div class="socials">
          <?php foreach (['instagram' => 'instagram', 'youtube' => 'youtube', 'facebook' => 'facebook', 'tiktok' => 'tiktok'] as $network => $icon): ?>
            <?php if (!empty($settings[$network])): ?><a href="<?= e($settings[$network]) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(ucfirst($network)) ?> Fatayat NU Kota Tangerang"><i class="bi bi-<?= e($icon) ?>"></i></a><?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h3>Menu</h3>
        <ul class="footer-links">
          <li><a href="<?= e(base_url('index.php')) ?>">Beranda</a></li>
          <li><a href="<?= e(base_url('berita.php')) ?>">Berita</a></li>
          <li><a href="<?= e(base_url('agenda.php')) ?>">Agenda</a></li>
          <li><a href="<?= e(base_url('galeri.php')) ?>">Galeri</a></li>
          <li><a href="<?= e(base_url('koperasi.php')) ?>">Koperasi</a></li>
          <li><a href="<?= e(base_url('kemitraan.php')) ?>">Kemitraan</a></li>
          <li><a href="<?= e(base_url('tentang-kami.php')) ?>">Tentang Kami</a></li>
          <li><a href="<?= e(base_url('struktur-organisasi.php')) ?>">Struktur Organisasi</a></li>
          <li><?php $donationLabel = 'Donasi'; $donationClass = 'donation-action--footer'; require __DIR__ . '/donation-link.php'; ?></li>
        </ul>
      </div>
      <div class="col-6 col-lg-3">
        <h3>Kontak</h3>
        <ul class="footer-contact">
          <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span><?= e($settings['alamat'] ?: 'TODO: alamat sekretariat') ?></span></li>
          <li><i class="bi bi-envelope" aria-hidden="true"></i><span><?= e($settings['email'] ?: 'TODO: email resmi') ?></span></li>
          <li><i class="bi bi-whatsapp" aria-hidden="true"></i><span><?= e($settings['whatsapp'] ?: 'TODO: nomor WhatsApp') ?></span></li>
        </ul>
      </div>
      <div class="col-lg-3">
        <h3>Terhubung</h3>
        <p>Ikuti kanal resmi kami untuk mendapatkan informasi terbaru.</p>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= e($settings['nama_organisasi'] ?? 'Fatayat NU PC Kota Tangerang') ?>. Seluruh hak cipta dilindungi.</span>
      <a href="<?= e(base_url('admin/login.php')) ?>">Admin</a>
    </div>
  </div>
</footer>
<button class="back-to-top" id="backToTop" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="<?= e(base_url('assets/js/main.js')) ?>?v=<?= e((string) filemtime(__DIR__ . '/../assets/js/main.js')) ?>"></script>
</body>
</html>
