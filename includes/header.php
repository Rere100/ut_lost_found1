<?php
// header.php
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>نظام المفقودات والموجودات - جامعة تبوك</title>
    <link rel="stylesheet" href="/ut_lost_found/public/assets/css/style.css" />
</head>
<body>
<header class="ut-header">
  <div class="container flex between">
    <div class="brand flex center">
      <img src="/ut_lost_found/public/assets/images/T.png" alt="شعار جامعة تبوك" class="logo" />
      <div>
        <h1 class="site-title">نظام إدارة المفقودات والموجودات</h1>
        <p class="site-subtitle">الحرم الجامعي - جامعة تبوك</p>
      </div>
    </div>
    <nav>
      <ul class="nav">
        <li><a href="/ut_lost_found/public/index.php">الرئيسية</a></li>
        <?php if (is_logged_in()): ?>
          <li><a href="/ut_lost_found/public/item_new.php">إضافة عنصر</a></li>
          <li><a href="/ut_lost_found/public/my_items.php">عناصري</a></li>
          <?php if (is_admin()): ?>
            <li><a href="/ut_lost_found/admin/dashboard.php">لوحة الإدارة</a></li>
          <?php endif; ?>
          <li><a class="btn btn-gold" href="/ut_lost_found/config/auth.php?logout=1">خروج</a></li>
        <?php else: ?>
          <li><a class="btn btn-gold" href="/ut_lost_found/public/login.php">دخول</a></li>
          <li><a class="btn btn-outline" href="/ut_lost_found/public/register.php">تسجيل</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</header>
<main class="container">
