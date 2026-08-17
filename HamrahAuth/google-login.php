<?php
// HamrahAuth/google-login.php
// ============================================================
//  این فایل کاربر را به گوگل هدایت می‌کند تا مجوز بدهد
// ============================================================

// شروع بافر برای جلوگیری از خطای headers
ob_start();

// شروع سشن
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// اگر کاربر قبلاً لاگین کرده، به صفحه اصلی برود
if (isset($_SESSION['user_id']) && isset($_SESSION['is_logged_in'])) {
    header('Location: /index.php');
    exit;
}

// ===== تنظیمات گوگل =====
$clientId = '793405382802-amdfvn84sbjc4rjm1s4o85i9290j6ltr.apps.googleusercontent.com';
$redirectUri = 'https://hamrahstock.com/HamrahAuth/google-callback.php';

// ===== ساخت لینک مجوز گوگل =====
$authUrl = 'https://accounts.google.com/o/oauth2/auth?' . http_build_query([
    'client_id'     => $clientId,
    'redirect_uri'  => $redirectUri,
    'response_type' => 'code',
    'scope'         => 'email profile',
    'access_type'   => 'offline'
]);

// پاک کردن بافر و هدایت به گوگل
ob_end_clean();
header('Location: ' . $authUrl);
exit;
?>
<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود با گوگل | همراه استوک</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Vazir',sans-serif; }
        body { background:#f0f2f5; display:flex; justify-content:center; align-items:center; min-height:100vh; padding:20px; }
        .box { background:white; border-radius:30px; padding:40px 35px; max-width:420px; width:100%; box-shadow:0 20px 60px rgba(0,0,0,0.08); text-align:center; }
        .box .icon { font-size:48px; color:#a1002c; margin-bottom:12px; }
        .box h1 { font-size:26px; color:#1a252f; margin-bottom:6px; }
        .box p { color:#7f8c8d; font-size:15px; margin-bottom:30px; }
        .btn-google { display:flex; align-items:center; justify-content:center; gap:12px; background:white; border:1px solid #dadce0; border-radius:40px; padding:12px; font-size:16px; font-weight:600; color:#1a252f; cursor:pointer; transition:0.25s; text-decoration:none; width:100%; }
        .btn-google:hover { background:#f8f9fa; transform:translateY(-2px); }
        .btn-google img { width:24px; height:24px; }
        .info { margin-top:25px; font-size:13px; color:#8d8d8d; border-top:1px solid #e4e6eb; padding-top:20px; }
        .info a { color:#a1002c; text-decoration:none; }
		.logo{ max-height:100px ; max-width:170px; min-height:100px ; min-width:170px; }
    </style>
</head>
<body>
<div class="box">
    <div class="icon"><img src="https://hamrahstock.com/img/logo-top.png" title="hamrahstock-logo" class="logo"/></div>
    <h1>همراه استوک</h1>
    <p>برای ادامه، وارد حساب گوگل خود شوید</p>
    <a href="?login=1" class="btn-google">
        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
        ورود با گوگل
    </a>
    <div class="info">
        با ورود، با <a href="#">شرایط</a> موافقت می‌کنید.
    </div>
</div>
</body>
</html>