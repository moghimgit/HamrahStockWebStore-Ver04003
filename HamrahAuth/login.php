<?php
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'ورود / عضویت | همراه استوک';
$showSidebar = false;
$showTicker = false;
include __DIR__ . '/../header.php';

// اگر قبلاً لاگین کرده، به پنل کاربری برود
if (isLoggedIn()) {
    header('Location: ./dashboard/index.php');
    exit;
}
?>

<style>
    .auth-wrapper { max-width: 500px; margin: 50px auto; padding: 0 20px; }
    .auth-card { background: white; border-radius: 24px; padding: 40px 35px; border: 1px solid #eef1f5; }
    .auth-card .icon { font-size: 48px; color: #a1002c; text-align: center; margin-bottom: 8px; }
    .auth-card h2 { text-align: center; font-size: 24px; color: #1a252f; font-weight: 800; }
    .auth-card .subtitle { text-align: center; color: #65676b; font-size: 14px; margin-bottom: 24px; }
    .auth-divider { display: flex; align-items: center; gap: 16px; margin: 20px 0; color: #b0b3b8; font-size: 13px; }
    .auth-divider::before, .auth-divider::after { content: ''; flex: 1; height: 1px; background: #e4e6eb; }
    .btn-google { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 12px; background: white; border: 1px solid #e4e6eb; border-radius: 14px; font-size: 16px; font-weight: 600; color: #2c3e50; text-decoration: none; transition: 0.2s; }
    .btn-google:hover { background: #f8f9fa; border-color: #a1002c; }
    .btn-google img { width: 24px; height: 24px; }
    .btn-sms { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 12px; background: #a1002c; border: none; border-radius: 14px; font-size: 16px; font-weight: 600; color: white; cursor: pointer; transition: 0.2s; font-family: 'Vazir', sans-serif; }
    .btn-sms:hover { background: #c0392b; }
    .btn-sms i { font-size: 20px; }
	.logo{ max-height:100px ; max-width:170px; min-height:100px ; min-width:170px; }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="icon"><img src="https://hamrahstock.com/img/logo-top.png" title="hamrahstock-logo" class="logo"/></div>
        <h2>ورود / عضویت</h2>
        <p class="subtitle">برای ثبت درخواست مشاوره یا فروش، وارد حساب خود شوید.</p>

<a href="google-login.php?login=1" class="btn-google">
    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
    ورود با گوگل
</a>

        <div class="auth-divider">یا</div>

        <a href="register.php" class="btn-sms">
            <i class="fas fa-mobile-alt"></i> ورود / عضویت با شماره موبایل
        </a>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>