<?php
require_once __DIR__.'/../config/config.php';
if (!is_admin()) { header('Location: /ut_lost_found/public/index.php'); exit; }
include __DIR__.'/../includes/header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  $id=(int)$_POST['id'];
  $role=$_POST['role']=='admin'?'admin':'student';
  $pdo->prepare('UPDATE users SET role=? WHERE id=?')->execute([$role,$id]);
}

$stmt = $pdo->query('SELECT id,name,email,role,student_id,phone,created_at FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();
?>
<section>
  <h2>إدارة المستخدمين</h2>
  <table class="table">
    <thead><tr><th>الاسم</th><th>البريد</th><th>الدور</th><th>الرقم الجامعي</th><th>الجوال</th><th>إجراءات</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['name']); ?></td>
          <td><?= htmlspecialchars($u['email']); ?></td>
          <td><?= htmlspecialchars($u['role']); ?></td>
          <td><?= htmlspecialchars($u['student_id']); ?></td>
          <td><?= htmlspecialchars($u['phone']); ?></td>
          <td>
            <form method="post" class="inline">
              <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>" />
              <input type="hidden" name="id" value="<?= $u['id']; ?>" />
              <select name="role">
                <option value="student" <?= $u['role']=='student'?'selected':''; ?>>طالب</option>
                <option value="admin" <?= $u['role']=='admin'?'selected':''; ?>>مسؤول</option>
              </select>
              <button class="btn btn-green" type="submit">تحديث</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
