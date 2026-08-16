<?php
// ================================================================
//  torob-feed.php
//  فید محصولات برای ترب (Torob) - مطابق با Product API v3
// ================================================================

// ===== آدرس API که داده‌های محصولات را از شیت می‌خواند =====
$API_URL = 'https://script.google.com/macros/s/AKfycbwjPv3CUn6XwT5YsKFGg1MS3NoBNSoZl1EOeEQQdzejf89KZQmbucmKpEs9MJGxBOBNxw/exec';

// ===== دریافت داده‌ها از Google Sheets =====
$response = file_get_contents($API_URL);
if ($response === false) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'خطا در دریافت داده از Google Sheets']);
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
//  تبدیل داده‌ها به ساختار مورد نظر ترب (Product API v3)
// ================================================================
$torobProducts = [];
$now = date('Y-m-d\TH:i:sP'); // تاریخ فعلی به فرمت ISO 8601 با timezone

foreach ($products as $p) {
    // فقط محصولاتی که موجودی دارند (ستون 'موجودی/عدم موجودی' = Yes)
    $availability = trim($p['موجودی/عدم موجودی'] ?? '');
    if ($availability !== 'Yes') {
        continue;
    }

    // ===== قیمت (current_price) - باید عدد صحیح باشد =====
    $price = trim($p['مبلغ(تومان)'] ?? '');
    $currentPrice = 0; // مقدار پیش‌فرض برای محصولات رایگان
    if (!empty($price) && $price != '0' && $price != '99999999999') {
        $currentPrice = (int) filter_var($price, FILTER_SANITIZE_NUMBER_INT);
    }

    // ===== قیمت قدیمی (old_price) - اختیاری =====
    $oldPrice = null;
    // اگر ستون قیمت قبلی دارید، اینجا مقداردهی کنید

    // ===== تصاویر (image_links) - آرایه‌ای از لینک‌ها =====
    $imageLinks = [];
    $mainImg = trim($p['تصویر بند انگشتی'] ?? '');
    if (!empty($mainImg) && filter_var($mainImg, FILTER_VALIDATE_URL)) {
        $imageLinks[] = $mainImg;
    }
    // تصاویر گالری
    $galleryRaw = trim($p['تصویرهای گالری فروشگاه از ۱ تا ۳'] ?? '');
    if (!empty($galleryRaw)) {
        $galleryImages = array_map('trim', preg_split('/[,;\n]+/', $galleryRaw));
        foreach ($galleryImages as $img) {
            if (!empty($img) && filter_var($img, FILTER_VALIDATE_URL) && !in_array($img, $imageLinks)) {
                $imageLinks[] = $img;
            }
        }
    }
    // اگر هیچ تصویری وجود نداشت، یک تصویر پیش‌فرض قرار دهید
    if (empty($imageLinks)) {
        $imageLinks[] = 'https://hamrahstock.com/img/no-image.png';
    }

    // ===== شناسه یکتا (page_unique) =====
    $uniqueId = trim($p['آیدی کالا'] ?? $p['شماره'] ?? '');
    if (empty($uniqueId)) {
        $uniqueId = uniqid();
    }

    // ===== برند و مدل =====
    $brand = trim($p['برند'] ?? '');
    $model = trim($p['مدل'] ?? '');

    // ===== عنوان (title) =====
    $title = trim($p['نشانه کالا برای تایتل'] ?? '');
    if (empty($title)) {
        $title = $brand . ' ' . $model . ' ' . trim($p['سی پی یو'] ?? '');
    }

    // ===== دسته‌بندی (category_name) =====
    $category = trim($p['Category'] ?? '');
    if (empty($category)) {
        $category = 'لپ‌تاپ';
    }

    // ===== مشخصات (spec) - الزامی است، حتی اگر خالی باشد =====
    $spec = [];
    if (!empty($brand)) $spec['برند'] = $brand;
    if (!empty($model)) $spec['مدل'] = $model;
    if (!empty($p['سی پی یو'])) $spec['پردازنده'] = trim($p['سی پی یو']);
    if (!empty($p['رم'])) $spec['رم'] = trim($p['رم']);
    if (!empty($p['هارد'])) $spec['هارد'] = trim($p['هارد']);
    if (!empty($p['گرافیک'])) $spec['گرافیک'] = trim($p['گرافیک']);
    if (!empty($p['سلامت باتری'])) $spec['سلامت باتری'] = trim($p['سلامت باتری']);
    if (!empty($p['اینچ'])) $spec['سایز صفحه'] = trim($p['اینچ']) . ' اینچ';

    // ===== گارانتی (guarantee) =====
    $guarantee = '';
    $desc = trim($p['توضیحات'] ?? '');
    if (strpos($desc, 'گارانتی') !== false) {
        $guarantee = 'گارانتی دارد';
    } else {
        $guarantee = 'مهلت تست';
    }

    // ===== توضیح کوتاه (short_desc) =====
    $shortDesc = $title;

    // ===== تاریخ افزودن (date_added) - الزامی =====
    // اگر ستون تاریخ دارید، از آن استفاده کنید، در غیر این صورت تاریخ فعلی
    $dateAdded = $now;
    // اگر ستون 'تاریخ ثبت' در شیت دارید، می‌توانید از آن استفاده کنید:
    // $dateAdded = trim($p['تاریخ ثبت'] ?? $now);

    // ===== ساخت آیتم نهایی =====
    $torobProducts[] = [
        'page_unique'   => (string) $uniqueId,
        'page_url'      => 'https://hamrahstock.com/product-detail.php?id=' . urlencode($uniqueId),
        'title'         => $title,
        'subtitle'      => $brand . ' ' . $model,
        'current_price' => $currentPrice,
        'old_price'     => $oldPrice,
        'availability'  => true, // چون قبلاً موجودی را فیلتر کرده‌ایم
        'category_name' => $category,
        'image_links'   => $imageLinks,
        'spec'          => $spec,
        'guarantee'     => $guarantee,
        'short_desc'    => $shortDesc,
        'date_added'    => $dateAdded
    ];
}

// ================================================================
//  خروجی نهایی مطابق با Product API v3
// ================================================================
$result = [
    'api_version'   => 'torob_api_v3',
    'current_page'  => 1,
    'total'         => count($torobProducts),
    'max_pages'     => 1,
    'products'      => $torobProducts
];

header('Content-Type: application/json');
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>