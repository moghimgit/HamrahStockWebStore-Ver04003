<?php
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'ورود با شماره موبایل | همراه استوک';
$showSidebar = false;
$showTicker = false;
include __DIR__ . '/../header.php';

if (isLoggedIn()) {
    $redirect = $_GET['redirect'] ?? '/dashboard/index.php';
    header("Location: $redirect");
    exit;
}

$step = 'request';
$phone = '';
$error = '';
$success = '';

// مرحله ۱: دریافت شماره موبایل
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['phone'])) {
    $phone = trim($_POST['phone']);
    if (!preg_match('/^09[0-9]{9}$/', $phone)) {
        $error = '❌ شماره موبایل نامعتبر است. (مثال: 09123456789)';
    } else {
        $code = generateCode();
        if (storeVerificationCode($phone, $code)) {
            if (sendVerificationCode($phone, $code)) {
                $step = 'verify';
                $success = '✅ کد تأیید به شماره شما ارسال شد.';
            } else {
                $error = '❌ خطا در ارسال پیامک. لطفاً بعداً تلاش کنید.';
            }
        } else {
            $error = '❌ خطا در ذخیره کد.';
        }
    }
}

// مرحله ۲: تأیید کد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['code'])) {
    $phone = $_POST['phone'] ?? '';
    $code = trim($_POST['code']);
    if (!preg_match('/^[0-9]{4}$/', $code)) {
        $error = '❌ کد باید ۴ رقم باشد.';
    } else {
        $result = verifyUser($phone, $code);
        if ($result['success']) {
            $redirect = $_GET['redirect'] ?? '/dashboard/index.php';
            header("Location: $redirect");
            exit;
        } else {
            $error = $result['message'];
            $step = 'verify';
        }
    }
}
?>

<style>
    .login-sms-wrapper { max-width: 420px; margin: 50px auto; padding: 0 20px; }
    .login-sms-card { background: white; border-radius: 24px; padding: 40px 32px; border: 1px solid #eef1f5; }
    .login-sms-card .icon { font-size: 48px; color: #a1002c; text-align: center; margin-bottom: 12px; }
    .login-sms-card h2 { text-align: center; font-size: 22px; color: #1a252f; font-weight: 800; }
    .login-sms-card .subtitle { text-align: center; color: #65676b; font-size: 14px; margin-bottom: 24px; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; font-weight: 600; color: #2c3e50; font-size: 14px; margin-bottom: 4px; }
    .form-group input { width: 100%; padding: 12px 16px; border: 1px solid #e4e6eb; border-radius: 12px; font-size: 16px; text-align: center; background: #fafbfc; transition: 0.2s; outline: none; }
    .form-group input:focus { border-color: #a1002c; background: white; }
    .btn-submit { width: 100%; padding: 14px; background: #a1002c; color: white; border: none; border-radius: 14px; font-size: 18px; font-weight: 700; cursor: pointer; transition: 0.2s; }
    .btn-submit:hover { background: #c0392b; }
    .error-msg { background: rgba(231,76,60,0.08); border: 1px solid #e74c3c; color: #e74c3c; padding: 12px 16px; border-radius: 12px; text-align: center; margin-bottom: 16px; }
    .success-msg { background: rgba(39,174,96,0.08); border: 1px solid #27ae60; color: #27ae60; padding: 12px 16px; border-radius: 12px; text-align: center; margin-bottom: 16px; }
    .back-link { display: block; text-align: center; margin-top: 16px; color: #a1002c; text-decoration: none; font-size: 14px; }
    .divider { display: flex; align-items: center; gap: 16px; margin: 20px 0; color: #b0b3b8; font-size: 13px; }
    .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e4e6eb; }
</style>

<div class="login-sms-wrapper">
    <div class="login-sms-card">
        <div class="icon"><i class="fas fa-mobile-alt"></i></div>
        <?php if ($step === 'request'): ?>
            <h2>ورود با شماره موبایل</h2>
            <p class="subtitle">شماره موبایل خود را وارد کنید تا کد تأیید برای شما ارسال شود.</p>
            <?php if ($error): ?><div class="error-msg"><?= $error ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>شماره موبایل</label>
                    <input type="tel" name="phone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" value="<?= htmlspecialchars($phone) ?>" required dir="ltr">
                </div>
                <button type="submit" class="btn-submit">ارسال کد تأیید</button>
            </form>
            <div class="divider">یا</div>
            <a href="login.php" class="back-link"><i class="fas fa-google"></i> ورود با حساب گوگل</a>
        <?php else: ?>
            <h2>تأیید کد</h2>
            <p class="subtitle">کد ۴ رقمی ارسال شده به <strong><?= htmlspecialchars($phone) ?></strong> را وارد کنید.</p>
            <?php if ($success): ?><div class="success-msg"><?= $success ?></div><?php endif; ?>
            <?php if ($error): ?><div class="error-msg"><?= $error ?></div><?php endif; ?>
            <form method="POST">
                <input type="hidden" name="phone" value="<?= htmlspecialchars($phone) ?>">
                <div class="form-group">
                    <label>کد تأیید</label>
                    <input type="text" name="code" placeholder="۱۲۳۴" maxlength="4" inputmode="numeric" required>
                </div>
                <button type="submit" class="btn-submit">تأیید و ورود</button>
            </form>
            <a href="login-sms.php" class="back-link" style="margin-top:12px;">↺ ارسال مجدد کد</a>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>