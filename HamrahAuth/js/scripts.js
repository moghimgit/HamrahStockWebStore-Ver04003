
// ================================================================
//  بارگذاری تیکر مقالات
// ================================================================
(function() {
    const tickerContainer = document.getElementById('magazineTicker');
    if (!tickerContainer) return;

    const articles = [
        { title: 'مک‌بوک اولترا: نسل جدید لپ‌تاپ‌های حرفه‌ای اپل', link: 'magazine.php#article4' },
        { title: 'اهمیت درگاه‌های ارتباطی در وسایل الکترونیک', link: 'magazine.php#article5' },
        { title: 'راهنمای جامع خرید لپ‌تاپ استوک در ایران', link: 'magazine.php#article3' },
        { title: 'از یک گاراژ کوچک تا امپراتوری فناوری؛ داستان شکل‌گیری اچ‌پی', link: 'magazine.php#article1' },
        { title: 'مسیر تکامل لپ‌تاپ‌های HP؛ از OmniBook تا Spectre', link: 'magazine.php#article2' }
    ];

    let html = `<div class="ticker-slide">`;
    articles.forEach((item, index) => {
        html += `<a href="${item.link}" target="_blank">${item.title}</a>`;
        if (index < articles.length - 1) {
            html += `<span class="ticker-sep">•</span>`;
        }
    });
    articles.forEach((item, index) => {
        html += `<a href="${item.link}" target="_blank">${item.title}</a>`;
        if (index < articles.length - 1) {
            html += `<span class="ticker-sep">•</span>`;
        }
    });
    html += `</div>`;
    tickerContainer.innerHTML = html;
})();

// ================================================================
//  بارگذاری محصولات با فیلترها (اصلاح شده با کلیدهای درست)
// ================================================================
const API_URL = 'https://script.google.com/macros/s/AKfycbwjPv3CUn6XwT5YsKFGg1MS3NoBNSoZl1EOeEQQdzejf89KZQmbucmKpEs9MJGxBOBNxw/exec';
let allProducts = [];

function safeString(v) { 
    return (v !== undefined && v !== null) ? String(v).trim() : ''; 
}

function isSpecialPrice(v) { 
    return /^9{3,}$/.test(String(v).trim()); 
}

// ===== بارگذاری محصولات =====
async function loadProducts() {
    try {
        const res = await fetch(API_URL);
        if (!res.ok) throw new Error('خطا در دریافت');
        allProducts = await res.json();
        console.log('تعداد کل محصولات:', allProducts.length);
        console.log('نمونه محصول:', allProducts[0]);
        applyFilters();
    } catch(e) {
        const grid = document.getElementById('productsGrid');
        if (grid) grid.innerHTML = `<div class="no-result">خطا: ${e.message}</div>`;
        console.error(e);
    }
}

// ===== اعمال فیلترها (با کلیدهای درست) =====
function applyFilters() {
    // خواندن مقادیر انتخاب‌شده
    const brandRadio = document.querySelector('input[name="brand"]:checked');
    const categoryRadio = document.querySelector('input[name="category"]:checked');
    const gradeRadio = document.querySelector('input[name="grade"]:checked');
    
    const brand = brandRadio ? brandRadio.value : 'all';
    const category = categoryRadio ? categoryRadio.value : 'all';
    const grade = gradeRadio ? gradeRadio.value : 'all';

    console.log('فیلترهای انتخاب شده:', { brand, category, grade });

    let filtered = allProducts.filter(p => {
        let match = true;
        
        // فیلتر برند - استفاده از کلید صحیح 'برند'
        if (brand !== 'all') {
            const productBrand = safeString(p['برند']);
            match = match && (productBrand === brand);
        }
        
        // فیلتر دسته‌بندی - استفاده از کلید صحیح 'Category'
        if (category !== 'all') {
            const productCategory = safeString(p['Category']);
            match = match && (productCategory === category);
        }
        
        // فیلتر کیفیت - استفاده از کلید صحیح 'Grade'
        if (grade !== 'all') {
            const productGrade = safeString(p['Grade']);
            match = match && (productGrade === grade);
        }
        
        return match;
    });

    console.log('تعداد محصولات یافت شده:', filtered.length);
    renderProducts(filtered);
}

// ===== رندر محصولات =====
function renderProducts(products) {
    const grid = document.getElementById('productsGrid');
    if (!grid) return;
    
    if (!products || products.length === 0) {
        grid.innerHTML = '<div class="no-result">محصولی با این فیلترها یافت نشد</div>';
        return;
    }

    grid.innerHTML = '';
    products.forEach(p => {
        const card = document.createElement('div');
        card.className = 'product-card';
        
        // استفاده از کلیدهای صحیح
        const grade = safeString(p['Grade']);
        let status = 'استوک', cls = '';
        if (['در حد نو','A+++','A++','A+'].includes(grade)) { status = 'در حد نو'; cls = 'new'; }
        
        const cat = safeString(p['Category']);
        let catLabel = '', catCls = '';
        if (cat === 'صنعتی') { catLabel = 'صنعتی'; catCls = 'cat-industrial'; }
        else if (cat === 'مهندسی') { catLabel = 'مهندسی'; catCls = 'cat-engineering'; }
        else if (cat === 'خانگی') { catLabel = 'خانگی'; catCls = 'cat-home'; }
        else if (cat === 'گیمینگ') { catLabel = 'گیمینگ'; catCls = 'cat-gaming'; }

        let price = 'تماس بگیرید';
        const raw = p['مبلغ(تومان)'] || p['قیمت'];
        if (raw) {
            const s = String(raw).trim();
            if (!isSpecialPrice(s)) {
                const num = Number(s);
                price = (!isNaN(num) && num > 0) ? num.toLocaleString('fa-IR') : s;
            }
        }

        const img = safeString(p['تصویر بند انگشتی']);
        let imgHtml = `<i class="fas fa-laptop"></i>`;
        if (img.startsWith('http')) {
            imgHtml = `<img src="${img}" alt="${safeString(p['نشانه کالا برای تایتل'] || p['مدل'])}">`;
        }

        const title = safeString(p['نشانه کالا برای تایتل'] || `${p['برند']||''} ${p['مدل']||''}`.trim() || 'لپ‌تاپ');
        let spec = [p['سی پی یو'], p['رم'], p['هارد']].filter(Boolean).map(safeString).join(' / ');
        const id = p['آیدی کالا'] || p['شماره'] || Math.random().toString(36);

        card.addEventListener('click', () => window.location.href = `product-detail.php?id=${encodeURIComponent(id)}`);
        card.innerHTML = `
            <div class="product-image">
                ${imgHtml}
                <span class="product-status ${cls}">${status}</span>
                ${catLabel ? `<span class="product-category ${catCls}">${catLabel}</span>` : ''}
            </div>
            <div class="product-details">
                <div class="product-title">${title}</div>
                <div class="product-spec">${spec}</div>
                <div class="product-price">${price} ${price !== 'تماس بگیرید' ? '<small>تومان</small>' : ''}</div>
            </div>
        `;
        grid.appendChild(card);
    });
}


