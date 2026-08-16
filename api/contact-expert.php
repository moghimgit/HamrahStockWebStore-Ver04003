<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/sms.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'روش درخواست مجاز نیست.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$phone = trim($input['phone'] ?? '');
$productTitle = $input['product_title'] ?? 'محصول';
$productId = $input['product_id'] ?? '';

if (!preg_match('/^09[0-9]{9}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'شماره موبایل نامعتبر است.']);
    exit;
}

try {
    global $pdo;
    
    // ذخیره درخواست
    $stmt = $pdo->prepare("INSERT INTO contact_requests (phone, product_id, product_title, created_at, status) VALUES (?, ?, ?, NOW(), 'pending')");
    $stmt->execute([$phone, $productId, $productTitle]);
    $requestId = $pdo->lastInsertId();
    
    // پیامک به کاربر
    sendExpertContactSms($phone, $productTitle, $requestId);
    
    // پیامک به پشتیبان
    sendAdminNotification($phone, $requestId, $productTitle);
    
    echo json_encode([
        'success' => true,
        'message' => 'درخواست شما ثبت شد. شماره پیگیری: #' . $requestId,
        'request_id' => $requestId
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'خطا در ثبت درخواست.']);
}
?>