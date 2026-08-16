// ================================================================
//  بارگذاری اطلاعات محصول
// ================================================================
const API_URL = 'proxy.php';
const productId = productIdGlobal;

function safeString(v) {
    return (v !== undefined && v !== null) ? String(v).trim() : '';
}

function isSpecialPrice(v) {
    return /^9{3,}$/.test(String(v).trim());
}

async function loadProductDetail() {
    const loading = document.getElementById('loadingState');
    const content = document.getElementById('detailContent');
    const error = document.getElementById('errorState');
    const errorMsg = document.getElementById('errorMessage');

    try {
        const res = await fetch(API_URL);
        if (!res.ok) throw new Error('خطا در دریافت اطلاعات');
        const allProducts = await res.json();

        // ===== رمزگشایی شناسه (رفع مشکل) =====
        const decodedId = decodeURIComponent(productId);
        console.log('🔍 شناسه درخواستی (رمزگشایی شده):', decodedId);

        // پیدا کردن محصول با شناسه
        const product = allProducts.find(p =>
            safeString(p['آیدی کالا'] || p['شماره'] || p['id']) === decodedId
        );

        if (!product) {
            console.error('❌ محصولی با این شناسه یافت نشد:', decodedId);
            console.log('📦 اولین محصول نمونه:', allProducts[0]);
            throw new Error('محصول مورد نظر یافت نشد.');
        }

        // رندر اطلاعات
        renderProduct(product);
        loading.style.display = 'none';
        content.style.display = 'block';

    } catch (e) {
        console.error(e);
        loading.style.display = 'none';
        error.style.display = 'block';
        errorMsg.textContent = e.message;
    }
}

// ===== بقیه توابع (renderProduct، changeMainImage، مودال و ...) بدون تغییر =====


    function renderProduct(p) {
        // ---- وضعیت (نو/استوک) از Grade ----
        const grade = safeString(p['Grade']);
        let statusText = 'استوک';
        let statusClass = '';
        if (['در حد نو', 'نو', 'A+++', 'A++', 'A+'].includes(grade)) {
            statusText = 'نو';
            statusClass = 'new';
        }

        // ---- قیمت (با نمایش دقیق) ----
        let priceText = 'تماس بگیرید';
        const rawPrice = p['مبلغ(تومان)'] || p['قیمت'];
        if (rawPrice) {
            const s = String(rawPrice).trim();
            if (!isSpecialPrice(s)) {
                const num = Number(s);
                if (!isNaN(num) && num > 0) {
                    priceText = num.toLocaleString('fa-IR');
                } else {
                    priceText = s;
                }
            }
        }

        // ---- عنوان ----
        const title = safeString(p['نشانه کالا برای تایتل'] ||
            `${p['برند'] || ''} ${p['مدل'] || ''}`.trim() || 'لپ‌تاپ');

        // ---- برند و مدل برای لینک اطلاعات بیشتر ----
        const brand = safeString(p['برند']);
        const model = safeString(p['مدل']);
        const searchQuery = encodeURIComponent(brand + ' ' + model);
        const laptopMediaUrl = 'https://laptopmedia.com/?s=' + searchQuery;

        // ===== تنظیم لینک اطلاعات بیشتر =====
        const linkElement = document.getElementById('laptopMediaLink');
        if (linkElement) {
            linkElement.href = laptopMediaUrl;
        }

        // ---- مشخصات ----
        const specs = {
            'برند': p['برند'],
            'مدل': p['مدل'],
            'پردازنده': p['سی پی یو'],
            'رم': p['رم'],
            'هارد': p['هارد'],
            'گرافیک': p['گرافیک'],
            'سلامت باتری': p['سلامت باتری'],
            'اندازه صفحه': p['اینچ'] ? p['اینچ'] + ' اینچ' : ''
        };
        // حذف موارد خالی
        const specEntries = Object.entries(specs).filter(([_, v]) => v);

        // ---- تصاویر ----
        const mainImg = safeString(p['تصویر بند انگشتی']);
        const galleryRaw = safeString(p['تصویرهای گالری فروشگاه از ۱ تا ۳']);
        let galleryImages = [];
        if (galleryRaw) {
            galleryImages = galleryRaw.split(/[,;\n]+/).map(s => s.trim()).filter(s => s.startsWith('http'));
        }
        if (mainImg.startsWith('http') && !galleryImages.includes(mainImg)) {
            galleryImages.unshift(mainImg);
        }
        if (galleryImages.length === 0) galleryImages = [''];

        // ---- گارانتی و توضیحات ----
        const desc = safeString(p['توضیحات']);
        const guarantee = desc.includes('گارانتی') ? '✅ گارانتی دارد' : '🛡️ مهلت تست';

        // ---- نمایش ----
        document.getElementById('productTitle').textContent = title;

        const statusEl = document.getElementById('productStatus');
        statusEl.textContent = statusText;
        statusEl.className = 'detail-status' + (statusClass ? ' ' + statusClass : '');

        // نمایش قیمت
        const priceEl = document.getElementById('productPrice');
        if (priceText === 'تماس بگیرید') {
            priceEl.innerHTML = 'تماس بگیرید';
        } else {
            priceEl.innerHTML = priceText + ' <small>تومان</small>';
        }

        // مشخصات
        const specsContainer = document.getElementById('specsContainer');
        specsContainer.innerHTML = '';
        specEntries.forEach(([label, value]) => {
            const row = document.createElement('div');
            row.className = 'spec-row';
            row.innerHTML = `<span class="spec-label">${label}</span><span class="spec-value">${value}</span>`;
            specsContainer.appendChild(row);
        });

        // گارانتی
        document.getElementById('guaranteeContainer').querySelector('span').textContent = guarantee;

        // توضیحات
        const descContainer = document.getElementById('descriptionContainer');
        if (desc) {
            descContainer.textContent = desc;
            descContainer.style.display = 'block';
        } else {
            descContainer.style.display = 'none';
        }

        // تصویر اصلی
        const mainContainer = document.getElementById('mainImageContainer');
        if (galleryImages[0] && galleryImages[0].startsWith('http')) {
            mainContainer.innerHTML = `<img src="${galleryImages[0]}" alt="${title}" id="mainImage">`;
        } else {
            mainContainer.innerHTML = `<i class="fas fa-laptop"></i>`;
        }

        // تام‌نیل‌ها
        const thumbsContainer = document.getElementById('thumbnailsContainer');
        thumbsContainer.innerHTML = '';
        galleryImages.forEach((url, index) => {
            if (!url) return;
            const img = document.createElement('img');
            img.src = url;
            img.alt = 'تصویر ' + (index + 1);
            img.className = index === 0 ? 'active' : '';
            img.onclick = function() {
                changeMainImage(this);
            };
            thumbsContainer.appendChild(img);
        });
    }

    function changeMainImage(el) {
        const src = el.getAttribute('src');
        if (!src) return;
        const mainContainer = document.getElementById('mainImageContainer');
        const existingImg = mainContainer.querySelector('img');
        if (existingImg) {
            existingImg.setAttribute('src', src);
        } else {
            mainContainer.innerHTML = `<img src="${src}" alt="تصویر اصلی" id="mainImage">`;
        }
        document.querySelectorAll('.thumbnails img').forEach(img => img.classList.remove('active'));
        el.classList.add('active');
    }

    // ================================================================
    //  مودال تماس با کارشناس
    // ================================================================
    function openContactExpert() {
        document.getElementById('contactExpertModal').classList.add('show');
        document.getElementById('expertResult').style.display = 'none';
        document.getElementById('expertPhone').value = '';
        document.getElementById('expertSendBtn').disabled = false;
        document.getElementById('expertSendBtn').innerHTML = '<i class="fas fa-paper-plane"></i> ارسال درخواست';
    }

    function closeContactExpert() {
        document.getElementById('contactExpertModal').classList.remove('show');
    }

    async function sendExpertRequest() {
        const phone = document.getElementById('expertPhone').value.trim();
        const resultDiv = document.getElementById('expertResult');
        const sendBtn = document.getElementById('expertSendBtn');

        if (!phone.match(/^09[0-9]{9}$/)) {
            resultDiv.style.display = 'block';
            resultDiv.className = 'result-msg error';
            resultDiv.textContent = '❌ شماره موبایل نامعتبر است.';
            return;
        }

        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> در حال ارسال...';
        resultDiv.style.display = 'none';

        try {
            const res = await fetch('/api/contact-expert.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    phone: phone,
                    product_id: productId,
                    product_title: document.getElementById('productTitle').textContent
                })
            });
            const data = await res.json();

            resultDiv.style.display = 'block';
            if (data.success) {
                resultDiv.className = 'result-msg success';
                resultDiv.textContent = '✅ ' + data.message;
                document.getElementById('expertPhone').value = '';
                sendBtn.innerHTML = '<i class="fas fa-check"></i> ارسال شد';
            } else {
                resultDiv.className = 'result-msg error';
                resultDiv.textContent = '❌ ' + (data.message || 'خطا در ارسال درخواست');
                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> ارسال درخواست';
            }
        } catch (e) {
            resultDiv.style.display = 'block';
            resultDiv.className = 'result-msg error';
            resultDiv.textContent = '❌ خطا در ارتباط با سرور.';
            sendBtn.disabled = false;
            sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> ارسال درخواست';
        }
    }

    // بستن مودال با کلیک روی پس‌زمینه
    document.getElementById('contactExpertModal').addEventListener('click', function(e) {
        if (e.target === this) closeContactExpert();
    });

    // ================================================================
    //  اجرا
    // ================================================================
    document.addEventListener('DOMContentLoaded', loadProductDetail);