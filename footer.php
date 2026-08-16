</main>
</div>

<footer class="main-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>🧑‍💻 همراه استوک</h4>
                <p>مرجع تخصصی خرید و فروش لپ‌تاپ‌های نو و استوک با گارانتی و مهلت تست</p>
                <div class="footer-contact">
                    <span><i class="fas fa-phone"></i> 02188902160</span>
                    <span><i class="fas fa-mobile-alt"></i> 09126312156</span>
                    <span><i class="fas fa-envelope"></i> support@hamrahstock.com</span>
                </div>
            </div>
            <div class="footer-col">
                <h4>دسترسی سریع</h4>
                <ul>
                    <li><a href="https://hamrahstock.com/index.php">صفحه اصلی</a></li>
                    <li><a href="https://hamrahstock.com/index.php?page=shop">همه محصولات</a></li>
                    <li><a href="magazine.php">مجله استوک</a></li>
                    <li><a href="contact.php">تماس با ما</a></li>
                    <li><a href="request.php"><i class="fas fa-paper-plane" style="color:#a1002c;"></i> ثبت درخواست</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="dashboard/index.php"><i class="fas fa-user"></i> پنل کاربری</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-col">
                <h4>راهنمای خرید</h4>
                <ul>
                    <li><a href="magazine.php#article3">راهنمای خرید لپ‌تاپ استوک</a></li>
                    <li><a href="magazine.php#article5">درگاه‌های ارتباطی</a></li>
                    <li><a href="magazine.php#article2">تکامل لپ‌تاپ‌های HP</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>نمادهای اعتماد</h4>
                <div class="footer-trust">
                    <a referrerpolicy="origin" target="_blank" href="https://trustseal.enamad.ir/?id=607068&Code=rAzixAkpRhjHOKYwxeeQrUlI1FyTkApk">
                        <img referrerpolicy="origin" src="https://trustseal.enamad.ir/logo.aspx?id=607068&Code=rAzixAkpRhjHOKYwxeeQrUlI1FyTkApk" alt="اینماد" style="height:50px;">
                    </a>
                    <img src="img/samanadehi-logo.png" alt="ساماندهی" style="height:45px;">
                    <a href="https://torob.com" target="_blank">
                        <img src="img/torob-logo.png" alt="ترب" style="height:45px;">
                    </a>
					<a href='https://emalls.ir/Shop/62926/' target='_blank'><img width='75' height='112' style='margin:3px;' alt='نشان اعتباری ایمالز' referrerpolicy='origin' 							src='https://service.emalls.ir/neshan?id=62926' />
					</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            © 2026 همراه استوک - تمامی حقوق محفوظ است
        </div>
    </div>
</footer>

<script src="js/scripts.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetchProducts();
});
</script>

</body>
</html>