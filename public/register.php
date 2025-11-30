<?php
require_once __DIR__.'/../config/config.php';
include __DIR__.'/../includes/header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $student_id = trim($_POST['student_id']);
  $phone = trim($_POST['phone']);
  $pass = $_POST['password'];
  if (!$name || !$email || !$pass) {
    $error = 'يرجى تعبئة جميع الحقول المطلوبة';
  } else {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email=?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) { $error = 'البريد الإلكتروني مستخدم مسبقًا'; }
    else {
      $hash = password_hash($pass, PASSWORD_DEFAULT);
      $pdo->prepare('INSERT INTO users (name,email,password_hash,role,student_id,phone) VALUES (?,?,?,?,?,?)')
          ->execute([$name,$email,$hash,'student',$student_id,$phone]);
      $_SESSION['success'] = 'تم إنشاء الحساب بنجاح، يمكنك تسجيل الدخول الآن';
      header('Location: /ut_lost_found/public/login.php');
      exit;
    }
  }
}
?>
<section class="auth">
  <h2>تسجيل حساب جديد</h2>
  <?php if (!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>" />
    <label>الاسم</label>
    <input type="text" name="name" required />
    <label>البريد الإلكتروني</label>
    <input type="email" name="email" required />
    <label>الرقم الجامعي</label>
    <input type="text" name="student_id" />
    <label>الجوال</label>
    <input type="text" name="phone" />
    <label>كلمة المرور</label>
    <input type="password" name="password" required />
    <button class="btn btn-green" type="submit">تسجيل</button>
  </form>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
