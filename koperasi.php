<?php
declare(strict_types=1);require __DIR__.'/config/database.php';require __DIR__.'/includes/functions.php';$settings=settings($pdo);$pageTitle='Koperasi | '.$settings['nama_organisasi'];$pageDescription='Informasi koperasi dan produk UMKM kader Fatayat NU PC Kota Tangerang.';
$pageBanner=['theme'=>'cooperative','breadcrumb'=>'Koperasi','kicker'=>'Kemandirian ekonomi','kicker_icon'=>'bi-flower1','title'=>'Koperasi & Ekonomi Perempuan','description'=>'Ruang untuk saling mendukung, mengembangkan usaha, dan menguatkan kemandirian ekonomi kader.','art_icon'=>'bi-bag-heart','float_icon_one'=>'bi-shop-window','float_icon_two'=>'bi-piggy-bank','label_icon'=>'bi-heart-pulse','art_label'=>'Usaha bertumbuh'];
$products=$pdo->query("SELECT * FROM produk_koperasi ORDER BY created_at DESC")->fetchAll();
require __DIR__.'/includes/header.php';require __DIR__.'/includes/navbar.php';
?>
<?php require __DIR__.'/includes/page-banner.php';?>
<main id="main-content"><section class="section"><div class="container"><div class="row g-5 align-items-center"><div class="col-lg-6" data-aos="fade-right"><div class="section-kicker">Tentang Koperasi</div><h2 class="section-title mb-4">Ekonomi Kader yang Mandiri dan Berkelanjutan</h2><p class="section-desc">Koperasi Fatayat NU menjadi wadah pengembangan ekonomi, pendidikan anggota, dan pemasaran produk UMKM kader perempuan.</p></div><div class="col-lg-6" data-aos="fade-left"><div class="row g-3"><div class="col-6"><div class="content-box text-center"><i class="bi bi-bullseye fs-2 text-success"></i><h3 class="h6 mt-3 fw-bold">Visi</h3><p class="small text-secondary mb-0">Mewujudkan kesejahteraan ekonomi kader yang berkeadilan.</p></div></div><div class="col-6"><div class="content-box text-center"><i class="bi bi-people fs-2 text-success"></i><h3 class="h6 mt-3 fw-bold">Keanggotaan</h3><p class="small text-secondary mb-0">Terbuka bagi kader dan masyarakat yang memenuhi ketentuan.</p></div></div></div></div></div></div></section>
<section class="section section-soft">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-kicker">Katalog UMKM</div>
      <h2 class="section-title">Produk Kader Fatayat NU</h2>
    </div>
    <div class="row g-4">
      <?php foreach ($products as $product): ?>
        <div class="col-md-6 col-lg-4">
          <article class="product-card" data-aos="fade-up">
            <figure class="product-visual">
              <?php if (!empty($product['gambar'])): ?>
                <img src="<?= e(base_url($product['gambar'])) ?>" alt="" loading="lazy">
              <?php else: ?>
                <i class="bi bi-basket" aria-hidden="true"></i>
              <?php endif; ?>
              <figcaption class="product-caption">
                <h3><?= e($product['nama']) ?></h3>
                <?php if (!empty($product['deskripsi'])): ?><p><?= e($product['deskripsi']) ?></p><?php endif; ?>
              </figcaption>
            </figure>
            <div class="product-body">
              <div>
                <div class="price">Rp <?= number_format((float) $product['harga'], 0, ',', '.') ?></div>
                <small class="text-secondary"><?= e($product['pemilik']) ?></small>
              </div>
              <?php $productPhone = format_nomor_whatsapp((string) ($product['whatsapp'] ?: $settings['whatsapp'])); ?>
              <a class="btn btn-success" href="<?= $productPhone !== '' ? 'https://wa.me/' . e($productPhone) : e(base_url('kontak.php?subjek=' . rawurlencode('Informasi Produk'))) ?>" <?= $productPhone !== '' ? 'target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="Hubungi tentang <?= e($product['nama']) ?>">
                <i class="bi bi-<?= $productPhone !== '' ? 'whatsapp' : 'envelope' ?>" aria-hidden="true"></i>
              </a>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
      <?php if (!$products): ?>
        <div class="col-12"><div class="content-box empty-state"><i class="bi bi-basket" aria-hidden="true"></i><h3>Katalog produk belum tersedia</h3><p>TODO: tambahkan produk UMKM yang telah diverifikasi.</p></div></div>
      <?php endif; ?>
    </div>
  </div>
</section>
<section class="section"><div class="container"><div class="content-box text-center" style="max-width:760px;margin:auto"><div class="section-kicker">Gabung Bersama Kami</div><h2 class="h3 fw-bold">Ingin menjadi anggota koperasi atau mengajukan produk UMKM?</h2><p class="text-secondary">Hubungi pengelola koperasi untuk mendapatkan informasi proses keanggotaan.</p><a class="btn btn-primary-custom" href="<?=e(base_url('kontak.php?subjek='.rawurlencode('Informasi Koperasi')))?>">Hubungi Pengelola</a></div></div></section></main>
<?php require __DIR__.'/includes/footer.php'; ?>
