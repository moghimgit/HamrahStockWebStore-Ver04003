// ================================================================
//  آدرس API (واقعی خود را جایگزین کنید)
// ================================================================
const API_URL = 'https://script.google.com/macros/s/AKfycbwjPv3CUn6XwT5YsKFGg1MS3NoBNSoZl1EOeEQQdzejf89KZQmbucmKpEs9MJGxBOBNxw/exec';

let allProducts = [];

// ================================================================
//  توابع کمکی
// ================================================================
function safeString(value) {
    return (value !== undefined && value !== null) ? String(value) : '';
}
function isSpecialPrice(value) {
    if (value === undefined || value === null) return false;
    return /^9{3,}$/.test(String(value).trim());
}

// ================================================================
//  دریافت داده‌ها
// ================================================================
async function fetchProducts() {
    try {
        const res = await fetch(API_URL);
        if (!res.ok) throw new Error('خطا در دریافت داده');
        allProducts = await res.json();
        initSections();
        initSidebarSlider(); // اسلایدر فروش ویژه در سایدبار
    } catch (e) {
        console.error(e);
        document.querySelectorAll('.slider-track').forEach(track => {
            track.innerHTML = `<div style="padding:20px;color:#e74c3c;">خطا در بارگذاری محصولات</div>`;
        });
    }
}

// ================================================================
//  اسلایدر فروش ویژه (سایدبار)
// ================================================================
function initSidebarSlider() {
    const slides = document.querySelectorAll('#sidebarSlider .slide');
    const dotsContainer = document.getElementById('sidebarDots');
    const prevBtn = document.getElementById('sidebarPrev');
    const nextBtn = document.getElementById('sidebarNext');
    if (!slides.length || !dotsContainer) return;
    let slideIndex = 0;
    let autoSlideInterval;

    dotsContainer.innerHTML = '';
    for (let i = 0; i < slides.length; i++) {
        const dot = document.createElement('span');
        dot.className = 'dot' + (i === 0 ? ' active' : '');
        dot.dataset.index = i;
        dot.addEventListener('click', function() {
            showSlide(parseInt(this.dataset.index));
            resetAutoSlide();
        });
        dotsContainer.appendChild(dot);
    }

    function showSlide(index) {
        if (index >= slides.length) slideIndex = 0;
        if (index < 0) slideIndex = slides.length - 1;
        slides.forEach((s, i) => {
            s.style.display = (i === slideIndex) ? 'block' : 'none';
        });
        document.querySelectorAll('#sidebarDots .dot').forEach((d, i) => {
            d.classList.toggle('active', i === slideIndex);
        });
    }

    function moveSlide(step) {
        showSlide(slideIndex + step);
        resetAutoSlide();
    }

    function resetAutoSlide() {
        clearInterval(autoSlideInterval);
        autoSlideInterval = setInterval(() => moveSlide(1), 4000);
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function(e) {
            e.preventDefault();
            moveSlide(-1);
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
            e.preventDefault();
            moveSlide(1);
        });
    }

    const container = document.querySelector('.slider-widget .slider-container');
    if (container) {
        container.addEventListener('mouseenter', () => clearInterval(autoSlideInterval));
        container.addEventListener('mouseleave', resetAutoSlide);
    }

    showSlide(0);
    autoSlideInterval = setInterval(() => moveSlide(1), 4000);
}

// ================================================================
//  مقداردهی سکشن‌ها
// ================================================================
function initSections() {
    buildSection('section-brand', 'برند', getBrandFilter);
    buildSection('section-category', 'دسته بندی', getCategoryFilter, [
        { label: 'همه', value: 'all' },
        { label: 'صنعتی', value: 'صنعتی' },
        { label: 'مهندسی', value: 'مهندسی' },
        { label: 'خانگی', value: 'خانگی' },
        { label: 'مهندسی و صنعتی', value: 'مهندسی و صنعتی' },
        { label: 'گیمینگ', value: 'گیمینگ' }
    ]);
    buildSection('section-grade', 'کیفیت ظاهر', getGradeFilter);
}

// ================================================================
//  توابع فیلتر
// ================================================================
function getBrandFilter(value) {
    return allProducts.filter(p => safeString(p['برند']).trim() === value);
}
function getCategoryFilter(value) {
    if (value === 'all') return allProducts;
    return allProducts.filter(p => safeString(p['دسته بندی']).trim() === value);
}
function getGradeFilter(value) {
    return allProducts.filter(p => safeString(p['grade']).trim() === value);
}

// ================================================================
//  ساخت یک سکشن
// ================================================================
function buildSection(containerId, label, filterFunc, customFilters = null) {
    const container = document.getElementById(containerId);
    if (!container) return;
    const header = container.querySelector('.section-header');
    const track = container.querySelector('.slider-track');
    const prevBtn = container.querySelector('.slider-btn.prev');
    const nextBtn = container.querySelector('.slider-btn.next');
    
    // استخراج مقادیر منحصر‌به‌فرد برای فیلترها (اگر customFilters نباشد)
    let filters = customFilters;
    if (!filters) {
        let values = new Set();
        allProducts.forEach(p => {
            let val = '';
            if (label === 'برند') val = safeString(p['برند']).trim();
            else if (label === 'کیفیت ظاهر') val = safeString(p['grade']).trim();
            if (val) values.add(val);
        });
        values = Array.from(values).sort();
        filters = [{ label: 'همه', value: 'all' }, ...values.map(v => ({ label: v, value: v }))];
    }
    
    // ساخت دکمه‌های فیلتر
    const filterDiv = header.querySelector('.filter-buttons');
    filterDiv.innerHTML = '';
    filters.forEach(f => {
        const btn = document.createElement('button');
        btn.className = 'filter-btn' + (f.value === 'all' ? ' active' : '');
        btn.textContent = f.label;
        btn.dataset.value = f.value;
        btn.addEventListener('click', function() {
            setFilter(containerId, f.value, filterFunc);
            filterDiv.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
        filterDiv.appendChild(btn);
    });
    
    let currentFilter = 'all';
    let currentPage = 0;
    const itemsPerPage = 4;
    
    function render() {
        let products = (currentFilter === 'all') ? allProducts : filterFunc(currentFilter);
        const totalPages = Math.ceil(products.length / itemsPerPage);
        if (currentPage >= totalPages) currentPage = 0;
        if (currentPage < 0) currentPage = totalPages - 1;
        const start = currentPage * itemsPerPage;
        const end = start + itemsPerPage;
        const pageItems = products.slice(start, end);
        
        track.innerHTML = '';
        if (pageItems.length === 0) {
            track.innerHTML = `<div style="padding:20px;color:#8d8d8d;">محصولی در این دسته یافت نشد</div>`;
            return;
        }
        pageItems.forEach(p => {
            const card = createProductCard(p);
            track.appendChild(card);
        });
    }
    
    function next() {
        const products = (currentFilter === 'all') ? allProducts : filterFunc(currentFilter);
        const totalPages = Math.ceil(products.length / itemsPerPage);
        if (totalPages <= 1) return;
        currentPage = (currentPage + 1) % totalPages;
        render();
    }
    function prev() {
        const products = (currentFilter === 'all') ? allProducts : filterFunc(currentFilter);
        const totalPages = Math.ceil(products.length / itemsPerPage);
        if (totalPages <= 1) return;
        currentPage = (currentPage - 1 + totalPages) % totalPages;
        render();
    }
    
    prevBtn.addEventListener('click', prev);
    nextBtn.addEventListener('click', next);
    
    container._render = render;
    container._setFilter = function(value) {
        currentFilter = value;
        currentPage = 0;
        render();
    };
    
    render();
}

function setFilter(containerId, value, filterFunc) {
    const container = document.getElementById(containerId);
    if (container && container._setFilter) {
        container._setFilter(value);
    }
}

// ================================================================
//  ساخت کارت محصول
// ================================================================
function createProductCard(p) {
    const card = document.createElement('div');
    card.className = 'product-card';
    
    const grade = safeString(p['grade'] || p['Grade']).trim();
    let status = 'استوک', cls = '';
    if (['نو', 'A', 'عالی'].includes(grade)) { status = 'نو'; cls = 'new'; }
    else if (['استوک', 'B', 'خوب'].includes(grade)) { status = 'استوک'; }
    else if (grade) { status = grade; if (status === 'نو') cls = 'new'; }
    
    const category = safeString(p['دسته بندی'] || p['Category'] || '').trim();
    let catLabel = '', catClass = '';
    if (category === 'صنعتی') { catLabel = 'صنعتی'; catClass = 'cat-industrial'; }
    else if (category === 'مهندسی') { catLabel = 'مهندسی'; catClass = 'cat-engineering'; }
    else if (category === 'خانگی') { catLabel = 'خانگی'; catClass = 'cat-home'; }
    else if (category === 'گیمینگ') { catLabel = 'گیمینگ'; catClass = 'cat-gaming'; }
    
    let price = 'تماس بگیرید';
    const raw = p['مبلغ(تومان)'] || p['قیمت'];
    if (raw !== undefined && raw !== null && raw !== '') {
        const s = String(raw).trim();
        if (!isSpecialPrice(s)) {
            const num = Number(s);
            price = (!isNaN(num) && num > 0) ? num.toLocaleString('fa-IR') : s;
        }
    }
    
    const img = safeString(p['تصویر بند انگشتی'] || p['تصویرهای گالری فروشگاه از ۱ تا ۳']);
    let imgHtml = `<i class="fas fa-laptop"></i>`;
    if (img.startsWith('http')) {
        imgHtml = `<img src="${img}" alt="${safeString(p['نشانه کالا برای تایتل'] || p['مدل'] || 'لپ‌تاپ')}" style="width:100%;height:100%;object-fit:cover;">`;
    }
    
    const title = safeString(p['نشانه کالا برای تایتل'] || `${p['برند']||''} ${p['مدل']||''}`.trim() || 'لپ‌تاپ');
    let specParts = [];
    if (p['سی پی یو']) specParts.push(safeString(p['سی پی یو']));
    if (p['رم']) specParts.push(safeString(p['رم']));
    if (p['هارد']) specParts.push(safeString(p['هارد']));
    if (p['گرافیک']) specParts.push(safeString(p['گرافیک']));
    const spec = specParts.join(' / ') || 'مشخصات کامل در توضیحات';
    const guarantee = safeString(p['توضیحات']).includes('گارانتی') ? 'گارانتی دارد' : 'مهلت تست';
    const id = p['آیدی کالا'] || p['شماره'] || Math.random().toString(36);
    
    card.addEventListener('click', () => window.location.href = `product-detail.php?id=${encodeURIComponent(id)}`);
    card.innerHTML = `
        <div class="product-image" style="background:#eef1f5;">
            ${imgHtml}
            <span class="product-status ${cls}">${status}</span>
            ${catLabel ? `<span class="product-category ${catClass}">${catLabel}</span>` : ''}
        </div>
        <div class="product-details">
            <div class="product-title">${title}</div>
            <div class="product-spec"><i class="fas fa-microchip"></i> ${spec}</div>
            <div class="product-price">${price} ${price !== 'تماس بگیرید' ? '<small>تومان</small>' : ''}</div>
            <div class="product-guarantee"><i class="fas fa-shield-alt"></i> ${guarantee}</div>
        </div>
    `;
    return card;
}

// ================================================================
//  بارگذاری اولیه
// ================================================================
document.addEventListener('DOMContentLoaded', function() {
    fetchProducts();
});