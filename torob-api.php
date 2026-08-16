<?php
// ================================================================
//  torob-api.php
//  API محصولات برای ترب (Torob) - مطابق با Product API v3
//  با دریافت توکن از هدر X-Torob-Token
// ================================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== بارگذاری کتابخانه JWT =====
$jwtDir = __DIR__ . '/lib/jwt/';
$jwtFiles = [
    'JWTExceptionWithPayloadInterface.php',
    'BeforeValidException.php',
    'ExpiredException.php',
    'SignatureInvalidException.php',
    'Key.php',
    'JWK.php',
    'JWT.php'
];

foreach ($jwtFiles as $file) {
    $path = $jwtDir . $file;
    if (!file_exists($path)) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => "فایل کتابخانه پیدا نشد: $file"]);
        exit;
    }
    require_once $path;
}

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// ================================================================
//  دریافت توکن از هدر X-Torob-Token
// ================================================================
$headers = getallheaders();
$token = $headers['X-Torob-Token'] ?? '';
$tokenVersion = $headers['X-Torob-Token-Version'] ?? '';

if (empty($token)) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'X-Torob-Token header missing']);
    exit;
}

// ================================================================
//  تأیید توکن با کلید عمومی ترب
// ================================================================
$publicKeySeed = "MCowBQYDK2VwAyEAt6Mu4T0pBORY11W+QeM35UsmLO3vsf+6yKpFDEImFk0=";
// طبق مستندات PHP، باید seed کلید را استخراج کنیم
$publicKey = base64_encode(substr(base64_decode($publicKeySeed), -32));

$expectedAud = 'hamrahstock.com';

try {
    $decoded = JWT::decode($token, new Key($publicKey, 'EdDSA'));
    
    // بررسی aud (اختیاری، کتابخانه خودش هم می‌تواند بررسی کند)
    if ($decoded->aud !== $expectedAud) {
        throw new Exception("Invalid audience: expected {$expectedAud}, got {$decoded->aud}");
    }
    
} catch (Firebase\JWT\ExpiredException $e) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Token expired: ' . $e->getMessage()]);
    exit;
} catch (Firebase\JWT\SignatureInvalidException $e) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid signature: ' . $e->getMessage()]);
    exit;
} catch (Exception $e) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid token: ' . $e->getMessage()]);
    exit;
}

// ================================================================
//  دریافت داده از proxy.php
// ================================================================
$proxyUrl = 'https://hamrahstock.com/proxy.php';

$ch = curl_init($proxyUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200 || $response === false) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'error' => 'خطا در دریافت داده از proxy.php',
        'http_code' => $httpCode
    ]);
    exit;
}

$products = json_decode($response, true);
if (!is_array($products)) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'فرمت داده نامعتبر است']);
    exit;
}

// ================================================================
//  تبدیل داده‌ها به ساختار ترب (بدون تغییر)
// ================================================================
$torobProducts = [];
$now = date('Y-m-d\TH:i:sP');

foreach ($products as $p) {
    $availability = trim($p['موجودی/عدم موجودی'] ?? '');
    if ($availability !== 'Yes') continue;

    $price = trim($p['مبلغ(تومان)'] ?? '');
    $currentPrice = 0;
    if (!empty($price) && $price != '0' && $price != '99999999999') {
        $currentPrice = (int) filter_var($price, FILTER_SANITIZE_NUMBER_INT);
    }

    $imageLinks = [];
    $mainImg = trim($p['تصویر بند انگشتی'] ?? '');
    if (!empty($mainImg) && filter_var($mainImg, FILTER_VALIDATE_URL)) {
        $imageLinks[] = $mainImg;
    }
    $galleryRaw = trim($p['تصویرهای گالری فروشگاه از ۱ تا ۳'] ?? '');
    if (!empty($galleryRaw)) {
        $galleryImages = array_map('trim', preg_split('/[,;\n]+/', $galleryRaw));
        foreach ($galleryImages as $img) {
            if (!empty($img) && filter_var($img, FILTER_VALIDATE_URL) && !in_array($img, $imageLinks)) {
                $imageLinks[] = $img;
            }
        }
    }
    if (empty($imageLinks)) {
        $imageLinks[] = 'https://hamrahstock.com/img/no-image.png';
    }

    $uniqueId = trim($p['آیدی کالا'] ?? $p['شماره'] ?? '');
    if (empty($uniqueId)) {
        $uniqueId = uniqid();
    }

    $brand = trim($p['برند'] ?? '');
    $model = trim($p['مدل'] ?? '');

    $title = trim($p['نشانه کالا برای تایتل'] ?? '');
    if (empty($title)) {
        $title = $brand . ' ' . $model . ' ' . trim($p['سی پی یو'] ?? '');
    }

    $category = trim($p['Category'] ?? '');
    if (empty($category)) {
        $category = 'لپ‌تاپ';
    }

    $spec = [];
    if (!empty($brand)) $spec['برند'] = $brand;
    if (!empty($model)) $spec['مدل'] = $model;
    if (!empty($p['سی پی یو'])) $spec['پردازنده'] = trim($p['سی پی یو']);
    if (!empty($p['رم'])) $spec['رم'] = trim($p['رم']);
    if (!empty($p['هارد'])) $spec['هارد'] = trim($p['هارد']);
    if (!empty($p['گرافیک'])) $spec['گرافیک'] = trim($p['گرافیک']);
    if (!empty($p['سلامت باتری'])) $spec['سلامت باتری'] = trim($p['سلامت باتری']);
    if (!empty($p['اینچ'])) $spec['سایز صفحه'] = trim($p['اینچ']) . ' اینچ';

    $guarantee = '';
    $desc = trim($p['توضیحات'] ?? '');
    if (strpos($desc, 'گارانتی') !== false) {
        $guarantee = 'گارانتی دارد';
    } else {
        $guarantee = 'مهلت تست';
    }

    $shortDesc = $title;
    $dateAdded = $now;

    $torobProducts[] = [
        'page_unique'   => (string) $uniqueId,
        'page_url'      => 'https://hamrahstock.com/product-detail.php?id=' . urlencode($uniqueId),
        'title'         => $title,
        'subtitle'      => $brand . ' ' . $model,
        'current_price' => $currentPrice,
        'old_price'     => null,
        'availability'  => true,
        'category_name' => $category,
        'image_links'   => $imageLinks,
        'spec'          => $spec,
        'guarantee'     => $guarantee,
        'short_desc'    => $shortDesc,
        'date_added'    => $dateAdded
    ];
}

$result = [
    'api_version'   => 'torob_api_v3',
    'current_page'  => 1,
    'total'         => count($torobProducts),
    'max_pages'     => 1,
    'products'      => $torobProducts
];

header('Content-Type: application/json');
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);