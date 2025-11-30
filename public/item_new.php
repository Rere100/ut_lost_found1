<?php
require_once __DIR__.'/../config/config.php';
if (!is_logged_in()) { header('Location: /public/login.php'); exit; }
include __DIR__.'/../includes/header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  $title = trim($_POST['title']);
  $category = trim($_POST['category']);
  $description = trim($_POST['description']);
  $location = trim($_POST['location']);
  $date_event = $_POST['date_event'];
  $type = $_POST['type'];
  $image_name = '';

  // رفع صورة (اختياري)
  if (!empty($_FILES['image']['name'])) {
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (isset($allowed[$_FILES['image']['type']])) {
      $ext = $allowed[$_FILES['image']['type']];
      $image_name = time().'_'.rand(1000,9999).'.'.$ext;

      $dest = __DIR__ . '/../public/assets/images/' . $image_name;

      move_uploaded_file($_FILES['image']['tmp_name'], $dest);
    }
  }

  if (!$title || !$category || !$location || !$date_event || !in_array($type,['lost','found'])) {
    $error = 'يرجى تعبئة جميع الحقول المطلوبة';
  } else {
    $stmt = $pdo->prepare('INSERT INTO items (title,category,description,location,date_event,type,image_path,status,posted_by) VALUES (?,?,?,?,?,?,?,?,?)');
    $stmt->execute([$title,$category,$description,$location,$date_event,$type,$image_name,'pending',current_user()['id']]);
    $_SESSION['success'] = 'تم إرسال العنصر، بانتظار موافقة الإدارة';
    header('Location: /ut_lost_found/public/my_items.php');
    exit;
  }
}
?>
<section>
  <h2>إضافة عنصر (مفقود/موجود)</h2>
  <?php if (!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
  <form method="post" enctype="multipart/form-data" class="grid">
    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>" />
    <div class="wide">
      <label>العنوان</label>
      <input type="text" name="title" required />
    </div>
    <div>
      <label>الفئة</label>
      <input type="text" name="category" placeholder="مثل: إلكترونيات، ملابس، بطاقات" required />
    </div>
    <div>
      <label>النوع</label>
      <select name="type" required>
        <option value="lost">مفقود</option>
        <option value="found">موجود</option>
      </select>
    </div>
    <div class="wide">
      <label>الوصف</label>
      <textarea name="description" rows="4" placeholder="أدخل وصفًا مختصرًا"></textarea>
    </div>
    <div>
      <label>الموقع</label>
      <input type="text" name="location" placeholder="مثال: مبنى كلية الحاسبات" required />
    </div>
    <div>
      <label>تاريخ الحدث</label>
      <input type="date" name="date_event" required />
    </div>
    <div class="wide">
      <label>الصورة (اختياري)</label>
      <input type="file" name="image" accept="image/*" />
      <p class="muted">يمكنك لاحقًا وضع صورة في المسار: <code>/public/assets/images/اسم-الصورة</code></p>
    </div>
    <div>
      <button class="btn btn-green" type="submit">إرسال</button>
    </div>
  </form>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
