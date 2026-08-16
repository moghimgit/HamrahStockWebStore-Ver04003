<?php
// HamrahAuth/verify-simple.php
// ============================================================
// نسخه نهایی - تأیید کد و ورود کاربر
// ============================================================

// شروع سشن در اولین خط
session_start();

$phone = $_SESSION['temp_phone'] ?? '';
$expectedCode = $_SESSION['temp_code'] ?? '';

// اگر اطلاعات سشن وجود نداشت، برگرد به صفحه ثبت
if (empty($phone) || empty($expectedCode)) {
    header('Location: register-simple.php');
    exit;
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify'])) {
    $code = trim($_POST['code'] ?? '');
    if ($code == $expectedCode) {
        // ===== تأیید موفق =====
        $success = true;
        
        // ===== ذخیره اطلاعات کاربر در سشن =====
        $_SESSION['user_phone'] = $phone;
        $_SESSION['user_name'] = 'کاربر';
        $_SESSION['is_logged_in'] = true;
        
        // پاک کردن اطلاعات موقت
        unset($_SESSION['temp_phone']);
        unset($_SESSION['temp_code']);
        
        // در اینجا می‌توانید کاربر را در دیتابیس ثبت کنید
        // و به صفحه اصلی هدایت کنید
    } else {
        $error = '❌ کد نامعتبر است.';
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأیید کد</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" />
    <style>
        body { font-family: 'Vazir', sans-serif; background: #f5f6fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .card { background: white; border-radius: 24px; padding: 40px 32px; max-width: 420px; width: 100%; border: 1px solid #eef1f5; }
        .card .icon { font-size: 48px; color: #27ae60; text-align: center; margin-bottom: 8px; }
        .card h2 { text-align: center; font-size: 22px; color: #1a252f; font-weight: 800; }
        .card .subtitle { text-align: center; color: #65676b; font-size: 14px; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: 600; color: #2c3e50; font-size: 14px; margin-bottom: 4px; }
        .form-group input { width: 100%; padding: 12px 16px; border: 1px solid #e4e6eb; border-radius: 12px; font-size: 20px; text-align: center; background: #fafbfc; transition: 0.2s; outline: none; letter-spacing: 8px; }
        .form-group input:focus { border-color: #a1002c; background: white; }
        .btn-submit { width: 100%; padding: 14px; background: #a1002c; color: white; border: none; border-radius: 14px; font-size: 18px; font-weight: 700; cursor: pointer; transition: 0.2s; }
        .btn-submit:hover { background: #c0392b; }
        .error-msg { background: rgba(231,76,60,0.08); border: 1px solid #e74c3c; color: #e74c3c; padding: 12px 16px; border-radius: 12px; text-align: center; margin-bottom: 16px; }
        .success-msg { background: rgba(39,174,96,0.08); border: 1px solid #27ae60; color: #27ae60; padding: 12px 16px; border-radius: 12px; text-align: center; margin-bottom: 16px; }
        .btn-link { display: inline-block; margin-top: 16px; padding: 10px 24px; background: #a1002c; color: white; border-radius: 30px; text-decoration: none; font-weight: 600; }
        .btn-link:hover { background: #c0392b; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon"><i class="fas fa-check-circle"></i></div>
        <h2>تأیید کد</h2>
        <p class="subtitle">کد ۴ رقمی ارسال شده به <strong><?= htmlspecialchars($phone) ?></strong> را وارد کنید.</p>
        <?php if ($error): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success-msg">
                ✅ تأیید شد! شما با موفقیت وارد شدید.
            </div>
            <div style="text-align:center;">
                <a href="/index.php" class="btn-link">رفتن به صفحه اصلی</a>
            </div>
        <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>کد تأیید</label>
                <input type="text" name="code" placeholder="۱۲۳۴" maxlength="4" inputmode="numeric" required autofocus>
            </div>
            <button type="submit" name="verify" class="btn-submit">تأیید</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>