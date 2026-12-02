<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
$settings = settings($pdo);
$pageTitle = 'Berita | ' . $settings['nama_organisasi'];
$pageDescription = 'Berita dan informasi terbaru Fatayat NU PC Kabupaten Tangerang.';
$pageBanner = [
    'theme' => 'news',
    'breadcrumb' => 'Berita',
    'kicker' => 'Kabar & informasi',
    'kicker_icon' => 'bi-megaphone',
    'title' => 'Berita & Informasi',
    'description' => 'Kisah, kabar, dan informasi seputar gerak Fatayat NU PC Kabupaten Tangerang.',
    'art_icon' => 'bi-newspaper',
    'float_icon_one' => 'bi-chat-square-text',
    'float_icon_two' => 'bi-bookmark-heart',
    'label_icon' => 'bi-journal-richtext',
    'art_label' => 'Cerita & kabar',
];
$category = trim($_GET['kategori'] ?? '');
$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 6;
$offset = ($page - 1) * $limit;
$where = ["b.status='publikasi'"];
$params = [];
if ($category !== '') {$where[]='k.slug=:category';$params['category']=$category;}
if ($search !== '') {$where[]='(b.judul LIKE :search OR b.ringkasan LIKE :search)';$params['search']='%' . $search . '%';}
$whereSql = implode(' AND ', $where);
$count = $pdo->prepare("SELECT COUNT(*) FROM berita b LEFT JOIN kategori_berita k ON k.id=b.kategori_id WHERE $whereSql");
$count->execute($params);
$total = (int)$count->fetchColumn();
$statement = $pdo->prepare("SELECT b.*,k.nama kategori FROM berita b LEFT JOIN kategori_berita k ON k.id=b.kategori_id WHERE $whereSql ORDER BY b.created_at DESC LIMIT :limit OFFSET :offset");
foreach ($params as $key=>$value) $statement->bindValue($key,$value);
$statement->bindValue('limit',$limit,PDO::PARAM_INT);$statement->bindValue('offset',$offset,PDO::PARAM_INT);
$statement->execute();$berita=$statement->fetchAll();
$categories=$pdo->query("SELECT * FROM kategori_berita ORDER BY nama")->fetchAll();
$pages=(int)ceil($total/$limit);
require __DIR__.'/includes/header.php';require __DIR__.'/includes/navbar.php';
?>
<?php require __DIR__ . '/includes/page-banner.php'; ?>
<main id="main-content" class="section"><div class="container">
<form class="content-box mb-4" method="get" role="search"><div class="row g-3">
<div class="col-md-6"><label class="visually-hidden" for="news-search">Cari berita</label><input id="news-search" class="form-control" name="q" value="<?=e($search)?>" placeholder="Cari berita..."></div>
<div class="col-md-4"><select class="form-select" name="kategori"><option value="">Semua kategori</option><?php foreach($categories as $cat):?><option value="<?=e($cat['slug'])?>" <?=$category===$cat['slug']?'selected':''?>><?=e($cat['nama'])?></option><?php endforeach;?></select></div>
<div class="col-md-2"><button class="btn btn-primary-custom w-100">Cari</button></div></div></form>
<div class="row g-4"><?php foreach($berita as $item):?><div class="col-md-6 col-lg-4"><article class="news-card" data-aos="fade-up">
<div class="news-thumb"><?php if($item['thumbnail']):?><img src="<?=e(base_url($item['thumbnail']))?>" alt="" style="width:100%;height:100%;object-fit:cover"><?php else:?><i class="bi bi-newspaper"></i><?php endif;?></div>
<div class="news-body"><div class="news-meta"><span><?=e($item['kategori']?:'Berita')?></span><span><?=date('d M Y',strtotime($item['created_at']))?></span></div><h3><?=e($item['judul'])?></h3><p class="text-secondary small"><?=e(mb_strimwidth($item['ringkasan']?:strip_tags($item['isi']),0,130,'...'))?></p><a class="fw-bold text-success" href="<?=e(base_url('detail-berita.php?slug='.urlencode($item['slug'])))?>">Baca Selengkapnya <i class="bi bi-arrow-right"></i></a></div>
</article></div><?php endforeach;if(!$berita):?><div class="col-12"><div class="content-box text-center">Tidak ada berita ditemukan.</div></div><?php endif;?></div>
<?php if($pages>1):?><nav class="mt-5"><ul class="pagination justify-content-center"><?php for($i=1;$i<=$pages;$i++):?><li class="page-item <?=$i==$page?'active':''?>"><a class="page-link" href="?<?=http_build_query(['q'=>$search,'kategori'=>$category,'page'=>$i])?>"><?=$i?></a></li><?php endfor;?></ul></nav><?php endif;?>
</div></main>
<?php require __DIR__.'/includes/footer.php'; ?>
