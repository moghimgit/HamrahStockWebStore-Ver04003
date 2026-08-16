<?php
// request.php
session_start();

// ============================================================
//  اتصال به دیتابیس از کانفیگ مرکزی
// ============================================================
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/sms.php';

// ===== بررسی لاگین =====
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_logged_in'])) {
    header('Location: /HamrahAuth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_mobile = $_SESSION['user_mobile'] ?? '';
$user_name = $_SESSION['user_name'] ?? 'کاربر';
$user_email = $_SESSION['user_email'] ?? '';

$pageTitle = 'ثبت درخواست | همراه استوک';
$showTicker = false;
$showSidebar = false;
include 'header.php';

$success = false;
$error = '';
$requestId = null;
$smsSent = false;
$adminSmsSent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_request'])) {
    $phone = trim($_POST['phone'] ?? $user_mobile);
    $email = trim($_POST['email'] ?? $user_email);
    $request_type = trim($_POST['request_type'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $specs = trim($_POST['specs'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($phone) || !preg_match('/^09[0-9]{9}$/', $phone)) {
        $error = '❌ شماره موبایل معتبر وارد کنید.';
    } elseif (empty($request_type)) {
        $error = '❌ لطفاً نوع درخواست را انتخاب کنید.';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO user_requests (user_id, request_type, brand, model, specs, price, description, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
        ");
        $stmt->execute([$user_id, $request_type, $brand, $model, $specs, $price, $description]);
        $requestId = $pdo->lastInsertId();
        
        // ارسال پیامک به کاربر
        $smsSent = sendRequestNotification($phone, $request_type, $requestId);
        
        // ارسال پیامک به پشتیبان
        $adminPhone = '09126548838';
        $adminMessage = "🔔 درخواست جدید\n";
        $adminMessage .= "کاربر: $user_name\n";
        $adminMessage .= "شماره: $phone\n";
        $adminMessage .= "نوع: $request_type\n";
        $adminMessage .= "شناسه: #$requestId";
        $adminSmsSent = sendSms($adminPhone, $adminMessage);
        
        // ارسال ایمیل به پشتیبان
        $to = 'support@hamrahstock.com';
        $subject = 'درخواست جدید از ' . $user_name;
        $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\nFrom: " . ($email ?: $user_mobile . '@hamrahstock.com');
        $body = "<h2>📋 درخواست جدید</h2>";
        $body .= "<p><strong>شماره درخواست:</strong> #$requestId</p>";
        $body .= "<p><strong>کاربر:</strong> $user_name</p>";
        $body .= "<p><strong>شماره موبایل:</strong> $phone</p>";
        $body .= "<p><strong>نوع درخواست:</strong> $request_type</p>";
        if ($brand) $body .= "<p><strong>برند:</strong> $brand</p>";
        if ($model) $body .= "<p><strong>مدل:</strong> $model</p>";
        if ($specs) $body .= "<p><strong>مشخصات:</strong> $specs</p>";
        if ($price) $body .= "<p><strong>قیمت:</strong> $price</p>";
        if ($description) $body .= "<p><strong>توضیحات:</strong><br>" . nl2br($description) . "</p>";
        @mail($to, $subject, $body, $headers);
        
        $success = true;
    }
}
?>

<style>
    .request-wrapper { max-width: 700px; margin: 30px auto; padding: 0 20px; }
    .request-card { background: white; border-radius: 24px; padding: 35px 40px; border: 1px solid #eef1f5; }
    .request-card h2 { text-align: center; font-size: 24px; color: #1a252f; font-weight: 800; }
    .request-card .subtitle { text-align: center; color: #65676b; font-size: 14px; margin-bottom: 24px; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; font-weight: 600; color: #2c3e50; font-size: 14px; margin-bottom: 4px; }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px 14px; border: 1px solid #e4e6eb; border-radius: 12px; font-size: 14px; background: #fafbfc; transition: 0.2s; outline: none; font-family: 'Vazir', sans-serif; }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #a1002c; background: white; }
    .form-group textarea { resize: vertical; min-height: 80px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .btn-submit { width: 100%; padding: 14px; background: #a1002c; color: white; border: none; border-radius: 14px; font-size: 18px; font-weight: 700; cursor: pointer; transition: 0.2s; font-family: 'Vazir', sans-serif; }
    .btn-submit:hover { background: #c0392b; }
    .success-msg { background: rgba(39,174,96,0.08); border: 1px solid #27ae60; color: #27ae60; padding: 16px 20px; border-radius: 12px; text-align: center; margin-bottom: 20px; }
    .success-msg .big { font-size: 28px; font-weight: 900; display: block; }
    .error-msg { background: rgba(231,76,60,0.08); border: 1px solid #e74c3c; color: #e74c3c; padding: 14px 18px; border-radius: 12px; text-align: center; margin-bottom: 16px; }
    .user-info-bar { background: #f8f9fa; border-radius: 12px; padding: 12px 16px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; font-size: 14px; }
    .sms-status { font-size: 13px; color: #65676b; margin-top: 4px; }
    @media (max-width:600px){ .form-row { grid-template-columns:1fr; } .request-card { padding: 24px 18px; } }
</style>

<div class="request-wrapper">
    <div class="request-card">
        <h2>📝 ثبت درخواست</h2>
        <p class="subtitle">فرم زیر را پر کنید تا کارشناسان ما با شما تماس بگیرند.</p>
        <div class="user-info-bar">
            <span><i class="fas fa-user"></i> <?= htmlspecialchars($user_name) ?></span>
            <span><i class="fas fa-mobile-alt"></i> <?= htmlspecialchars($user_mobile) ?></span>
        </div>
        <?php if ($success): ?>
            <div class="success-msg">
                <span class="big">✅ ثبت شد</span>
                شماره پیگیری: <strong style="font-size:20px;color:#a1002c;">#<?= $requestId ?></strong>
                <div class="sms-status">
                    <?php if ($smsSent): ?>
                        <span style="color:#27ae60;">📱 پیامک تأیید به شماره شما ارسال شد.</span>
                    <?php else: ?>
                        <span style="color:#e74c3c;">⚠️ پیامک تأیید ارسال نشد.</span>
                    <?php endif; ?>
                    <?php if ($adminSmsSent): ?>
                        <span style="color:#27ae60;">📱 پیامک به پشتیبان ارسال شد.</span>
                    <?php else: ?>
                        <span style="color:#e74c3c;">⚠️ پیامک به پشتیبان ارسال نشد.</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($error): ?><div class="error-msg"><?= $error ?></div><?php endif; ?>
        <?php if (!$success): ?>
        <form method="POST">
            <div class="form-group">
                <label>نوع درخواست <span style="color:#e74c3c;">*</span></label>
                <select name="request_type" id="requestType" required onchange="document.getElementById('sellFields').style.display = this.value==='درخواست فروش لپ‌تاپ'?'block':'none'">
                    <option value="">انتخاب کنید...</option>
                    <option value="درخواست مشاوره">درخواست مشاوره</option>
                    <option value="درخواست فروش لپ‌تاپ">درخواست فروش لپ‌تاپ</option>
                    <option value="درخواست مشاوره برای تعمیر">درخواست مشاوره برای تعمیر</option>
                    <option value="درخواست قطعات">درخواست قطعات</option>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>شماره موبایل <span style="color:#e74c3c;">*</span></label>
                    <input type="tel" name="phone" value="<?= htmlspecialchars($user_mobile) ?>" required dir="ltr">
                </div>
                <div class="form-group">
                    <label>ایمیل</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user_email) ?>">
                </div>
            </div>
            <div id="sellFields" style="display:none;">
                <div class="form-row">
                    <div class="form-group"><label>برند <span style="color:#e74c3c;">*</span></label><input type="text" name="brand" placeholder="Dell, Lenovo..."></div>
                    <div class="form-group"><label>مدل <span style="color:#e74c3c;">*</span></label><input type="text" name="model" placeholder="Latitude E6440"></div>
                </div>
                <div class="form-group"><label>مشخصات فنی</label><input type="text" name="specs" placeholder="Core i7, 16GB, 512GB SSD"></div>
                <div class="form-group"><label>قیمت مورد نظر (تومان)</label><input type="number" name="price" placeholder="25000000"></div>
            </div>
            <div class="form-group"><label>توضیحات</label><textarea name="description" rows="4" placeholder="توضیحات تکمیلی..."></textarea></div>
            <button type="submit" name="submit_request" class="btn-submit">📤 ارسال درخواست</button>
        </form>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>