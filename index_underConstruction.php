<?php
// ================================================================
//  پردازش فرم ارسال ایمیل
// ================================================================
$emailSent = false;
$emailError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_email'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // اعتبارسنجی ساده
    if (empty($name) || empty($email) || empty($message)) {
        $emailError = 'لطفاً تمام فیلدها را پر کنید.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = 'لطفاً یک ایمیل معتبر وارد کنید.';
    } else {
        // ارسال ایمیل به پشتیبانی
        $to = 'support@hamrahstock.com';
        $subject = 'پیام جدید از صفحه در حال بروزرسانی - همراه استوک';
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/plain;charset=UTF-8" . "\r\n";
        $headers .= "From: $email" . "\r\n";
        $headers .= "Reply-To: $email" . "\r\n";
        
        $body = "نام: $name\n";
        $body .= "ایمیل: $email\n";
        $body .= "پیام:\n$message\n";
        $body .= "------------------------\n";
        $body .= "ارسال شده از صفحه در حال بروزرسانی همراه استوک";
        
        if (mail($to, $subject, $body, $headers)) {
            $emailSent = true;
        } else {
            $emailError = 'خطا در ارسال ایمیل. لطفاً بعداً تلاش کنید.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>در حال بروزرسانی | همراه استوک</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* ================================================================
           استایل‌های صفحه
           ================================================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Vazir', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1a252f 0%, #2c3e50 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .maintenance-container {
            max-width: 1100px;
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 40px;
            padding: 50px 45px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
        }

        /* ===== هدر ===== */
        .brand-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 40px;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 60px;
            height: 60px;
            background: rgba(243, 156, 18, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #f39c12;
            box-shadow: 0 0 30px rgba(243, 156, 18, 0.15);
        }

        .brand-icon i {
            font-size: 30px;
            color: #f39c12;
        }

        .brand h1 {
            font-size: 28px;
            font-weight: 900;
            color: #ffffff;
        }

        .brand h1 span {
            color: #f39c12;
        }

        .header-contact {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .header-contact a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 14px;
            direction: ltr;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .header-contact a:hover {
            color: #f39c12;
        }

        .header-contact a i {
            color: #f39c12;
        }

        /* ===== محتوای اصلی ===== */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }

        /* ===== بخش راست (پیام اصلی) ===== */
        .hero-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(243, 156, 18, 0.15);
            color: #f39c12;
            padding: 6px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            width: fit-content;
            border: 1px solid rgba(243, 156, 18, 0.2);
        }

        .hero-title {
            font-size: 42px;
            font-weight: 900;
            color: #ffffff;
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .hero-title span {
            color: #f39c12;
        }

        .hero-subtitle {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.8;
            margin-bottom: 30px;
        }

        /* ===== تایمر ===== */
        .timer-box {
            background: rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            padding: 20px 25px;
            display: inline-flex;
            align-items: center;
            gap: 20px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .timer-box i {
            font-size: 28px;
            color: #f39c12;
        }

        .timer-box .label {
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
        }

        .timer-box .time {
            font-size: 32px;
            font-weight: 900;
            color: #f39c12;
            direction: ltr;
            letter-spacing: 2px;
            background: rgba(0, 0, 0, 0.3);
            padding: 4px 16px;
            border-radius: 12px;
        }

        /* ===== اطلاعات تماس سریع ===== */
        .quick-contact {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .quick-contact .item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .quick-contact .item i {
            color: #f39c12;
            font-size: 18px;
            width: 36px;
            height: 36px;
            background: rgba(243, 156, 18, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quick-contact .item a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: 0.3s;
            direction: ltr;
        }

        .quick-contact .item a:hover {
            color: #f39c12;
        }

        /* ===== بخش چپ (فرم + درباره) ===== */
        .info-section {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        /* ===== فرم تماس ===== */
        .contact-form {
            background: rgba(255, 255, 255, 0.06);
            border-radius: 24px;
            padding: 30px 28px;
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .contact-form h3 {
            color: #ffffff;
            font-size: 20px;
            margin-bottom: 6px;
        }

        .contact-form .form-desc {
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #ffffff;
            font-size: 15px;
            transition: 0.3s;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #f39c12;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 20px rgba(243, 156, 18, 0.05);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #f39c12, #e67e22);
            border: none;
            border-radius: 14px;
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(243, 156, 18, 0.3);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .form-success {
            background: rgba(39, 174, 96, 0.15);
            border: 1px solid rgba(39, 174, 96, 0.2);
            border-radius: 12px;
            padding: 14px 18px;
            color: #2ecc71;
            font-size: 14px;
            display: none;
            margin-top: 12px;
        }

        .form-success.show {
            display: block;
        }

        .form-error {
            background: rgba(231, 76, 60, 0.15);
            border: 1px solid rgba(231, 76, 60, 0.2);
            border-radius: 12px;
            padding: 12px 16px;
            color: #e74c3c;
            font-size: 14px;
            margin-top: 10px;
            display: none;
        }

        .form-error.show {
            display: block;
        }

        /* ===== درباره همراه استوک ===== */
        .about-box {
            background: rgba(255, 255, 255, 0.04);
            border-radius: 20px;
            padding: 22px 28px;
            border: 1px solid rgba(255, 255, 255, 0.04);
        }

        .about-box h3 {
            color: #ffffff;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .about-box h3 i {
            color: #f39c12;
            margin-left: 8px;
        }

        .about-box p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
            line-height: 1.9;
        }

        /* ===== فوتر ===== */
        .footer-note {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            text-align: center;
            color: rgba(255, 255, 255, 0.25);
            font-size: 13px;
        }

        /* ================================================================
           واکنش‌گرایی
           ================================================================ */
        @media (max-width: 968px) {
            .main-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .maintenance-container {
                padding: 30px 22px;
            }

            .hero-title {
                font-size: 32px;
            }

            .brand h1 {
                font-size: 22px;
            }

            .brand-icon {
                width: 50px;
                height: 50px;
            }

            .brand-icon i {
                font-size: 24px;
            }

            .timer-box .time {
                font-size: 26px;
            }

            .header-contact {
                gap: 12px;
            }

            .header-contact a {
                font-size: 13px;
            }
        }

        @media (max-width: 500px) {
            .maintenance-container {
                padding: 20px 14px;
                border-radius: 24px;
            }

            .hero-title {
                font-size: 26px;
            }

            .hero-subtitle {
                font-size: 15px;
            }

            .timer-box {
                padding: 14px 18px;
            }

            .timer-box .time {
                font-size: 20px;
                padding: 2px 12px;
            }

            .contact-form {
                padding: 20px 16px;
            }

            .about-box {
                padding: 16px 18px;
            }

            .brand h1 {
                font-size: 18px;
            }

            .brand-icon {
                width: 40px;
                height: 40px;
            }

            .brand-icon i {
                font-size: 20px;
            }

            .quick-contact .item {
                font-size: 13px;
            }

            .quick-contact .item i {
                width: 30px;
                height: 30px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<div class="maintenance-container">

    <!-- ===== هدر ===== -->
    <header class="brand-header">
        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-laptop"></i>
            </div>
            <h1> <span>همراه استوک </span></h1>
        </div>
        <div class="header-contact">
            <a href="tel:02188902160"><i class="fas fa-phone-alt"></i> 021-8890 2160</a>
            <a href="tel:09126312156"><i class="fas fa-mobile-alt"></i> 0912-631-2156</a>
            <a href="mailto:support@hamrahstock.com"><i class="fas fa-envelope"></i> support@hamrahstock.com</a>
        </div>
    </header>

    <!-- ===== محتوای اصلی ===== -->
    <div class="main-grid">

        <!-- ===== بخش راست ===== -->
        <div class="hero-section">
            <div class="hero-badge">
                <i class="fas fa-tools"></i> در حال به‌روزرسانی
            </div>
            <h1 class="hero-title">
                در حال بروزرسانی <br>
                <span>بزودی برمی‌گردیم</span>
            </h1>
            <p class="hero-subtitle">
                تیم همراه استوک در حال بهبود امکانات سایت است تا تجربه‌ی بهتری برای شما فراهم کند.
                تا بازگشت، از طریق فرم زیر با ما در ارتباط باشید.
            </p>

            <!-- تایمر -->
            <div class="timer-box">
                <i class="fas fa-clock"></i>
                <span class="label">زمان بروزرسانی:</span>
                <span class="time" id="countdownTimer">۰۷:۰۰:۰۰</span>
            </div>

            <!-- اطلاعات تماس سریع -->
            <div class="quick-contact">
                <div class="item">
                    <i class="fas fa-phone-alt"></i>
                    <span><a href="tel:02188902160">021-8890 2160</a></span>
                </div>
                <div class="item">
                    <i class="fas fa-mobile-alt"></i>
                    <span><a href="tel:09126312156">0912-631-2156</a></span>
                </div>
                <div class="item">
                    <i class="fas fa-instagram"></i>
                    <span><a href="https://instagram.com/hamrahstock.co" target="_blank">hamrahstock.co</a></span>
                </div>
            </div>
        </div>

        <!-- ===== بخش چپ ===== -->
        <div class="info-section">

            <!-- فرم تماس -->
            <div class="contact-form">
                <h3>📧 با ما در ارتباط باشید</h3>
                <p class="form-desc">ایمیل خود را بفرستید تا در اسرع وقت با شما تماس بگیریم.</p>

                <form method="POST" id="contactForm">
                    <div class="form-group">
                        <label>نام و نام خانوادگی</label>
                        <input type="text" name="name" placeholder="نام خود را وارد کنید" required>
                    </div>
                    <div class="form-group">
                        <label>آدرس ایمیل</label>
                        <input type="email" name="email" placeholder="ایمیل خود را وارد کنید" required>
                    </div>
                    <div class="form-group">
                        <label>پیام شما</label>
                        <textarea name="message" placeholder="پیام خود را بنویسید..." required></textarea>
                    </div>
                    <button type="submit" name="send_email" class="btn-submit" id="submitBtn">
                        <i class="fas fa-paper-plane"></i> ارسال پیام
                    </button>

                    <div class="form-success" id="formSuccess">
                        <i class="fas fa-check-circle"></i> پیام شما با موفقیت ارسال شد. به زودی با شما تماس می‌گیریم.
                    </div>
                    <div class="form-error" id="formError">
                        <i class="fas fa-exclamation-circle"></i> <span id="errorText"></span>
                    </div>
                </form>
            </div>

            <!-- درباره همراه استوک -->
            <div class="about-box">
                <h3><i class="fas fa-info-circle"></i> درباره همراه استوک</h3>
                <p>
                    همراه استوک مرجع تخصصی خرید و فروش لپ‌تاپ‌های نو و استوک با گارانتی اصالت و مهلت تست.
                    ما با سال‌ها تجربه در حوزه سخت‌افزار، بهترین و باکیفیت‌ترین محصولات را با قیمت مناسب
                    به شما عزیزان ارائه می‌دهیم. همواره در تلاشیم تا خریدی امن و مطمئن را برای شما فراهم کنیم.
                </p>
            </div>

        </div>
    </div>

    <!-- ===== فوتر ===== -->
    <div class="footer-note">
        © 2026 همراه استوک - تمامی حقوق محفوظ است
    </div>

</div>

<script>
    // ================================================================
    //  تایمر ۷ ساعته
    // ================================================================
    (function() {
        const timerElement = document.getElementById('countdownTimer');
        if (!timerElement) return;

        // ۷ ساعت = ۲۵۲۰۰ ثانیه
        let totalSeconds = 7 * 60 * 60;

        function updateTimer() {
            if (totalSeconds <= 0) {
                timerElement.textContent = '۰۰:۰۰:۰۰';
                return;
            }

            const hours = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
            const minutes = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
            const seconds = String(totalSeconds % 60).padStart(2, '0');

            timerElement.textContent = `${hours}:${minutes}:${seconds}`;
            totalSeconds--;
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    })();

    // ================================================================
    //  مدیریت فرم (اعتبارسنجی + نمایش پیام‌ها)
    // ================================================================
    (function() {
        const form = document.getElementById('contactForm');
        const submitBtn = document.getElementById('submitBtn');
        const successDiv = document.getElementById('formSuccess');
        const errorDiv = document.getElementById('formError');
        const errorText = document.getElementById('errorText');

        // اگر پیام موفقیت از سمت سرور آمده باشد (با PHP)
        <?php if ($emailSent): ?>
            successDiv.classList.add('show');
            form.querySelector('input[name="name"]').value = '';
            form.querySelector('input[name="email"]').value = '';
            form.querySelector('textarea[name="message"]').value = '';
        <?php endif; ?>

        <?php if (!empty($emailError)): ?>
            errorText.textContent = '<?= addslashes($emailError) ?>';
            errorDiv.classList.add('show');
        <?php endif; ?>

        // اعتبارسنجی سمت کلاینت قبل از ارسال
        form.addEventListener('submit', function(e) {
            const name = this.querySelector('input[name="name"]').value.trim();
            const email = this.querySelector('input[name="email"]').value.trim();
            const message = this.querySelector('textarea[name="message"]').value.trim();

            // مخفی کردن پیام‌های قبلی
            errorDiv.classList.remove('show');
            successDiv.classList.remove('show');

            let hasError = false;
            let errorMsg = '';

            if (!name) {
                errorMsg = 'لطفاً نام خود را وارد کنید.';
                hasError = true;
            } else if (!email) {
                errorMsg = 'لطفاً ایمیل خود را وارد کنید.';
                hasError = true;
            } else if (!isValidEmail(email)) {
                errorMsg = 'لطفاً یک ایمیل معتبر وارد کنید.';
                hasError = true;
            } else if (!message) {
                errorMsg = 'لطفاً پیام خود را بنویسید.';
                hasError = true;
            }

            if (hasError) {
                e.preventDefault();
                errorText.textContent = errorMsg;
                errorDiv.classList.add('show');
                return;
            }

            // غیرفعال کردن دکمه برای جلوگیری از ارسال مجدد
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> در حال ارسال...';
        });

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }
    })();
</script>

</body>
</html>