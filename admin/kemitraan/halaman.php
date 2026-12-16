<?php
declare(strict_types=1);
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$partnerStatement = $pdo->prepare('SELECT * FROM mitra WHERE id = ? LIMIT 1');
$partnerStatement->execute([$id]);
$partner = $partnerStatement->fetch();
if (!$partner) {
    http_response_code(404);
    exit('Mitra tidak ditemukan.');
}

$error = '';
$success = '';
$itemTypes = [
    'pencapaian' => ['Pencapaian (angka)', 'Label pencapaian', 'Angka/nilai'],
    'tujuan' => ['Tujuan Utama', 'Judul (opsional)', 'Uraian tujuan'],
    'program' => ['Program Unggulan', 'Nama program/layanan', 'Poin-poin; satu poin per baris'],
    'keunggulan' => ['Keunggulan', 'Nama keunggulan', 'Uraian'],
    'struktur' => ['Struktur Organisasi', 'Jabatan', 'Nama pengurus'],
    'pencapaian_penting' => ['Pencapaian Penting', 'Sorotan (opsional)', 'Uraian pencapaian'],
    'kerjasama' => ['Kerjasama Strategis', 'Nama instansi', 'Keterangan (opsional)'],
];
$headerFields = [
    'subjudul' => 'Subjudul',
    'judul_tentang' => 'Judul bagian Tentang',
    'judul_pencapaian' => 'Judul bagian Pencapaian',
    'judul_tujuan' => 'Judul bagian Tujuan Utama',
    'judul_program' => 'Judul bagian Program Unggulan',
    'judul_keunggulan' => 'Judul bagian Keunggulan',
    'judul_struktur' => 'Judul bagian Struktur Organisasi',
    'judul_pencapaian_penting' => 'Judul bagian Pencapaian Penting',
    'judul_visi' => 'Judul bagian Visi Masa Depan',
    'judul_kerjasama' => 'Judul bagian Kerjasama Strategis',
    'judul_kontak' => 'Judul bagian Kontak',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token CSRF tidak valid.';
    } else {
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $slug = strtolower(trim((string) ($_POST['slug'] ?? '')));
        $slug = trim((string) (preg_replace('/[^a-z0-9]+/', '-', $slug) ?? ''), '-');
        if ($nama === '') {
            $error = 'Nama mitra wajib diisi.';
        } elseif (!preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slug)) {
            $error = 'Slug wajib diisi dengan huruf kecil, angka, dan tanda hubung.';
        } else {
            $slugCheck = $pdo->prepare('SELECT id FROM mitra WHERE slug = ? AND id <> ? LIMIT 1');
            $slugCheck->execute([$slug, $id]);
            if ($slugCheck->fetch()) {
                $error = 'Slug tersebut sudah digunakan mitra lain.';
            } else {
                try {
                    $logo = !empty($_FILES['logo']['name']) ? upload_image($_FILES['logo'], 'mitra') : (string) ($partner['logo'] ?? '');
                    $fields = [
                        'nama' => $nama,
                        'slug' => $slug,
                        'subjudul' => trim((string) ($_POST['subjudul'] ?? '')),
                        'logo' => $logo,
                        'tentang' => trim((string) ($_POST['tentang'] ?? '')),
                        'visi_masa_depan' => trim((string) ($_POST['visi_masa_depan'] ?? '')),
                        'kontak_pengantar' => trim((string) ($_POST['kontak_pengantar'] ?? '')),
                        'kontak_hotline' => trim((string) ($_POST['kontak_hotline'] ?? '')),
                        'kontak_email' => trim((string) ($_POST['kontak_email'] ?? '')),
                        'kontak_alamat' => trim((string) ($_POST['kontak_alamat'] ?? '')),
                        'kutipan' => trim((string) ($_POST['kutipan'] ?? '')),
                    ];
                    foreach ($headerFields as $field => $_label) {
                        $fields[$field] = trim((string) ($_POST[$field] ?? ''));
                    }

                    $oldImageStatement = $pdo->prepare("SELECT gambar FROM mitra_item WHERE mitra_id = ? AND gambar IS NOT NULL AND gambar <> ''");
                    $oldImageStatement->execute([$id]);
                    $oldImages = array_column($oldImageStatement->fetchAll(), 'gambar');
                    $itemsToSave = [];
                    $uploadedImages = [];
                    foreach ($itemTypes as $type => $_labels) {
                        $postedRows = $_POST['items'][$type] ?? [];
                        if (!is_array($postedRows)) {
                            continue;
                        }
                        foreach ($postedRows as $index => $row) {
                            if (!is_array($row)) {
                                continue;
                            }
                            $title = trim((string) ($row['title'] ?? ''));
                            $body = trim((string) ($row['body'] ?? ''));
                            $image = trim((string) ($row['image'] ?? ''));
                            if ($type === 'struktur' && isset($_FILES['item_images']['error'][$type][$index]) && $_FILES['item_images']['error'][$type][$index] !== UPLOAD_ERR_NO_FILE) {
                                $imageFile = [];
                                foreach (['name', 'type', 'tmp_name', 'error', 'size'] as $fileKey) {
                                    $imageFile[$fileKey] = $_FILES['item_images'][$fileKey][$type][$index] ?? null;
                                }
                                $image = upload_image($imageFile, 'mitra');
                                if ($image !== null) {
                                    $uploadedImages[] = $image;
                                }
                            }
                            if ($title === '' && $body === '' && $image === '') {
                                continue;
                            }
                            $itemsToSave[] = [
                                'jenis' => $type,
                                'judul' => $title,
                                'isi' => $body,
                                'gambar' => $image !== '' ? $image : null,
                                'urutan' => max(0, min(65535, (int) ($row['sort'] ?? 0))),
                                'position' => count($itemsToSave),
                            ];
                        }
                    }
                    usort($itemsToSave, static function (array $first, array $second): int {
                        return [$first['jenis'], $first['urutan'], $first['position']] <=> [$second['jenis'], $second['urutan'], $second['position']];
                    });

                    $pdo->beginTransaction();
                    $sets = implode(', ', array_map(static fn (string $field): string => "`{$field}` = ?", array_keys($fields)));
                    $update = $pdo->prepare("UPDATE mitra SET {$sets} WHERE id = ?");
                    $update->execute([...array_values($fields), $id]);
                    $pdo->prepare('DELETE FROM mitra_item WHERE mitra_id = ?')->execute([$id]);
                    $insertItem = $pdo->prepare('INSERT INTO mitra_item (mitra_id, jenis, judul, isi, gambar, urutan) VALUES (?, ?, ?, ?, ?, ?)');
                    $sortByType = [];
                    foreach ($itemsToSave as $item) {
                        $sort = $sortByType[$item['jenis']] ?? 0;
                        $insertItem->execute([$id, $item['jenis'], $item['judul'], $item['isi'], $item['gambar'], $sort]);
                        $sortByType[$item['jenis']] = $sort + 1;
                    }
                    $pdo->commit();

                    $currentImages = array_filter(array_column($itemsToSave, 'gambar'));
                    foreach (array_unique($oldImages) as $oldImage) {
                        if (!in_array($oldImage, $currentImages, true)) {
                            delete_uploaded_image((string) $oldImage, 'mitra');
                        }
                    }
                    $partnerStatement->execute([$id]);
                    $partner = $partnerStatement->fetch();
                    $success = 'Halaman mitra berhasil disimpan.';
                } catch (RuntimeException $exception) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    $error = $exception->getMessage();
                }
            }
        }
    }
}

$itemsStatement = $pdo->prepare('SELECT jenis, judul, isi, gambar, urutan FROM mitra_item WHERE mitra_id = ? ORDER BY jenis, urutan, id');
$itemsStatement->execute([$id]);
$currentItems = [];
foreach ($itemsStatement->fetchAll() as $item) {
    $currentItems[$item['jenis']][] = $item;
}

require __DIR__ . '/../partials/header.php';
?>
<main class="admin-shell">
  <?php require __DIR__ . '/../partials/sidebar.php'; ?>
  <section class="admin-main">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div><h1 class="h3 fw-bold mb-1">Edit Halaman Mitra</h1><p class="text-secondary mb-0"><?= e($partner['nama']) ?></p></div>
      <a class="btn btn-outline-secondary" href="<?= e(base_url('admin/kemitraan/index.php')) ?>">Kembali ke Kemitraan</a>
    </div>
    <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success !== ''): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= e((string) $id) ?>">
      <div class="content-box mb-4">
        <h2 class="h5 fw-bold mb-3">Header</h2>
        <div class="row g-3">
          <div class="col-md-5"><label class="form-label">Judul</label><input class="form-control" name="nama" value="<?= e($partner['nama']) ?>" required></div>
          <div class="col-md-3"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e($partner['slug'] ?? '') ?>" required></div>
          <div class="col-md-4"><label class="form-label">Subjudul</label><input class="form-control" name="subjudul" value="<?= e($partner['subjudul'] ?? '') ?>"></div>
          <div class="col-md-6"><label class="form-label">Logo mitra</label><input type="file" class="form-control" name="logo" accept="image/jpeg,image/png,image/webp"><?php if (local_asset_exists((string) ($partner['logo'] ?? ''))): ?><img src="<?= e(base_url($partner['logo'])) ?>" alt="" class="mt-2 rounded-circle" style="width:72px;height:72px;object-fit:cover"><?php endif; ?></div>
          <?php foreach ($headerFields as $field => $label): ?>
            <div class="col-md-4"><label class="form-label"><?= e($label) ?></label><input class="form-control" name="<?= e($field) ?>" value="<?= e($partner[$field] ?? '') ?>"></div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="content-box mb-4">
        <h2 class="h5 fw-bold mb-3">Tentang</h2>
        <label class="form-label" for="tentang">Deskripsi</label>
        <textarea class="form-control" id="tentang" name="tentang" rows="6"><?= e($partner['tentang'] ?? '') ?></textarea>
      </div>

      <?php foreach ($itemTypes as $type => [$sectionTitle, $titleLabel, $bodyLabel]): ?>
        <div class="content-box mb-4 partner-admin-repeater" data-repeater="<?= e($type) ?>">
          <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 fw-bold mb-0"><?= e($sectionTitle) ?></h2>
            <button type="button" class="btn btn-sm btn-outline-primary" data-add-item="<?= e($type) ?>">Tambah item</button>
          </div>
          <div class="partner-admin-items" data-items="<?= e($type) ?>">
            <?php foreach ($currentItems[$type] ?? [] as $index => $item): ?>
              <div class="partner-admin-item border rounded-3 p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <strong class="partner-admin-item-label"><?= e($sectionTitle) ?> <?= e((string) ($index + 1)) ?></strong>
                  <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-move="up" aria-label="Pindah ke atas">↑</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-move="down" aria-label="Pindah ke bawah">↓</button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-remove-item>Hapus</button>
                  </div>
                </div>
                <div class="row g-3">
                  <div class="col-md-8"><label class="form-label"><?= e($titleLabel) ?></label><input class="form-control" name="items[<?= e($type) ?>][<?= e((string) $index) ?>][title]" value="<?= e($item['judul']) ?>"></div>
                  <div class="col-md-4"><label class="form-label">Urutan</label><input type="number" min="1" class="form-control" name="items[<?= e($type) ?>][<?= e((string) $index) ?>][sort]" value="<?= e((string) ($index + 1)) ?>"></div>
                  <div class="col-12"><label class="form-label"><?= e($bodyLabel) ?></label><textarea class="form-control" rows="<?= $type === 'program' ? '4' : '2' ?>" name="items[<?= e($type) ?>][<?= e((string) $index) ?>][body]"><?= e($item['isi']) ?></textarea></div>
                  <?php if ($type === 'struktur'): ?>
                    <div class="col-md-7"><label class="form-label">Foto pengurus</label><input type="file" class="form-control" name="item_images[struktur][<?= e((string) $index) ?>]" accept="image/jpeg,image/png,image/webp"><?php if (local_asset_exists((string) $item['gambar'])): ?><img src="<?= e(base_url($item['gambar'])) ?>" alt="" class="mt-2 rounded-circle" style="width:56px;height:56px;object-fit:cover"><?php endif; ?><input type="hidden" name="items[struktur][<?= e((string) $index) ?>][image]" value="<?= e($item['gambar'] ?? '') ?>"></div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>

      <div class="content-box mb-4">
        <h2 class="h5 fw-bold mb-3">Visi Masa Depan</h2>
        <label class="form-label" for="visi_masa_depan">Uraian visi</label>
        <textarea class="form-control" id="visi_masa_depan" name="visi_masa_depan" rows="5"><?= e($partner['visi_masa_depan'] ?? '') ?></textarea>
      </div>

      <div class="content-box mb-4">
        <h2 class="h5 fw-bold mb-3">Kontak</h2>
        <div class="row g-3">
          <div class="col-12"><label class="form-label">Pengantar</label><textarea class="form-control" name="kontak_pengantar" rows="2"><?= e($partner['kontak_pengantar'] ?? '') ?></textarea></div>
          <div class="col-md-4"><label class="form-label">Hotline</label><input class="form-control" name="kontak_hotline" value="<?= e($partner['kontak_hotline'] ?? '') ?>"></div>
          <div class="col-md-4"><label class="form-label">Email</label><input type="email" class="form-control" name="kontak_email" value="<?= e($partner['kontak_email'] ?? '') ?>"></div>
          <div class="col-md-4"><label class="form-label">Alamat</label><textarea class="form-control" name="kontak_alamat" rows="2"><?= e($partner['kontak_alamat'] ?? '') ?></textarea></div>
        </div>
      </div>

      <div class="content-box mb-4">
        <h2 class="h5 fw-bold mb-3">Kutipan</h2>
        <label class="form-label" for="kutipan">Kutipan penutup</label>
        <textarea class="form-control" id="kutipan" name="kutipan" rows="3"><?= e($partner['kutipan'] ?? '') ?></textarea>
      </div>
      <button class="btn btn-primary-custom mb-5">Simpan Halaman</button>
    </form>

    <?php foreach ($itemTypes as $type => [$sectionTitle, $titleLabel, $bodyLabel]): ?>
      <template id="item-template-<?= e($type) ?>">
        <div class="partner-admin-item border rounded-3 p-3 mb-3">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong class="partner-admin-item-label"><?= e($sectionTitle) ?></strong>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-sm btn-outline-secondary" data-move="up" aria-label="Pindah ke atas">↑</button>
              <button type="button" class="btn btn-sm btn-outline-secondary" data-move="down" aria-label="Pindah ke bawah">↓</button>
              <button type="button" class="btn btn-sm btn-outline-danger" data-remove-item>Hapus</button>
            </div>
          </div>
          <div class="row g-3">
            <div class="col-md-8"><label class="form-label"><?= e($titleLabel) ?></label><input class="form-control" name="items[<?= e($type) ?>][__INDEX__][title]"></div>
            <div class="col-md-4"><label class="form-label">Urutan</label><input type="number" min="1" class="form-control" name="items[<?= e($type) ?>][__INDEX__][sort]" value="__ORDER__"></div>
            <div class="col-12"><label class="form-label"><?= e($bodyLabel) ?></label><textarea class="form-control" rows="<?= $type === 'program' ? '4' : '2' ?>" name="items[<?= e($type) ?>][__INDEX__][body]"></textarea></div>
            <?php if ($type === 'struktur'): ?>
              <div class="col-md-7"><label class="form-label">Foto pengurus</label><input type="file" class="form-control" name="item_images[struktur][__INDEX__]" accept="image/jpeg,image/png,image/webp"><input type="hidden" name="items[struktur][__INDEX__][image]" value=""></div>
            <?php endif; ?>
          </div>
        </div>
      </template>
    <?php endforeach; ?>
  </section>
</main>
<script>
document.querySelectorAll('[data-add-item]').forEach(button => button.addEventListener('click', () => {
  const type = button.dataset.addItem;
  const container = document.querySelector(`[data-items="${type}"]`);
  const index = Date.now() + Math.floor(Math.random() * 1000);
  const order = container.children.length + 1;
  const html = document.getElementById(`item-template-${type}`).innerHTML
    .replaceAll('__INDEX__', String(index))
    .replaceAll('__ORDER__', String(order));
  container.insertAdjacentHTML('beforeend', html);
  renumber(container);
}));
const renumber = container => {
  Array.from(container.children).forEach((item, index) => {
    item.querySelector('.partner-admin-item-label').textContent = `${container.closest('[data-repeater]').querySelector('h2').textContent} ${index + 1}`;
    const sort = item.querySelector('input[name$="[sort]"]');
    if (sort) sort.value = String(index + 1);
  });
};
document.addEventListener('click', event => {
  const remove = event.target.closest('[data-remove-item]');
  if (remove) {
    const container = remove.closest('[data-items]');
    remove.closest('.partner-admin-item').remove();
    renumber(container);
    return;
  }
  const move = event.target.closest('[data-move]');
  if (!move) return;
  const item = move.closest('.partner-admin-item');
  const container = item.parentElement;
  if (move.dataset.move === 'up' && item.previousElementSibling) container.insertBefore(item, item.previousElementSibling);
  if (move.dataset.move === 'down' && item.nextElementSibling) container.insertBefore(item.nextElementSibling, item);
  renumber(container);
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
