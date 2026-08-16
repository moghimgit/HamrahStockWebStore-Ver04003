<?php
// proxy.php
// ============================================================
//  این فایل به عنوان واسط بین سایت و Google Apps Script عمل می‌کند
// ============================================================

$API_URL = 'https://script.google.com/macros/s/AKfycbwjPv3CUn6XwT5YsKFGg1MS3NoBNSoZl1EOeEQQdzejf89KZQmbucmKpEs9MJGxBOBNxw/exec';

// دریافت داده از Apps Script
$response = file_get_contents($API_URL);

// بررسی خطا
if ($response === false) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'خطا در دریافت داده از Google Sheets']);
    exit;
}

// ارسال داده با هدر CORS مناسب
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
echo $response;
?>