<?php
declare(strict_types=1);
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){$error='Sesi login tidak valid.';}else{
 $login=trim($_POST['login']??'');$password=(string)($_POST['password']??'');
 $stmt=$pdo->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");$stmt->execute([$login,$login]);$user=$stmt->fetch();
 if($user&&password_verify($password,$user['password'])){
 session_regenerate_id(true);$_SESSION['admin_id']=$user['id'];$_SESSION['admin_name']=$user['nama_lengkap'];
 redirect(base_url('admin/dashboard.php'));
 }else{$error='Username atau password salah.';}
 }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="<?=e(base_url('assets/css/style.css'))?>" rel="stylesheet"></head><body class="admin-login-page d-flex align-items-center justify-content-center bg-light" style="min-height:100vh;padding:20px"><div class="content-box" style="max-width:420px;width:100%"><div class="text-center mb-4"><img class="admin-login-logo mx-auto mb-3" src="<?=e(base_url('assets/images/logo-fatayat-nu.png'))?>" alt="Logo Fatayat NU" width="92" height="106"><h1 class="h4 fw-bold">Masuk Administrator</h1><p class="text-secondary small">Fatayat NU PC Kota Tangerang</p></div><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif?><form method="post"><?=csrf_field()?> <label class="form-label">Username atau email</label><input class="form-control mb-3" name="login" autocomplete="username" required><label class="form-label">Password</label><input type="password" class="form-control mb-4" name="password" autocomplete="current-password" required><button class="btn btn-primary-custom w-100">Masuk Dashboard</button></form><a class="d-block text-center text-secondary small mt-3" href="<?=e(base_url('index.php'))?>">Kembali ke website</a></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
