
<?php
require_once __DIR__.'/../config/config.php';
include __DIR__.'/../includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT items.*, users.name AS poster_name FROM items LEFT JOIN users ON users.id=items.posted_by WHERE items.id=?');
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) { echo '<p class="alert alert-danger">العنصر غير موجود</p>'; include __DIR__.'/../includes/footer.php'; exit; }
?>
<article class="detail">
  <h2><?= htmlspecialchars($item['title']); ?></h2>
  <p class="badge <?= $item['type']==='lost'?'danger':'success'; ?>"><?= $item['type']==='lost'?'مفقود':'موجود'; ?></p>
  <p class="muted">الفئة: <?= htmlspecialchars($item['category']); ?> | الموقع: <?= htmlspecialchars($item['location']); ?></p>
  <p class="muted">تاريخ الحدث: <?= htmlspecialchars($item['date_event']); ?></p>
  <?php if ($item['image_path']): ?>
    <img class="detail-img" src="assets/images/<?= htmlspecialchars($item['image_path']); ?>" alt="صورة العنصر">
   <?php endif; ?>
  <p><?= nl2br(htmlspecialchars($item['description'])); ?></p>
  <p class="muted">أضيف بواسطة: <?= htmlspecialchars($item['poster_name'] ?: '—'); ?></p>
  <?php if (is_logged_in()): ?>
    <a class="btn" href="/ut_lost_found/public/claim_item.php?id=<?= $item['id']; ?>">تقديم مطالبة</a>
  <?php else: ?>
    <p class="muted">سجل دخولك لتقديم مطالبة.</p>
  <?php endif; ?>
</article>
<?php include __DIR__.'/../includes/footer.php'; ?>