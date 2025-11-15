<?php
require_once __DIR__ . '/init.php'; require_login();
$pdo=getPDO(); $user=current_user(); $id=(int)($_GET['id']??0);

$st=$pdo->prepare('SELECT * FROM tasks WHERE id=:id AND user_id=:u'); $st->execute([':id'=>$id,':u'=>$user['id']]);
$task=$st->fetch(); if(!$task){ http_response_code(404); exit('Không tìm thấy'); }

$categories=get_user_categories($pdo,$user['id']); $priorities=get_priorities($pdo);

$errors=[];
$title=$task['title']; $description=$task['description']; $due_date=$task['due_date']; $status=$task['status'];
$category_id=(int)($task['category_id']??0); $priority_id=(int)($task['priority_id']??0);

if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  $title=trim($_POST['title']??''); $description=trim($_POST['description']??'');
  $due_date=trim($_POST['due_date']??''); $status=$_POST['status']??'pending';
  $category_id=(int)($_POST['category_id']??0); $priority_id=(int)($_POST['priority_id']??0);

  if($title==='') $errors[]='Vui lòng nhập tiêu đề';
  if($due_date!=='' && !preg_match('/^\d{4}-\d{2}-\d{2}$/',$due_date)) $errors[]='Hạn phải dạng YYYY-MM-DD';
  if(!in_array($status, array_keys(status_options()), true)) $status='pending';

  if(!$errors){
    $st=$pdo->prepare('UPDATE tasks SET title=:t, description=:d, due_date=:due, status=:s,
                       category_id=:c, priority_id=:p WHERE id=:id AND user_id=:u');
    $st->execute([
      ':t'=>$title, ':d'=>$description?:null, ':due'=>$due_date?:null, ':s'=>$status,
      ':c'=>$category_id?:null, ':p'=>$priority_id?:null, ':id'=>$id, ':u'=>$user['id']
    ]);
    header('Location: index.php'); exit;
  }
}

include __DIR__.'/header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-8 col-xl-7">
    <div class="card p-4">
      <h4 class="section-title mb-3">Chỉnh sửa công việc</h4>
      <?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e) echo "<li>".e($e)."</li>"; ?></ul></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="mb-3"><label class="form-label">Tiêu đề *</label><input class="form-control" name="title" value="<?= e($title) ?>"></div>
        <div class="mb-3"><label class="form-label">Mô tả</label><textarea class="form-control" name="description" rows="4"><?= e($description) ?></textarea></div>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Danh mục</label>
            <select class="form-select" name="category_id">
              <option value="0">-- Không --</option>
              <?php foreach($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= $category_id===$c['id']?'selected':''; ?>><?= e($c['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Độ ưu tiên</label>
            <select class="form-select" name="priority_id">
              <option value="0">-- Mặc định --</option>
              <?php foreach($priorities as $p): ?>
                <option value="<?= (int)$p['id'] ?>" <?= $priority_id===$p['id']?'selected':''; ?>><?= e($p['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="row g-3 mt-0">
          <div class="col-md-6"><label class="form-label">Hạn</label><input class="form-control" type="date" name="due_date" value="<?= e($due_date) ?>"></div>
          <div class="col-md-6"><label class="form-label">Trạng thái</label>
            <select class="form-select" name="status">
              <?php foreach(status_options() as $k=>$v): ?>
                <option value="<?= e($k) ?>" <?= $status===$k?'selected':''; ?>><?= e($v['label']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="d-flex gap-2 mt-4">
          <button class="btn btn-primary">Cập nhật</button>
          <a class="btn btn-outline-secondary" href="index.php">Huỷ</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>
