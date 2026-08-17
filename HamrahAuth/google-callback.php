<?php
// ================================================================
//  google-callback.php
//  پردازش بازگشت از گوگل پس از تأیید هویت
// ================================================================

// ===== شروع بافر خروجی برای جلوگیری از خطای headers =====
ob_start();

// ===== تنظیمات گوگل =====
$clientId = '793405382802-amdfvn84sbjc4rjm1s4o85i9290j6ltr.apps.googleusercontent.com';
$clientSecret = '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';
$redirectUri = 'https://hamrahstock.com/HamrahAuth/google-callback.php';

// ===== بررسی وجود کد =====
if (!isset($_GET['code'])) {
    // اگر کد وجود ندارد، به صفحه ورود برگردان
    header('Location: /HamrahAuth/login.php');
    exit;
}

$code = $_GET['code'];

// ================================================================
//  تبادل کد برای دریافت توکن (بدون curl_close)
// ================================================================
$url = 'https://oauth2.googleapis.com/token';
$data = [
    'client_id'     => $clientId,
    'client_secret' => $clientSecret,
    'code'          => $code,
    'redirect_uri'  => $redirectUri,
    'grant_type'    => 'authorization_code'
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
// دیگر نیازی به curl_close نیست (PHP 8.5 به بالا)

// ===== بررسی پاسخ =====
if ($httpCode !== 200) {
    // خطا: هدایت به صفحه ورود
    header('Location: /HamrahAuth/login.php?error=token');
    exit;
}

$tokenData = json_decode($response, true);
$accessToken = $tokenData['access_token'] ?? null;
if (!$accessToken) {
    header('Location: /HamrahAuth/login.php?error=no_token');
    exit;
}

// ================================================================
//  دریافت اطلاعات کاربر با توکن
// ================================================================
$ch = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$userInfo = curl_exec($ch);
// نیازی به curl_close نیست

$user = json_decode($userInfo, true);

if (!$user || isset($user['error'])) {
    header('Location: /HamrahAuth/login.php?error=userinfo');
    exit;
}

// ================================================================
//  اتصال به دیتابیس و ثبت/به‌روزرسانی کاربر
// ================================================================
require_once __DIR__ . '/../config/database.php';

// بررسی وجود کاربر با ایمیل
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$user['email']]);
$existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existingUser) {
    // کاربر وجود دارد: به‌روزرسانی اطلاعات (در صورت نیاز)
    $userId = $existingUser['id'];
    $userName = $existingUser['firstname'] . ' ' . $existingUser['lastname'];
    if (empty(trim($userName))) {
        $userName = $user['name'] ?? 'کاربر گوگل';
    }
    $userMobile = $existingUser['mobile'] ?? '';
    $userEmail = $existingUser['email'] ?? $user['email'];
} else {
    // کاربر جدید: ایجاد در دیتابیس
    $fullName = $user['name'] ?? 'کاربر گوگل';
    $nameParts = explode(' ', $fullName, 2);
    $firstname = $nameParts[0] ?? '';
    $lastname = $nameParts[1] ?? '';
    
    $stmt = $pdo->prepare("
        INSERT INTO users (email, firstname, lastname, mobile, created_at)
        VALUES (?, ?, ?, '', NOW())
    ");
    $stmt->execute([$user['email'], $firstname, $lastname]);
    $userId = $pdo->lastInsertId();
    $userName = $fullName;
    $userMobile = '';
    $userEmail = $user['email'];
}

// ================================================================
//  ذخیره در سشن
// ================================================================
session_start();
$_SESSION['user_id'] = $userId;
$_SESSION['user_name'] = $userName;
$_SESSION['user_mobile'] = $userMobile;
$_SESSION['user_email'] = $userEmail;
$_SESSION['is_logged_in'] = true;
$_SESSION['google_logged_in'] = true;

// ================================================================
//  پاک کردن بافر و هدایت به صفحه اصلی
// ================================================================
ob_end_clean();
header('Location: /index.php');
exit;
?>