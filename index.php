<?php
require_once __DIR__ . '/init.php'; require_login();
$pdo=getPDO(); $user=current_user();

/* Filters */
$allowedSort=['due_date','created_at','title'];
$allowedOrder=['asc','desc'];
$allowedStatus=array_keys(status_options())+['all'];
$sort=whitelist($allowedSort, strtolower($_GET['sort']??'due_date'), 'due_date');
$order=whitelist($allowedOrder, strtolower($_GET['order']??'asc'), 'asc');
$status=whitelist(array_merge(['all'],array_keys(status_options())), strtolower($_GET['status']??'all'), 'all');
$categoryId=(int)($_GET['category_id']??0);
$priorityId=(int)($_GET['priority_id']??0);

/* Quick status change */
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['task_id'],$_POST['quick_status'])){
  verify_csrf();
  $tid=(int)$_POST['task_id'];
  $qs=whitelist(array_keys(status_options()), $_POST['quick_status'],'pending');
  $st=$pdo->prepare('UPDATE tasks SET status=:s WHERE id=:id AND user_id=:u');
  $st->execute([':s'=>$qs,':id'=>$tid,':u'=>$user['id']]);
  header('Location: index.php?'.http_build_query($_GET)); exit;
}

/* Load filters data */
$categories=get_user_categories($pdo,$user['id']);
$priorities=get_priorities($pdo);

/* Query tasks (with joins for labels/colors) */
$sql="SELECT t.*, c.name AS category_name, c.color AS category_color,
             p.name AS priority_name, p.color AS priority_color
      FROM tasks t
      LEFT JOIN categories c ON t.category_id=c.id
      LEFT JOIN priorities p ON t.priority_id=p.id
      WHERE t.user_id=:u";
$params=[':u'=>$user['id']];
if($status!=='all'){ $sql.=" AND t.status=:st"; $params[':st']=$status; }
if($categoryId>0){ $sql.=" AND t.category_id=:cid"; $params[':cid']=$categoryId; }
if($priorityId>0){ $sql.=" AND t.priority_id=:pid"; $params[':pid']=$priorityId; }
$sql.=" ORDER BY $sort $order";
$st=$pdo->prepare($sql); $st->execute($params); $tasks=$st->fetchAll();

/* Stats */
$stats=[];
foreach(['pending','in_progress','completed'] as $s){
  $st2=$pdo->prepare('SELECT COUNT(*) c FROM tasks WHERE user_id=:u AND status=:s');
  $st2->execute([':u'=>$user['id'],':s'=>$s]); $stats[$s]=(int)$st2->fetchColumn();
}

include __DIR__.'/header.php';
?>
<div class="row g-3 mb-4">
  <div class="col-12 col-xl-4">
    <div class="card p-3">
      <h5 class="mb-0"><i class="bi bi-hourglass-split me-2 text-secondary"></i>Pending</h5>
      <div class="display-6 fw-bold text-secondary"><?= $stats['pending'] ?? 0 ?></div>
    </div>
  </div>
  <div class="col-12 col-xl-4">
    <div class="card p-3">
      <h5 class="mb-0"><i class="bi bi-lightning-charge me-2 text-info"></i>In Progress</h5>
      <div class="display-6 fw-bold text-info"><?= $stats['in_progress'] ?? 0 ?></div>
    </div>
  </div>
  <div class="col-12 col-xl-4">
    <div class="card p-3">
      <h5 class="mb-0"><i class="bi bi-check2-circle me-2 text-success"></i>Completed</h5>
      <div class="display-6 fw-bold text-success"><?= $stats['completed'] ?? 0 ?></div>
    </div>
  </div>
</div>

<div class="card p-3 mb-3">
  <form class="row g-2" method="get">
    <div class="col-md-3">
      <label class="form-label">Trạng thái</label>
      <select class="form-select" name="status">
        <option value="all" <?= $status==='all'?'selected':''; ?>>Tất cả</option>
        <?php foreach(status_options() as $k=>$v): ?>
          <option value="<?= e($k) ?>" <?= $status===$k?'selected':''; ?>><?= e($v['label']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Danh mục</label>
      <select class="form-select" name="category_id">
        <option value="0">Tất cả</option>
        <?php foreach($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $categoryId===$c['id']?'selected':''; ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Độ ưu tiên</label>
      <select class="form-select" name="priority_id">
        <option value="0">Tất cả</option>
        <?php foreach($priorities as $p): ?>
          <option value="<?= (int)$p['id'] ?>" <?= $priorityId===$p['id']?'selected':''; ?>><?= e($p['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label">Sắp xếp</label>
      <select class="form-select" name="sort">
        <option value="due_date"   <?= $sort==='due_date'?'selected':''; ?>>Ngày hết hạn</option>
        <option value="created_at" <?= $sort==='created_at'?'selected':''; ?>>Ngày tạo</option>
        <option value="title"      <?= $sort==='title'?'selected':''; ?>>Tiêu đề</option>
      </select>
    </div>
    <div class="col-md-1">
      <label class="form-label">Thứ tự</label>
      <select class="form-select" name="order">
        <option value="asc"  <?= $order==='asc'?'selected':''; ?>>↑</option>
        <option value="desc" <?= $order==='desc'?'selected':''; ?>>↓</option>
      </select>
    </div>
    <div class="col-12 col-md-auto d-flex align-items-end">
      <button class="btn btn-outline-primary"><i class="bi bi-funnel"></i> Áp dụng</button>
    </div>
  </form>
</div>

<div class="row g-4">
  <?php if(!$tasks): ?>
    <div class="col-12 text-center text-muted py-5">
      <i class="bi bi-inbox fs-1 d-block mb-3"></i>Chưa có công việc nào.
      <div class="mt-2"><a href="task_create.php" class="btn btn-primary">+ Thêm công việc</a></div>
    </div>
  <?php else: foreach($tasks as $t): 
    $sopt=status_options()[$t['status']]??status_options()['pending']; ?>
    <div class="col-md-6 col-lg-4">
      <div class="card p-3 h-100">
        <div class="d-flex justify-content-between align-items-start">
          <h5 class="fw-bold text-primary mb-2"><?= e($t['title']) ?></h5>
          <span class="badge badge-round bg-<?= e($sopt['badge']) ?>"><?= e($sopt['label']) ?></span>
        </div>
        <p class="text-muted small mb-2"><?= nl2br(e($t['description'])) ?></p>
        <div class="d-flex flex-wrap gap-2 mb-2">
          <?php if($t['category_name']): ?>
            <span class="badge badge-round" style="background:<?= e($t['category_color']?:'#e9ecef') ?>; color:#fff">
              <i class="bi bi-folder2-open"></i> <?= e($t['category_name']) ?>
            </span>
          <?php endif; ?>
          <?php if($t['priority_name']): ?>
            <span class="badge badge-round" style="background:<?= e($t['priority_color']?:'#e9ecef') ?>; color:#fff">
              <i class="bi bi-flag"></i> <?= e($t['priority_name']) ?>
            </span>
          <?php endif; ?>
          <?php if($t['due_date']): ?>
            <span class="badge text-bg-light"><i class="bi bi-calendar-event"></i> <?= e(format_date($t['due_date'])) ?></span>
          <?php endif; ?>
        </div>
        <div class="small text-secondary mb-3">Tạo lúc <?= e(date('d/m/Y H:i',strtotime($t['created_at']))) ?></div>

        <div class="d-flex justify-content-between align-items-center mt-auto">
          <form method="post" class="d-flex align-items-center gap-2">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="task_id" value="<?= (int)$t['id'] ?>">
            <select name="quick_status" class="form-select form-select-sm" onchange="this.form.submit()">
              <?php foreach(status_options() as $k=>$v): ?>
                <option value="<?= e($k) ?>" <?= $t['status']===$k?'selected':''; ?>><?= e($v['label']) ?></option>
              <?php endforeach; ?>
            </select>
          </form>
          <div class="d-flex gap-2">
            <a class="btn btn-outline-primary btn-sm" href="task_edit.php?id=<?= (int)$t['id'] ?>"><i class="bi bi-pencil"></i> Sửa</a>
            <a class="btn btn-outline-danger btn-sm" href="task_delete.php?id=<?= (int)$t['id'] ?>" onclick="return confirm('Xoá công việc này?')"><i class="bi bi-trash"></i> Xoá</a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; endif; ?>
</div>
<?php include __DIR__.'/footer.php'; ?>
