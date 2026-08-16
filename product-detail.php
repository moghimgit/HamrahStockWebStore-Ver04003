<?php
$pageTitle = 'جزئیات محصول | همراه استوک';
$showSidebar = false;
$showTicker = false;
include 'header.php';

// دریافت شناسه محصول از URL
$productId = $_GET['id'] ?? '';
if (empty($productId)) {
    echo '<div style="text-align:center;padding:60px 20px;color:#e74c3c;">شناسه محصول مشخص نشده است.</div>';
    include 'footer.php';
    exit;
}
?>



<div class="detail-wrapper">
    <div class="detail-card" id="detailCard">
        <!-- لودینگ -->
        <div class="loading-state" id="loadingState">
            <i class="fas fa-spinner fa-pulse"></i>
            در حال بارگذاری اطلاعات محصول...
        </div>

        <!-- محتوای اصلی (ابتدا مخفی) -->
        <div id="detailContent" style="display:none;">
            <div class="detail-grid">
                <!-- ===== گالری تصاویر ===== -->
                <div class="detail-gallery">
                    <div class="main-image" id="mainImageContainer">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <div class="thumbnails" id="thumbnailsContainer"></div>
                </div>

                <!-- ===== اطلاعات محصول ===== -->
                <div class="detail-info">
                    <h1 class="detail-title" id="productTitle"></h1>
                    <span class="detail-status" id="productStatus"></span>
                    <div class="detail-price" id="productPrice"></div>

                    <div class="detail-specs" id="specsContainer"></div>

                    <div class="detail-guarantee" id="guaranteeContainer">
                        <i class="fas fa-shield-alt"></i>
                        <span>گارانتی و مهلت تست</span>
                    </div>

                    <div class="detail-description" id="descriptionContainer"></div>

                    <div class="detail-actions">
                        <a href="tel:02188902160" class="btn btn-success">
                            <i class="fas fa-phone-alt"></i> تماس مستقیم
                        </a>
                        <a href="https://wa.me/989126312156" target="_blank" class="btn btn-primary">
                            <i class="fab fa-whatsapp"></i> واتساپ
                        </a>
                        <button class="btn btn-expert" onclick="openContactExpert()">
                            <i class="fas fa-headset"></i> تماس با کارشناس
                        </button>
                        <!-- ===== لینک اطلاعات بیشتر (جدید) ===== -->
                        <a href="#" id="laptopMediaLink" target="_blank" class="btn btn-info">
                            <i class="fas fa-external-link-alt"></i> اطلاعات بیشتر
                        </a>
                        <a href="index.php" class="btn btn-outline">
                            <i class="fas fa-arrow-right"></i> بازگشت
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- خطا -->
        <div class="error-state" id="errorState" style="display:none;">
            <i class="fas fa-exclamation-triangle"></i>
            <p id="errorMessage">خطا در دریافت اطلاعات محصول</p>
            <a href="index.php" class="btn btn-outline" style="margin-top:16px;">بازگشت به صفحه اصلی</a>
        </div>
    </div>
</div>

<!-- ===== مودال تماس با کارشناس ===== -->
<div class="contact-expert-modal" id="contactExpertModal">
    <div class="modal-box">
        <div class="modal-icon"><i class="fas fa-headset"></i></div>
        <h3>📞 تماس با کارشناس</h3>
        <p>شماره موبایل خود را وارد کنید تا کارشناسان ما در اسرع وقت با شما تماس بگیرند.</p>
        <input type="tel" id="expertPhone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" dir="ltr" maxlength="11">
        <button class="btn-send" id="expertSendBtn" onclick="sendExpertRequest()">
            <i class="fas fa-paper-plane"></i> ارسال درخواست
        </button>
        <span class="btn-close" onclick="closeContactExpert()">بستن</span>
        <div id="expertResult" class="result-msg" style="display:none;"></div>
    </div>
</div>
<script>
    var productIdGlobal = <?php echo json_encode($productId); ?>;
</script>
<script src="js/products-scripts.js"></script>

<?php include 'footer.php'; ?>