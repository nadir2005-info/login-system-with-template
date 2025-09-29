<?php
session_start();
require 'db.php';

if (!isset($_POST['username'], $_POST['password'])) {
    $_SESSION['error'] = "يرجى ملء جميع الحقول.";
    header("Location: login.php");
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u OR email = :u LIMIT 1");
$stmt->execute(['u' => $username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    session_regenerate_id(true);
    header("Location: dashboard.php");
    exit;
} else {
    $_SESSION['error'] = "اسم المستخدم أو كلمة المرور غير صحيحة.";
    header("Location: login.php");
    exit;
}
