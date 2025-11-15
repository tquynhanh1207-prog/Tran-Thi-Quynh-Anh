<?php
require_once __DIR__ . '/init.php'; require_login();
$pdo=getPDO(); $user=current_user();

/* Create */
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['name'])){
  verify_csrf();
  $name=trim($_POST['name']??''); $color=trim($_POST['color']??'#0d6efd');
  if($name!==''){
    $st=$pdo->prepare('INSERT INTO categories(user_id,name,color) VALUES(:u,:n,:c)');
    $st->execute([':u'=>$user['id'],':n'=>$name,':c'=>$color]);
    header('Location: categories.php'); exit;
  }
}
/* Delete */
if(isset($_GET['del'])){
  $id=(int)$_GET['del'];
  $st=$pdo->prepare('DELETE FROM categories WHERE id=:id AND user_id=:u'); $st->execute([':id'=>$id,':u'=>$user['id']]);
  header('Location: categories.php'); exit;
}

$cats=get_user_categories($pdo,$user['id']);
include __DIR__.'/header.php';
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="card p-4">
      <h5 class="section-title mb-3">Tạo danh mục</h5>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="mb-3">
          <label class="form-label">Tên danh mục</label>
          <input class="form-control" name="name" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Màu</label>
          <input class="form-control" name="color" type="color" value="#0d6efd">
        </div>
        <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Thêm</button>
      </form>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card p-3">
      <h5 class="section-title mb-3">Danh mục của tôi</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light"><tr><th>Tên</th><th>Màu</th><th>Ngày tạo</th><th class="text-end">Thao tác</th></tr></thead>
          <tbody>
          <?php if(!$cats): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">Chưa có danh mục.</td></tr>
          <?php else: foreach($cats as $c): ?>
            <tr>
              <td class="fw-medium"><?= e($c['name']) ?></td>
              <td><span class="badge" style="background:<?= e($c['color']) ?>">&nbsp;&nbsp;</span> <code class="text-muted"><?= e($c['color']) ?></code></td>
              <td class="text-muted small"><?= e(date('d/m/Y H:i',strtotime($c['created_at']))) ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-danger" href="categories.php?del=<?= (int)$c['id'] ?>" onclick="return confirm('Xoá danh mục này? Các task dùng danh mục sẽ bị để trống.')"><i class="bi bi-trash"></i> Xoá</a>
              </td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
      <p class="small text-secondary mb-0">* Khi xoá danh mục, các công việc liên quan sẽ giữ nguyên nhưng trường danh mục sẽ để trống (ON DELETE SET NULL).</p>
    </div>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>
