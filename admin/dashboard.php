<?php
require_once __DIR__.'/../config/config.php';
if (!is_admin()) { header('Location: /ut_lost_found/public/index.php'); exit; }
include __DIR__.'/../includes/header.php';

$stats = [
  'pending_items' => $pdo->query("SELECT COUNT(*) FROM items WHERE status='pending'")->fetchColumn(),
  'approved_items' => $pdo->query("SELECT COUNT(*) FROM items WHERE status='approved'")->fetchColumn(),
  'claims_pending' => $pdo->query("SELECT COUNT(*) FROM claims WHERE claim_status='pending'")->fetchColumn(),
  'users_count' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
];
?>
<section>
  <h2>لوحة الإدارة</h2>
  <div class="grid stats">
    <div class="stat"><h3>بانتظار الموافقة</h3><p><?= $stats['pending_items']; ?></p></div>
    <div class="stat"><h3>منشورة</h3><p><?= $stats['approved_items']; ?></p></div>
    <div class="stat"><h3>مطالبات قيد المراجعة</h3><p><?= $stats['claims_pending']; ?></p></div>
    <div class="stat"><h3>المستخدمون</h3><p><?= $stats['users_count']; ?></p></div>
  </div>
  <div class="actions">
    <a class="btn" href="/ut_lost_found/admin/items.php">إدارة العناصر</a>
    <a class="btn" href="/ut_lost_found/admin/claims.php">إدارة المطالبات</a>
    <a class="btn" href="/ut_lost_found/admin/users.php">إدارة المستخدمين</a>
  </div>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
