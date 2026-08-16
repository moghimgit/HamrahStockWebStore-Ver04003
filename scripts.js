  // ================================================================
        //  آدرس API (از Apps Script)
        // ================================================================
        const API_URL = 'https://script.google.com/macros/s/AKfycbwjPv3CUn6XwT5YsKFGg1MS3NoBNSoZl1EOeEQQdzejf89KZQmbucmKpEs9MJGxBOBNxw/exec';

        let allProducts = [];
        let currentFilter = 'all';
        let currentSearch = '';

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
                const response = await fetch(API_URL);
                if (!response.ok) throw new Error('خطا در دریافت داده');
                const data = await response.json();
                allProducts = data;
                buildBrandFilters();
                renderProducts(allProducts);
            } catch (error) {
                document.getElementById('productsGrid').innerHTML = `
                    <div class="no-result">
                        <i class="fas fa-exclamation-triangle" style="font-size:32px;display:block;margin-bottom:10px;color:#e67e22;"></i>
                        خطا: ${error.message}
                    </div>
                `;
                console.error(error);
            }
        }

        // ================================================================
        //  ساخت فیلترهای برند
        // ================================================================
        function buildBrandFilters() {
            const brands = new Set();
            allProducts.forEach(p => { if (p.برند) brands.add(safeString(p.برند).trim()); });
            const container = document.getElementById('filterTabs');
            while (container.children.length > 3) container.removeChild(container.lastChild);
            brands.forEach(brand => {
                const tab = document.createElement('span');
                tab.className = 'filter-tab';
                tab.dataset.filter = brand;
                tab.textContent = brand;
                tab.onclick = function() { setFilter(brand); };
                container.appendChild(tab);
            });
        }

        // ================================================================
        //  رندر محصولات با قابلیت کلیک
        // ================================================================
        function renderProducts(products) {
            const grid = document.getElementById('productsGrid');
            grid.innerHTML = '';
            if (!products || products.length === 0) {
                grid.innerHTML = '<div class="no-result">محصولی یافت نشد</div>';
                return;
            }

            products.forEach(p => {
                // ---- وضعیت از grade ----
                const grade = safeString(p['grade'] || p['Grade']).trim();
                let status = 'استوک', statusClass = '';
                if (['نو', 'A', 'عالی'].includes(grade)) { status = 'نو'; statusClass = 'new'; }
                else if (['استوک', 'B', 'خوب'].includes(grade)) { status = 'استوک'; }
                else if (grade) { status = grade; if (status === 'نو') statusClass = 'new'; }

                // ---- قیمت ----
                let rawPrice = p['مبلغ(تومان)'] || p['قیمت'];
                let priceDisplay = 'تماس بگیرید';
                if (rawPrice !== undefined && rawPrice !== null && rawPrice !== '') {
                    const priceStr = String(rawPrice).trim();
                    if (!isSpecialPrice(priceStr)) {
                        const num = Number(priceStr);
                        priceDisplay = (!isNaN(num) && num > 0) ? num.toLocaleString('fa-IR') : priceStr;
                    }
                }

                // ---- تصویر ----
                const imgUrl = safeString(p['تصویر بند انگشتی'] || p['تصویرهای گالری فروشگاه از ۱ تا ۳']);
                let imageHtml = `<i class="fas fa-laptop"></i>`;
                if (imgUrl.startsWith('http')) {
                    imageHtml = `<img src="${imgUrl}" alt="${safeString(p['نشانه کالا برای تایتل'] || p['مدل'] || 'لپ‌تاپ')}" style="width:100%;height:100%;object-fit:cover;">`;
                }

                // ---- عنوان و مشخصات ----
                const title = safeString(p['نشانه کالا برای تایتل'] || `${p['برند']||''} ${p['مدل']||''}`.trim() || 'لپ‌تاپ');
                let specParts = [];
                if (p['سی پی یو']) specParts.push(safeString(p['سی پی یو']));
                if (p['رم']) specParts.push(safeString(p['رم']));
                if (p['هارد']) specParts.push(safeString(p['هارد']));
                if (p['گرافیک']) specParts.push(safeString(p['گرافیک']));
                const spec = specParts.join(' / ') || 'مشخصات کامل در توضیحات';
                const guarantee = safeString(p['توضیحات']).includes('گارانتی') ? 'گارانتی دارد' : 'مهلت تست';

                // ---- ساخت کارت با لینک به صفحه جزئیات ----
                const card = document.createElement('div');
                card.className = 'product-card';
                // استفاده از "آیدی کالا" یا "شماره" به عنوان شناسه
                const productId = p['آیدی کالا'] || p['شماره'] || p['id'] || Math.random().toString(36);
                card.onclick = function() {
                    window.location.href = `product-detail.html?id=${encodeURIComponent(productId)}`;
                };

                card.innerHTML = `
                    <div class="product-image" style="background-color:#eef1f5;">
                        ${imageHtml}
                        <span class="product-status ${statusClass}">${status}</span>
                    </div>
                    <div class="product-details">
                        <div class="product-title">${title}</div>
                        <div class="product-spec"><i class="fas fa-microchip"></i> ${spec}</div>
                        <div class="product-price">${priceDisplay} ${priceDisplay !== 'تماس بگیرید' ? '<small>تومان</small>' : ''}</div>
                        <div class="product-guarantee"><i class="fas fa-shield-alt"></i> ${guarantee}</div>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        // ================================================================
        //  فیلتر و جستجو
        // ================================================================
        function filterProducts() {
            const search = document.getElementById('searchInput').value.trim().toLowerCase();
            currentSearch = search;
            let filtered = allProducts.filter(p => {
                let matchFilter = true;
                if (currentFilter !== 'all') {
                    if (['نو', 'استوک'].includes(currentFilter)) {
                        const grade = safeString(p['grade'] || p['Grade']).trim();
                        let status = '';
                        if (['نو', 'A', 'عالی'].includes(grade)) status = 'نو';
                        else if (['استوک', 'B', 'خوب'].includes(grade)) status = 'استوک';
                        else status = grade || 'استوک';
                        matchFilter = status === currentFilter;
                    } else {
                        matchFilter = safeString(p['برند']).trim() === currentFilter;
                    }
                }
                const searchText = safeString(p['برند'] + ' ' + p['مدل'] + ' ' + p['سی پی یو'] + ' ' + p['رم'] + ' ' + p['نشانه کالا برای تایتل']).toLowerCase();
                return matchFilter && searchText.includes(search);
            });
            renderProducts(filtered);
        }

        function setFilter(filter) {
            currentFilter = filter;
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.classList.toggle('active', tab.dataset.filter === filter);
            });
            filterProducts();
        }

        // ================================================================
        //  اجرا
        // ================================================================
        fetchProducts();