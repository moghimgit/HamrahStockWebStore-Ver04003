<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "✅ 1. فایل اجرا شد.<br>";

$jwtDir = __DIR__ . '/lib/jwt/';
$files = [
    'JWTExceptionWithPayloadInterface.php',
    'BeforeValidException.php',
    'ExpiredException.php',
    'SignatureInvalidException.php',
    'Key.php',
    'JWK.php',
    'JWT.php'
];

foreach ($files as $file) {
    $path = $jwtDir . $file;
    if (file_exists($path)) {
        echo "✅ فایل وجود دارد: $file<br>";
        require_once $path;
    } else {
        echo "❌ فایل وجود ندارد: $file<br>";
    }
}

if (class_exists('Firebase\JWT\JWT')) {
    echo "✅ کلاس JWT بارگذاری شد.<br>";
} else {
    echo "❌ کلاس JWT بارگذاری نشد.<br>";
}
?>