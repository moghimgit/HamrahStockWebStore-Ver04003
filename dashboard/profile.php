<?php
// dashboard/profile.php
session_start();

require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_logged_in'])) {
    header('Location: /HamrahAuth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'کاربر';
$user_mobile = $_SESSION['user_mobile'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
$user_firstname = $_SESSION['user_firstname'] ?? '';
$user_lastname = $_SESSION['user_lastname'] ?? '';

$success = '';
$error = '';

// پردازش فرم ویرایش
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($firstname) || empty($lastname)) {
        $error = '❌ نام و نام خانوادگی الزامی است.';
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '❌ ایمیل معتبر وارد کنید.';
    } else {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET firstname = ?, lastname = ?, email = ? 
            WHERE id = ?
        ");
        $stmt->execute([$firstname, $lastname, $email, $user_id]);
        
        // به‌روزرسانی سشن
        $fullName = trim($firstname . ' ' . $lastname);
        $_SESSION['user_name'] = $fullName;
        $_SESSION['user_firstname'] = $firstname;
        $_SESSION['user_lastname'] = $lastname;
        $_SESSION['user_email'] = $email;
        
        $success = '✅ اطلاعات شما با موفقیت به‌روزرسانی شد.';
        
        // به‌روزرسانی متغیرهای نمایشی
        $user_name = $fullName;
        $user_firstname = $firstname;
        $user_lastname = $lastname;
        $user_email = $email;
    }
}

$pageTitle = 'ویرایش پروفایل | همراه استوک';
$showSidebar = false;
$showTicker = false;
include '../header.php';
?>

<style>
    .profile-wrapper { max-width: 600px; margin: 30px auto; padding: 0 20px; }
    .profile-card { background: white; border-radius: 24px; padding: 35px 40px; border: 1px solid #eef1f5; }
    .profile-card h2 { font-size: 24px; color: #1a252f; font-weight: 800; margin-bottom: 6px; }
    .profile-card .subtitle { color: #65676b; font-size: 14px; margin-bottom: 24px; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; font-weight: 600; color: #2c3e50; font-size: 14px; margin-bottom: 4px; }
    .form-group input { width: 100%; padding: 10px 14px; border: 1px solid #e4e6eb; border-radius: 12px; font-size: 15px; background: #fafbfc; transition: 0.2s; outline: none; }
    .form-group input:focus { border-color: #a1002c; background: white; }
    .form-group input:disabled { background: #f0f0f0; cursor: not-allowed; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .btn-submit { width: 100%; padding: 14px; background: #a1002c; color: white; border: none; border-radius: 14px; font-size: 18px; font-weight: 700; cursor: pointer; transition: 0.2s; }
    .btn-submit:hover { background: #c0392b; }
    .btn-back { display: inline-block; margin-top: 16px; color: #a1002c; text-decoration: none; font-weight: 600; }
    .success-msg { background: rgba(39,174,96,0.08); border: 1px solid #27ae60; color: #27ae60; padding: 12px 16px; border-radius: 12px; text-align: center; margin-bottom: 16px; }
    .error-msg { background: rgba(231,76,60,0.08); border: 1px solid #e74c3c; color: #e74c3c; padding: 12px 16px; border-radius: 12px; text-align: center; margin-bottom: 16px; }
    @media (max-width:500px){ .form-row { grid-template-columns:1fr; } }
</style>

<div class="profile-wrapper">
    <div class="profile-card">
        <h2>✏️ ویرایش پروفایل</h2>
        <p class="subtitle">اطلاعات خود را به‌روزرسانی کنید.</p>
        
        <?php if ($success): ?>
            <div class="success-msg"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>نام <span style="color:#e74c3c;">*</span></label>
                    <input type="text" name="firstname" value="<?= htmlspecialchars($user_firstname) ?>" required>
                </div>
                <div class="form-group">
                    <label>نام خانوادگی <span style="color:#e74c3c;">*</span></label>
                    <input type="text" name="lastname" value="<?= htmlspecialchars($user_lastname) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>شماره موبایل</label>
                <input type="text" value="<?= htmlspecialchars($user_mobile) ?>" disabled>
                <small style="color:#8d8d8d;font-size:12px;">شماره موبایل قابل تغییر نیست.</small>
            </div>
            <div class="form-group">
                <label>ایمیل</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user_email) ?>" placeholder="example@email.com">
            </div>
            <button type="submit" name="update_profile" class="btn-submit">💾 ذخیره تغییرات</button>
        </form>
        
        <a href="index.php" class="btn-back"><i class="fas fa-arrow-right"></i> بازگشت به پنل کاربری</a>
    </div>
</div>

<?php include '../footer.php'; ?>