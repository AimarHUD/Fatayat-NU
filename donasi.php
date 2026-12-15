<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';

$settings = settings($pdo);
$donationAccount = require __DIR__ . '/config/donation-account.php';
$pageTitle = 'Donasi | ' . $settings['nama_organisasi'];
$pageDescription = 'Informasi rekening donasi resmi Fatayat NU PC Kota Tangerang.';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main id="main-content">
  <section class="section donation-account-section" id="donasi" aria-labelledby="donation-title">
    <div class="container">
      <div class="donation-account-heading">
        <div class="section-kicker">Rekening Donasi</div>
        <h1 class="section-title" id="donation-title">Salurkan Donasi Anda</h1>
        <p>Transfer ke rekening resmi berikut</p>
      </div>
      <article class="donation-account-card">
        <div class="donation-bank-heading">
          <span class="donation-bank-badge"><i class="bi bi-bank" aria-hidden="true"></i><?= e($donationAccount['bank_label']) ?></span>
          <span class="donation-bank-name"><?= e($donationAccount['bank_name']) ?></span>
          <span class="donation-account-status"><i class="bi bi-shield-check" aria-hidden="true"></i> Rekening resmi</span>
        </div>
        <div class="donation-account-details">
          <span class="donation-account-label">Nomor rekening</span>
          <p class="donation-account-number"><?= e($donationAccount['account_number']) ?></p>
          <span class="donation-account-label">Atas nama</span>
          <p class="donation-account-name"><?= e($donationAccount['account_name']) ?></p>
        </div>
        <button
          class="donation-copy-button"
          type="button"
          data-copy-account="<?= e($donationAccount['account_number']) ?>">
          <i class="bi bi-copy" aria-hidden="true"></i>
          <span data-copy-label>Salin Nomor Rekening</span>
        </button>
        <p class="donation-copy-feedback" data-copy-feedback role="status" aria-live="polite"></p>
      </article>
      <p class="donation-account-note">
        Setelah transfer, simpan bukti pembayaran Anda. Untuk konfirmasi atau pertanyaan, silakan hubungi kami melalui tombol
        <a href="<?= e(base_url('kontak.php')) ?>">Hubungi Kami</a>.
      </p>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
