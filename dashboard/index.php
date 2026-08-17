<?php
// dashboard/index.php
session_start();

require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_logged_in'])) {
    header('Location: /HamrahAuth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'کاربر';
$user_mobile = $_SESSION['user_mobile'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';

// دریافت درخواست‌های کاربر
$stmt = $pdo->prepare("
    SELECT id, request_type, brand, model, status, created_at
    FROM user_requests
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'پنل کاربری | همراه استوک';
$showSidebar = false;
$showTicker = false;
include '../header.php';
?>

<style>
    .dashboard-wrapper { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
    .dashboard-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
    .dashboard-header h1 { font-size: 26px; color: #1a252f; font-weight: 800; }
    .dashboard-header .user-info { font-size: 14px; color: #65676b; }
    .dashboard-header .user-info strong { color: #1a252f; }
    .section-title { font-size: 20px; font-weight: 700; color: #1a252f; margin: 30px 0 16px; }
    .requests-table { background: white; border-radius: 16px; border: 1px solid #eef1f5; overflow-x: auto; }
    .requests-table table { width: 100%; border-collapse: collapse; min-width: 650px; }
    .requests-table th { background: #f8f9fa; padding: 12px 16px; text-align: right; font-weight: 600; color: #2c3e50; font-size: 14px; }
    .requests-table td { padding: 12px 16px; border-top: 1px solid #eef1f5; font-size: 14px; color: #2c3e50; vertical-align: middle; }
    .status-badge { display: inline-block; padding: 2px 14px; border-radius: 30px; font-size: 12px; font-weight: 600; }
    .status-pending { background: #fef9e7; color: #b7950b; }
    .status-processing { background: #d6eaf8; color: #2980b9; }
    .status-done { background: #e8f5e9; color: #27ae60; }
    .status-rejected { background: #fdecea; color: #e74c3c; }
    .status-canceled { background: #f0f0f0; color: #7f8c8d; }
    .empty-state { text-align: center; padding: 40px 20px; color: #8d8d8d; }
    .empty-state i { font-size: 48px; color: #b0b8c5; display: block; margin-bottom: 12px; }
    .quick-actions { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 24px; }
    .quick-actions a { padding: 10px 24px; border-radius: 30px; text-decoration: none; font-weight: 600; font-size: 14px; transition: 0.2s; }
    .quick-actions .btn-primary { background: #a1002c; color: white; }
    .quick-actions .btn-primary:hover { background: #c0392b; }
    .quick-actions .btn-secondary { background: #2c3e50; color: white; }
    .quick-actions .btn-secondary:hover { background: #1a252f; }
    .btn-cancel { padding: 4px 14px; border-radius: 20px; border: none; font-size: 12px; font-weight: 600; cursor: pointer; transition: 0.2s; background: #e74c3c; color: white; text-decoration: none; display: inline-block; }
    .btn-cancel:hover { background: #c0392b; }
    .btn-cancel.disabled { background: #bdc3c7; cursor: not-allowed; }
    .canceled-label { color: #7f8c8d; font-size: 13px; }
</style>

<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <div>
            <h1>👋 پنل کاربری</h1>
            <div class="user-info">
                <strong><?= htmlspecialchars($user_name) ?></strong>
                <span style="color:#8d8d8d;">|</span>
                <span><?= htmlspecialchars($user_mobile) ?></span>
                <?php if (!empty($user_email)): ?>
                    <span style="color:#8d8d8d;">|</span>
                    <span><?= htmlspecialchars($user_email) ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div>
            <a href="/HamrahAuth/logout.php" style="color:#e74c3c;text-decoration:none;font-weight:600;">خروج</a>
        </div>
    </div>

    <div class="quick-actions">
        <a href="/request.php" class="btn-primary"><i class="fas fa-paper-plane"></i> ثبت درخواست جدید</a>
        <a href="profile.php" class="btn-secondary"><i class="fas fa-user-edit"></i> ویرایش پروفایل</a>
    </div>

    <div class="section-title">📋 درخواست‌های من</div>
    <div class="requests-table">
        <?php if (empty($requests)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>هنوز هیچ درخواستی ثبت نکرده‌اید.</p>
                <a href="/request.php" class="btn-primary" style="display:inline-block;padding:10px 24px;border-radius:30px;text-decoration:none;color:white;background:#a1002c;margin-top:12px;">ثبت درخواست جدید</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>نوع</th>
                        <th>برند</th>
                        <th>مدل</th>
                        <th>وضعیت</th>
                        <th>تاریخ</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $req): ?>
                    <tr>
                        <td>#<?= $req['id'] ?></td>
                        <td><?= htmlspecialchars($req['request_type']) ?></td>
                        <td><?= htmlspecialchars($req['brand'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($req['model'] ?? '-') ?></td>
                        <td>
                            <?php
                            $labels = [
                                'pending' => 'در انتظار',
                                'processing' => 'در حال بررسی',
                                'done' => 'تکمیل',
                                'rejected' => 'رد شده',
                                'canceled' => 'لغو شده توسط کاربر'
                            ];
                            $classes = [
                                'pending' => 'status-pending',
                                'processing' => 'status-processing',
                                'done' => 'status-done',
                                'rejected' => 'status-rejected',
                                'canceled' => 'status-canceled'
                            ];
                            ?>
                            <span class="status-badge <?= $classes[$req['status']] ?? 'status-pending' ?>">
                                <?= $labels[$req['status']] ?? $req['status'] ?>
                            </span>
                        </td>
                        <td><?= date('Y/m/d H:i', strtotime($req['created_at'])) ?></td>
                        <td>
                            <?php if ($req['status'] === 'pending' || $req['status'] === 'processing'): ?>
                                <a href="cancel-request.php?id=<?= $req['id'] ?>" 
                                   class="btn-cancel" 
                                   onclick="return confirm('آیا مطمئن هستید که می‌خواهید این درخواست را لغو کنید؟')">
                                   لغو درخواست
                                </a>
                            <?php elseif ($req['status'] === 'canceled'): ?>
                                <span class="canceled-label">لغو شده</span>
                            <?php else: ?>
                                <span class="canceled-label">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include '../footer.php'; ?>