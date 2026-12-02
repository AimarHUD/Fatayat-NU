<?php
declare(strict_types=1);require __DIR__.'/../config/database.php';require __DIR__.'/../includes/functions.php';require __DIR__.'/../includes/auth.php';require_login();
$counts=[
'Berita'=>(int)$pdo->query("SELECT COUNT(*) FROM berita")->fetchColumn(),
'Agenda'=>(int)$pdo->query("SELECT COUNT(*) FROM agenda")->fetchColumn(),
'Produk'=>(int)$pdo->query("SELECT COUNT(*) FROM produk_koperasi")->fetchColumn(),
'Mitra'=>(int)$pdo->query("SELECT COUNT(*) FROM mitra")->fetchColumn(),
'Pengajuan Kemitraan'=>(int)$pdo->query("SELECT COUNT(*) FROM pengajuan_kemitraan")->fetchColumn(),
'Pesan Masuk'=>(int)$pdo->query("SELECT COUNT(*) FROM pesan_kontak")->fetchColumn(),
];
require __DIR__.'/partials/header.php';
?>
<main class="admin-shell"><?php require __DIR__.'/partials/sidebar.php';?><section class="admin-main"><div class="d-flex justify-content-between align-items-center mb-4"><div><div class="text-secondary small">Dashboard</div><h1 class="h3 fw-bold">Selamat datang, <?=e($_SESSION['admin_name']??'Administrator')?></h1></div><a class="btn btn-outline-success" href="<?=e(base_url('index.php'))?>" target="_blank" rel="noopener noreferrer">Lihat Website</a></div><div class="row g-4"><?php $icons=['bi-newspaper','bi-calendar2-event','bi-basket','bi-building','bi-people','bi-envelope'];$i=0;foreach($counts as $label=>$count):?><div class="col-sm-6 col-xl-4"><div class="stat-card"><i class="bi <?=e($icons[$i++])?>"></i><strong><?=e((string)$count)?></strong><span class="text-secondary"><?=e($label)?></span></div></div><?php endforeach;?></div></section></main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
