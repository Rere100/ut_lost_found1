<?php
// auth.php
require_once __DIR__.'/config.php';

// تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='login') {
    check_csrf();
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user'] = $user;
        header('Location:/ut_lost_found/public/index.php');
        exit;
    } else {
        $_SESSION['error'] = 'بيانات الدخول غير صحيحة';
        header('Location: /ut_lost_found/public/login.php');
        exit;
    }
}

// تسجيل الخروج
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /ut_lost_found/public/index.php');
    exit;
}
?>
