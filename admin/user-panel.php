<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1); // در محیط لایو حتماً این دو خط را حذف کنید

include '../config/database.php';
include '../header.php';

// نمایش پیام موفقیت بعد از رفرش
if (isset($_SESSION['panel_success'])) {
    echo '<div class="container mt-3" dir="rtl">
            <div class="alert alert-success text-center shadow-sm" style="border-radius: 8px;">
                ' . $_SESSION['panel_success'] . '
            </div>
          </div>';
    unset($_SESSION['panel_success']); // پیام را پاک می‌کنیم تا دفعه بعد نمایش داده نشود
}

// دریافت موبایل از سشن
$mobile = $_SESSION['user_phone'] ?? null;

if (!$mobile) {
    echo '<div style="text-align:center; padding:40px;">لطفاً ابتدا <a href="../login.php">وارد شوید</a>.</div>';
    exit();
}

// دریافت اطلاعات فعلی کاربر برای پر کردن فرم ادیت
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE mobile = ?");
    $stmt->execute([$mobile]);
    $userInfo = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $userInfo = []; // اگر خطا داشت آرایه خالی باشد
    error_log("خطای دیتابیس در user-panel: " . $e->getMessage()); // خطا به لاگ سرور می‌رود
}
?>

<!-- استایل‌های اختصاصی برای پنل -->
<link rel="stylesheet" href="../css/style.css">
<style>
    body { background-color: #f8f9fa; }
    .panel-card { border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: none; }
</style>

<div class="container mt-4" dir="rtl">
    
    <!-- منوی ناوبری -->
    <div class="card panel-card mb-4">
        <div class="card-body p-3 d-flex justify-content-between align-items-center">
            <span class="fs-5 fw-bold text-secondary">خوش آمدید، <?php echo htmlspecialchars($mobile); ?></span>
            <div>
                <a href="#requests" class="btn btn-sm btn-outline-primary mx-1">درخواست‌های من</a>
                <a href="#profile" class="btn btn-sm btn-outline-success mx-1">پروفایل</a>
                <a href="../HamrahAuth/logout.php" class="btn btn-sm btn-outline-danger mx-1">خروج</a>
            </div>
        </div>
    </div>

    <!-- بخش درخواست‌ها (با مدیریت خطای امنیتی) -->
    <div id="requests" class="card panel-card mb-5">
        <div class="card-header bg-primary text-white">لیست درخواست‌های من</div>
        <div class="card-body">
            <?php
            try {
                $stmt = $pdo->prepare("SELECT * FROM requests WHERE mobile = ? ORDER BY id DESC");
                $stmt->execute([$mobile]);
                $requests = $stmt->fetchAll();

                if (empty($requests)) {
                    echo '<div class="alert alert-warning text-center">شما هنوز هیچ درخواستی ثبت نکرده‌اید.</div>';
                } else {
            ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>موضوع</th>
                            <th>تاریخ</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($requests as $row): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td>
                                <?php 
                                $status = $row['status'];
                                if($status == 'approved') echo '<span class="badge bg-success">تایید شده</span>';
                                elseif($status == 'pending') echo '<span class="badge bg-warning text-dark">منتظر بررسی</span>';
                                elseif($status == 'incomplete') echo '<span class="badge bg-danger">اطلاعات ناقص</span>';
                                elseif($status == 'payment') echo '<span class="badge bg-primary">لینک پرداخت</span>';
                                else echo '<span class="badge bg-secondary">نامشخص</span>';
                                ?>
                            </td>
                            <td>
                                <?php if($status == 'payment'): ?>
                                    <a href="payment.php?request_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">پرداخت</a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php 
                }
            } catch (PDOException $e) {
                // نمایش پیام عمومی و ایمن برای کاربر (نه خطای SQLSTATE)
                echo '<div class="alert alert-danger text-center">سیستم در حال حاضر قادر به نمایش درخواست‌ها نیست. لطفاً بعداً تلاش کنید.</div>';
                error_log("خطای دیتابیس در درخواست‌ها: " . $e->getMessage());
            }
            ?>
        </div>
    </div>

    <!-- بخش پروفایل (فرم با استایل مرتب و فیلدهای پر شده) -->
    <div id="profile" class="card panel-card">
        <div class="card-header bg-success text-white">تکمیل و ویرایش اطلاعات پروفایل</div>
        <div class="card-body">
            <form action="update-profile.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="mobile" value="<?php echo $_SESSION['user_phone']; ?>">
                
                <div class="row mb-3">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label fw-bold">عکس پروفایل</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                        <div class="form-text">فقط فرمت‌های PNG, JPG</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">نام</label>
                        <input type="text" name="firstname" class="form-control" value="<?php echo htmlspecialchars($userInfo['firstname'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">نام خانوادگی</label>
                        <input type="text" name="lastname" class="form-control" value="<?php echo htmlspecialchars($userInfo['lastname'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-bold">کد ملی</label>
                        <input type="text" name="national_code" class="form-control" value="<?php echo htmlspecialchars($userInfo['national_code'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">ایمیل (اختیاری)</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($userInfo['email'] ?? ''); ?>">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-bold">شماره موبایل (غیرقابل تغییر)</label>
                        <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($_SESSION['user_phone']); ?>" disabled>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">آدرس کامل</label>
                    <textarea name="address" class="form-control" rows="3"><?php echo htmlspecialchars($userInfo['address'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-success w-100 py-2">ذخیره تغییرات پروفایل</button>
            </form>
        </div>
    </div>
</div>