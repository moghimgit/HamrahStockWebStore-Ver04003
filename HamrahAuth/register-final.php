<?php
// HamrahAuth/register-final.php

// ============================================================
//  اتصال به دیتابیس از کانفیگ مرکزی
// ============================================================
require_once __DIR__ . '/../config/database.php';

// تنظیمات API
$apiKey = 'nHgHUsUcLBConwtSyOVdZGfKCSMw1EHBnweeIqnoIyHmOv4nMf';
$sender = '90008361';

$error = '';
$phone = '';
$codeSent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['phone'])) {
    $phone = trim($_POST['phone']);
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!preg_match('/^09[0-9]{9}$/', $phone)) {
        $error = '❌ شماره موبایل نامعتبر است.';
    } elseif (empty($firstname) || empty($lastname)) {
        $error = '❌ لطفاً نام و نام خانوادگی را وارد کنید.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '❌ لطفاً یک ایمیل معتبر وارد کنید.';
    } else {
        // بررسی تکراری نبودن شماره
        $stmt = $pdo->prepare("SELECT id FROM users WHERE mobile = ?");
        $stmt->execute([$phone]);
        if ($stmt->fetch()) {
            $error = '❌ این شماره موبایل قبلاً ثبت شده است.';
        } else {
            $generatedCode = rand(1000, 9999);
            
            // ===== ذخیره در دیتابیس =====
            $stmt = $pdo->prepare("
                INSERT INTO users (mobile, firstname, lastname, email, verification_code, status, created_at)
                VALUES (?, ?, ?, ?, ?, 'pending', NOW())
            ");
            $stmt->execute([$phone, $firstname, $lastname, $email, $generatedCode]);
            $userId = $pdo->lastInsertId();

            // ===== ارسال پیامک =====
            $message = "🔐 کد تأیید همراه استوک: $generatedCode\n\nاین کد تا ۵ دقیقه اعتبار دارد.";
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
                    setcookie('temp_phone', $phone, time() + 600, '/');
                    setcookie('temp_code', $generatedCode, time() + 600, '/');
                    $codeSent = true;
                    echo '<script>window.location.href="verify-final.php";</script>';
                    exit;
                } else {
                    $error = '❌ خطا در ارسال پیامک: ' . ($result['message'] ?? 'نامشخص');
                }
            } else {
                $error = '❌ خطا در ارتباط با سرور. کد: ' . $httpCode;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عضویت | همراه استوک</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Vazir',sans-serif; }
        body { background:#f5f6fa; display:flex; justify-content:center; align-items:center; min-height:100vh; padding:20px; }
        .box { background:white; border-radius:24px; padding:40px 32px; max-width:460px; width:100%; border:1px solid #eef1f5; }
        .box .icon { font-size:48px; color:#a1002c; text-align:center; margin-bottom:8px; }
        .box h2 { text-align:center; font-size:24px; color:#1a252f; font-weight:800; }
        .box .subtitle { text-align:center; color:#65676b; font-size:14px; margin-bottom:24px; }
        .form-group { margin-bottom:16px; }
        .form-group label { display:block; font-weight:600; color:#2c3e50; font-size:14px; margin-bottom:4px; }
        .form-group input { width:100%; padding:10px 14px; border:1px solid #e4e6eb; border-radius:12px; font-size:15px; background:#fafbfc; transition:0.2s; outline:none; }
        .form-group input:focus { border-color:#a1002c; background:white; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .btn { width:100%; padding:14px; background:#a1002c; color:white; border:none; border-radius:14px; font-size:18px; font-weight:700; cursor:pointer; transition:0.2s; }
        .btn:hover { background:#c0392b; }
        .btn:disabled { opacity:0.6; cursor:not-allowed; }
        .error { background:rgba(231,76,60,0.08); border:1px solid #e74c3c; color:#e74c3c; padding:12px; border-radius:12px; text-align:center; margin-bottom:16px; }
        .success { background:rgba(39,174,96,0.08); border:1px solid #27ae60; color:#27ae60; padding:12px; border-radius:12px; text-align:center; margin-bottom:16px; }
        @media (max-width:500px){ .form-row { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <div class="box">
        <div class="icon"><i class="fas fa-mobile-alt"></i></div>
        <h2>عضویت با شماره موبایل</h2>
        <p class="subtitle">اطلاعات خود را وارد کنید تا کد تأیید ارسال شود.</p>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($codeSent): ?>
            <div class="success">✅ کد تأیید به شماره شما ارسال شد. در حال انتقال...</div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>شماره موبایل <span style="color:#e74c3c;">*</span></label>
                <input type="tel" name="phone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" value="<?= htmlspecialchars($phone) ?>" required dir="ltr">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>نام <span style="color:#e74c3c;">*</span></label>
                    <input type="text" name="firstname" placeholder="علی" required>
                </div>
                <div class="form-group">
                    <label>نام خانوادگی <span style="color:#e74c3c;">*</span></label>
                    <input type="text" name="lastname" placeholder="رضایی" required>
                </div>
            </div>
            <div class="form-group">
                <label>ایمیل <span style="color:#e74c3c;">*</span></label>
                <input type="email" name="email" placeholder="example@email.com" required>
            </div>
            <button type="submit" class="btn" id="registerBtn">ارسال کد تأیید</button>
        </form>
    </div>
    <script>
        document.querySelector('form').addEventListener('submit', function() {
            document.getElementById('registerBtn').disabled = true;
            document.getElementById('registerBtn').textContent = 'در حال ارسال...';
        });
    </script>
</body>
</html>