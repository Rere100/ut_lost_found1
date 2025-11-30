<?php
require_once __DIR__.'/../config/config.php';
include __DIR__.'/../includes/header.php';

// فلترة العناصر
$type = $_GET['type'] ?? ''; // lost | found | ''
$status = $_GET['status'] ?? 'approved';
$q = $_GET['q'] ?? '';

$sql = "SELECT items.*, users.name AS poster_name FROM items LEFT JOIN users ON users.id=items.posted_by WHERE 1";
$params = [];
if ($type==='lost' || $type==='found') { $sql .= " AND type=?"; $params[] = $type; }
if ($status) { $sql .= " AND status=?"; $params[] = $status; }
if ($q) { $sql .= " AND (title LIKE ? OR description LIKE ? OR location LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%"; }
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
?>
<section class="filters">
  <form method="get" class="grid">
    <div>
      <label>النوع</label>
      <select name="type">
        <option value="">الكل</option>
        <option value="lost" <?= $type==='lost'?'selected':''; ?>>مفقود</option>
        <option value="found" <?= $type==='found'?'selected':''; ?>>موجود</option>
      </select>
    </div>
    <div>
      <label>الحالة</label>
      <select name="status">
        <option value="">الكل</option>
        <option value="approved" <?= $status==='approved'?'selected':''; ?>>منشور</option>
        <option value="pending" <?= $status==='pending'?'selected':''; ?>>بانتظار الموافقة</option>
        <option value="returned" <?= $status==='returned'?'selected':''; ?>>تم الاستلام</option>
        <option value="closed" <?= $status==='closed'?'selected':''; ?>>مغلق</option>
      </select>
    </div>
    <div class="wide">
      <label>بحث</label>
      <input type="text" name="q" placeholder="ابحث عن العنوان أو الوصف أو الموقع" value="<?= htmlspecialchars($q); ?>" />
    </div>
    <div>
      <button class="btn btn-green" type="submit">تطبيق</button>
    </div>
  </form>
</section>

<section class="cards">
  <?php if (!$items): ?>
    <p class="muted">لا توجد عناصر مطابقة.</p>
  <?php endif; ?>
  <div class="grid cards-grid">
  <?php foreach ($items as $it): ?>
    <article class="card">
      <div class="thumb">
        <?php if ($it['image_path']): ?>
          <img src="/ut_lost_found/public/assets/images/<?= htmlspecialchars($it['image_path']); ?>" alt="صورة العنصر">
        <?php else: ?>
          <div class="placeholder">صورة العنصر</div>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <h3><?= htmlspecialchars($it['title']); ?></h3>
        <p class="badge <?= $it['type']==='lost'?'danger':'success'; ?>"><?= $it['type']==='lost'?'مفقود':'موجود'; ?></p>
        <p class="muted">الفئة: <?= htmlspecialchars($it['category']); ?> | الموقع: <?= htmlspecialchars($it['location']); ?></p>
        <p class="muted">تاريخ الحدث: <?= htmlspecialchars($it['date_event']); ?></p>
        <p><?= nl2br(htmlspecialchars(mb_strimwidth($it['description'],0,120,'...'))); ?></p>
        <div class="actions flex between">
          <a class="btn btn-outline" href="/ut_lost_found/public/item_view.php?id=<?= $it['id']; ?>">عرض التفاصيل</a>
          <?php if (is_logged_in()): ?>
            <a class="btn" href="/ut_lost_found/public/claim_item.php?id=<?= $it['id']; ?>">تقديم مطالبة</a>
          <?php endif; ?>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
