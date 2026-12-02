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

function getDonationDestination(?array $config = null): ?array
{
    $config = $config ?? require __DIR__ . '/../config/donation.php';
    $utmSource = trim((string) ($config['DONATION_UTM_SOURCE'] ?? '')) ?: 'website-fatayat-tangerang';
    $destinations = [
        ['url' => 'DONATION_URL_PC', 'name' => 'DONATION_NAME_PC', 'source' => 'pc'],
        ['url' => 'DONATION_URL_PUSAT', 'name' => 'DONATION_NAME_PUSAT', 'source' => 'pusat'],
    ];

    foreach ($destinations as $destination) {
        $candidate = trim((string) ($config[$destination['url']] ?? ''));
        if (
            $candidate === ''
            || preg_match('/[\x00-\x20]/', $candidate)
            || !preg_match('/^https:\/\//i', $candidate)
            || filter_var($candidate, FILTER_VALIDATE_URL) === false
        ) {
            continue;
        }

        $parts = parse_url($candidate);
        if (
            $parts === false
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || empty($parts['host'])
            || isset($parts['user'])
            || isset($parts['pass'])
        ) {
            continue;
        }

        $query = [];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }
        $query['utm_source'] = $utmSource;
        $query['utm_medium'] = 'website';
        $query['utm_campaign'] = 'donasi';

        $url = 'https://' . $parts['host'];
        if (isset($parts['port'])) {
            $url .= ':' . $parts['port'];
        }
        $url .= $parts['path'] ?? '';
        $url .= '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        if (isset($parts['fragment'])) {
            $url .= '#' . $parts['fragment'];
        }

        return [
            'url' => $url,
            'name' => trim((string) ($config[$destination['name']] ?? '')),
            'source' => $destination['source'],
        ];
    }

    return null;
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
