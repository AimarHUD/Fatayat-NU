<?php
declare(strict_types=1);
require __DIR__.'/config/database.php';require __DIR__.'/includes/functions.php';
$settings=settings($pdo);$slug=(string)($_GET['slug']??'');
$statement=$pdo->prepare("SELECT b.*,k.nama kategori FROM berita b LEFT JOIN kategori_berita k ON k.id=b.kategori_id WHERE b.slug=? AND b.status='publikasi'");
$statement->execute([$slug]);$item=$statement->fetch();
if(!$item){http_response_code(404);$pageTitle='Berita tidak ditemukan';require __DIR__.'/includes/header.php';require __DIR__.'/includes/navbar.php';echo '<main id="main-content" class="section"><div class="container"><div class="content-box text-center"><h1>Berita tidak ditemukan</h1><a class="btn btn-primary-custom mt-3" href="'.e(base_url('berita.php')).'">Kembali ke Berita</a></div></div></main>';require __DIR__.'/includes/footer.php';exit;}
$pageTitle=$item['judul'].' | '.$settings['nama_organisasi'];
$pageDescription=mb_strimwidth(strip_tags($item['ringkasan']?:$item['isi']),0,160,'...');
$related=$pdo->prepare("SELECT b.* FROM berita b WHERE b.status='publikasi' AND b.id<>? ORDER BY b.created_at DESC LIMIT 3");$related->execute([$item['id']]);$related=$related->fetchAll();
require __DIR__.'/includes/header.php';require __DIR__.'/includes/navbar.php';
$url=(isset($_SERVER['HTTPS'])?'https':'http').'://'.($_SERVER['HTTP_HOST']??'').$_SERVER['REQUEST_URI'];
?>
<header class="page-header"><div class="container"><div class="breadcrumb-custom mb-2">Berita / <?=e($item['kategori']?:'Informasi')?></div><h1><?=e($item['judul'])?></h1></div></header>
<main id="main-content" class="section news-detail"><div class="container"><div class="row g-5"><article class="col-lg-8">
<div class="mb-4"><?php if($item['thumbnail']):?><img src="<?=e(base_url($item['thumbnail']))?>" alt="<?=e($item['judul'])?>"><?php endif;?></div>
<div class="d-flex gap-3 text-secondary small mb-4"><span><i class="bi bi-person"></i> <?=e($item['penulis'])?></span><span><i class="bi bi-calendar3"></i> <?=date('d F Y',strtotime($item['created_at']))?></span><span><i class="bi bi-tag"></i> <?=e($item['kategori']?:'Berita')?></span></div>
<div class="content-box"><?= $item['isi'] ?></div>
<div class="d-flex gap-2 mt-4"><span class="fw-bold me-2">Bagikan:</span><a class="share-btn" target="_blank" rel="noopener" href="https://wa.me/?text=<?=urlencode($item['judul'].' '.$url)?>"><i class="bi bi-whatsapp"></i></a><a class="share-btn" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?=urlencode($url)?>"><i class="bi bi-facebook"></i></a></div>
</article><aside class="col-lg-4"><div class="content-box"><h3 class="h5 fw-bold mb-4">Berita Terkait</h3><?php foreach($related as $r):?><a class="d-block border-bottom py-3 text-dark" href="<?=e(base_url('detail-berita.php?slug='.urlencode($r['slug'])))?>"><strong><?=e($r['judul'])?></strong><div class="small text-secondary mt-1"><?=date('d M Y',strtotime($r['created_at']))?></div></a><?php endforeach; if(!$related):?><p class="text-secondary mb-0">Belum ada berita terkait.</p><?php endif;?></div></aside></div></div></main>
<?php require __DIR__.'/includes/footer.php'; ?>
