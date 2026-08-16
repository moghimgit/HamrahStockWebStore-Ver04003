<?php
require_once 'includes/sms.php';

echo "📱 در حال ارسال کد 2FA به موبایل شما...\n";
$token = getAuthToken(); // این باعث ارسال کد می‌شود
echo "✅ کد 2FA به موبایل شما ارسال شد.\n";
echo "🔑 لطفاً کد را از پیامک کپی کرده و در فایل config/2fa_code.txt ذخیره کنید.\n";
?>