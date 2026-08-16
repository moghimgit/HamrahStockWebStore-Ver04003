<?php
// torob-sync.php
// ============================================================
//  همگام‌سازی محصولات با ترب (Torob)
//  اجرا به صورت cron job هر ۵ دقیقه
// ============================================================

// تنظیمات دیتابیس
$db_host = 'localhost';
$db_user = 'pofilmoi_hamrahuser';
$db_pass = 'Aa@@102030';
$db_name = 'pofilmoi_hamrahdb';

// توکن ترب (از پشتیبانی دریافت کنید)
$TOROB_TOKEN = 'YOUR_TOROB_BEARER_TOKEN_HERE';

// ============================================================
//  اتصال به دیتابیس
// ============================================================
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('❌ خطا در اتصال به دیتابیس: ' . $e->getMessage());
}

// ============================================================
//  دریافت محصولات از دیتابیس
// ============================================================
// توجه: شما باید جدول محصولات خود را داشته باشید.
// در اینجا یک نمونه از ساختار فرضی آورده شده است.
// لطفاً بر اساس ساختار واقعی دیتابیس خود اصلاح کنید.

$stmt = $pdo->query("
    SELECT 
        id,
        title,
        page_url,
        price,
        stock,
        image_url,
        category,
        brand,
        model,
        specs,
        guarantee,
        created_at,
        updated_at
    FROM products 
    WHERE status = 'active' 
    AND (last_sync IS NULL OR last_sync < NOW() - INTERVAL 5 MINUTE)
    LIMIT 100
");

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($products)) {
    echo "✅ هیچ محصول جدیدی برای همگام‌سازی وجود ندارد.";
    exit;
}

// ============================================================
//  ساخت آرایه برای ارسال به ترب
// ============================================================
$items = [];
foreach ($products as $product) {
    $items[] = [
        'page_url'    => $product['page_url'],
        'page_unique' => (string)$product['id']
    ];
}

// ============================================================
//  ارسال به Webhook ترب
// ============================================================
$url = 'https://api.torob.com/update/webhook/v1/';

$data = [
    'items' => $items
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'Authorization: Bearer ' . $TOROB_TOKEN
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// ============================================================
//  ثبت نتیجه
// ============================================================
$logFile = __DIR__ . '/logs/torob-sync.log';
if (!is_dir(dirname($logFile))) mkdir(dirname($logFile), 0755, true);

$log = [
    'time' => date('Y-m-d H:i:s'),
    'product_count' => count($items),
    'http_code' => $httpCode,
    'response' => $response
];

file_put_contents($logFile, json_encode($log, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);

// ============================================================
//  نمایش نتیجه
// ============================================================
if ($httpCode === 200) {
    echo "✅ " . count($items) . " محصول با موفقیت به ترب ارسال شد.";
    // به‌روزرسانی زمان آخرین همگام‌سازی
    $ids = array_column($products, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("UPDATE products SET last_sync = NOW() WHERE id IN ($placeholders)");
    $stmt->execute($ids);
} else {
    echo "❌ خطا در ارسال به ترب. کد: $httpCode - پاسخ: $response";
}
?>