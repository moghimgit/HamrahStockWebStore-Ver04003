<?php
session_start();
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mobile = $_POST['mobile'] ?? '';
    $firstname = $_POST['firstname'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $national_code = $_POST['national_code'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';

    if (empty($mobile)) {
        die('خطا: شماره موبایل دریافت نشد. لطفاً خارج و دوباره وارد شوید.');
    }

    // آپلود عکس
    $avatar_name = null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $target_dir = '../uploads/avatars/';
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $avatar_name = time() . '_' . basename($_FILES['avatar']['name']);
        move_uploaded_file($_FILES['avatar']['tmp_name'], $target_dir . $avatar_name);
    }

    try {
        // ✅ ترفند مهم: اگر موبایل وجود دارد UPDATE کن، و اگر وجود ندارد INSERT کن (ON DUPLICATE KEY UPDATE)
        if ($avatar_name) {
            $sql = "INSERT INTO users (mobile, firstname, lastname, national_code, email, address, avatar) 
                    VALUES (?, ?, ?, ?, ?, ?, ?) 
                    ON DUPLICATE KEY UPDATE 
                    firstname=VALUES(firstname), lastname=VALUES(lastname), national_code=VALUES(national_code), 
                    email=VALUES(email), address=VALUES(address), avatar=VALUES(avatar)";
            $params = [$mobile, $firstname, $lastname, $national_code, $email, $address, $avatar_name];
        } else {
            $sql = "INSERT INTO users (mobile, firstname, lastname, national_code, email, address) 
                    VALUES (?, ?, ?, ?, ?, ?) 
                    ON DUPLICATE KEY UPDATE 
                    firstname=VALUES(firstname), lastname=VALUES(lastname), national_code=VALUES(national_code), 
                    email=VALUES(email), address=VALUES(address)";
            $params = [$mobile, $firstname, $lastname, $national_code, $email, $address];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        // ✅ ذخیره یک پیام موفقیت در سشن
        $_SESSION['panel_success'] = "اطلاعات پروفایل شما با موفقیت ذخیره شد.";
        
        // هدایت به صفحه پنل
        header("Location: user-panel.php");
        exit();

    } catch (PDOException $e) {
        // اگر جدول users وجود نداشته باشد، اینجا به شما ارور واقعی را نشان می‌دهد!
        echo '<div style="direction:rtl; text-align:center; padding:20px; background:#f8d7da; border:1px solid #f5c6cb; color:#721c24; margin:20px;">';
        echo '<h4>❌ خطای ذخیره‌سازی اطلاعات</h4>';
        echo '<p><strong>خطای فنی:</strong><br>' . $e->getMessage() . '</p>';
        echo '<p><strong>💡 راه حل:</strong> اگر ارور بالا می‌گوید "Table doesn\'t exist"، یعنی جدول <code>users</code> هنوز در دیتابیس شما ساخته نشده است. باید جدول ساخته شود.</p>';
        echo '</div>';
    }
}
?>