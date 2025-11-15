<?php
require_once __DIR__ . '/init.php'; require_login();
$pdo=getPDO(); $user=current_user(); $id=(int)($_GET['id']??0);
$st=$pdo->prepare('DELETE FROM tasks WHERE id=:id AND user_id=:u'); $st->execute([':id'=>$id,':u'=>$user['id']]);
header('Location: index.php'); exit;
