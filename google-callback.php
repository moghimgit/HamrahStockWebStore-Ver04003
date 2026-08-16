<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$clientId = '793405382802-amdfvn84sbjc4rjm1s4o85i9290j6ltr.apps.googleusercontent.com';
$clientSecret = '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';
$redirectUri = 'https://hamrahstock.com/HamrahAuth/google-callback.php';

if (!isset($_GET['code'])) {
    die('❌ کد مجوز دریافت نشد.');
}

$code = $_GET['code'];

// ===== تبادل کد برای دریافت توکن =====
$url = 'https://oauth2.googleapis.com/token';
$data = [
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
    'code' => $code,
    'redirect_uri' => $redirectUri,
    'grant_type' => 'authorization_code'
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    die('❌ خطا در دریافت توکن. کد: ' . $httpCode . ' - پاسخ: ' . $response);
}

$tokenData = json_decode($response, true);
$accessToken = $tokenData['access_token'] ?? null;
if (!$accessToken) {
    die('❌ توکن دریافت نشد.');
}

// ===== دریافت اطلاعات کاربر =====
$ch = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$userInfo = curl_exec($ch);
curl_close($ch);

$user = json_decode($userInfo, true);

if (!$user || isset($user['error'])) {
    die('❌ خطا در دریافت اطلاعات کاربر: ' . ($user['error'] ?? 'نامشخص'));
}

// ===== ذخیره در سشن =====
$_SESSION['google_logged_in'] = true;
$_SESSION['user_name'] = $user['name'] ?? 'کاربر';
$_SESSION['user_email'] = $user['email'] ?? '';
$_SESSION['user_id'] = $user['id'] ?? '';

// ===== هدایت به صفحه اصلی =====
header('Location: /index.php');
exit;
?>