<?php
require_once __DIR__.'/../config/config.php';
if (!is_logged_in()) { header('Location: /ut_lost_found/public/login.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('DELETE FROM items WHERE id=? AND posted_by=?');
$stmt->execute([$id, current_user()['id']]);
$_SESSION['success'] = 'تم حذف العنصر';
header('Location: /ut_lost_found/public/my_items.php');
exit;
