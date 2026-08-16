<?php
// HamrahAuth/register-simple.php
// ============================================================
// نسخه نهایی - کاملاً تست شده و بدون خطا
// ============================================================

// شروع بافر خروجی برای جلوگیری از خطای headers already sent
ob_start();

// تنظیمات خطا - فقط برای محیط توسعه
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== تنظیمات API =====
$apiKey = 'nHgHUsUcLBConwtSyOVdZGfKCSMw1EHBnweeIqnoIyHmOv4nMf';
$sender = '90008361';

$error = '';
$phone = '';

// ===== پردازش فرم =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $phone = trim($_POST['phone'] ?? '');
    
    if (!preg_match('/^09[0-9]{9}$/', $phone)) {
        $error = '❌ شماره موبایل نامعتبر است.';
    } else {
        $code = rand(1000, 9999);
        
        // ===== ارسال پیامک =====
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
        // دیگر نیازی به curl_close نیست (PHP 8.5 به بالا)

        if ($httpCode === 200) {
            $result = json_decode($response, true);
            if (isset($result['status']) && $result['status'] === 'success') {
                // ===== شروع سشن و ذخیره =====
                session_start();
                $_SESSION['temp_phone'] = $phone;
                $_SESSION['temp_code'] = $code;
                
                // ===== پاک کردن بافر و هدایت =====
                ob_end_clean();
                header('Location: verify-simple.php');
                exit;
            } else {
                $error = '❌ خطا در ارسال پیامک: ' . ($result['message'] ?? 'نامشخص');
            }
        } else {
            $error = '❌ خطا در ارتباط با سرور. کد: ' . $httpCode;
        }
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عضویت با موبایل</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" />
    <style>
        body { font-family: 'Vazir', sans-serif; background: #f5f6fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .card { background: white; border-radius: 24px; padding: 40px 32px; max-width: 420px; width: 100%; border: 1px solid #eef1f5; box-shadow: 0 8px 30px rgba(0,0,0,0.04); }
        .card .icon { font-size: 48px; color: #a1002c; text-align: center; margin-bottom: 8px; }
        .card h2 { text-align: center; font-size: 22px; color: #1a252f; font-weight: 800; margin-bottom: 4px; }
        .card .subtitle { text-align: center; color: #65676b; font-size: 14px; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: 600; color: #2c3e50; font-size: 14px; margin-bottom: 4px; }
        .form-group input { width: 100%; padding: 10px 14px; border: 1px solid #e4e6eb; border-radius: 12px; font-size: 15px; background: #fafbfc; transition: 0.2s; outline: none; }
        .form-group input:focus { border-color: #a1002c; background: white; }
        .btn-submit { width: 100%; padding: 14px; background: #a1002c; color: white; border: none; border-radius: 14px; font-size: 18px; font-weight: 700; cursor: pointer; transition: 0.2s; }
        .btn-submit:hover { background: #c0392b; }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }
        .error-msg { background: rgba(231,76,60,0.08); border: 1px solid #e74c3c; color: #e74c3c; padding: 12px 16px; border-radius: 12px; text-align: center; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon"><i class="fas fa-mobile-alt"></i></div>
        <h2>عضویت با شماره موبایل</h2>
        <p class="subtitle">شماره خود را وارد کنید تا کد تأیید ارسال شود.</p>
        <?php if ($error): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>شماره موبایل</label>
                <input type="tel" name="phone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" value="<?= htmlspecialchars($phone) ?>" required dir="ltr">
            </div>
            <button type="submit" name="register" class="btn-submit" id="registerBtn">ارسال کد تأیید</button>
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
<?php
// پایان بافر - اگر هیچ هدری ارسال نشده باشد
if (ob_get_length()) {
    ob_end_flush();
}
?>