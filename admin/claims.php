<?php
require_once __DIR__.'/../config/config.php';
if (!is_admin()) { header('Location: /ut_lost_found/public/index.php'); exit; }
include __DIR__.'/../includes/header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  $id = (int)$_POST['id'];
  $action = $_POST['action'];
  if (in_array($action,['approved','rejected','cancelled'])) {
    $pdo->prepare('UPDATE claims SET claim_status=? WHERE id=?')->execute([$action,$id]);
  }
}

$stmt = $pdo->query('SELECT claims.*, items.title, items.type, users.name AS claimant_name FROM claims JOIN items ON items.id=claims.item_id JOIN users ON users.id=claims.claimant_id ORDER BY claims.created_at DESC');
$claims = $stmt->fetchAll();
?>
<section>
  <h2>إدارة المطالبات</h2>
  <table class="table">
    <thead>
      <tr><th>العنصر</th><th>النوع</th><th>المطالب</th><th>نوع المطالبة</th><th>الحالة</th><th>رسالة</th><th>إجراءات</th></tr>
    </thead>
    <tbody>
      <?php foreach ($claims as $c): ?>
        <tr>
          <td><?= htmlspecialchars($c['title']); ?></td>
          <td><?= $c['type']==='lost'?'مفقود':'موجود'; ?></td>
          <td><?= htmlspecialchars($c['claimant_name']); ?></td>
          <td><?= $c['claim_type']==='owner'?'مالك':'كاشف'; ?></td>
          <td><?= htmlspecialchars($c['claim_status']); ?></td>
          <td><?= nl2br(htmlspecialchars($c['message'])); ?></td>
          <td>
            <form method="post" class="inline">
              <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>" />
              <input type="hidden" name="id" value="<?= $c['id']; ?>" />
              <button name="action" value="approved" class="btn btn-green">قبول</button>
              <button name="action" value="rejected" class="btn btn-danger">رفض</button>
              <button name="action" value="cancelled" class="btn btn-outline">إلغاء</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
