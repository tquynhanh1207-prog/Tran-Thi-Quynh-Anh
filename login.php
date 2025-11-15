<?php
require_once __DIR__ . '/init.php';
if(is_logged_in()){ header('Location: index.php'); exit; }
$errors=[]; $username=trim($_POST['username']??'');
if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  $password=$_POST['password']??'';
  if($username===''||$password==='') $errors[]='Vui lòng nhập đủ username & mật khẩu';
  else{
    $pdo=getPDO(); $st=$pdo->prepare('SELECT * FROM users WHERE username=:u LIMIT 1'); $st->execute([':u'=>$username]);
    $user=$st->fetch();
    if($user && password_verify($password,$user['password'])){
      $_SESSION['user']=['id'=>(int)$user['id'],'username'=>$user['username'],'email'=>$user['email'],'created_at'=>$user['created_at']];
      header('Location: index.php'); exit;
    } else $errors[]='Sai username hoặc mật khẩu';
  }
}
include __DIR__.'/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card p-4">
      <h4 class="section-title mb-3">Đăng nhập</h4>
      <?php if(isset($_GET['registered'])): ?><div class="alert alert-success">Tạo tài khoản thành công, hãy đăng nhập.</div><?php endif; ?>
      <?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e) echo "<li>".e($e)."</li>"; ?></ul></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" value="<?= e($username) ?>" required></div>
        <div class="mb-4"><label class="form-label">Mật khẩu</label><input class="form-control" name="password" type="password" required></div>
        <div class="d-grid gap-2"><button class="btn btn-primary">Đăng nhập</button><a class="btn btn-outline-secondary" href="register.php">Tạo tài khoản</a></div>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>
