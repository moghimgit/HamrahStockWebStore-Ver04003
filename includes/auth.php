<?php
// includes/auth.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/sms.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function generateCode() {
    return str_pad(random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
}

function registerUser($phone, $name, $family, $email, $code) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
    $stmt->execute([$phone]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => '❌ این شماره موبایل قبلاً ثبت شده است.'];
    }
    
    $fullName = trim($name . ' ' . $family);
    $stmt = $pdo->prepare("
        INSERT INTO users (phone, name, email, verification_code, status, created_at)
        VALUES (?, ?, ?, ?, 'pending', NOW())
    ");
    $stmt->execute([$phone, $fullName, $email, $code]);
    $userId = $pdo->lastInsertId();
    
    $expires_at = date('Y-m-d H:i:s', strtotime('+5 minutes'));
    $stmt = $pdo->prepare("
        INSERT INTO verification_codes (user_id, phone, code, expires_at)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $phone, $code, $expires_at]);
    
    return ['success' => true, 'user_id' => $userId];
}

function verifyUser($phone, $code) {
    global $pdo;
    
    $pdo->prepare("DELETE FROM verification_codes WHERE expires_at < NOW()")->execute();
    
    $stmt = $pdo->prepare("
        SELECT vc.user_id, u.status 
        FROM verification_codes vc
        JOIN users u ON u.id = vc.user_id
        WHERE vc.phone = ? AND vc.code = ?
    ");
    $stmt->execute([$phone, $code]);
    $record = $stmt->fetch();
    
    if (!$record) {
        return ['success' => false, 'message' => '❌ کد نامعتبر یا منقضی شده است.'];
    }
    
    if ($record['status'] === 'active') {
        return ['success' => false, 'message' => '❌ این کاربر قبلاً تأیید شده است.'];
    }
    
    $stmt = $pdo->prepare("UPDATE users SET status = 'active', verified_at = NOW() WHERE id = ?");
    $stmt->execute([$record['user_id']]);
    
    $pdo->prepare("DELETE FROM verification_codes WHERE phone = ?")->execute([$phone]);
    
    $user = getUserById($record['user_id']);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_phone'] = $user['phone'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['is_logged_in'] = true;
    
    return ['success' => true, 'user' => $user];
}

function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getCurrentUser() {
    global $pdo;
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['is_logged_in']);
}

function logoutUser() {
    session_destroy();
    return true;
}
?>