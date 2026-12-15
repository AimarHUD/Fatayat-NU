<?php
declare(strict_types=1);
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../../includes/auth.php';
require_login();

function agenda_photo_upload(?array $file, string $folder): ?string
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gagal menerima foto. Periksa ukuran file dan coba unggah kembali.');
    }

    $path = upload_image($file, $folder);
    if ($path === null) {
        throw new RuntimeException('Gagal menyimpan foto. Silakan coba unggah kembali.');
    }
    return $path;
}

$error = '';
$success = '';
$categories = ['Ekonomi', 'Keagamaan', 'Sosial', 'Pendidikan', 'Kesehatan', 'Lainnya'];
$defaults = [
    'id' => 0,
    'judul' => '',
    'deskripsi' => '',
    'location_type' => 'offline',
    'zoom_link' => '',
    'zoom_meeting_id' => '',
    'zoom_passcode' => '',
    'venue_name' => '',
    'address' => '',
    'poster' => '',
    'kategori' => 'Lainnya',
    'tanggal' => '',
    'jam_mulai' => '',
    'jam_selesai' => '',
    'registration_url' => '',
];
$form = $defaults;
$edit = null;
$editSpeakers = [];
$speakerFormRows = [];

$editId = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? (int) ($_POST['id'] ?? 0)
    : (int) ($_GET['edit'] ?? 0);
if ($editId > 0) {
    $statement = $pdo->prepare('SELECT * FROM agenda WHERE id = ?');
    $statement->execute([$editId]);
    $edit = $statement->fetch() ?: null;
    if ($edit) {
        $form = array_replace($defaults, $edit);
        $form['tanggal'] = (string) $edit['tanggal'];
        $form['jam_mulai'] = substr((string) $edit['jam_mulai'], 0, 5);
        $form['jam_selesai'] = $edit['jam_selesai'] ? substr((string) $edit['jam_selesai'], 0, 5) : '';
        $statement = $pdo->prepare('SELECT * FROM agenda_tokoh WHERE agenda_id = ? ORDER BY urutan, id');
        $statement->execute([$editId]);
        $editSpeakers = $statement->fetchAll();
        foreach ($editSpeakers as $speaker) {
            $speakerFormRows[] = [
                'nama' => $speaker['nama'],
                'jabatan' => $speaker['jabatan'] ?? '',
                'foto' => $speaker['foto'] ?? '',
            ];
        }
    } else {
        $error = 'Agenda tidak ditemukan.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token CSRF tidak valid.';
    } elseif (isset($_POST['delete'])) {
        $id = (int) $_POST['delete'];
        $statement = $pdo->prepare('SELECT poster FROM agenda WHERE id = ?');
        $statement->execute([$id]);
        $agenda = $statement->fetch();
        if (!$agenda) {
            $error = 'Agenda tidak ditemukan.';
        } else {
            $statement = $pdo->prepare('SELECT foto FROM agenda_tokoh WHERE agenda_id = ?');
            $statement->execute([$id]);
            $oldSpeakerPhotos = $statement->fetchAll(PDO::FETCH_COLUMN);
            try {
                $pdo->beginTransaction();
                $pdo->prepare('DELETE FROM agenda WHERE id = ?')->execute([$id]);
                $pdo->commit();
                $success = 'Agenda berhasil dihapus.';
                $filesRemoved = delete_uploaded_image($agenda['poster'], 'agenda');
                foreach ($oldSpeakerPhotos as $photo) {
                    $filesRemoved = delete_uploaded_image($photo, 'agenda-tokoh') && $filesRemoved;
                }
                if (!$filesRemoved) {
                    $error = 'Agenda terhapus, tetapi sebagian file foto gagal dihapus dari penyimpanan.';
                }
            } catch (PDOException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log('Agenda delete failed: ' . $exception->getMessage());
                $error = 'Agenda gagal dihapus. Silakan coba kembali.';
            }
        }
    } else {
        foreach (array_keys($defaults) as $key) {
            if (in_array($key, ['id', 'poster'], true)) {
                continue;
            }
            $form[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : $defaults[$key];
        }
        $form['id'] = $editId;

        $names = is_array($_POST['tokoh_nama'] ?? null) ? $_POST['tokoh_nama'] : [];
        $positions = is_array($_POST['tokoh_jabatan'] ?? null) ? $_POST['tokoh_jabatan'] : [];
        $existingPhotos = is_array($_POST['tokoh_foto_existing'] ?? null) ? $_POST['tokoh_foto_existing'] : [];
        $speakerFiles = is_array($_FILES['tokoh_foto'] ?? null) ? $_FILES['tokoh_foto'] : [];
        $speakerFileNames = is_array($speakerFiles['name'] ?? null) ? $speakerFiles['name'] : [];
        $speakerFileTypes = is_array($speakerFiles['type'] ?? null) ? $speakerFiles['type'] : [];
        $speakerTempNames = is_array($speakerFiles['tmp_name'] ?? null) ? $speakerFiles['tmp_name'] : [];
        $speakerFileErrors = is_array($speakerFiles['error'] ?? null) ? $speakerFiles['error'] : [];
        $speakerFileSizes = is_array($speakerFiles['size'] ?? null) ? $speakerFiles['size'] : [];
        $speakerCount = max(
            count($names),
            count($positions),
            count($existingPhotos),
            count($speakerFileNames)
        );
        $speakerFormRows = [];
        for ($index = 0; $index < $speakerCount; $index++) {
            $name = is_string($names[$index] ?? null) ? trim($names[$index]) : '';
            $position = is_string($positions[$index] ?? null) ? trim($positions[$index]) : '';
            $photo = is_string($existingPhotos[$index] ?? null) ? trim($existingPhotos[$index]) : '';
            $fileError = $speakerFileErrors[$index] ?? UPLOAD_ERR_NO_FILE;
            if ($name !== '' || $position !== '' || $photo !== '' || $fileError !== UPLOAD_ERR_NO_FILE) {
                $speakerFormRows[] = ['nama' => $name, 'jabatan' => $position, 'foto' => $photo];
            }
        }
        $speakerRows = [];

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $form['tanggal']);
        $dateErrors = DateTimeImmutable::getLastErrors();
        $startTime = DateTimeImmutable::createFromFormat('!H:i', $form['jam_mulai']);
        $startErrors = DateTimeImmutable::getLastErrors();
        $endTime = DateTimeImmutable::createFromFormat('!H:i', $form['jam_selesai']);
        $endErrors = DateTimeImmutable::getLastErrors();
        $dateIsValid = $date !== false
            && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
            && $date->format('Y-m-d') === $form['tanggal'];
        $startIsValid = $startTime !== false
            && ($startErrors === false || ($startErrors['warning_count'] === 0 && $startErrors['error_count'] === 0))
            && $startTime->format('H:i') === $form['jam_mulai'];
        $endIsValid = $endTime !== false
            && ($endErrors === false || ($endErrors['warning_count'] === 0 && $endErrors['error_count'] === 0))
            && $endTime->format('H:i') === $form['jam_selesai'];
        $locationType = $form['location_type'];
        $categoryValid = in_array($form['kategori'], $categories, true);

        if ($form['judul'] === '' || $form['deskripsi'] === '') {
            $error = 'Nama agenda dan deskripsi wajib diisi.';
        } elseif (mb_strlen($form['judul'], 'UTF-8') > 180
            || mb_strlen($form['registration_url'], 'UTF-8') > 1000
            || mb_strlen($form['zoom_link'], 'UTF-8') > 500
            || mb_strlen($form['zoom_meeting_id'], 'UTF-8') > 100
            || mb_strlen($form['zoom_passcode'], 'UTF-8') > 100
            || mb_strlen($form['venue_name'], 'UTF-8') > 180
        ) {
            $error = 'Beberapa isian melebihi batas panjang yang diizinkan.';
        } elseif (!$dateIsValid || !$startIsValid || !$endIsValid) {
            $error = 'Tanggal, jam mulai, dan jam selesai harus diisi dengan format yang valid.';
        } elseif ($form['jam_selesai'] <= $form['jam_mulai']) {
            $error = 'Jam selesai harus lebih akhir daripada jam mulai.';
        } elseif (!in_array($locationType, ['online', 'offline'], true)) {
            $error = 'Pilih tipe lokasi agenda.';
        } elseif (!$categoryValid) {
            $error = 'Pilih kategori agenda yang tersedia.';
        } elseif ($locationType === 'online' && (
            !filter_var($form['zoom_link'], FILTER_VALIDATE_URL)
            || !in_array(strtolower((string) parse_url($form['zoom_link'], PHP_URL_SCHEME)), ['http', 'https'], true)
        )) {
            $error = 'Link Zoom wajib berupa URL HTTP atau HTTPS yang valid.';
        } elseif ($locationType === 'offline' && ($form['venue_name'] === '' || $form['address'] === '')) {
            $error = 'Nama tempat dan alamat lengkap wajib diisi untuk agenda offline.';
        } elseif ($form['registration_url'] !== '' && (!filter_var($form['registration_url'], FILTER_VALIDATE_URL)
            || !in_array(strtolower((string) parse_url($form['registration_url'], PHP_URL_SCHEME)), ['http', 'https'], true)
        )) {
            $error = 'Link pendaftaran harus berupa URL HTTP atau HTTPS yang valid.';
        } else {
            for ($index = 0; $index < $speakerCount; $index++) {
                $name = is_string($names[$index] ?? null) ? trim($names[$index]) : '';
                $position = is_string($positions[$index] ?? null) ? trim($positions[$index]) : '';
                $existingPhoto = is_string($existingPhotos[$index] ?? null) ? trim($existingPhotos[$index]) : '';
                $file = [
                    'name' => $speakerFileNames[$index] ?? '',
                    'type' => $speakerFileTypes[$index] ?? '',
                    'tmp_name' => $speakerTempNames[$index] ?? '',
                    'error' => $speakerFileErrors[$index] ?? UPLOAD_ERR_NO_FILE,
                    'size' => $speakerFileSizes[$index] ?? 0,
                ];
                $hasUpload = $file['error'] !== UPLOAD_ERR_NO_FILE;
                if ($name === '' && ($position !== '' || $existingPhoto !== '' || $hasUpload)) {
                    $error = 'Nama tokoh wajib diisi untuk setiap baris yang digunakan.';
                    break;
                }
                if ($name === '') {
                    continue;
                }
                if (mb_strlen($name, 'UTF-8') > 180 || mb_strlen($position, 'UTF-8') > 180) {
                    $error = 'Nama dan jabatan tokoh maksimal 180 karakter.';
                    break;
                }
                if ($existingPhoto !== '' && !preg_match('#\Auploads/agenda-tokoh/[a-f0-9]{24}\.(?:jpg|png|webp)\z#i', $existingPhoto)) {
                    $error = 'Data foto tokoh tidak valid. Muat ulang halaman lalu coba kembali.';
                    break;
                }
                $speakerRows[] = [
                    'nama' => $name,
                    'jabatan' => $position,
                    'foto_existing' => $existingPhoto,
                    'file' => $file,
                ];
            }

            $posterFile = is_array($_FILES['poster'] ?? null) ? $_FILES['poster'] : null;
            if ($error === '' && $posterFile !== null && ($posterFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE
                && ($posterFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
            ) {
                $error = 'Gagal menerima poster. Periksa ukuran file dan coba unggah kembali.';
            }
            foreach ($speakerRows as $speaker) {
                if ($speaker['file']['error'] !== UPLOAD_ERR_NO_FILE && $speaker['file']['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Gagal menerima foto tokoh. Periksa ukuran file dan coba unggah kembali.';
                    break;
                }
            }
        }

        if ($error === '') {
            $uploadedFiles = [];
            $isOnline = $locationType === 'online';
            $oldPoster = (string) ($edit['poster'] ?? '');
            $oldSpeakerPhotos = array_values(array_filter(array_map(
                static fn (array $speaker): string => (string) ($speaker['foto'] ?? ''),
                $editSpeakers
            )));
            try {
                $posterPath = $oldPoster;
                $newPoster = agenda_photo_upload($posterFile, 'agenda');
                if ($newPoster !== null) {
                    $posterPath = $newPoster;
                    $uploadedFiles[] = ['path' => $newPoster, 'folder' => 'agenda'];
                }
                foreach ($speakerRows as $index => $speaker) {
                    $newPhoto = agenda_photo_upload($speaker['file'], 'agenda-tokoh');
                    if ($newPhoto !== null) {
                        $speakerRows[$index]['foto'] = $newPhoto;
                        $uploadedFiles[] = ['path' => $newPhoto, 'folder' => 'agenda-tokoh'];
                    } else {
                        $speakerRows[$index]['foto'] = $speaker['foto_existing'];
                    }
                }

                $pdo->beginTransaction();
                $values = [
                    $form['judul'],
                    $form['deskripsi'],
                    $locationType,
                    $isOnline ? $form['zoom_link'] : null,
                    $isOnline ? ($form['zoom_meeting_id'] ?: null) : null,
                    $isOnline ? ($form['zoom_passcode'] ?: null) : null,
                    $isOnline ? null : $form['venue_name'],
                    $isOnline ? null : $form['address'],
                    $posterPath ?: null,
                    $form['kategori'],
                    $date->format('Y-m-d'),
                    $startTime->format('H:i:s'),
                    $endTime->format('H:i:s'),
                    $form['registration_url'],
                ];
                if ($editId > 0) {
                    $statement = $pdo->prepare('UPDATE agenda SET judul=?, deskripsi=?, location_type=?, zoom_link=?, zoom_meeting_id=?, zoom_passcode=?, venue_name=?, address=?, poster=?, kategori=?, tanggal=?, jam_mulai=?, jam_selesai=?, registration_url=? WHERE id=?');
                    $statement->execute([...$values, $editId]);
                    $agendaId = $editId;
                    $pdo->prepare('DELETE FROM agenda_tokoh WHERE agenda_id = ?')->execute([$agendaId]);
                } else {
                    $statement = $pdo->prepare('INSERT INTO agenda(judul, deskripsi, location_type, zoom_link, zoom_meeting_id, zoom_passcode, venue_name, address, poster, kategori, tanggal, jam_mulai, jam_selesai, registration_url) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                    $statement->execute($values);
                    $agendaId = (int) $pdo->lastInsertId();
                }

                $speakerInsert = $pdo->prepare('INSERT INTO agenda_tokoh(agenda_id, nama, jabatan, foto, urutan) VALUES(?, ?, ?, ?, ?)');
                foreach ($speakerRows as $order => $speaker) {
                    $speakerInsert->execute([
                        $agendaId,
                        $speaker['nama'],
                        $speaker['jabatan'] ?: null,
                        $speaker['foto'] ?: null,
                        $order,
                    ]);
                }
                $pdo->commit();

                $filesRemoved = true;
                if ($oldPoster !== '' && $oldPoster !== $posterPath) {
                    $filesRemoved = delete_uploaded_image($oldPoster, 'agenda') && $filesRemoved;
                }
                $newSpeakerPhotos = array_filter(array_column($speakerRows, 'foto'));
                foreach ($oldSpeakerPhotos as $oldPhoto) {
                    if (!in_array($oldPhoto, $newSpeakerPhotos, true)) {
                        $filesRemoved = delete_uploaded_image($oldPhoto, 'agenda-tokoh') && $filesRemoved;
                    }
                }
                $success = 'Agenda berhasil disimpan dan langsung tampil di halaman publik.';
                if (!$filesRemoved) {
                    $error = 'Agenda tersimpan, tetapi sebagian file foto lama gagal dihapus.';
                }
                $form = $defaults;
                $edit = null;
                $editSpeakers = [];
                $speakerFormRows = [];
            } catch (RuntimeException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                foreach ($uploadedFiles as $uploadedFile) {
                    delete_uploaded_image($uploadedFile['path'], $uploadedFile['folder']);
                }
                $error = $exception->getMessage();
            } catch (PDOException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                foreach ($uploadedFiles as $uploadedFile) {
                    delete_uploaded_image($uploadedFile['path'], $uploadedFile['folder']);
                }
                error_log('Agenda save failed: ' . $exception->getMessage());
                $error = 'Agenda gagal disimpan. Periksa kembali data dan coba lagi.';
            }
        }
    }
}

$rows = $pdo->query('SELECT a.*, (SELECT COUNT(*) FROM agenda_tokoh t WHERE t.agenda_id = a.id) AS jumlah_tokoh FROM agenda a ORDER BY a.tanggal DESC, a.jam_mulai DESC')->fetchAll();
require __DIR__ . '/../partials/header.php';
?>
<main class="admin-shell">
  <?php require __DIR__ . '/../partials/sidebar.php'; ?>
  <section class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 fw-bold">Manajemen Agenda</h1>
      <a class="btn btn-outline-success" href="?">Tambah Baru</a>
    </div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="content-box mb-4">
      <form method="post" enctype="multipart/form-data" id="agendaForm">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? 0)) ?>">
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label" for="judul">Nama agenda</label>
            <input id="judul" class="form-control" name="judul" maxlength="180" value="<?= e($form['judul']) ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="kategori">Kategori</label>
            <select id="kategori" class="form-select" name="kategori" required>
              <?php foreach ($categories as $category): ?>
                <option value="<?= e($category) ?>" <?= $form['kategori'] === $category ? 'selected' : '' ?>><?= e($category) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label" for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" class="form-control" name="deskripsi" rows="3" required><?= e($form['deskripsi']) ?></textarea>
          </div>
          <div class="col-12">
            <label class="form-label">Tipe lokasi</label>
            <div class="d-flex flex-wrap gap-3">
              <label class="agenda-location-choice"><input type="radio" name="location_type" value="online" <?= $form['location_type'] === 'online' ? 'checked' : '' ?> required> Online (Zoom)</label>
              <label class="agenda-location-choice"><input type="radio" name="location_type" value="offline" <?= $form['location_type'] === 'offline' ? 'checked' : '' ?> required> Offline (Lokasi Nyata)</label>
            </div>
          </div>
          <div class="col-12 row g-3 mx-0 px-0" data-location-fields="online" <?= $form['location_type'] === 'online' ? '' : 'hidden' ?>>
            <div class="col-md-6">
              <label class="form-label" for="zoom_link">Link Zoom</label>
              <input id="zoom_link" class="form-control" name="zoom_link" type="url" maxlength="500" value="<?= e($form['zoom_link']) ?>" <?= $form['location_type'] === 'online' ? 'required' : 'disabled' ?>>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="zoom_meeting_id">Meeting ID (opsional)</label>
              <input id="zoom_meeting_id" class="form-control" name="zoom_meeting_id" maxlength="100" data-required="false" value="<?= e($form['zoom_meeting_id']) ?>" <?= $form['location_type'] === 'online' ? '' : 'disabled' ?>>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="zoom_passcode">Passcode (opsional)</label>
              <input id="zoom_passcode" class="form-control" name="zoom_passcode" maxlength="100" data-required="false" value="<?= e($form['zoom_passcode']) ?>" <?= $form['location_type'] === 'online' ? '' : 'disabled' ?>>
            </div>
          </div>
          <div class="col-12 row g-3 mx-0 px-0" data-location-fields="offline" <?= $form['location_type'] === 'offline' ? '' : 'hidden' ?>>
            <div class="col-md-5">
              <label class="form-label" for="venue_name">Nama Tempat</label>
              <input id="venue_name" class="form-control" name="venue_name" maxlength="180" value="<?= e($form['venue_name']) ?>" <?= $form['location_type'] === 'offline' ? 'required' : 'disabled' ?>>
            </div>
            <div class="col-md-7">
              <label class="form-label" for="address">Alamat Lengkap</label>
              <textarea id="address" class="form-control" name="address" rows="2" <?= $form['location_type'] === 'offline' ? 'required' : 'disabled' ?>><?= e($form['address']) ?></textarea>
            </div>
          </div>
          <div class="col-sm-4">
            <label class="form-label" for="tanggal">Tanggal</label>
            <input id="tanggal" class="form-control" name="tanggal" type="date" value="<?= e($form['tanggal']) ?>" required>
          </div>
          <div class="col-sm-4">
            <label class="form-label" for="jam_mulai">Jam Mulai</label>
            <input id="jam_mulai" class="form-control" name="jam_mulai" type="time" value="<?= e($form['jam_mulai']) ?>" required>
          </div>
          <div class="col-sm-4">
            <label class="form-label" for="jam_selesai">Jam Selesai</label>
            <input id="jam_selesai" class="form-control" name="jam_selesai" type="time" value="<?= e($form['jam_selesai']) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="registration_url">Link Pendaftaran (opsional)</label>
            <input id="registration_url" class="form-control" name="registration_url" type="url" maxlength="1000" value="<?= e($form['registration_url']) ?>">
            <small class="form-text">Jika kosong, tombol pendaftaran mengarah ke halaman Kontak.</small>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="poster">Poster/Gambar Agenda</label>
            <input id="poster" class="form-control" name="poster" type="file" accept="image/jpeg,image/png,image/webp" data-image-preview-input="posterPreview">
            <small class="form-text">JPG, PNG, atau WebP, maksimal 3 MB.</small>
            <div class="agenda-admin-poster-preview mt-2">
              <img id="posterPreview" src="<?= local_asset_exists((string) $form['poster']) ? e(base_url($form['poster'])) : '' ?>" alt="Pratinjau poster" <?= local_asset_exists((string) $form['poster']) ? '' : 'hidden' ?>>
              <span data-poster-placeholder <?= local_asset_exists((string) $form['poster']) ? 'hidden' : '' ?>>Poster belum dipilih</span>
            </div>
          </div>
          <div class="col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
              <label class="form-label mb-0">Tokoh yang Hadir</label>
              <button type="button" class="btn btn-sm btn-outline-success" id="addSpeaker"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Tokoh</button>
            </div>
            <div id="speakerList" class="agenda-speaker-list">
              <?php foreach ($speakerFormRows as $speaker): ?>
                <div class="agenda-speaker-row" data-speaker-row>
                  <input type="hidden" name="tokoh_foto_existing[]" value="<?= e($speaker['foto']) ?>">
                  <div><label class="form-label">Nama tokoh</label><input class="form-control" name="tokoh_nama[]" maxlength="180" value="<?= e($speaker['nama']) ?>"></div>
                  <div><label class="form-label">Jabatan/Gelar</label><input class="form-control" name="tokoh_jabatan[]" maxlength="180" value="<?= e($speaker['jabatan']) ?>"></div>
                  <div>
                    <label class="form-label">Foto tokoh</label>
                    <input class="form-control" type="file" name="tokoh_foto[]" accept="image/jpeg,image/png,image/webp" data-speaker-preview-input>
                    <div class="agenda-speaker-preview mt-2">
                      <img src="<?= local_asset_exists((string) $speaker['foto']) ? e(base_url($speaker['foto'])) : '' ?>" alt="Pratinjau foto tokoh" data-speaker-preview <?= local_asset_exists((string) $speaker['foto']) ? '' : 'hidden' ?>>
                      <span data-speaker-placeholder <?= local_asset_exists((string) $speaker['foto']) ? 'hidden' : '' ?>>Tanpa foto</span>
                    </div>
                  </div>
                  <div class="d-flex align-items-end"><button class="btn btn-outline-danger" type="button" data-remove-speaker aria-label="Hapus tokoh">Hapus</button></div>
                </div>
              <?php endforeach; ?>
              <p class="text-secondary mb-0" data-speaker-empty <?= $speakerFormRows ? 'hidden' : '' ?>>Belum ada tokoh yang ditambahkan.</p>
            </div>
          </div>
          <div class="col-12"><button class="btn btn-primary-custom">Simpan Agenda</button></div>
        </div>
      </form>
    </div>

    <div class="content-box table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Poster</th><th>Nama Agenda</th><th>Tanggal</th><th>Tipe Lokasi</th><th>Tokoh</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td>
                <?php if (local_asset_exists((string) $row['poster'])): ?>
                  <img class="agenda-admin-table-poster" src="<?= e(base_url($row['poster'])) ?>" alt="Poster <?= e($row['judul']) ?>">
                <?php else: ?><span class="agenda-admin-table-poster agenda-admin-table-poster--empty"><i class="bi bi-image" aria-hidden="true"></i></span><?php endif; ?>
              </td>
              <td><?= e($row['judul']) ?></td>
              <td><?= e(tanggal_lengkap_indonesia($row['tanggal'])) ?><br><small><?= e(substr((string) $row['jam_mulai'], 0, 5)) ?> WIB</small></td>
              <td><span class="badge <?= $row['location_type'] === 'online' ? 'text-bg-primary' : 'text-bg-success' ?>"><?= $row['location_type'] === 'online' ? 'Online' : 'Offline' ?></span></td>
              <td><?= e((string) $row['jumlah_tokoh']) ?></td>
              <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="?edit=<?= e((string) $row['id']) ?>">Edit</a>
                <form method="post" class="d-inline" onsubmit="return confirm('Hapus agenda ini?')">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= e((string) $row['id']) ?>">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-secondary">Belum ada data agenda.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<template id="speakerTemplate">
  <div class="agenda-speaker-row" data-speaker-row>
    <input type="hidden" name="tokoh_foto_existing[]" value="">
    <div><label class="form-label">Nama tokoh</label><input class="form-control" name="tokoh_nama[]" maxlength="180"></div>
    <div><label class="form-label">Jabatan/Gelar</label><input class="form-control" name="tokoh_jabatan[]" maxlength="180"></div>
    <div>
      <label class="form-label">Foto tokoh</label>
      <input class="form-control" type="file" name="tokoh_foto[]" accept="image/jpeg,image/png,image/webp" data-speaker-preview-input>
      <div class="agenda-speaker-preview mt-2"><img src="" alt="Pratinjau foto tokoh" data-speaker-preview hidden><span data-speaker-placeholder>Tanpa foto</span></div>
    </div>
    <div class="d-flex align-items-end"><button class="btn btn-outline-danger" type="button" data-remove-speaker aria-label="Hapus tokoh">Hapus</button></div>
  </div>
</template>
<script src="<?= e(base_url('assets/js/admin-agenda.js')) ?>?v=<?= e((string) filemtime(__DIR__ . '/../../assets/js/admin-agenda.js')) ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
