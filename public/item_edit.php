<?php
require_once __DIR__.'/../config/config.php';
if (!is_logged_in()) { header('Location: /ut_lost_found/public/login.php'); exit; }
include __DIR__.'/../includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM items WHERE id=? AND posted_by=?');
$stmt->execute([$id, current_user()['id']]);
$item = $stmt->fetch();
if (!$item) { echo '<p class="alert alert-danger">العنصر غير موجود أو ليس لك صلاحية</p>'; include __DIR__.'/../includes/footer.php'; exit; }

if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  $title = trim($_POST['title']);
  $category = trim($_POST['category']);
  $description = trim($_POST['description']);
  $location = trim($_POST['location']);
  $date_event = $_POST['date_event'];
  if (!$title || !$category || !$location || !$date_event) { $error = 'يرجى تعبئة جميع الحقول المطلوبة'; }
  else {
    $stmt = $pdo->prepare('UPDATE items SET title=?, category=?, description=?, location=?, date_event=?, updated_at=NOW() WHERE id=?');
    $stmt->execute([$title,$category,$description,$location,$date_event,$id]);
    $_SESSION['success'] = 'تم تحديث البيانات بنجاح';
    header('Location: /ut_lost_found/public/my_items.php');
    exit;
  }
}
?>
<section>
  <h2>تعديل العنصر</h2>
  <?php if (!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
  <form method="post" class="grid">
    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>" />
    <label>العنوان</label>
    <input type="text" name="title" value="<?= htmlspecialchars($item['title']); ?>" required />
    <label>الفئة</label>
    <input type="text" name="category" value="<?= htmlspecialchars($item['category']); ?>" required />
    <label>الوصف</label>
    <textarea name="description" rows="4"><?= htmlspecialchars($item['description']); ?></textarea>
    <label>الموقع</label>
    <input type="text" name="location" value="<?= htmlspecialchars($item['location']); ?>" required />
    <label>تاريخ الحدث</label>
    <input type="date" name="date_event" value="<?= htmlspecialchars($item['date_event']); ?>" required />
    <button class="btn btn-green" type="submit">حفظ</button>
  </form>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
