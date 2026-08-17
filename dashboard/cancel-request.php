<?php
// dashboard/cancel-request.php
session_start();

require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_logged_in'])) {
    header('Location: /HamrahAuth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$request_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($request_id <= 0) {
    header('Location: index.php?error=invalid');
    exit;
}

// بررسی اینکه درخواست متعلق به کاربر باشد و وضعیت آن قابل لغو باشد
$stmt = $pdo->prepare("
    SELECT id, status FROM user_requests 
    WHERE id = ? AND user_id = ? AND status IN ('pending', 'processing')
");
$stmt->execute([$request_id, $user_id]);
$request = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$request) {
    header('Location: index.php?error=not_allowed');
    exit;
}

// لغو درخواست
$stmt = $pdo->prepare("
    UPDATE user_requests 
    SET status = 'canceled', updated_at = NOW() 
    WHERE id = ?
");
$stmt->execute([$request_id, $user_id]);

header('Location: index.php?canceled=1');
exit;
?>