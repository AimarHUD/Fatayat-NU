<?php
declare(strict_types=1);
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../../includes/auth.php';
require_login();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token CSRF tidak valid.';
    } elseif (isset($_POST['delete'])) {
        $id = (int) $_POST['delete'];
        $stmt = $pdo->prepare('SELECT foto FROM galeri WHERE id = ?');
        $stmt->execute([$id]);
        $photo = $stmt->fetch();

        if (!$photo) {
            $error = 'Foto tidak ditemukan.';
        } else {
            $path = (string) $photo['foto'];
            $filename = substr($path, strlen('uploads/galeri/'));
            $isManagedUpload = str_starts_with($path, 'uploads/galeri/')
                && preg_match('/\A[a-f0-9]{24}\.(?:jpg|png|webp)\z/i', $filename) === 1;
            $filePath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'uploads'
                . DIRECTORY_SEPARATOR . 'galeri' . DIRECTORY_SEPARATOR . $filename;

            if ($isManagedUpload && is_file($filePath) && !unlink($filePath)) {
                $error = 'Gagal menghapus file foto. Data galeri belum dihapus.';
            } else {
                $pdo->prepare('DELETE FROM galeri WHERE id = ?')->execute([$id]);
                $success = 'Foto dihapus.';
            }
        }
    } else {
        $judul = trim($_POST['judul'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');

        if ($judul === '' || empty($_FILES['foto']['name'])) {
            $error = 'Judul dan foto wajib diisi.';
        } else {
            try {
                $foto = upload_image($_FILES['foto'], 'galeri');
                if ($foto === null) {
                    throw new RuntimeException('Gagal menerima file foto.');
                }
                $pdo->prepare('INSERT INTO galeri(judul, keterangan, foto) VALUES(?, ?, ?)')
                    ->execute([$judul, $keterangan, $foto]);
                $success = 'Foto berhasil diunggah.';
            } catch (RuntimeException $exception) {
                $error = $exception->getMessage();
            }
        }
    }
}

$rows = $pdo->query('SELECT * FROM galeri ORDER BY created_at DESC')->fetchAll();
require __DIR__ . '/../partials/header.php';
?>
<main class="admin-shell">
  <?php require __DIR__ . '/../partials/sidebar.php'; ?>
  <section class="admin-main">
    <h1 class="h3 fw-bold mb-4">Manajemen Galeri</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <div class="content-box mb-4">
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-5"><label class="form-label">Judul foto</label><input class="form-control" name="judul" required></div>
          <div class="col-md-5"><label class="form-label">Keterangan</label><input class="form-control" name="keterangan"></div>
          <div class="col-md-2"><label class="form-label">Foto</label><input type="file" class="form-control" name="foto" accept="image/jpeg,image/png,image/webp" required></div>
          <div class="col-12"><button class="btn btn-primary-custom">Unggah Foto</button></div>
        </div>
      </form>
    </div>
    <p class="text-secondary">Foto bawaan dari Raker/PKM juga dikelola di daftar ini. Menghapus entri akan menghilangkannya dari galeri publik dan galeri beranda, tetapi file sumber tetap dipakai pada bagian Agenda/slider.</p>
    <div class="row g-3">
      <?php foreach ($rows as $row): ?>
        <div class="col-sm-6 col-lg-3">
          <div class="content-box p-2">
            <img src="<?= e(base_url($row['foto'])) ?>" alt="<?= e($row['judul']) ?>" style="width:100%;height:180px;object-fit:cover;border-radius:10px">
            <div class="p-2">
              <strong class="d-block"><?= e($row['judul']) ?></strong>
              <small class="text-secondary"><?= e($row['keterangan']) ?></small>
              <small class="d-block text-secondary"><?= str_starts_with((string) $row['foto'], 'assets/') ? 'Foto bawaan' : 'Unggahan admin' ?></small>
              <form method="post" class="mt-2" onsubmit="return confirm('Hapus foto?')">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= e((string) $row['id']) ?>">Hapus</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
