<?php
$host = "localhost";
$db   = "login_system";
$user = "root";
$pass = ""; // في XAMPP كلمة السر فارغة غالبا

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("فشل الاتصال: " . $e->getMessage());
}
