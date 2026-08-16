<?php
// config/database.php
$db_host = 'localhost';
$db_user = 'pofilmoi_hamrahuser';
$db_pass = 'Aa@@102030';
$db_name = 'pofilmoi_hamrahdb';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('❌ خطا در اتصال به دیتابیس: ' . $e->getMessage());
}
?>