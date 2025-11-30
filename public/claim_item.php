<?php
require_once __DIR__.'/../config/config.php';
if (!is_logged_in()) { header('Location: /ut_lost_found/public/login.php'); exit; }
include __DIR__.'/../includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM items WHERE id=? AND status IN ("approved","pending")');
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) { echo '<p class="alert alert-danger">العنصر غير متاح للمطالبة</p>'; include __DIR__.'/../includes/footer.php'; exit; }

if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  $message = trim($_POST['message']);
  $claim_type = $_POST['claim_type'] === 'finder' ? 'finder' : 'owner';
  $pdo->prepare('INSERT INTO claims (item_id, claimant_id, claim_type, message) VALUES (?,?,?,?)')
      ->execute([$id, current_user()['id'], $claim_type, $message]);
  $_SESSION['success'] = 'تم إرسال المطالبة، سيتم التواصل بعد المراجعة';
  header('Location: /ut_lost_found/public/item_view.php?id='.$id);
  exit;
}
?>
<section>
  <h2>تقديم مطالبة</h2>
  <p class="muted">العنصر: <?= htmlspecialchars($item['title']); ?> (<?= $item['type']==='lost'?'مفقود':'موجود'; ?>)</p>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>" />
    <label>نوع المطالبة</label>
    <select name="claim_type">
      <option value="owner">أنا المالك</option>
      <option value="finder">أنا الذي وجدته</option>
    </select>
    <label>رسالة توضيحية</label>
    <textarea name="message" rows="4" placeholder="أدخل تفاصيل تؤكد ملكيتك أو معلومات إضافية"></textarea>
    <button class="btn btn-green" type="submit">إرسال</button>
  </form>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
