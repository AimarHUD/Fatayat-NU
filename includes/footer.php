<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <?php if (local_asset_exists((string) ($siteLogoPath ?? ''))): ?>
          <img class="brand-logo brand-logo-footer" src="<?= e(base_url($siteLogoPath)) ?>" alt="Logo <?= e($settings['nama_organisasi'] ?? 'Fatayat NU') ?>" width="48" height="48">
          <?php else: ?>
          <span class="brand-mark brand-mark-light brand-mark-placeholder" aria-hidden="true"><i class="bi bi-stars"></i></span>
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
          <li><?php $donationLabel = 'Donasi'; $donationClass = 'donation-action--footer'; require __DIR__ . '/donation-link.php'; ?></li>
        </ul>
      </div>
      <div class="col-6 col-lg-3">
        <h3>Kontak</h3>
        <ul class="footer-contact">
          <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span><?= e($settings['alamat'] ?: 'Alamat belum tersedia') ?></span></li>
          <li><i class="bi bi-envelope" aria-hidden="true"></i><span><?= e($settings['email'] ?: 'Email belum tersedia') ?></span></li>
          <li><i class="bi bi-whatsapp" aria-hidden="true"></i><span><?= e($settings['whatsapp'] ?: 'Kontak WhatsApp belum tersedia') ?></span></li>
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
<?php
$backgroundMusicTracks = [];
foreach ($pdo->query('SELECT judul, file_path FROM musik_latar ORDER BY urutan, id')->fetchAll() as $track) {
    $path = (string) $track['file_path'];
    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mime = match ($extension) {
        'mp3' => 'audio/mpeg',
        'm4a' => 'audio/mp4',
        'mp4' => 'video/mp4',
        'ogg', 'oga' => 'audio/ogg',
        'wav' => 'audio/wav',
        'webm' => 'video/webm',
        default => '',
    };
    if ($mime !== '' && local_asset_exists($path)) {
        $backgroundMusicTracks[] = [
            'title' => (string) $track['judul'],
            'url' => base_url($path),
            'mime' => $mime,
            'video' => in_array($extension, ['mp4', 'webm'], true),
        ];
    }
}
?>
<?php if ($backgroundMusicTracks): ?>
  <div class="bgm-player" role="group" aria-label="Kontrol musik latar">
    <button class="bgm-control bgm-play-toggle" type="button" data-bgm-toggle aria-label="Putar musik latar">
      <i class="bi bi-play-fill" aria-hidden="true"></i>
    </button>
    <div class="bgm-player-copy">
      <strong data-bgm-title><?= e($backgroundMusicTracks[0]['title']) ?></strong>
      <label class="bgm-volume-control">
        <i class="bi bi-volume-down-fill" aria-hidden="true"></i>
        <span class="visually-hidden">Volume musik latar</span>
        <input type="range" min="0" max="100" value="20" data-bgm-volume aria-label="Volume musik latar">
      </label>
    </div>
    <button class="bgm-control" type="button" data-bgm-previous aria-label="Lagu sebelumnya"><i class="bi bi-skip-backward-fill" aria-hidden="true"></i></button>
    <button class="bgm-control" type="button" data-bgm-next aria-label="Lagu berikutnya"><i class="bi bi-skip-forward-fill" aria-hidden="true"></i></button>
    <button class="bgm-control" type="button" data-bgm-repeat aria-label="Ulangi playlist aktif" aria-pressed="true"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></button>
    <button class="bgm-control bgm-mute-toggle" type="button" data-bgm-mute aria-label="Bisukan musik" aria-pressed="false">
      <i class="bi bi-volume-up-fill" aria-hidden="true"></i>
    </button>
    <span class="visually-hidden" data-bgm-status aria-live="polite"></span>
  </div>
  <script type="application/json" id="backgroundMusicPlaylist"><?= json_encode($backgroundMusicTracks, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
  <audio class="bgm-media" id="siteBackgroundAudio" preload="none" aria-hidden="true"></audio>
  <video class="bgm-media" id="siteBackgroundVideo" preload="none" playsinline aria-hidden="true" tabindex="-1"></video>
<?php endif; ?>
<button class="back-to-top" id="backToTop" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="<?= e(base_url('assets/js/main.js')) ?>?v=<?= e((string) filemtime(__DIR__ . '/../assets/js/main.js')) ?>"></script>
</body>
</html>
