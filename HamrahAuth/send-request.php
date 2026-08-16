<?php
session_start();

// بررسی لاگین بودن کاربر
if (!isset($_SESSION['user_email'])) {
    die('لطفاً ابتدا وارد حساب خود شوید.');
}

$to = 'support@hamrahstock.com';
$subject = 'درخواست جدید از ' . $_SESSION['user_name'];

// دریافت داده‌ها
$email = $_SESSION['user_email']; // ایمیل کاربر لاگین شده
$phone = $_POST['phone'] ?? '';
$request_type = $_POST['request_type'] ?? '';
$message = $_POST['message'] ?? '';

// اعتبارسنجی ساده
if (empty($phone)) {
    die('شماره موبایل الزامی است.');
}
if (empty($request_type)) {
    die('نوع درخواست را انتخاب کنید.');
}

// پردازش فایل‌ها (اختیاری)
$uploaded_files = [];
if (isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
    $upload_dir = 'uploads/requests/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    
    foreach ($_FILES['attachments']['tmp_name'] as $key => $tmp_name) {
        if ($_FILES['attachments']['error'][$key] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['attachments']['name'][$key], PATHINFO_EXTENSION));
            $new_name = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $dest = $upload_dir . $new_name;
            if (move_uploaded_file($tmp_name, $dest)) {
                $uploaded_files[] = $dest;
            }
        }
    }
}

// ساخت ایمیل
$body = "درخواست جدید از طرف کاربر:\n";
$body .= "نام: " . $_SESSION['user_name'] . "\n";
$body .= "ایمیل: $email\n";
$body .= "موبایل: $phone\n";
$body .= "نوع درخواست: $request_type\n";
$body .= "پیام:\n$message\n";
if (!empty($uploaded_files)) {
    $body .= "فایل‌های پیوست:\n" . implode("\n", $uploaded_files) . "\n";
}

$headers = "From: $email";

// ارسال ایمیل
if (mail($to, $subject, $body, $headers)) {
    header('Location: index.php?success=1');
} else {
    header('Location: index.php?error=1');
}
exit;
?>