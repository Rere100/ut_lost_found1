
<?php
require_once __DIR__.'/../config/config.php';
if (!is_admin()) { header('Location: /ut_lost_found/public/index.php'); exit; }
include __DIR__.'/../includes/header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  $id = (int)$_POST['id'];
  $action = $_POST['action'];
  $notes = trim($_POST['notes'] ?? '');

  // تنفيذ الإجراءات
  if (in_array($action,['approve','reject','close','mark_returned'])) {
    $statusMap = [
      'approve' => 'approved',
      'reject' => 'rejected',
      'close' => 'closed',
      'mark_returned' => 'returned',
    ];
    $newStatus = $statusMap[$action];

    // تحديث حالة العنصر
    $pdo->prepare('UPDATE items SET status=?, updated_at=NOW() WHERE id=?')
        ->execute([$newStatus, $id]);

    // حفظ سجل العملية
    $pdo->prepare('INSERT INTO verifications (item_id, admin_id, action, notes) VALUES (?,?,?,?)')
        ->execute([$id, current_user()['id'], $action, $notes]);

    // تحديث الصفحة بعد التنفيذ
    header("Location: /ut_lost_found/src/admin_items.php");
    exit;
  }
}

$stmt = $pdo->query('SELECT items.*, users.name AS poster_name 
                     FROM items 
                     LEFT JOIN users ON users.id=items.posted_by 
                     ORDER BY created_at DESC');
$items = $stmt->fetchAll();
?>

<section>
  <h2>إدارة العناصر</h2>
  <table class="table">
    <thead>
      <tr>
        <th>العنوان</th>
        <th>النوع</th>
        <th>الحالة</th>
        <th>الطالب</th>
        <th>الإجراءات</th>
        <th>تعديل/حذف</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= htmlspecialchars($it['title']); ?></td>
          <td><?= $it['type']==='lost' ? 'مفقود' : 'موجود'; ?></td>
          <td><?= htmlspecialchars($it['status']); ?></td>
          <td><?= htmlspecialchars($it['poster_name'] ?: '—'); ?></td>

          <td>
            <form method="post" class="inline">
              <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>" />
              <input type="hidden" name="id" value="<?= $it['id']; ?>" />
              <input type="text" name="notes" placeholder="ملاحظة (اختياري)" />

              <button name="action" value="approve" class="btn btn-green">نشر</button>
              <button name="action" value="reject" class="btn btn-danger">رفض</button>
              <button name="action" value="mark_returned" class="btn">تم الاستلام</button>
              <button name="action" value="close" class="btn btn-outline">إغلاق</button>
            </form>
          </td>

          <!-- روابط التعديل والحذف (المسار الصحيح) -->
          <td>
            <a href="/ut_lost_found/public/item_edit.php?id=<?= $it['id']; ?>" 
               class="btn btn-primary">تعديل</a>

            <a href="/ut_lost_found/public/item_delete.php?id=<?= $it['id']; ?>" 
               class="btn btn-danger"
               onclick="return confirm('هل أنتِ متأكدة من الحذف؟');">
               حذف
            </a>
          </td>

        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

<?php include __DIR__.'/../includes/footer.php'; ?>
