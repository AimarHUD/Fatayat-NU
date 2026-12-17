<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $base = preg_replace('#/(?:admin(?:/.*)?|[^/]+\.php)$#', '', $script);
    $base = rtrim($base ?: '', '/');
    return $base . '/' . ltrim($path, '/');
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function settings(PDO $pdo): array
{
    $defaults = require __DIR__ . '/../config/site.php';
    $settings = $defaults;
    $rows = $pdo->query('SELECT setting_key, setting_value FROM pengaturan_website')->fetchAll();
    foreach ($rows as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }

    $legacyPlaceholders = [
        'alamat' => 'Alamat sekretariat dapat diperbarui melalui dashboard',
        'email' => 'pcfatayattangerang@example.com',
        'whatsapp' => '6280000000000',
        'instagram' => 'https://instagram.com/',
        'ketua_nama' => 'Nama Ketua PC',
    ];
    foreach ($legacyPlaceholders as $key => $value) {
        if (($settings[$key] ?? null) === $value) {
            $settings[$key] = $defaults[$key];
        }
    }

    return $settings;
}


function tanggal_indonesia(string $date, bool $includeTime = false): string
{
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return '';
    }
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $formatted = date('j', $timestamp) . ' ' . $months[(int) date('n', $timestamp) - 1] . ' ' . date('Y', $timestamp);
    return $includeTime ? $formatted . ' · ' . date('H.i', $timestamp) : $formatted;
}

function tanggal_lengkap_indonesia(string $date): string
{
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return '';
    }

    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    return $days[(int) date('w', $timestamp)] . ', ' . tanggal_indonesia($date);
}

function agenda_tokoh_per_agenda(PDO $pdo, array $agendaIds): array
{
    $agendaIds = array_values(array_unique(array_filter(array_map('intval', $agendaIds), static fn (int $id): bool => $id > 0)));
    if (!$agendaIds) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($agendaIds), '?'));
    $statement = $pdo->prepare("SELECT * FROM agenda_tokoh WHERE agenda_id IN ({$placeholders}) ORDER BY agenda_id, urutan, id");
    $statement->execute($agendaIds);

    $speakers = [];
    foreach ($statement->fetchAll() as $speaker) {
        $speakers[(int) $speaker['agenda_id']][] = $speaker;
    }
    return $speakers;
}

function format_nomor_whatsapp(string $number): string
{
    return preg_replace('/[^0-9]/', '', $number) ?? '';
}

function local_asset_exists(string $path): bool
{
    $normalized = str_replace('\\', '/', $path);
    if (!preg_match('#^(assets|uploads)/[A-Za-z0-9._/-]+$#', $normalized) || str_contains($normalized, '..')) {
        return false;
    }
    return is_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized));
}

function upload_image(array $file, string $folder): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    if (($file['size'] ?? 0) > 3 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 3 MB.');
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $check = getimagesize($file['tmp_name']);
    if ($check === false || !isset($allowed[$check['mime']])) {
        throw new RuntimeException('File harus berupa gambar JPG, PNG, atau WebP.');
    }
    $directory = dirname(__DIR__) . '/uploads/' . trim($folder, '/') . '/';
    if (!is_dir($directory)) {
        mkdir($directory, 0775, true);
    }
    $filename = bin2hex(random_bytes(12)) . '.' . $allowed[$check['mime']];
    if (!move_uploaded_file($file['tmp_name'], $directory . $filename)) {
        throw new RuntimeException('Gagal menyimpan file gambar.');
    }
    return 'uploads/' . trim($folder, '/') . '/' . $filename;
}

function upload_music_file(array $file): ?string
{
    $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($error !== UPLOAD_ERR_OK) {
        $uploadErrors = [
            UPLOAD_ERR_INI_SIZE => 'Ukuran file musik melampaui batas upload server.',
            UPLOAD_ERR_FORM_SIZE => 'Ukuran file musik melampaui batas formulir.',
            UPLOAD_ERR_PARTIAL => 'File musik hanya terunggah sebagian. Silakan coba kembali.',
            UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara untuk upload tidak tersedia.',
            UPLOAD_ERR_CANT_WRITE => 'Server gagal menulis file musik ke penyimpanan.',
            UPLOAD_ERR_EXTENSION => 'Upload musik dihentikan oleh konfigurasi server.',
        ];
        throw new RuntimeException($uploadErrors[$error] ?? 'Upload musik gagal (kode ' . $error . ').');
    }
    if (($file['size'] ?? 0) > 50 * 1024 * 1024) {
        throw new RuntimeException('Ukuran file musik maksimal 50 MB.');
    }

    $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    $allowed = [
        'mp3' => ['audio/mpeg', 'audio/mp3'],
        'm4a' => ['audio/mp4', 'audio/x-m4a', 'video/mp4'],
        'mp4' => ['audio/mp4', 'video/mp4'],
        'ogg' => ['audio/ogg', 'application/ogg'],
        'oga' => ['audio/ogg', 'application/ogg'],
        'wav' => ['audio/wav', 'audio/x-wav', 'audio/vnd.wave'],
        'webm' => ['audio/webm', 'video/webm'],
    ];
    if (!isset($allowed[$extension])) {
        throw new RuntimeException('Format musik harus MP3, M4A, MP4, OGG, WAV, atau WebM.');
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $fileInfo->file((string) ($file['tmp_name'] ?? ''));
    if (!is_string($mime) || !in_array($mime, $allowed[$extension], true)) {
        throw new RuntimeException('Isi file tidak cocok dengan format musik yang dipilih.');
    }

    $directory = dirname(__DIR__) . '/uploads/music/';
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Folder penyimpanan musik tidak dapat dibuat.');
    }
    $filename = bin2hex(random_bytes(12)) . '.' . $extension;
    if (!move_uploaded_file((string) $file['tmp_name'], $directory . $filename)) {
        throw new RuntimeException('Gagal menyimpan file musik.');
    }

    return 'uploads/music/' . $filename;
}

function delete_uploaded_image(?string $path, string $folder): bool
{
    $normalized = str_replace('\\', '/', (string) $path);
    $folder = trim(str_replace('\\', '/', $folder), '/');
    if ($normalized === '' || !preg_match('#\A[A-Za-z0-9_-]+(?:/[A-Za-z0-9_-]+)*\z#', $folder)) {
        return true;
    }

    $prefix = 'uploads/' . $folder . '/';
    if (!str_starts_with($normalized, $prefix)) {
        return true;
    }

    $filename = substr($normalized, strlen($prefix));
    if (!preg_match('/\A[a-f0-9]{24}\.(?:jpg|png|webp)\z/i', $filename)) {
        return true;
    }

    $filePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, $folder) . DIRECTORY_SEPARATOR . $filename;
    return !is_file($filePath) || unlink($filePath);
}

function delete_uploaded_music(?string $path): bool
{
    $normalized = str_replace('\\', '/', (string) $path);
    if (!preg_match('#\Auploads/music/([A-Za-z0-9][A-Za-z0-9._-]*)\z#', $normalized, $matches)) {
        return true;
    }

    $filePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR
        . 'music' . DIRECTORY_SEPARATOR . $matches[1];
    return !is_file($filePath) || unlink($filePath);
}
