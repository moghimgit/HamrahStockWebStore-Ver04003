<?php
require_once 'lib/GoogleOAuth.php';

// اطلاعات دریافتی از گوگل
$clientId = '793405382802-amdfvn84sbjc4rjm1s4o85i9290j6ltr.apps.googleusercontent.com';
$clientSecret = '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';
$redirectUri = 'https://hamrahstock.com/hamrahauth/google-callback.php';

$googleOAuth = new GoogleOAuth($clientId, $clientSecret, $redirectUri);

session_start();

// اگر کاربر لاگین کرده
if (isset($_SESSION['user_email'])) {
    // نمایش اطلاعات کاربر
    echo '<h2>خوش آمدید، ' . htmlspecialchars($_SESSION['user_name']) . '</h2>';
    echo '<p>ایمیل: ' . htmlspecialchars($_SESSION['user_email']) . '</p>';
    echo '<a href="logout.php">خروج</a>';
    
    // ====== فرم درخواست مشاوره (همون فرمی که قبلاً ساختیم) ======
    ?>
    <hr>
    <h3>ثبت درخواست جدید</h3>
    <form action="send-request.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="user_email" value="<?= $_SESSION['user_email'] ?>">
        
        <div>
            <label>شماره موبایل</label>
            <input type="tel" name="phone" required>
        </div>
        <div>
            <label>نوع درخواست</label>
            <select name="request_type" required>
                <option value="">انتخاب کنید...</option>
                <option value="درخواست مشاوره">درخواست مشاوره</option>
                <option value="درخواست فروش لپ‌تاپ">درخواست فروش لپ‌تاپ</option>
                <option value="درخواست مشاوره برای تعمیر">درخواست مشاوره برای تعمیر</option>
            </select>
        </div>
        <div>
            <label>توضیحات</label>
            <textarea name="message" rows="3"></textarea>
        </div>
        <div>
            <label>آپلود عکس (حداکثر ۲ فایل)</label>
            <input type="file" name="attachments[]" accept="image/*" multiple>
        </div>
        <button type="submit">ارسال درخواست</button>
    </form>
    <?php
    exit;
}

// اگر لاگین نکرده، دکمه ورود با گوگل رو نشون بده
$authUrl = $googleOAuth->getAuthUrl();
echo '<a href="' . $authUrl . '">ورود با حساب گوگل</a>';
?>