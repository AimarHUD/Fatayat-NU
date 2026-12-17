<?php
declare(strict_types=1);
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../../includes/auth.php';
require_login();

$error = '';
$success = '';
$formTitle = '';
$formDescription = '';
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
$edit = null;

if ($editId !== false && $editId !== null && $editId > 0) {
    $statement = $pdo->prepare('SELECT * FROM galeri WHERE id = ?');
    $statement->execute([$editId]);
    $edit = $statement->fetch();
    if (!$edit) {
        $error = 'Dokumentasi tidak ditemukan.';
        $editId = null;
    } else {
        $formTitle = (string) $edit['judul'];
        $formDescription = (string) ($edit['keterangan'] ?? '');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token CSRF tidak valid.';
    } elseif (isset($_POST['delete'])) {
        $id = filter_var($_POST['delete'], FILTER_VALIDATE_INT);
        $statement = $pdo->prepare('SELECT foto FROM galeri WHERE id = ?');
        $statement->execute([$id === false ? 0 : $id]);
        $photo = $statement->fetch();

        if (!$photo) {
            $error = 'Dokumentasi tidak ditemukan.';
        } else {
            $pdo->prepare('DELETE FROM galeri WHERE id = ?')->execute([$id]);
            if (!delete_uploaded_image((string) $photo['foto'], 'galeri')) {
                $error = 'Dokumentasi dihapus, tetapi file foto gagal dihapus dari penyimpanan.';
            } else {
                $success = 'Dokumentasi berhasil dihapus.';
            }
        }
    } else {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $formTitle = trim((string) ($_POST['judul'] ?? ''));
        $formDescription = trim((string) ($_POST['keterangan'] ?? ''));
        $isEdit = $id !== false && $id !== null && $id > 0;
        $existing = null;

        if ($isEdit) {
            $statement = $pdo->prepare('SELECT * FROM galeri WHERE id = ?');
            $statement->execute([$id]);
            $existing = $statement->fetch();
            if (!$existing) {
                $error = 'Dokumentasi yang akan diedit tidak ditemukan.';
            }
        }

        if ($error === '' && $formTitle === '') {
            $error = 'Judul dokumentasi wajib diisi.';
        } elseif ($error === '' && mb_strlen($formTitle, 'UTF-8') > 180) {
            $error = 'Judul dokumentasi maksimal 180 karakter.';
        } elseif ($error === '' && !$isEdit && empty($_FILES['foto']['name'])) {
            $error = 'Pilih foto dokumentasi yang akan diunggah.';
        } elseif ($error === '') {
            $newPhoto = null;
            try {
                if (!empty($_FILES['foto']['name'])) {
                    $newPhoto = upload_image($_FILES['foto'], 'galeri');
                    if ($newPhoto === null) {
                        throw new RuntimeException('Gagal menerima file foto.');
                    }
                }

                if ($isEdit) {
                    $photoPath = $newPhoto ?? (string) $existing['foto'];
                    $pdo->prepare('UPDATE galeri SET judul = ?, keterangan = ?, foto = ? WHERE id = ?')
                        ->execute([$formTitle, $formDescription, $photoPath, $id]);

                    if ($newPhoto !== null && !delete_uploaded_image((string) $existing['foto'], 'galeri')) {
                        $error = 'Dokumentasi diperbarui, tetapi foto lama gagal dihapus dari penyimpanan.';
                    } else {
                        $success = 'Dokumentasi berhasil diperbarui.';
                    }
                } else {
                    $pdo->prepare('INSERT INTO galeri(judul, keterangan, foto) VALUES(?, ?, ?)')
                        ->execute([$formTitle, $formDescription, $newPhoto]);
                    $success = 'Dokumentasi berhasil ditambahkan.';
                }

                if ($success !== '') {
                    $formTitle = '';
                    $formDescription = '';
                    $edit = null;
                    $editId = null;
                }
            } catch (RuntimeException $exception) {
                if ($newPhoto !== null) {
                    delete_uploaded_image($newPhoto, 'galeri');
                }
                $error = $exception->getMessage();
            } catch (PDOException $exception) {
                if ($newPhoto !== null) {
                    delete_uploaded_image($newPhoto, 'galeri');
                }
                throw $exception;
            }
        }

        if ($error !== '' && $isEdit && $existing) {
            $edit = $existing;
            $editId = (int) $id;
        }
    }
}

$rows = $pdo->query('SELECT * FROM galeri ORDER BY created_at DESC, id DESC')->fetchAll();
require __DIR__ . '/../partials/header.php';
?>
<main class="admin-shell">
  <?php require __DIR__ . '/../partials/sidebar.php'; ?>
  <section class="admin-main">
    <div class="mb-4">
      <h1 class="h3 fw-bold mb-1">Dokumentasi Kegiatan</h1>
      <p class="text-secondary mb-0">Kelola foto dan keterangan yang tampil di Galeri Kegiatan Organisasi.</p>
    </div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="content-box mb-4">
      <h2 class="h5 fw-bold"><?= $edit ? 'Edit dokumentasi' : 'Tambah dokumentasi' ?></h2>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? '')) ?>">
        <div class="row g-3">
          <div class="col-lg-5">
            <label class="form-label" for="dokumentasi-judul">Judul foto</label>
            <input id="dokumentasi-judul" class="form-control" name="judul" maxlength="180" value="<?= e($formTitle) ?>" required>
          </div>
          <div class="col-lg-7">
            <label class="form-label" for="dokumentasi-keterangan">Deskripsi / keterangan</label>
            <textarea id="dokumentasi-keterangan" class="form-control" name="keterangan" rows="2"><?= e($formDescription) ?></textarea>
          </div>
          <div class="col-md-8">
            <label class="form-label" for="dokumentasi-foto"><?= $edit ? 'Ganti foto (opsional)' : 'Foto dokumentasi' ?></label>
            <input id="dokumentasi-foto" type="file" class="form-control" name="foto" accept="image/jpeg,image/png,image/webp" <?= $edit ? '' : 'required' ?>>
            <small class="form-text text-secondary">JPG, PNG, atau WebP; maksimal 3 MB.</small>
          </div>
          <div class="col-md-4 d-flex align-items-end gap-2">
            <button class="btn btn-primary-custom"><?= $edit ? 'Simpan Perubahan' : 'Tambah Foto' ?></button>
            <?php if ($edit): ?><a class="btn btn-outline-secondary" href="<?= e(base_url('admin/dokumentasi/')) ?>">Batal</a><?php endif; ?>
          </div>
        </div>
      </form>
    </div>

    <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
      <h2 class="h5 fw-bold mb-0">Foto dokumentasi</h2>
      <span class="text-secondary small"><?= e((string) count($rows)) ?> foto</span>
    </div>
    <?php if ($rows): ?>
      <div class="row g-3">
        <?php foreach ($rows as $row): ?>
          <div class="col-sm-6 col-xl-4">
            <article class="content-box documentation-card">
              <?php if (local_asset_exists((string) $row['foto'])): ?>
                <img class="documentation-card-image" src="<?= e(base_url($row['foto'])) ?>" alt="<?= e($row['judul']) ?>" loading="lazy">
              <?php else: ?>
                <div class="documentation-card-missing"><i class="bi bi-image" aria-hidden="true"></i><span>File foto tidak ditemukan</span></div>
              <?php endif; ?>
              <div class="documentation-card-content">
                <h3 class="h6 fw-bold"><?= e($row['judul']) ?></h3>
                <p class="text-secondary mb-2"><?= e($row['keterangan'] ?: 'Belum ada deskripsi.') ?></p>
                <small class="d-block text-secondary mb-3"><?= str_starts_with((string) $row['foto'], 'assets/') ? 'Foto bawaan' : 'Foto unggahan' ?></small>
                <div class="d-flex gap-2">
                  <a class="btn btn-sm btn-outline-success" href="?edit=<?= e((string) $row['id']) ?>"><i class="bi bi-pencil" aria-hidden="true"></i> Edit</a>
                  <form method="post" onsubmit="return confirm('Hapus dokumentasi ini?')">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= e((string) $row['id']) ?>"><i class="bi bi-trash" aria-hidden="true"></i> Hapus</button>
                  </form>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="content-box text-center text-secondary py-5">Belum ada foto dokumentasi.</div>
    <?php endif; ?>
  </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
