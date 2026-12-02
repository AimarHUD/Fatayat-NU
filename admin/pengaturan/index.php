<?php
declare(strict_types=1);
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../../includes/auth.php';
require_login();

$success = '';
$error = '';
$allowed = [
    'nama_organisasi', 'public_url', 'logo_path', 'alamat', 'email', 'whatsapp',
    'instagram', 'facebook', 'youtube', 'tiktok', 'ketua_nama', 'ketua_jabatan',
    'ketua_periode', 'ketua_foto', 'ketua_sambutan', 'tentang_singkat',
    'statistik_pac', 'statistik_ranting', 'statistik_anggota', 'statistik_kegiatan',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token CSRF tidak valid.';
    } else {
        $values = [];
        foreach ($allowed as $key) {
            $values[$key] = trim((string) ($_POST[$key] ?? ''));
        }

        foreach (['public_url', 'instagram', 'facebook', 'youtube', 'tiktok'] as $key) {
            if ($values[$key] !== '') {
                $scheme = strtolower((string) parse_url($values[$key], PHP_URL_SCHEME));
                if (!filter_var($values[$key], FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true)) {
                    $error = 'URL website dan media sosial harus menggunakan alamat HTTP atau HTTPS yang valid.';
                    break;
                }
            }
        }
        if ($error === '' && $values['email'] !== '' && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $error = 'Alamat email tidak valid.';
        }
        if ($error === '' && $values['whatsapp'] !== '' && !preg_match('/^\+?[0-9\s()-]{6,20}$/', $values['whatsapp'])) {
            $error = 'Nomor WhatsApp harus berisi nomor yang valid dengan kode negara.';
        }
        foreach (['logo_path', 'ketua_foto'] as $key) {
            if ($error === '' && $values[$key] !== '' && (!preg_match('#^(uploads|assets)/[A-Za-z0-9._/-]+$#', $values[$key]) || str_contains($values[$key], '..'))) {
                $error = 'Lokasi logo dan foto harus berupa path lokal di folder uploads atau assets.';
            }
        }
        foreach (['statistik_pac', 'statistik_ranting', 'statistik_anggota', 'statistik_kegiatan'] as $key) {
            if ($error === '' && $values[$key] !== '' && !ctype_digit($values[$key])) {
                $error = 'Statistik hanya boleh diisi angka terverifikasi atau dikosongkan.';
            }
        }

        if ($error === '') {
            $statement = $pdo->prepare('INSERT INTO pengaturan_website(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
            foreach ($values as $key => $value) {
                $statement->execute([$key, $value]);
            }
            $success = 'Pengaturan berhasil disimpan.';
        }
    }
}

$settings = settings($pdo);
require __DIR__ . '/../partials/header.php';
?>
<main class="admin-shell">
  <?php require __DIR__ . '/../partials/sidebar.php'; ?>
  <section class="admin-main">
    <h1 class="h3 fw-bold mb-4">Pengaturan Website</h1>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <div class="content-box mb-4">
      <p class="text-secondary">Lengkapi hanya informasi resmi yang telah disetujui. Nilai kosong akan ditampilkan sebagai TODO dan tidak dibuatkan secara otomatis.</p>
      <form method="post">
        <?= csrf_field() ?>
        <h2 class="h5 fw-bold">Identitas &amp; Kontak</h2>
        <div class="row g-3 mb-4">
          <div class="col-md-6"><label class="form-label" for="nama_organisasi">Nama organisasi</label><input id="nama_organisasi" class="form-control" name="nama_organisasi" value="<?= e($settings['nama_organisasi'] ?? '') ?>" required></div>
          <div class="col-md-6"><label class="form-label" for="public_url">URL resmi website</label><input id="public_url" type="url" class="form-control" name="public_url" value="<?= e($settings['public_url'] ?? '') ?>" placeholder="TODO: isi setelah domain resmi tersedia"></div>
          <div class="col-md-6"><label class="form-label" for="logo_path">Path logo resmi</label><input id="logo_path" class="form-control" name="logo_path" value="<?= e($settings['logo_path'] ?? '') ?>" placeholder="uploads/logo/logo-resmi.png"><small class="form-text">Jangan gunakan logo tanpa izin atau verifikasi.</small></div>
          <div class="col-md-6"><label class="form-label" for="alamat">Alamat sekretariat</label><input id="alamat" class="form-control" name="alamat" value="<?= e($settings['alamat'] ?? '') ?>"></div>
          <div class="col-md-6"><label class="form-label" for="email">Email</label><input id="email" type="email" class="form-control" name="email" value="<?= e($settings['email'] ?? '') ?>"></div>
          <div class="col-md-6"><label class="form-label" for="whatsapp">Nomor WhatsApp (kode negara, angka)</label><input id="whatsapp" class="form-control" name="whatsapp" value="<?= e($settings['whatsapp'] ?? '') ?>" inputmode="tel"></div>
          <?php foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'] as $key => $label): ?>
            <div class="col-md-6"><label class="form-label" for="<?= e($key) ?>"><?= e($label) ?> resmi</label><input id="<?= e($key) ?>" type="url" class="form-control" name="<?= e($key) ?>" value="<?= e($settings[$key] ?? '') ?>" placeholder="TODO: tautan akun resmi"></div>
          <?php endforeach; ?>
        </div>

        <h2 class="h5 fw-bold">Sambutan Ketua</h2>
        <div class="row g-3 mb-4">
          <div class="col-md-6"><label class="form-label" for="ketua_nama">Nama ketua</label><input id="ketua_nama" class="form-control" name="ketua_nama" value="<?= e($settings['ketua_nama'] ?? '') ?>"></div>
          <div class="col-md-6"><label class="form-label" for="ketua_jabatan">Jabatan ketua</label><input id="ketua_jabatan" class="form-control" name="ketua_jabatan" value="<?= e($settings['ketua_jabatan'] ?? '') ?>"></div>
          <div class="col-md-6"><label class="form-label" for="ketua_periode">Periode kepengurusan</label><input id="ketua_periode" class="form-control" name="ketua_periode" value="<?= e($settings['ketua_periode'] ?? '') ?>" placeholder="TODO: periode resmi"></div>
          <div class="col-md-6"><label class="form-label" for="ketua_foto">Path foto ketua (lokal)</label><input id="ketua_foto" class="form-control" name="ketua_foto" value="<?= e($settings['ketua_foto'] ?? '') ?>" placeholder="uploads/pengurus/foto.jpg"></div>
          <div class="col-12"><label class="form-label" for="ketua_sambutan">Sambutan ketua</label><textarea id="ketua_sambutan" class="form-control" name="ketua_sambutan" rows="7"><?= e($settings['ketua_sambutan'] ?? '') ?></textarea><small class="form-text">Pisahkan paragraf dengan satu baris kosong. Teks draf perlu persetujuan sebelum dipublikasikan.</small></div>
          <div class="col-12"><label class="form-label" for="tentang_singkat">Tentang organisasi (footer)</label><textarea id="tentang_singkat" class="form-control" name="tentang_singkat" rows="3"><?= e($settings['tentang_singkat'] ?? '') ?></textarea></div>
        </div>

        <h2 class="h5 fw-bold">Statistik Terverifikasi</h2>
        <p class="text-secondary small">Kosongkan angka yang belum diverifikasi; situs akan menampilkan status TODO.</p>
        <div class="row g-3 mb-4">
          <?php foreach (['statistik_pac' => 'Jumlah PAC', 'statistik_ranting' => 'Jumlah ranting', 'statistik_anggota' => 'Anggota terdata', 'statistik_kegiatan' => 'Program dan kegiatan'] as $key => $label): ?>
            <div class="col-md-6"><label class="form-label" for="<?= e($key) ?>"><?= e($label) ?></label><input id="<?= e($key) ?>" class="form-control" name="<?= e($key) ?>" value="<?= e($settings[$key] ?? '') ?>" inputmode="numeric"></div>
          <?php endforeach; ?>
        </div>
        <button class="btn btn-primary-custom">Simpan Pengaturan</button>
      </form>
    </div>
  </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
