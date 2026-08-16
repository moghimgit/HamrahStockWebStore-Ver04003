<?php
// includes/sms.php

define('FARAZSMS_API_KEY', 'nHgHUsUcLBConwtSyOVdZGfKCSMw1EHBnweeIqnoIyHmOv4nMf');
define('FARAZSMS_SENDER', '90008361');
define('ADMIN_PHONE', '09126548838');

function sendSms($to, $message) {
    $to = preg_replace('/[^0-9]/', '', $to);
    if (substr($to, 0, 2) !== '09') {
        $to = '0' . $to;
    }

    $url = 'https://api.iranpayamak.com/ws/v1/sms/simple';
    
    $data = [
        'text'        => $message,
        'line_number' => FARAZSMS_SENDER,
        'recipients'  => [$to],
        'number_format' => 'english',
        'schedule'    => null
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'Api-Key: ' . FARAZSMS_API_KEY,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // ثبت لاگ کامل
    $log = [
        'time' => date('Y-m-d H:i:s'),
        'to' => $to,
        'http_code' => $httpCode,
        'response' => $response
    ];
    $logFile = __DIR__ . '/../logs/sms.log';
    if (!is_dir(dirname($logFile))) mkdir(dirname($logFile), 0755, true);
    file_put_contents($logFile, json_encode($log, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);

    return $httpCode === 200;
}

function sendVerificationCode($phone, $code) {
    $message = "🔐 کد تأیید همراه استوک: $code\n\nاین کد تا ۵ دقیقه اعتبار دارد.";
    return sendSms($phone, $message);
}

function sendRequestNotification($phone, $requestType, $requestId) {
    $message = "✅ درخواست شما با شماره #$requestId ثبت شد.\nنوع: $requestType\nبرای پیگیری به پنل کاربری مراجعه کنید.";
    return sendSms($phone, $message);
}

function sendExpertContactSms($phone, $productTitle, $requestId) {
    $message = "📞 درخواست تماس با کارشناس ثبت شد.\nشماره پیگیری: #$requestId\nمحصول: $productTitle\nکارشناسان ما در اسرع وقت با شما تماس می‌گیرند.";
    return sendSms($phone, $message);
}

function sendAdminNotification($phone, $requestId, $productTitle) {
    $message = "🔔 درخواست تماس جدید\nشماره: $phone\nمحصول: $productTitle\nشناسه: #$requestId\nزمان: " . date('Y/m/d H:i');
    return sendSms(ADMIN_PHONE, $message);
}
?>