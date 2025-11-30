<?php
require_once __DIR__.'/../config/config.php';
include __DIR__.'/../includes/header.php';
?>
<section class="auth">
  <h2>تسجيل الدخول</h2>
  <?php if (!empty($_SESSION['error'])) { echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>'; unset($_SESSION['error']); } ?>
  <form method="post" action="/ut_lost_found/config/auth.php">
    <input type="hidden" name="action" value="login" />
    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>" />
    <label>البريد الإلكتروني</label>
    <input type="email" name="email" required />
    <label>كلمة المرور</label>
    <input type="password" name="password" required />
    <button class="btn btn-green" type="submit">دخول</button>
  </form>
  <p class="muted">لا تملك حسابًا؟ <a href="/ut_lost_found/public/register.php">سجّل الآن</a></p>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
