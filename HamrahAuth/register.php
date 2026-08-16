<?php
// HamrahAuth/register.php
// ============================================================
// سیستم ثبت‌نام و ورود با کد تأیید پیامکی
// ============================================================

// شروع سشن
session_start();

// تنظیمات API
$apiKey = 'nHgHUsUcLBConwtSyOVdZGfKCSMw1EHBnweeIqnoIyHmOv4nMf';
$sender = '90008361';

$error = '';
$success = '';
$phone = '';

// ============================================================
// مرحله ۱: دریافت شماره موبایل و ارسال کد
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_code'])) {
    $phone = trim($_POST['phone'] ?? '');
    
    if (!preg_match('/^09[0-9]{9}$/', $phone)) {
        $error = '❌ شماره موبایل نامعتبر است.';
    } else {
        $code = rand(1000, 9999);
        
        // ارسال پیامک
        $message = "🔐 کد تأیید همراه استوک: $code\n\nاین کد تا ۵ دقیقه اعتبار دارد.";
        
        $data = [
            'text'         => $message,
            'line_number'  => $sender,
            'recipients'   => [$phone],
            'number_format'=> 'english',
            'schedule'     => null
        ];
        
        $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/simple');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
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
        curl_close($ch);
        
        if ($httpCode === 200) {
            $result = json_decode($response, true);
            if (isset($result['status']) && $result['status'] === 'success') {
                // ذخیره در سشن
                $_SESSION['temp_phone'] = $phone;
                $_SESSION['temp_code'] = $code;
                $_SESSION['step'] = 'verify';
                $success = '✅ کد تأیید به شماره شما ارسال شد. کد را وارد کنید.';
            } else {
                $error = '❌ خطا در ارسال پیامک. لطفاً بعداً تلاش کنید.';
            }
        } else {
            $error = '❌ خطا در ارتباط با سرور. کد: ' . $httpCode;
        }
    }
}

// ============================================================
// مرحله ۲: تأیید کد و ورود کاربر
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_code'])) {
    $enteredCode = trim($_POST['code'] ?? '');
    $storedPhone = $_SESSION['temp_phone'] ?? '';
    $storedCode = $_SESSION['temp_code'] ?? '';
    
    if (empty($storedPhone) || empty($storedCode)) {
        $error = '❌ لطفاً ابتدا شماره موبایل را وارد کنید.';
        $_SESSION['step'] = 'request';
    } elseif (!preg_match('/^[0-9]{4}$/', $enteredCode)) {
        $error = '❌ کد باید ۴ رقم باشد.';
    } elseif ($enteredCode == $storedCode) {
        // ===== موفقیت! کاربر را لاگین کن =====
        $_SESSION['user_phone'] = $storedPhone;
        $_SESSION['user_name'] = 'کاربر';
        $_SESSION['is_logged_in'] = true;
        $_SESSION['user_id'] = 1; // موقت، بعداً با دیتابیس جایگزین می‌شود
        
        // پاک کردن اطلاعات موقت
        unset($_SESSION['temp_phone']);
        unset($_SESSION['temp_code']);
        unset($_SESSION['step']);
        
        // هدایت به صفحه اصلی
        header('Location: /index.php');
        exit;
    } else {
        $error = '❌ کد نامعتبر است. دوباره تلاش کنید.';
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>عضویت | همراه استوک</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Vazir',sans-serif; }
        body { background:#f5f6fa; display:flex; justify-content:center; align-items:center; min-height:100vh; padding:20px; }
        .container { background:white; border-radius:24px; padding:40px 35px; max-width:440px; width:100%; border:1px solid #eef1f5; box-shadow:0 8px 30px rgba(0,0,0,0.04); }
        .icon { font-size:48px; color:#a1002c; text-align:center; margin-bottom:8px; }
        h2 { text-align:center; font-size:24px; color:#1a252f; font-weight:800; }
        .subtitle { text-align:center; color:#65676b; font-size:14px; margin-bottom:24px; }
        .form-group { margin-bottom:16px; }
        .form-group label { display:block; font-weight:600; color:#2c3e50; font-size:14px; margin-bottom:4px; }
        .form-group input { width:100%; padding:10px 14px; border:1px solid #e4e6eb; border-radius:12px; font-size:15px; background:#fafbfc; transition:0.2s; outline:none; }
        .form-group input:focus { border-color:#a1002c; background:white; }
        .form-group input.code-input { text-align:center; font-size:20px; letter-spacing:8px; }
        .btn { width:100%; padding:14px; background:#a1002c; color:white; border:none; border-radius:14px; font-size:18px; font-weight:700; cursor:pointer; transition:0.2s; }
        .btn:hover { background:#c0392b; }
        .btn:disabled { opacity:0.6; cursor:not-allowed; }
        .btn-secondary { background:#2c3e50; }
        .btn-secondary:hover { background:#1a252f; }
        .message { padding:12px; border-radius:12px; text-align:center; margin-bottom:16px; }
        .message.error { background:rgba(231,76,60,0.08); border:1px solid #e74c3c; color:#e74c3c; }
        .message.success { background:rgba(39,174,96,0.08); border:1px solid #27ae60; color:#27ae60; }
        .back-link { text-align:center; margin-top:16px; font-size:14px; }
        .back-link a { color:#a1002c; text-decoration:none; }
        .resend-link { text-align:center; margin-top:12px; font-size:13px; color:#8d8d8d; }
        .resend-link a { color:#a1002c; text-decoration:none; font-weight:600; }
        .step-hidden { display:none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon"><i class="fas fa-mobile-alt"></i></div>
        <h2>عضویت / ورود</h2>
        <p class="subtitle">شماره موبایل خود را وارد کنید تا کد تأیید برای شما ارسال شود.</p>
        
        <?php if ($error): ?>
            <div class="message error"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="message success"><?= $success ?></div>
        <?php endif; ?>
        
        <!-- ===== مرحله ۱: دریافت شماره موبایل ===== -->
        <div id="stepRequest" <?= ($_SESSION['step'] ?? 'request') === 'verify' ? 'class="step-hidden"' : '' ?>>
            <form method="POST">
                <div class="form-group">
                    <label>شماره موبایل</label>
                    <input type="tel" name="phone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" value="<?= htmlspecialchars($phone) ?>" required dir="ltr">
                </div>
                <button type="submit" name="send_code" class="btn">ارسال کد تأیید</button>
            </form>
        </div>
        
        <!-- ===== مرحله ۲: تأیید کد ===== -->
        <div id="stepVerify" <?= ($_SESSION['step'] ?? 'request') === 'verify' ? '' : 'class="step-hidden"' ?>>
            <form method="POST">
                <div class="form-group">
                    <label>کد تأیید</label>
                    <input type="text" name="code" class="code-input" placeholder="۱۲۳۴" maxlength="4" inputmode="numeric" required autofocus>
                </div>
                <button type="submit" name="verify_code" class="btn">تأیید و ورود</button>
            </form>
            <div class="resend-link">
                کد دریافت نکردید؟ <a href="register.php">ارسال مجدد</a>
            </div>
        </div>
        
        <div class="back-link">
            <a href="login.php">ورود با حساب گوگل</a>
        </div>
    </div>
    <script>
        // اگر کاربر در مرحله تأیید است، فوکوس روی کد
        document.addEventListener('DOMContentLoaded', function() {
            const verifyStep = document.getElementById('stepVerify');
            if (!verifyStep.classList.contains('step-hidden')) {
                document.querySelector('input[name="code"]')?.focus();
            }
        });
    </script>
</body>
</html>