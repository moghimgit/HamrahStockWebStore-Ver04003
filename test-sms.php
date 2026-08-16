<?php
// send-test.php - تست ارسال پیامک با نمایش کامل خطاها

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== تنظیمات مستقیم =====
$apiKey = 'nHgHUsUcLBConwtSyOVdZGfKCSMw1EHBnweeIqnoIyHmOv4nMf';
$sender = '90008361';
$to = '09128117449'; // شماره خود را وارد کنید
$message = '🔐 این یک پیامک تست از همراه استوک است.';

echo "<h2>📱 تست ارسال پیامک</h2>";

// ===== بررسی curl =====
if (!function_exists('curl_init')) {
    die('❌ curl روی سرور نصب نیست!');
}
echo "✅ curl نصب است.<br>";

// ===== ساخت داده =====
$data = [
    'text'        => $message,
    'line_number' => $sender,
    'recipients'  => [$to],
    'number_format' => 'english',
    'schedule'    => null
];

$jsonData = json_encode($data);
echo "📤 داده ارسالی: <pre>" . print_r($data, true) . "</pre>";

// ===== ارسال درخواست =====
$url = 'https://api.iranpayamak.com/ws/v1/sms/simple';
$ch = curl_init($url);

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    'Api-Key: ' . $apiKey,
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

// ===== نمایش نتیجه =====
echo "<br>📥 کد پاسخ: <strong>$httpCode</strong><br>";
echo "📥 پاسخ سرور: <pre>" . htmlspecialchars($response) . "</pre>";

if ($curlError) {
    echo "❌ خطای curl: $curlError<br>";
}

if ($httpCode === 200) {
    $result = json_decode($response, true);
    if (isset($result['status']) && $result['status'] === 'success') {
        echo "✅ پیامک با موفقیت ارسال شد! شناسه: " . ($result['data']['id'] ?? 'نامشخص');
    } else {
        echo "⚠️ پیامک ارسال نشد. پیام خطا: " . ($result['message'] ?? 'نامشخص');
    }
} else {
    echo "❌ خطا در ارتباط با سرور. کد: $httpCode";
}
?>