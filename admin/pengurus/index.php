<?php
declare(strict_types=1);
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../../includes/auth.php';
require_login();

$categories = [
    'penasehat' => 'Penasehat',
    'dewan_pembina' => 'Dewan Pembina',
    'dewan_kehormatan' => 'Dewan Kehormatan',
    'ketua' => 'Ketua',
    'wakil_ketua' => 'Wakil Ketua',
    'sekretaris' => 'Sekretaris',
    'bendahara' => 'Bendahara',
    'bidang' => 'Bidang',
    'lembaga' => 'Lembaga',
    'lainnya' => 'Lainnya',
];
$groupCategories = ['bidang', 'lembaga'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token CSRF tidak valid.';
    } elseif (isset($_POST['delete'])) {
        $id = (int) $_POST['delete'];
        $statement = $pdo->prepare('SELECT foto FROM pengurus WHERE id = ?');
        $statement->execute([$id]);
        $member = $statement->fetch();

        if (!$member) {
            $error = 'Pengurus tidak ditemukan.';
        } else {
            $pdo->prepare('DELETE FROM pengurus WHERE id = ?')->execute([$id]);
            if (!delete_uploaded_image($member['foto'] ?? null, 'pengurus')) {
                $error = 'Data pengurus dihapus, tetapi file foto gagal dihapus.';
            } else {
                $success = 'Pengurus dihapus.';
            }
        }
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $jabatan = trim($_POST['jabatan'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $kelompok = trim($_POST['kelompok'] ?? '');
        $urutan = filter_var($_POST['urutan'] ?? '0', FILTER_VALIDATE_INT);

        if ($nama === '' || $jabatan === '') {
            $error = 'Nama dan jabatan wajib diisi.';
        } elseif (!isset($categories[$kategori])) {
            $error = 'Kategori pengurus tidak valid.';
        } elseif (in_array($kategori, $groupCategories, true) && $kelompok === '') {
            $error = 'Nama bidang atau lembaga wajib diisi.';
        } elseif ($urutan === false || $urutan < 0 || $urutan > 65535) {
            $error = 'Urutan harus berupa angka antara 0 dan 65535.';
        } else {
            $photo = null;
            $oldPhoto = null;
            try {
                if ($id > 0) {
                    $statement = $pdo->prepare('SELECT foto FROM pengurus WHERE id = ?');
                    $statement->execute([$id]);
                    $existing = $statement->fetch();
                    if (!$existing) {
                        throw new RuntimeException('Pengurus yang akan diedit tidak ditemukan.');
                    }
                    $oldPhoto = $existing['foto'] ?? null;
                }

                if (!empty($_FILES['foto']['name'])) {
                    $photo = upload_image($_FILES['foto'], 'pengurus');
                    if ($photo === null) {
                        throw new RuntimeException('Gagal menerima file foto.');
                    }
                }

                if ($id > 0) {
                    $sql = 'UPDATE pengurus SET nama = ?, jabatan = ?, bidang = ?, kategori = ?, kelompok = ?, urutan = ?';
                    $parameters = [$nama, $jabatan, $kelompok, $kategori, $kelompok, $urutan];
                    if ($photo !== null) {
                        $sql .= ', foto = ?';
                        $parameters[] = $photo;
                    }
                    $sql .= ' WHERE id = ?';
                    $parameters[] = $id;
                    $pdo->prepare($sql)->execute($parameters);
                } else {
                    $pdo->prepare(
                        'INSERT INTO pengurus(nama, jabatan, bidang, foto, kategori, kelompok, urutan) VALUES(?, ?, ?, ?, ?, ?, ?)'
                    )->execute([$nama, $jabatan, $kelompok, $photo, $kategori, $kelompok, $urutan]);
                }

                if ($photo !== null && $oldPhoto !== null && !delete_uploaded_image($oldPhoto, 'pengurus')) {
                    $error = 'Data tersimpan, tetapi foto lama gagal dihapus.';
                } else {
                    $success = 'Data pengurus berhasil disimpan.';
                }
            } catch (RuntimeException $exception) {
                if ($photo !== null) {
                    delete_uploaded_image($photo, 'pengurus');
                }
                $error = $exception->getMessage();
            }
        }
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $statement = $pdo->prepare('SELECT * FROM pengurus WHERE id = ?');
    $statement->execute([(int) $_GET['edit']]);
    $edit = $statement->fetch() ?: null;
}
$rows = $pdo->query('SELECT * FROM pengurus ORDER BY kategori, kelompok, urutan, id')->fetchAll();
require __DIR__ . '/../partials/header.php';
?>
<main class="admin-shell">
  <?php require __DIR__ . '/../partials/sidebar.php'; ?>
  <section class="admin-main">
    <h1 class="h3 fw-bold mb-4">Manajemen Struktur Organisasi</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <div class="content-box mb-4">
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? 0)) ?>">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label" for="pengurus-nama">Nama pengurus</label>
            <input id="pengurus-nama" class="form-control" name="nama" value="<?= e($edit['nama'] ?? '') ?>" required>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="pengurus-jabatan">Jabatan</label>
            <input id="pengurus-jabatan" class="form-control" name="jabatan" value="<?= e($edit['jabatan'] ?? '') ?>" required>
          </div>
          <div class="col-md-2">
            <label class="form-label" for="pengurus-kategori">Kategori struktur</label>
            <select id="pengurus-kategori" class="form-select" name="kategori" required>
              <?php foreach ($categories as $value => $label): ?>
                <option value="<?= e($value) ?>"<?= ($edit['kategori'] ?? 'penasehat') === $value ? ' selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label" for="pengurus-kelompok">Bidang / lembaga</label>
            <input id="pengurus-kelompok" class="form-control" name="kelompok" value="<?= e($edit['kelompok'] ?? '') ?>" placeholder="Wajib untuk kategori Bidang/Lembaga">
          </div>
          <div class="col-md-2">
            <label class="form-label" for="pengurus-urutan">Urutan</label>
            <input id="pengurus-urutan" class="form-control" type="number" min="0" max="65535" name="urutan" value="<?= e((string) ($edit['urutan'] ?? count($rows))) ?>">
          </div>
          <div class="col-md-8">
            <label class="form-label" for="pengurus-foto">Foto (JPG, PNG, atau WebP; maks. 3 MB)</label>
            <input id="pengurus-foto" type="file" class="form-control" name="foto" accept="image/jpeg,image/png,image/webp">
            <small class="form-text">Foto pengurus kategori Penasehat akan tampil di bagian Penasehat pada halaman Struktur Kepengurusan.</small>
            <?php if (!empty($edit['foto']) && local_asset_exists((string) $edit['foto'])): ?>
              <img src="<?= e(base_url($edit['foto'])) ?>" alt="Foto <?= e($edit['nama']) ?>" class="mt-2" style="width:76px;height:76px;object-fit:cover;border-radius:50%">
              <small class="d-block text-secondary">Kosongkan jika ingin memakai foto yang sekarang.</small>
            <?php elseif (!empty($edit['foto'])): ?>
              <div class="alert alert-warning mt-2 mb-0 py-2">File foto yang tercatat tidak ditemukan. Unggah ulang foto untuk memperbaikinya.</div>
            <?php endif; ?>
          </div>
          <div class="col-12">
            <button class="btn btn-primary-custom"><?= $edit ? 'Simpan Perubahan' : 'Tambah Pengurus' ?></button>
            <?php if ($edit): ?><a class="btn btn-outline-secondary" href="<?= e(base_url('admin/pengurus/')) ?>">Batal</a><?php endif; ?>
          </div>
        </div>
      </form>
    </div>
    <div class="content-box table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Kategori / Kelompok</th><th>Urutan</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td>
                <?php if (!empty($row['foto']) && local_asset_exists((string) $row['foto'])): ?>
                  <img src="<?= e(base_url($row['foto'])) ?>" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:50%">
                <?php elseif (!empty($row['foto'])): ?><span class="text-danger" title="File foto tidak ditemukan">File hilang</span>
                <?php else: ?><span class="text-secondary">—</span><?php endif; ?>
              </td>
              <td><?= e($row['nama']) ?></td>
              <td><?= e($row['jabatan']) ?></td>
              <td><?= e($categories[$row['kategori']] ?? 'Lainnya') ?><?= $row['kelompok'] !== '' ? ' · ' . e($row['kelompok']) : '' ?></td>
              <td><?= e((string) $row['urutan']) ?></td>
              <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="?edit=<?= e((string) $row['id']) ?>">Edit</a>
                <form class="d-inline" method="post" onsubmit="return confirm('Hapus pengurus?')">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= e((string) $row['id']) ?>">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
