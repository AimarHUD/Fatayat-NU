<?php
declare(strict_types=1);
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../../includes/auth.php';
require_login();

$error = '';
$success = '';
$slugify = static function (string $value): string {
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-');
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token CSRF tidak valid.';
    } elseif (isset($_POST['delete'])) {
        $pdo->prepare('DELETE FROM mitra WHERE id = ?')->execute([(int) $_POST['delete']]);
        $success = 'Mitra dihapus.';
    } elseif (isset($_POST['status_update'])) {
        $status = (string) ($_POST['status'] ?? '');
        if (!in_array($status, ['baru', 'diproses', 'selesai'], true)) {
            $error = 'Status pengajuan tidak valid.';
        } else {
            $pdo->prepare('UPDATE pengajuan_kemitraan SET status = ? WHERE id = ?')->execute([$status, (int) $_POST['status_update']]);
            $success = 'Status pengajuan diperbarui.';
        }
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
        $website = trim((string) ($_POST['website'] ?? ''));
        $subjudul = trim((string) ($_POST['subjudul'] ?? ''));
        $slug = $slugify((string) ($_POST['slug'] ?? ''));
        $urutan = max(0, min(65535, (int) ($_POST['urutan'] ?? 0)));
        $aktif = (int) (($_POST['aktif'] ?? '0') === '1');

        if ($nama === '') {
            $error = 'Nama mitra wajib diisi.';
        } else {
            $slug = $slug !== '' ? $slug : $slugify($nama);
            if ($slug === '' || !preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slug)) {
                $error = 'Slug mitra hanya boleh berisi huruf kecil, angka, dan tanda hubung.';
            } else {
                $slugCheck = $pdo->prepare('SELECT id FROM mitra WHERE slug = ? AND id <> ? LIMIT 1');
                $slugCheck->execute([$slug, $id]);
                if ($slugCheck->fetch()) {
                    $error = 'Slug tersebut sudah digunakan mitra lain.';
                } else {
                    try {
                        $logo = !empty($_FILES['logo']['name']) ? upload_image($_FILES['logo'], 'mitra') : null;
                        if ($id > 0) {
                            $sql = 'UPDATE mitra SET nama = ?, deskripsi = ?, website = ?, subjudul = ?, slug = ?, urutan = ?, aktif = ?';
                            $parameters = [$nama, $deskripsi, $website, $subjudul, $slug, $urutan, $aktif];
                            if ($logo !== null) {
                                $sql .= ', logo = ?';
                                $parameters[] = $logo;
                            }
                            $sql .= ' WHERE id = ?';
                            $parameters[] = $id;
                            $pdo->prepare($sql)->execute($parameters);
                        } else {
                            $pdo->prepare('INSERT INTO mitra (nama, deskripsi, website, logo, subjudul, slug, urutan, aktif) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
                                ->execute([$nama, $deskripsi, $website, $logo, $subjudul, $slug, $urutan, $aktif]);
                        }
                        $success = 'Mitra berhasil disimpan.';
                    } catch (RuntimeException $exception) {
                        $error = $exception->getMessage();
                    }
                }
            }
        }
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $statement = $pdo->prepare('SELECT * FROM mitra WHERE id = ?');
    $statement->execute([(int) $_GET['edit']]);
    $edit = $statement->fetch() ?: null;
}
$mitra = $pdo->query('SELECT * FROM mitra ORDER BY urutan, id')->fetchAll();
$requests = $pdo->query('SELECT * FROM pengajuan_kemitraan ORDER BY created_at DESC')->fetchAll();

require __DIR__ . '/../partials/header.php';
?>
<main class="admin-shell">
  <?php require __DIR__ . '/../partials/sidebar.php'; ?>
  <section class="admin-main">
    <h1 class="h3 fw-bold mb-4">Manajemen Kemitraan</h1>
    <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success !== ''): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="content-box mb-4">
      <h2 class="h5 fw-bold mb-3"><?= $edit ? 'Edit Mitra' : 'Tambah Mitra' ?></h2>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? 0)) ?>">
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label">Nama mitra</label><input class="form-control" name="nama" value="<?= e($edit['nama'] ?? '') ?>" required></div>
          <div class="col-md-4"><label class="form-label">Slug URL</label><input class="form-control" name="slug" value="<?= e($edit['slug'] ?? '') ?>" placeholder="dibuat-dari-nama-jika-kosong"></div>
          <div class="col-md-4"><label class="form-label">Subjudul</label><input class="form-control" name="subjudul" value="<?= e($edit['subjudul'] ?? '') ?>"></div>
          <div class="col-md-3"><label class="form-label">Website</label><input class="form-control" name="website" value="<?= e($edit['website'] ?? '') ?>"></div>
          <div class="col-md-3"><label class="form-label">Urutan</label><input type="number" min="0" max="65535" class="form-control" name="urutan" value="<?= e((string) ($edit['urutan'] ?? 0)) ?>"></div>
          <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="aktif"><option value="1" <?= (int) ($edit['aktif'] ?? 1) === 1 ? 'selected' : '' ?>>Aktif</option><option value="0" <?= (int) ($edit['aktif'] ?? 1) === 0 ? 'selected' : '' ?>>Nonaktif</option></select></div>
          <div class="col-md-3"><label class="form-label">Logo</label><input type="file" class="form-control" name="logo" accept="image/jpeg,image/png,image/webp"></div>
          <div class="col-12"><label class="form-label">Deskripsi singkat</label><textarea class="form-control" name="deskripsi" rows="3"><?= e($edit['deskripsi'] ?? '') ?></textarea></div>
          <div class="col-12"><button class="btn btn-primary-custom">Simpan Mitra</button><?php if ($edit): ?> <a class="btn btn-outline-secondary" href="<?= e(base_url('admin/kemitraan/index.php')) ?>">Batal</a><?php endif; ?></div>
        </div>
      </form>
    </div>

    <div class="row g-4">
      <div class="col-xl-7">
        <div class="content-box table-responsive">
          <h2 class="h5 fw-bold mb-3">Daftar Mitra</h2>
          <table class="table align-middle">
            <thead><tr><th>Mitra</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($mitra as $row): ?>
                <tr>
                  <td><strong><?= e($row['nama']) ?></strong><div class="small text-secondary"><?= e($row['slug'] ?? 'Slug belum diatur') ?></div></td>
                  <td><span class="badge <?= (int) $row['aktif'] === 1 ? 'bg-success' : 'bg-secondary' ?>"><?= (int) $row['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?></span></td>
                  <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="?edit=<?= e((string) $row['id']) ?>">Edit</a>
                    <a class="btn btn-sm btn-primary-custom" href="<?= e(base_url('admin/kemitraan/halaman.php?id=' . (int) $row['id'])) ?>">Edit Halaman</a>
                    <form class="d-inline" method="post" onsubmit="return confirm('Hapus mitra?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" name="delete" value="<?= e((string) $row['id']) ?>">Hapus</button></form>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (!$mitra): ?><tr><td colspan="3" class="text-center text-secondary">Belum ada mitra.</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="col-xl-5">
        <div class="content-box table-responsive">
          <h2 class="h5 fw-bold mb-3">Pengajuan Masuk</h2>
          <table class="table align-middle">
            <tbody>
              <?php foreach ($requests as $row): ?>
                <tr>
                  <td><strong><?= e($row['nama_organisasi']) ?></strong><div class="small text-secondary"><?= e($row['nama_penanggung_jawab']) ?> · <?= e($row['email']) ?></div></td>
                  <td>
                    <form method="post"><?= csrf_field() ?><input type="hidden" name="status_update" value="<?= e((string) $row['id']) ?>">
                      <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
                        <?php foreach (['baru', 'diproses', 'selesai'] as $status): ?><option value="<?= e($status) ?>" <?= $row['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?>
                      </select>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (!$requests): ?><tr><td class="text-center text-secondary">Belum ada pengajuan masuk.</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
