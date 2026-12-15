<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
$settings = settings($pdo);
$pageTitle = 'Kontak | ' . $settings['nama_organisasi'];
$pageDescription = 'Hubungi Fatayat NU PC Kota Tangerang.';
$success = '';
$error = '';
$form = [
    'nama' => '',
    'email' => '',
    'whatsapp' => '',
    'subjek' => trim((string) ($_GET['subjek'] ?? '')),
    'pesan' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $_value) {
        $form[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    if (!verify_csrf()) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } elseif ($form['nama'] === '' || $form['pesan'] === '' || ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL))) {
        $error = 'Nama dan pesan wajib diisi dengan data yang valid.';
    } else {
        $statement = $pdo->prepare('INSERT INTO pesan_kontak(nama,email,whatsapp,subjek,pesan) VALUES(?,?,?,?,?)');
        $statement->execute([$form['nama'], $form['email'], $form['whatsapp'], $form['subjek'], $form['pesan']]);
        $success = 'Pesan Anda telah berhasil dikirim.';
        $form = array_fill_keys(array_keys($form), '');
    }
}

$whatsapp = format_nomor_whatsapp((string) ($settings['whatsapp'] ?? ''));
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<header class="contact-hero">
  <div class="container contact-hero-inner">
    <div class="contact-hero-copy">
      <nav class="contact-hero-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span aria-current="page">Kontak</span>
      </nav>
      <div class="contact-hero-kicker"><i class="bi bi-chat-heart" aria-hidden="true"></i> Mari terhubung</div>
      <h1>Hubungi Kami</h1>
      <p>Kami siap menerima pertanyaan, masukan, dan ajakan kolaborasi.</p>
    </div>
    <div class="contact-hero-art" aria-hidden="true">
      <span class="contact-hero-orbit"></span>
      <div class="contact-hero-icon"><i class="bi bi-envelope-heart"></i></div>
      <span class="contact-hero-float"><i class="bi bi-chat-dots"></i></span>
      <span class="contact-hero-caption">Kami siap mendengar</span>
    </div>
  </div>
</header>
<main id="main-content" class="section"><div class="container"><div class="row g-4">
  <section class="col-lg-5" aria-labelledby="contact-info-title">
    <div class="section-kicker">Informasi Kontak</div><h2 class="section-title mb-4" id="contact-info-title">Mari Terhubung</h2>
    <div class="content-box">
      <div class="d-flex gap-3 mb-4"><i class="bi bi-geo-alt fs-4 text-success" aria-hidden="true"></i><div><strong>Alamat</strong><div class="text-secondary small"><?= e($settings['alamat'] ?: 'TODO: alamat sekretariat resmi') ?></div></div></div>
      <div class="d-flex gap-3 mb-4"><i class="bi bi-envelope fs-4 text-success" aria-hidden="true"></i><div><strong>Email</strong><div class="text-secondary small"><?php if ($settings['email']): ?><a href="mailto:<?= e($settings['email']) ?>"><?= e($settings['email']) ?></a><?php else: ?>TODO: email resmi<?php endif; ?></div></div></div>
      <div class="d-flex gap-3"><i class="bi bi-whatsapp fs-4 text-success" aria-hidden="true"></i><div><strong>WhatsApp</strong><div class="text-secondary small"><?php if ($whatsapp !== ''): ?><a href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener noreferrer"><?= e($settings['whatsapp']) ?></a><?php else: ?>TODO: nomor WhatsApp resmi<?php endif; ?></div></div></div>
    </div>
  </section>
  <section class="col-lg-7" aria-labelledby="contact-form-title">
    <div class="content-box">
      <h2 class="h4 fw-bold mb-3" id="contact-form-title">Kirim Pesan</h2>
      <?php if ($success): ?><div class="alert alert-success" role="status"><?= e($success) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label" for="nama">Nama lengkap</label><input id="nama" class="form-control" name="nama" value="<?= e($form['nama']) ?>" autocomplete="name" required></div>
          <div class="col-md-6"><label class="form-label" for="email">Email</label><input id="email" type="email" class="form-control" name="email" value="<?= e($form['email']) ?>" autocomplete="email"></div>
          <div class="col-md-6"><label class="form-label" for="whatsapp">WhatsApp</label><input id="whatsapp" class="form-control" name="whatsapp" value="<?= e($form['whatsapp']) ?>" autocomplete="tel" inputmode="tel"></div>
          <div class="col-md-6"><label class="form-label" for="subjek">Subjek</label><input id="subjek" class="form-control" name="subjek" value="<?= e($form['subjek']) ?>"></div>
          <div class="col-12"><label class="form-label" for="pesan">Pesan</label><textarea id="pesan" class="form-control" name="pesan" rows="6" required><?= e($form['pesan']) ?></textarea></div>
          <div class="col-12"><button class="btn btn-primary-custom">Kirim Pesan</button></div>
        </div>
      </form>
    </div>
  </section>
</div></div></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
