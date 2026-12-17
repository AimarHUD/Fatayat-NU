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
        $id = filter_var($_POST['delete'], FILTER_VALIDATE_INT);
        $statement = $pdo->prepare('SELECT file_path FROM musik_latar WHERE id = ?');
        $statement->execute([$id === false ? 0 : $id]);
        $track = $statement->fetch();

        if (!$track) {
            $error = 'Lagu tidak ditemukan.';
        } else {
            try {
                $pdo->beginTransaction();
                $pdo->prepare('DELETE FROM musik_latar WHERE id = ?')->execute([$id]);
                $pdo->commit();
                if (!delete_uploaded_music((string) $track['file_path'])) {
                    $error = 'Lagu dihapus dari playlist, tetapi file musik gagal dihapus.';
                } else {
                    $success = 'Lagu dihapus dari playlist.';
                }
            } catch (PDOException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }
        }
    } elseif (isset($_POST['update'])) {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $title = trim((string) ($_POST['judul'] ?? ''));
        $order = filter_var($_POST['urutan'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id < 1) {
            $error = 'ID lagu tidak valid.';
        } elseif ($title === '') {
            $error = 'Judul lagu wajib diisi.';
        } elseif (mb_strlen($title, 'UTF-8') > 180) {
            $error = 'Judul lagu maksimal 180 karakter.';
        } elseif ($order === false || $order < 0 || $order > 65535) {
            $error = 'Urutan harus berupa angka antara 0 dan 65535.';
        } else {
            $statement = $pdo->prepare('SELECT id FROM musik_latar WHERE id = ?');
            $statement->execute([$id]);
            if (!$statement->fetch()) {
                $error = 'Lagu tidak ditemukan.';
            } else {
                $pdo->prepare('UPDATE musik_latar SET judul = ?, urutan = ? WHERE id = ?')
                    ->execute([$title, $order, $id]);
                $success = 'Judul dan urutan lagu diperbarui.';
            }
        }
    } else {
        $title = trim((string) ($_POST['judul'] ?? ''));
        if ($title === '') {
            $error = 'Judul lagu wajib diisi.';
        } elseif (mb_strlen($title, 'UTF-8') > 180) {
            $error = 'Judul lagu maksimal 180 karakter.';
        } elseif (empty($_FILES['lagu']['name'])) {
            $error = 'Pilih file lagu yang akan ditambahkan.';
        } else {
            $filePath = null;
            try {
                $filePath = upload_music_file($_FILES['lagu']);
                if ($filePath === null) {
                    throw new RuntimeException('Gagal menerima file musik.');
                }
                $order = (int) $pdo->query('SELECT COALESCE(MAX(urutan), -1) + 1 FROM musik_latar')->fetchColumn();
                if ($order > 65535) {
                    throw new RuntimeException('Playlist sudah mencapai jumlah urutan maksimum.');
                }

                $pdo->beginTransaction();
                $pdo->prepare('INSERT INTO musik_latar(judul, file_path, urutan) VALUES(?, ?, ?)')
                    ->execute([$title, $filePath, $order]);
                $pdo->commit();
                $success = 'Lagu berhasil ditambahkan ke playlist.';
            } catch (PDOException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                if ($filePath !== null) {
                    delete_uploaded_music($filePath);
                }
                throw $exception;
            } catch (RuntimeException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                if ($filePath !== null) {
                    delete_uploaded_music($filePath);
                }
                $error = $exception->getMessage();
            }
        }
    }
}

$tracks = $pdo->query('SELECT * FROM musik_latar ORDER BY urutan, id')->fetchAll();
require __DIR__ . '/../partials/header.php';
?>
<main class="admin-shell">
  <?php require __DIR__ . '/../partials/sidebar.php'; ?>
  <section class="admin-main">
    <h1 class="h3 fw-bold mb-2">Musik Latar</h1>
    <p class="text-secondary mb-4">Tambahkan lagu, ubah urutannya, atau hapus lagu. Playlist diputar berurutan dan dapat diulang dari pemutar di situs.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <div class="content-box mb-4">
      <h2 class="h5 fw-bold">Tambah lagu ke playlist</h2>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3 align-items-end">
          <div class="col-md-4">
            <label class="form-label" for="musik-judul">Judul lagu</label>
            <input id="musik-judul" class="form-control" name="judul" maxlength="180" required>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="musik-file">File musik (MP3, M4A, MP4, OGG, WAV, WebM; maks. 50 MB)</label>
            <input id="musik-file" type="file" class="form-control" name="lagu" accept="audio/mpeg,audio/mp4,audio/ogg,audio/wav,audio/webm,video/mp4,video/webm,.mp3,.m4a,.mp4,.ogg,.oga,.wav,.webm" required>
          </div>
          <div class="col-md-2"><button class="btn btn-primary-custom w-100" name="add" value="1">Tambah Lagu</button></div>
        </div>
      </form>
    </div>
    <div class="content-box table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Urutan</th><th>Judul lagu</th><th>File</th><th>Status file</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($tracks as $track): ?>
            <?php $fileExists = local_asset_exists((string) $track['file_path']); ?>
            <tr>
              <td>
                <?php $formId = 'track-form-' . (string) $track['id']; ?>
                <form id="<?= e($formId) ?>" method="post">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= e((string) $track['id']) ?>">
                </form>
                <input form="<?= e($formId) ?>" class="form-control form-control-sm" style="width:92px" type="number" name="urutan" min="0" max="65535" value="<?= e((string) $track['urutan']) ?>" aria-label="Urutan lagu <?= e($track['judul']) ?>" required>
              </td>
              <td><input form="<?= e($formId) ?>" class="form-control form-control-sm" name="judul" maxlength="180" value="<?= e($track['judul']) ?>" aria-label="Judul lagu" required></td>
              <td class="text-break"><a href="<?= e(base_url($track['file_path'])) ?>" target="_blank" rel="noopener noreferrer"><?= e(basename($track['file_path'])) ?></a></td>
              <td><?= $fileExists ? '<span class="badge text-bg-success">Siap diputar</span>' : '<span class="badge text-bg-danger">File tidak ditemukan</span>' ?></td>
              <td class="text-nowrap">
                <button form="<?= e($formId) ?>" class="btn btn-sm btn-outline-primary" name="update" value="1">Simpan</button>
                <form method="post" class="d-inline" onsubmit="return confirm('Hapus lagu ini dari playlist?')">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= e((string) $track['id']) ?>">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$tracks): ?><tr><td colspan="5" class="text-center text-secondary py-4">Playlist belum memiliki lagu.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
