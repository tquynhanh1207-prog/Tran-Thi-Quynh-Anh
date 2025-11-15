<?php
require_once __DIR__ . '/functions.php';
start_session_once();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(APP_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --brand1:#0061ff; --brand2:#00c3ff; }
    body{font-family:'Poppins',sans-serif;background:#f3f6fb;color:#2b2b2b;}
    .navbar{background:linear-gradient(135deg,var(--brand1),var(--brand2)); box-shadow:0 8px 30px rgba(0,0,0,.08)}
    .navbar-brand{color:#fff!important;font-weight:700;letter-spacing:.3px}
    .sidebar{width:240px;background:#fff;position:fixed;top:56px;left:0;bottom:0;border-right:1px solid #e9eef5;padding:18px 14px}
    .sidebar a{display:block;padding:10px 12px;border-radius:12px;color:#495057;text-decoration:none;font-weight:500;margin-bottom:6px;transition:.15s}
    .sidebar a:hover,.sidebar a.active{background:#e9f2ff;color:#0d6efd}
    .main{margin-left:260px;padding:28px}
    .card{border:0;border-radius:18px;box-shadow:0 10px 30px rgba(24,39,75,.06)}
    .badge-round{border-radius:30px;padding:.45rem .7rem}
    .section-title{font-weight:700}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php"><i class="bi bi-check2-square me-2"></i><?= e(APP_NAME) ?></a>
    <div class="d-flex ms-auto align-items-center">
      <?php if (is_logged_in()): $u=current_user(); ?>
        <span class="text-white me-3">👋 Hi, <strong><?= e($u['username']) ?></strong></span>
        <a class="btn btn-light btn-sm" href="logout.php"><i class="bi bi-box-arrow-right"></i> Đăng xuất</a>
      <?php else: ?>
        <a class="btn btn-outline-light btn-sm me-2" href="login.php">Đăng nhập</a>
        <a class="btn btn-light btn-sm" href="register.php">Đăng ký</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<?php if (is_logged_in()): ?>
<aside class="sidebar">
  <a href="index.php" class="<?= basename($_SERVER['PHP_SELF'])==='index.php'?'active':'' ?>"><i class="bi bi-grid me-2"></i>Dashboard</a>
  <a href="task_create.php" class="<?= basename($_SERVER['PHP_SELF'])==='task_create.php'?'active':'' ?>"><i class="bi bi-plus-circle me-2"></i>Thêm công việc</a>
  <a href="categories.php" class="<?= basename($_SERVER['PHP_SELF'])==='categories.php'?'active':'' ?>"><i class="bi bi-folder2-open me-2"></i>Danh mục</a>
</aside>
<?php endif; ?>

<main class="main">
