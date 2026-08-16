<?php
$pageTitle = 'همراه استوک | خرید و فروش لپ‌تاپ نو و استوک';
$showTicker = true;
$showSidebar = false;
include './header.php';

// بعد از include 'header.php';
if (isset($_GET['welcome'])) {
    echo '<div style="background:#e8f5e9;padding:15px 20px;border-radius:12px;margin-bottom:20px;color:#27ae60;text-align:center;font-weight:600;border:1px solid #27ae60;">
        ✅ عضویت شما با موفقیت تأیید شد. خوش آمدید! 
        <a href="./dashboard/index.php" style="color:#a1002c;font-weight:700;">ورود به پنل کاربری</a>
    </div>';
}

?>

<!-- ================================================================ -->
<!-- ===== بخش ۱: سه کارت بالایی ===== -->
<!-- ================================================================ -->
<section class="top-cards">
    <div class="container">
        <div class="top-cards-grid">
            <div class="top-card">
                <div class="top-card-icon"><i class="fas fa-hand-holding-usd"></i></div>
                <h3>خرید لپ‌تاپ‌های کارکرده شما</h3>
                <p>لپ‌تاپ خود را با بهترین قیمت به ما بفروشید.</p>
                <div class="top-card-phone"><i class="fas fa-phone"></i> 0912-631-2156</div>
                <a href="request.php" class="top-card-btn">ثبت درخواست فروش</a>
            </div>
            <div class="top-card">
                <div class="top-card-icon"><i class="fas fa-microchip"></i></div>
                <h3>درخواست قطعات لپ‌تاپ</h3>
                <div class="parts-tags">
                    <span>HDD</span>
                    <span>RAM</span>
                    <span>SSD</span>
                    <span>سایر قطعات</span>
                    <span>لپ‌تاپ</span>
                </div>
                <a href="request.php" class="top-card-btn">ثبت درخواست قطعه</a>
            </div>
            <div class="top-card">
                <div class="top-card-icon"><i class="fas fa-headset"></i></div>
                <h3>مشاوره رایگان</h3>
                <p>خرید، تعمیرات و ارتقا لپ‌تاپ</p>
                <a href="request.php" class="top-card-btn primary">درخواست تماس با کارشناسان</a>
            </div>
        </div>
    </div>
</section>

<!-- ================================================================ -->
<!-- ===== بخش ۲: محصولات با فیلتر سمت راست ===== -->
<!-- ================================================================ -->
<section class="products-section">
    <div class="container">
        <div class="section-header">
            <h2></h2>
            <a href="index.php?page=shop" class="view-all">مشاهده همه <i class="fas fa-arrow-left"></i></a>
        </div>
        <div class="products-layout">
            <!-- فیلتر سمت راست -->
            <aside class="filter-sidebar">
                <div class="filter-widget">
			       <h4><i class="fas fa-filter"></i> فیلترها</h4>
                    	     <button class="filter-reset" onclick="resetFilters()">حذف همه فیلترها</button>
					 <div class="line-slicer"></div>
             
                    <div class="filter-group">
                        <label style="font-size:17px"><i class="fab fa-houzz" style="color:#418441;"></i> برند </label>
                        <div class="filter-options" id="brandFilter">
                            <label><input type="radio" name="brand" value="all" checked data-filter="brand"> همه</label>
                            <label><input type="radio" name="brand" value="Dell" data-filter="brand">دل</label>
                            <label><input type="radio" name="brand" value="Lenovo" data-filter="brand">لنوو</label>
                            <label><input type="radio" name="brand" value="HP" data-filter="brand">اچ‌پی</label>
                            <label><input type="radio" name="brand" value="Asus" data-filter="brand">ایسوس</label>
                            <label><input type="radio" name="brand" value="Acer" data-filter="brand">ایسر</label>
                            <label><input type="radio" name="brand" value="Sony" data-filter="brand"> سونی</label>
                            <label><input type="radio" name="brand" value="MSI" data-filter="brand"> ام‌اس‌آی</label>
                        </div>
                    </div>
	 <div class="line-slicer"></div>
                    <div class="filter-group">
                        <label style="font-size:17px"><i class="fas fa-chart-line"></i> رده کاربرد</label>
                        <div class="filter-options" id="categoryFilter">
                            <label><input type="radio" name="category" value="all" checked data-filter="category"> همه</label>
                            <label><input type="radio" name="category" value="صنعتی" data-filter="category"> صنعتی</label>
                            <label><input type="radio" name="category" value="مهندسی" data-filter="category"> مهندسی</label>
                            <label><input type="radio" name="category" value="خانگی" data-filter="category"> خانگی</label>
                            <label><input type="radio" name="category" value="گیمینگ" data-filter="category"> گیمینگ</label>
                            <label><input type="radio" name="category" value="صنعتی, مهندسی" data-filter="category"> صنعتی و مهندسی</label>
                            <label><input type="radio" name="category" value="مهندسی, صنعتی" data-filter="category"> مهندسی و صنعتی</label>
                        </div>
                    </div>
	 <div class="line-slicer"></div>
                    <div class="filter-group">
                        <label style="font-size:17px"><i class="fas fa-qrcode"></i>کیفیت ظاهر</label>
                        <div class="filter-options" id="gradeFilter">
                            <label><input type="radio" name="grade" value="all" checked data-filter="grade"> همه</label>
                            <label><input type="radio" name="grade" value="A+++" data-filter="grade"> A+++</label>
                            <label><input type="radio" name="grade" value="A++" data-filter="grade"> A++</label>
                            <label><input type="radio" name="grade" value="A+" data-filter="grade"> A+</label>
                            <label><input type="radio" name="grade" value="A" data-filter="grade"> A</label>
                            <label><input type="radio" name="grade" value="B+" data-filter="grade"> B+</label>
                            <label><input type="radio" name="grade" value="B" data-filter="grade"> B</label>
                            <label><input type="radio" name="grade" value="C" data-filter="grade"> C</label>
                        </div>
                    </div>

               
                </div>
            </aside>

            <!-- لیست محصولات -->
            <div class="products-list">
                <div class="products-grid" id="productsGrid">
                    <div class="loading"><i class="fas fa-spinner fa-pulse"></i> در حال بارگذاری محصولات...</div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="js/scripts.js"></script>
<script>
// ===== ریست فیلترها =====
function resetFilters() {
    document.querySelectorAll('.filter-options input').forEach(el => {
        if (el.value === 'all') el.checked = true;
        else el.checked = false;
    });
    applyFilters();
}

// ================================================================
//  تنظیم رویدادهای فیلتر
// ================================================================
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.filter-options input[type="radio"]').forEach(el => {
        el.addEventListener('change', function() {
            console.log('تغییر فیلتر:', this.name, this.value);
            applyFilters();
        });
    });
    
    loadProducts();
});

window.applyFilters = applyFilters;
window.resetFilters = resetFilters;
</script>

<?php include './footer.php'; ?>