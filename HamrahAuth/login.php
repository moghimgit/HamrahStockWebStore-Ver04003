<?php
// HamrahAuth/login.php
session_start();

$pageTitle = 'ورود / عضویت | همراه استوک';
$showSidebar = false;
$showTicker = false;
include __DIR__ . '/../header.php';

// اگر کاربر لاگین کرده به پنل کاربری برود
if (isset($_SESSION['user_id']) && isset($_SESSION['is_logged_in'])) {
    header('Location: /dashboard/index.php');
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
    .btn-sms { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 12px; background: #a1002c; border: none; border-radius: 14px; font-size: 16px; font-weight: 600; color: white; cursor: pointer; transition: 0.2s; text-decoration: none; font-family: 'Vazir', sans-serif; }
    .btn-sms:hover { background: #c0392b; }
    .btn-sms i { font-size: 20px; }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="icon"><i class="fas fa-user-circle"></i></div>
        <h2>ورود / عضویت</h2>
        <p class="subtitle">برای ثبت درخواست مشاوره یا فروش، وارد حساب خود شوید.</p>

        <!-- ===== دکمه ورود با گوگل ===== -->
        <a href="google-login.php?login=1" class="btn-google">
            <svg width="24" height="24" viewBox="0 0 48 48">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59A14.5 14.5 0 0 1 9.5 24c0-1.59.28-3.14.76-4.59l-7.98-6.19A23.99 23.99 0 0 0 0 24c0 3.77.87 7.35 2.56 10.56l7.97-5.97z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 5.97C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            ورود با حساب گوگل
        </a>

        <div class="auth-divider">یا</div>

        <!-- ===== دکمه ورود با موبایل ===== -->
        <a href="register-final.php" class="btn-sms">
            <i class="fas fa-mobile-alt"></i> ورود / عضویت با شماره موبایل
        </a>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>