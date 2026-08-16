<?php
session_start();

// بررسی لاگین بودن کاربر
if (!isset($_SESSION['google_logged_in']) || $_SESSION['google_logged_in'] !== true) {
    header('Location: google-login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = 'support@hamrahstock.com';
    $subject = 'درخواست جدید از فرم همراه استوک';
    
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $phone = filter_var($_POST['phone'] ?? '', FILTER_SANITIZE_STRING);
    $request_type = filter_var($_POST['request_type'] ?? '', FILTER_SANITIZE_STRING);
    $message = filter_var($_POST['message'] ?? '', FILTER_SANITIZE_STRING);
    
    // اعتبارسنجی
    $errors = [];
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'ایمیل معتبر وارد کنید.';
    }
    if (empty($phone)) {
        $errors[] = 'شماره موبایل را وارد کنید.';
    }
    if (empty($request_type)) {
        $errors[] = 'نوع درخواست را انتخاب کنید.';
    }
    
    $uploaded_files = [];
    if (isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
        $upload_dir = 'uploads/requests/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        foreach ($_FILES['attachments']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['attachments']['error'][$key] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['attachments']['name'][$key], PATHINFO_EXTENSION));
                if (in_array($ext, $allowed_ext) && $_FILES['attachments']['size'][$key] <= $max_size) {
                    $new_name = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
                    $dest = $upload_dir . $new_name;
                    if (move_uploaded_file($tmp_name, $dest)) {
                        $uploaded_files[] = $dest;
                    }
                } else {
                    $errors[] = 'فرمت یا حجم فایل ' . htmlspecialchars($_FILES['attachments']['name'][$key]) . ' مجاز نیست.';
                }
            }
        }
    }
    
    if (empty($errors)) {
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: $email" . "\r\n";
        $headers .= "Reply-To: $email" . "\r\n";
        
        $body = "<h2>درخواست جدید</h2>";
        $body .= "<p><strong>ایمیل:</strong> $email</p>";
        $body .= "<p><strong>شماره موبایل:</strong> $phone</p>";
        $body .= "<p><strong>نوع درخواست:</strong> $request_type</p>";
        $body .= "<p><strong>پیام:</strong><br>" . nl2br($message) . "</p>";
        if (!empty($uploaded_files)) {
            $body .= "<p><strong>فایل‌های پیوست:</strong><br>";
            foreach ($uploaded_files as $file) {
                $body .= "- " . basename($file) . "<br>";
            }
            $body .= "</p>";
        }
        
        if (mail($to, $subject, $body, $headers)) {
            $status = 'success';
            $msg = '✅ درخواست شما با موفقیت ارسال شد. به زودی با شما تماس می‌گیریم.';
        } else {
            $status = 'error';
            $msg = '❌ خطا در ارسال پیام. لطفاً بعداً تلاش کنید.';
        }
    } else {
        $status = 'error';
        $msg = implode('<br>', $errors);
    }
    
    // بازگشت با پیام به صورت GET (برای جاوااسکریپت)
    $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    $redirect .= (strpos($redirect, '?') === false ? '?' : '&') . http_build_query([
        'form_status' => $status,
        'form_message' => $msg
    ]);
    header("Location: $redirect");
    exit;
} else {
    header('Location: index.php');
    exit;
}