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
        $pdo->prepare('DELETE FROM agenda WHERE id=?')->execute([(int) $_POST['delete']]);
        $success = 'Agenda dihapus.';
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        $title = trim((string) ($_POST['judul'] ?? ''));
        $description = trim((string) ($_POST['deskripsi'] ?? ''));
        $location = trim((string) ($_POST['lokasi'] ?? ''));
        $dateInput = trim((string) ($_POST['tanggal_mulai'] ?? ''));
        $date = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $dateInput);
        $dateErrors = DateTimeImmutable::getLastErrors();
        $status = ($_POST['status'] ?? '') === 'publikasi' ? 'publikasi' : 'draft';

        if ($title === '' || !$date || ($dateErrors !== false && ($dateErrors['warning_count'] || $dateErrors['error_count'])) || $date->format('Y-m-d\TH:i') !== $dateInput) {
            $error = 'Judul dan tanggal agenda yang valid wajib diisi.';
        } else {
            $dateValue = $date->format('Y-m-d H:i:s');
            if ($id > 0) {
                $statement = $pdo->prepare('UPDATE agenda SET judul=?,deskripsi=?,lokasi=?,tanggal_mulai=?,status=? WHERE id=?');
                $statement->execute([$title, $description, $location, $dateValue, $status, $id]);
            } else {
                $statement = $pdo->prepare('INSERT INTO agenda(judul,deskripsi,lokasi,tanggal_mulai,status) VALUES(?,?,?,?,?)');
                $statement->execute([$title, $description, $location, $dateValue, $status]);
            }
            $success = 'Agenda berhasil disimpan.';
        }
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $statement = $pdo->prepare('SELECT * FROM agenda WHERE id=?');
    $statement->execute([(int) $_GET['edit']]);
    $edit = $statement->fetch() ?: null;
}
$rows = $pdo->query('SELECT * FROM agenda ORDER BY tanggal_mulai DESC')->fetchAll();
require __DIR__ . '/../partials/header.php';
?>
<main class="admin-shell">
  <?php require __DIR__ . '/../partials/sidebar.php'; ?>
  <section class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h3 fw-bold">Manajemen Agenda</h1><a class="btn btn-outline-success" href="?">Tambah Baru</a></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <div class="content-box mb-4">
      <form method="post">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? 0)) ?>">
        <div class="row g-3">
          <div class="col-md-8"><label class="form-label" for="judul">Nama agenda</label><input id="judul" class="form-control" name="judul" value="<?= e($edit['judul'] ?? '') ?>" required></div>
          <div class="col-md-4"><label class="form-label" for="tanggal_mulai">Tanggal dan waktu</label><input id="tanggal_mulai" type="datetime-local" class="form-control" name="tanggal_mulai" value="<?= !empty($edit['tanggal_mulai']) ? e(date('Y-m-d\TH:i', strtotime($edit['tanggal_mulai']))) : '' ?>" required></div>
          <div class="col-md-6"><label class="form-label" for="lokasi">Lokasi</label><input id="lokasi" class="form-control" name="lokasi" value="<?= e($edit['lokasi'] ?? '') ?>"></div>
          <div class="col-md-6"><label class="form-label" for="status">Status</label><select id="status" class="form-select" name="status"><option value="draft" <?= ($edit['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option><option value="publikasi" <?= ($edit['status'] ?? '') === 'publikasi' ? 'selected' : '' ?>>Publikasi</option></select></div>
          <div class="col-12"><label class="form-label" for="deskripsi">Deskripsi</label><textarea id="deskripsi" class="form-control" name="deskripsi" rows="3"><?= e($edit['deskripsi'] ?? '') ?></textarea></div>
          <div class="col-12"><button class="btn btn-primary-custom">Simpan Agenda</button></div>
        </div>
      </form>
    </div>
    <div class="content-box table-responsive"><table class="table align-middle"><thead><tr><th>Agenda</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
      <?php foreach ($rows as $row): ?>
        <tr><td><?= e($row['judul']) ?></td><td><?= e(tanggal_indonesia($row['tanggal_mulai'], true)) ?></td><td><span class="badge <?= $row['status'] === 'publikasi' ? 'bg-success' : 'bg-secondary' ?>"><?= e($row['status']) ?></span></td><td><a class="btn btn-sm btn-outline-primary" href="?edit=<?= e((string) $row['id']) ?>">Edit</a><form method="post" class="d-inline" onsubmit="return confirm('Hapus agenda ini?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" name="delete" value="<?= e((string) $row['id']) ?>">Hapus</button></form></td></tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="4" class="text-center text-secondary">Belum ada data agenda.</td></tr><?php endif; ?>
    </tbody></table></div>
  </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
