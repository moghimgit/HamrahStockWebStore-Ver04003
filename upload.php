<?php
$pageTitle = 'آپلود تصویر | همراه استوک';
include 'header.php';
?>

<!-- ===== محتوای اختصاصی صفحه آپلود ===== -->
<div class="upload-wrapper" style="max-width:550px;margin:0 auto;padding:20px 0;">
    <div class="upload-card" style="background:white;border-radius:30px;padding:30px 25px;box-shadow:0 10px 40px rgba(0,0,0,0.08);">
        <div style="text-align:center;font-size:60px;color:#f39c12;margin-bottom:10px;">
            <i class="fas fa-cloud-upload-alt"></i>
        </div>

        <?php if (!isset($_SESSION['username'])): ?>
            <h2 style="text-align:center;color:#2c3e50;">ورود به پنل آپلود</h2>
            <p style="text-align:center;color:#7f8c8d;margin-bottom:20px;">برای آپلود تصویر، وارد شوید.</p>
            <form method="POST">
                <div class="form-group">
                    <label>نام کاربری</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>رمز عبور</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary" style="width:100%;">ورود</button>
                <?php if (isset($loginError)): ?>
                    <div class="error"><?= $loginError ?></div>
                <?php endif; ?>
            </form>
        <?php else: ?>
            <h2 style="text-align:center;color:#2c3e50;">آپلود تصویر</h2>
            <p style="text-align:center;color:#7f8c8d;margin-bottom:15px;">فایل را انتخاب کنید تا لینک مستقیم دریافت کنید.</p>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="drop-zone" style="border:2px dashed #dce1e8;border-radius:16px;padding:25px;text-align:center;cursor:pointer;background:#fafbfc;">
                    <i class="fas fa-image" style="font-size:40px;color:#bdc3c7;"></i>
                    <div>تصویر را بکشید و رها کنید</div>
                    <small style="color:#95a5a6;">یا کلیک کنید (png, jpg, jpeg, svg - max 10MB)</small>
                    <input type="file" name="image" accept=".png,.jpg,.jpeg,.svg" style="display:block;margin:10px auto;width:100%;">
                </div>
                <button type="submit" name="upload" class="btn btn-success" style="width:100%;margin-top:15px;">آپلود</button>
            </form>

            <?php if (isset($uploadError)): ?>
                <div class="error"><?= $uploadError ?></div>
            <?php endif; ?>
            <?php if (isset($uploadResult)): ?>
                <div class="result-box" style="margin-top:20px;background:#f8f9fa;border-radius:16px;padding:16px;">
                    <div style="font-size:13px;color:#7f8c8d;">🔗 لینک مستقیم (قابل استفاده در شیت):</div>
                    <div style="background:white;padding:10px 14px;border-radius:10px;border:1px solid #e4e6eb;display:flex;gap:8px;align-items:center;">
                        <input type="text" value="<?= htmlspecialchars($uploadResult['url']) ?>" readonly style="flex:1;border:none;outline:none;font-size:13px;direction:ltr;">
                        <button onclick="navigator.clipboard.writeText(this.previousElementSibling.value);alert('کپی شد!')" style="background:#f39c12;color:white;border:none;padding:4px 12px;border-radius:8px;cursor:pointer;">کپی</button>
                    </div>
                    <div style="text-align:center;margin-top:10px;">
                        <img src="<?= htmlspecialchars($uploadResult['url']) ?>" style="max-width:100%;max-height:200px;border-radius:12px;border:1px solid #e4e6eb;">
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php
// پردازش لاگین و آپلود (همان کد قبلی)
if (isset($_POST['login'])) {
    $username = basename($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $iniFile = __DIR__ . '/users/' . $username . '.ini';
    if (file_exists($iniFile) && trim(file_get_contents($iniFile)) === $password) {
        $_SESSION['username'] = $username;
        header('Location: upload.php');
        exit;
    } else {
        $loginError = '❌ نام کاربری یا رمز عبور اشتباه است.';
    }
}
if (isset($_POST['upload']) && isset($_SESSION['username'])) {
    // ... کد آپلود همانند قبل ...
}
include 'footer.php';
?>