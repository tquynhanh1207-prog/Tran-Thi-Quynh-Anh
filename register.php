<?php
require_once __DIR__ . '/init.php';
$errors=[]; $username=trim($_POST['username']??''); $email=trim($_POST['email']??'');
if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  $password=$_POST['password']??''; $confirm=$_POST['confirm']??'';
  if($username==='')$errors[]='Vui lòng nhập username';
  if($password==='')$errors[]='Vui lòng nhập mật khẩu';
  if($password!==$confirm)$errors[]='Mật khẩu nhập lại không khớp';
  if($email!=='' && !filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]='Email không hợp lệ';
  if(!$errors){
    $pdo=getPDO();
    $st=$pdo->prepare('SELECT id FROM users WHERE username=:u OR (email IS NOT NULL AND email=:e)'); 
    $st->execute([':u'=>$username,':e'=>$email?:null]);
    if($st->fetch()) $errors[]='Username hoặc Email đã tồn tại';
    else{
      $hash=password_hash($password,PASSWORD_DEFAULT);
      $st=$pdo->prepare('INSERT INTO users(username,password,email) VALUES(:u,:p,:e)');
      $st->execute([':u'=>$username,':p'=>$hash,':e'=>$email?:null]);
      header('Location: login.php?registered=1'); exit;
    }
  }
}
include __DIR__.'/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h4 class="section-title mb-3">Tạo tài khoản</h4>
      <?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e) echo "<li>".e($e)."</li>"; ?></ul></div><?php endif; ?>
      <form method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="mb-3"><label class="form-label">Username *</label><input class="form-control" name="username" value="<?= e($username) ?>" required></div>
        <div class="mb-3"><label class="form-label">Email (tuỳ chọn)</label><input class="form-control" name="email" value="<?= e($email) ?>" type="email"></div>
        <div class="mb-3"><label class="form-label">Mật khẩu *</label><input class="form-control" name="password" type="password" required></div>
        <div class="mb-4"><label class="form-label">Nhập lại mật khẩu *</label><input class="form-control" name="confirm" type="password" required></div>
        <div class="d-grid gap-2"><button class="btn btn-primary">Đăng ký</button><a class="btn btn-outline-secondary" href="login.php">Đã có tài khoản</a></div>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>
