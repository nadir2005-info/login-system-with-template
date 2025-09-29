<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>لوحة التحكم</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="dashboard">
    <h1>مرحبا <?= htmlspecialchars($_SESSION['username']); ?></h1>
    <p>هذه لوحة التحكم الخاصة بك.</p>
    <a href="logout.php" class="btn">تسجيل الخروج</a>
  </div>
</body>
</html>
