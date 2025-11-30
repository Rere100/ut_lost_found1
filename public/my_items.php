<?php
require_once __DIR__.'/../config/config.php';
if (!is_logged_in()) { header('Location: /ut_lost_found/public/login.php'); exit; }
include __DIR__.'/../includes/header.php';

$stmt = $pdo->prepare('SELECT * FROM items WHERE posted_by=? ORDER BY created_at DESC');
$stmt->execute([current_user()['id']]);
$items = $stmt->fetchAll();
?>
<section>
  <h2>عناصري</h2>
  <div class="cards">
    <div class="cards-grid">
  <?php foreach ($items as $it): ?>
    <article class="card">
      <div class="card-body">
        <h3><?= htmlspecialchars($it['title']); ?></h3>
        <p class="badge <?= $it['type']==='lost'?'danger':'success'; ?>"><?= $it['type']==='lost'?'مفقود':'موجود'; ?></p>
        <p class="muted">الحالة: <?= htmlspecialchars($it['status']); ?></p>
        <div class="actions">
          <a class="btn" href="/ut_lost_found/public/item_view.php?id=<?= $it['id']; ?>">عرض</a>
          <a class="btn btn-outline" href="/ut_lost_found/public/item_edit.php?id=<?= $it['id']; ?>">تعديل</a>
          <a class="btn btn-danger" href="/ut_lost_found/public/item_delete.php?id=<?= $it['id']; ?>" onclick="return confirm('هل أنت متأكد من حذف العنصر؟');">حذف</a>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
