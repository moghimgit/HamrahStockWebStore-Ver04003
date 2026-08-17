<?php
// header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$showSidebar = $showSidebar ?? false;
$showTicker = $showTicker ?? false;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'همراه استوک' ?></title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/products-styles.css">
    <link rel="icon" type="image/png" href="img/logo-top.png">
</head>
<body>

<header class="main-header">
    <div class="header-top">
        <div class="container">
            <!-- سمت راست: لوگو و نام شرکت -->
            <div class="header-right">
                <div class="brand">
                    <img src="img/logo-top.png" alt="همراه استوک" class="brand-logo">
                    <h1>همراه <span>استوک</span></h1>
                </div>
            </div>
            <!-- سمت چپ: ورود/عضویت، شبکه‌های اجتماعی، شماره موبایل -->
            <div class="header-left">
                <?php if (isset($_SESSION['user_id']) && isset($_SESSION['is_logged_in'])): ?>
                    <?php
                    // نمایش نام کاربر (ترکیب firstname + lastname یا استفاده از user_name)
                    $displayName = $_SESSION['user_name'] ?? '';
                    if (empty($displayName)) {
                        $displayName = trim(($_SESSION['user_firstname'] ?? '') . ' ' . ($_SESSION['user_lastname'] ?? ''));
                    }
                    if (empty($displayName)) {
                        $displayName = $_SESSION['user_mobile'] ?? 'کاربر';
                    }
                    ?>
                    <span class="user-greeting"><i class="fas fa-user-circle"></i> <?= htmlspecialchars($displayName) ?></span>
                    <a href="/dashboard/index.php" class="dashboard-link"><i class="fas fa-user"></i> پنل کاربری</a>
                    <a href="/HamrahAuth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> خروج</a>
                <?php else: ?>
                    <a href="/HamrahAuth/login.php" class="login-link"><i class="fas fa-user"></i> ورود / عضویت</a>
                <?php endif; ?>
                <a href="https://instagram.com/hamrahstock.co" target="_blank" class="social-link"><i class="fab fa-instagram"></i></a>
                <a href="https://t.me/hamrahstock" target="_blank" class="social-link"><i class="fab fa-telegram"></i></a>
                <a href="tel:09126312156" class="phone-link"><i class="fas fa-phone"></i> 0912-631-2156</a>
            </div>
        </div>
    </div>

    <nav class="main-nav">
        <div class="container">
            <ul>
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> صفحه اصلی</a></li>
                <li><a href="index.php?page=shop"><i class="fas fa-laptop"></i> محصولات</a></li>
                <li><a href="magazine.php"><i class="fas fa-newspaper"></i> مجله استوک</a></li>
                <li><a href="contactus.php"><i class="fas fa-phone"></i> تماس با ما</a></li>
                <li><a href="aboutus.php"><i class="fas fa-info-circle"></i> درباره ما</a></li>
            </ul>
        </div>
    </nav>
</header>

<?php if ($showTicker): ?>
<div class="tech-news-ticker">
    <div class="ticker-container">
        <div class="ticker-label"><i class="fas fa-newspaper"></i> جدیدترین مقالات</div>
        <div class="ticker-content" id="magazineTicker"></div>
    </div>
</div>
<?php endif; ?>

<div class="main-wrapper">
    <main class="main-content">