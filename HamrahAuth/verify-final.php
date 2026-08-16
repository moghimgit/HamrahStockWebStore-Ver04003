<?php
// HamrahAuth/verify-final.php

// ============================================================
//  اتصال به دیتابیس از کانفیگ مرکزی
// ============================================================
require_once __DIR__ . '/../config/database.php';

$phone = $_COOKIE['temp_phone'] ?? '';
$expectedCode = $_COOKIE['temp_code'] ?? '';

if (empty($phone) || empty($expectedCode)) {
    header('Location: register-final.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['code'])) {
    $code = trim($_POST['code']);
    if ($code == $expectedCode) {
        // ===== پیدا کردن کاربر در دیتابیس با شماره موبایل =====
        $stmt = $pdo->prepare("SELECT * FROM users WHERE mobile = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // ===== ساخت نام کامل از firstname و lastname =====
            $fullName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));
            if (empty($fullName)) {
                $fullName = 'کاربر';
            }

            // ===== ذخیره در سشن =====
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_mobile'] = $user['mobile'];
            $_SESSION['user_name'] = $fullName;
            $_SESSION['user_firstname'] = $user['firstname'] ?? '';
            $_SESSION['user_lastname'] = $user['lastname'] ?? '';
            $_SESSION['user_email'] = $user['email'] ?? '';
            $_SESSION['is_logged_in'] = true;

            // ===== حذف کوکی =====
            setcookie('temp_phone', '', time() - 3600, '/');
            setcookie('temp_code', '', time() - 3600, '/');

            // ===== هدایت به پنل کاربری =====
            header('Location: /dashboard/index.php');
            exit;
        } else {
            $error = '❌ کاربر در دیتابیس یافت نشد.';
        }
    } else {
        $error = '❌ کد نامعتبر است.';
    }
}
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأیید کد | همراه استوک</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Vazir',sans-serif; }
        body { background:#f5f6fa; display:flex; justify-content:center; align-items:center; min-height:100vh; padding:20px; }
        .box { background:white; border-radius:24px; padding:40px 32px; max-width:420px; width:100%; border:1px solid #eef1f5; }
        .box .icon { font-size:48px; color:#27ae60; text-align:center; margin-bottom:8px; }
        .box h2 { text-align:center; font-size:24px; color:#1a252f; font-weight:800; }
        .box .subtitle { text-align:center; color:#65676b; font-size:14px; margin-bottom:24px; }
        .form-group { margin-bottom:16px; }
        .form-group label { display:block; font-weight:600; color:#2c3e50; font-size:14px; margin-bottom:4px; }
        .form-group input { width:100%; padding:12px; border:1px solid #e4e6eb; border-radius:12px; font-size:20px; text-align:center; background:#fafbfc; transition:0.2s; outline:none; letter-spacing:8px; }
        .form-group input:focus { border-color:#a1002c; background:white; }
        .btn { width:100%; padding:14px; background:#a1002c; color:white; border:none; border-radius:14px; font-size:18px; font-weight:700; cursor:pointer; transition:0.2s; }
        .btn:hover { background:#c0392b; }
        .error { background:rgba(231,76,60,0.08); border:1px solid #e74c3c; color:#e74c3c; padding:12px; border-radius:12px; text-align:center; margin-bottom:16px; }
    </style>
</head>
<body>
    <div class="box">
        <div class="icon"><i class="fas fa-check-circle"></i></div>
        <h2>تأیید کد</h2>
        <p class="subtitle">کد ۴ رقمی ارسال شده به <strong><?= htmlspecialchars($phone) ?></strong> را وارد کنید.</p>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>کد تأیید</label>
                <input type="text" name="code" placeholder="۱۲۳۴" maxlength="4" inputmode="numeric" required autofocus>
            </div>
            <button type="submit" class="btn">تأیید</button>
        </form>
    </div>
</body>
</html>