<?php
$pageTitle = 'تماس با ما | همراه استوک';
$showSidebar = false;
$showTicker = false;
include 'header.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = '❌ لطفاً تمام فیلدها را پر کنید.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '❌ لطفاً یک ایمیل معتبر وارد کنید.';
    } else {
        $to = 'support@hamrahstock.com';
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: $email" . "\r\n";

        $body = "<h2>پیام جدید از صفحه تماس با ما</h2>";
        $body .= "<p><strong>نام:</strong> $name</p>";
        $body .= "<p><strong>ایمیل:</strong> $email</p>";
        $body .= "<p><strong>موضوع:</strong> $subject</p>";
        $body .= "<p><strong>پیام:</strong><br>" . nl2br($message) . "</p>";

        if (mail($to, $subject, $body, $headers)) {
            $success = true;
        } else {
            $error = '❌ خطا در ارسال پیام. لطفاً بعداً تلاش کنید.';
        }
    }
}
?>

<style>
    .contact-wrapper {
        max-width: 700px;
        margin: 30px auto;
        padding: 0 20px;
    }
    .contact-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 40px 35px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.06);
        border: 1px solid #e4e6eb;
    }
    .contact-card h2 {
        font-size: 26px;
        color: #1a252f;
        font-weight: 800;
        margin-bottom: 8px;
        text-align: center;
    }
    .contact-card .subtitle {
        color: #8d8d8d;
        text-align: center;
        margin-bottom: 28px;
        font-size: 15px;
    }
    .form-group {
        margin-bottom: 18px;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 5px;
        font-size: 14px;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #e4e6eb;
        border-radius: 12px;
        font-size: 15px;
        background: #fafbfc;
        transition: 0.25s;
        outline: none;
        font-family: 'Vazir', sans-serif;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #a1002c;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(161,0,44,0.05);
    }
    .form-group textarea {
        resize: vertical;
        min-height: 130px;
    }
    .btn-submit {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #a1002c, #c0392b);
        color: white;
        border: none;
        border-radius: 14px;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.25s;
        font-family: 'Vazir', sans-serif;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(161,0,44,0.25);
    }
    .form-success {
        background: rgba(39,174,96,0.08);
        border: 1px solid #27ae60;
        color: #27ae60;
        padding: 14px 18px;
        border-radius: 12px;
        text-align: center;
        margin-top: 16px;
        font-size: 15px;
    }
    .form-error {
        background: rgba(231,76,60,0.08);
        border: 1px solid #e74c3c;
        color: #e74c3c;
        padding: 14px 18px;
        border-radius: 12px;
        text-align: center;
        margin-top: 16px;
        font-size: 15px;
    }
    .contact-info-row {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e4e6eb;
    }
    .contact-info-row .item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #2c3e50;
        font-size: 14px;
    }
    .contact-info-row .item i {
        color: #a1002c;
        font-size: 20px;
        width: 40px;
        height: 40px;
        background: rgba(161,0,44,0.04);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    @media (max-width: 500px) {
        .contact-card { padding: 24px 16px; }
        .contact-info-row { gap: 15px; }
    }
</style>

<div class="contact-wrapper">
    <div class="contact-card">
        <h2>📬 تماس با ما</h2>
        <p class="subtitle">سوال، پیشنهاد یا انتقاد دارید؟ برای ما بنویسید.</p>

        <?php if ($success): ?>
            <div class="form-success">✅ پیام شما با موفقیت ارسال شد. به زودی با شما تماس می‌گیریم.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="form-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>نام و نام خانوادگی</label>
                <input type="text" name="name" placeholder="نام خود را وارد کنید" required>
            </div>
            <div class="form-group">
                <label>آدرس ایمیل</label>
                <input type="email" name="email" placeholder="example@email.com" required>
            </div>
            <div class="form-group">
                <label>موضوع</label>
                <input type="text" name="subject" placeholder="موضوع پیام" required>
            </div>
            <div class="form-group">
                <label>پیام</label>
                <textarea name="message" placeholder="پیام خود را بنویسید..." required></textarea>
            </div>
            <button type="submit" class="btn-submit">ارسال پیام</button>
        </form>

        <div class="contact-info-row">
            <span class="item"><i class="fas fa-phone"></i> 021-88902160</span>
            <span class="item"><i class="fas fa-mobile-alt"></i> 09126312156</span>
            <span class="item"><i class="fas fa-envelope"></i> support@hamrahstock.com</span>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>