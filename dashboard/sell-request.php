<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/sms.php';

$user = getCurrentUser();
if (!$user) {
    header('Location: /HamrahAuth/login-sms.php');
    exit;
}

$pageTitle = 'ثبت درخواست فروش | همراه استوک';
$showSidebar = false;
$showTicker = false;
include __DIR__ . '/../header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_sell'])) {
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $specs = trim($_POST['specs'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($brand) || empty($model)) {
        $error = '❌ لطفاً برند و مدل لپ‌تاپ را وارد کنید.';
    } else {
        global $pdo;
        
        // ذخیره درخواست
        $stmt = $pdo->prepare("
            INSERT INTO user_requests 
            (user_id, request_type, brand, model, specs, price, description, status, created_at)
            VALUES (?, 'فروش لپ‌تاپ', ?, ?, ?, ?, ?, 'pending', NOW())
        ");
        $stmt->execute([$user['id'], $brand, $model, $specs, $price, $description]);
        $requestId = $pdo->lastInsertId();
        
        // پردازش آپلود عکس
        if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            $upload_dir = __DIR__ . '/../uploads/user-laptops/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION));
                    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                    if (in_array($ext, $allowed) && $_FILES['images']['size'][$key] <= 5 * 1024 * 1024) {
                        $new_name = $requestId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                        move_uploaded_file($tmp_name, $upload_dir . $new_name);
                    }
                }
            }
        }
        
        // ارسال پیامک اطلاع‌رسانی
        sendRequestNotification($user['phone'], 'فروش لپ‌تاپ', $requestId);
        
        $success = '✅ درخواست فروش شما با موفقیت ثبت شد. کارشناسان ما در اسرع وقت با شما تماس می‌گیرند.';
    }
}
?>

<style>
    .sell-wrapper {
        max-width: 700px;
        margin: 30px auto;
        padding: 0 20px;
    }
    .sell-card {
        background: white;
        border-radius: 24px;
        padding: 35px 40px;
        border: 1px solid #eef1f5;
    }
    .sell-card h2 {
        font-size: 24px;
        color: #1a252f;
        font-weight: 800;
        margin-bottom: 6px;
    }
    .sell-card p {
        color: #65676b;
        margin-bottom: 24px;
    }
    .form-group {
        margin-bottom: 16px;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        color: #2c3e50;
        font-size: 14px;
        margin-bottom: 4px;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #e4e6eb;
        border-radius: 12px;
        font-size: 14px;
        background: #fafbfc;
        transition: 0.2s;
        outline: none;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #a1002c;
        background: white;
    }
    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }
    .btn-submit {
        width: 100%;
        padding: 14px;
        background: #a1002c;
        color: white;
        border: none;
        border-radius: 14px;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }
    .btn-submit:hover {
        background: #c0392b;
    }
    .success-msg {
        background: rgba(39,174,96,0.08);
        border: 1px solid #27ae60;
        color: #27ae60;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 16px;
    }
    .error-msg {
        background: rgba(231,76,60,0.08);
        border: 1px solid #e74c3c;
        color: #e74c3c;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 16px;
    }
</style>

<div class="sell-wrapper">
    <div class="sell-card">
        <h2>📤 ثبت درخواست فروش لپ‌تاپ</h2>
        <p>اطلاعات لپ‌تاپ خود را وارد کنید تا کارشناسان ما با شما تماس بگیرند.</p>
        
        <?php if ($success): ?>
            <div class="success-msg"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>برند <span style="color:#e74c3c;">*</span></label>
                <input type="text" name="brand" placeholder="مثال: Dell, Lenovo, HP" required>
            </div>
            <div class="form-group">
                <label>مدل <span style="color:#e74c3c;">*</span></label>
                <input type="text" name="model" placeholder="مثال: Latitude E6440, ThinkPad X1" required>
            </div>
            <div class="form-group">
                <label>مشخصات فنی</label>
                <input type="text" name="specs" placeholder="مثال: Core i7, 16GB, 512GB SSD">
            </div>
            <div class="form-group">
                <label>قیمت مورد نظر (تومان)</label>
                <input type="number" name="price" placeholder="مثال: 25000000">
            </div>
            <div class="form-group">
                <label>توضیحات</label>
                <textarea name="description" placeholder="توضیحات تکمیلی، وضعیت دستگاه، مشکلات احتمالی..."></textarea>
            </div>
            <div class="form-group">
                <label>آپلود عکس (حداکثر ۵ فایل)</label>
                <input type="file" name="images[]" accept="image/*" multiple>
                <small style="color:#8d8d8d;font-size:12px;">فرمت‌های مجاز: jpg, png, webp | حداکثر ۵ مگابایت هر عکس</small>
            </div>
            <button type="submit" name="submit_sell" class="btn-submit">ثبت درخواست فروش</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>