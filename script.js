// ===== DATA =====
// HARDCODED PRODUCTS DIHAPUS - GUNAKAN DATABASE SAJA
let recommendationProducts = []; // Ini akan diisi dari database

const vouchers = [
    {code: 'GRATIS50', discount: 50000, type: 'fixed', expiry: '31 Des 2025', used: false},
    {code: 'DISKON10', discount: 10, type: 'percent', expiry: '31 Des 2025', used: false},
    {code: 'WELCOME', discount: 25000, type: 'fixed', expiry: '31 Des 2025', used: false}
];

// ===== STATE =====
let cart = [];
let wishlist = [];
let orders = [];
let addresses = [];
let currentSlide = 0;
let recentlyViewedProducts = [];

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Muat produk dari database
    if (typeof databaseProducts !== 'undefined' && databaseProducts.length > 0) {
        recommendationProducts = databaseProducts;
        console.log('Loaded from database:', recommendationProducts.length, 'products');
    } else {
        console.warn('No database products found!');
    }
    
    renderProducts();
    initBannerCarousel();
    initTimer();
    initModals();
    initSearch();
    initFilters();
    initScrollToTop();
    initNotifications();
    initOrders();
    initProfile();
    loadSampleOrders();
    initScrollProgress();
    initReviewSystem();
});

// ===== RENDER PRODUCTS =====
function renderProducts() {
    const recommendationGrid = document.getElementById('recommendationGrid');

    // Render hanya recommendation products dari database
    if (recommendationProducts && recommendationProducts.length > 0) {
        recommendationGrid.innerHTML = recommendationProducts.map(p => createProductCard(p, false)).join('');
    } else {
        recommendationGrid.innerHTML = '<p style="text-align:center; padding:40px; color:#999;">Belum ada produk tersedia</p>';
    }

    addProductListeners();
    enhanceProductCards();
}

function createProductCard(product, isFlashSale = false) {
    const discountText = isFlashSale && product.discount ? `<div class="discount-badge">${product.discount}%</div>` : '';
    
    const imageUrl = product.image ? product.image : '';
    const imageSrc = imageUrl ? 
        `<img src="${imageUrl}" alt="${product.name}" style="width:100%; height:180px; object-fit:cover; background:#f0f0f0;">` : 
        `<div style="width:100%; height:180px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; font-size:60px;">${product.icon}</div>`;

    return `
        <a href="detail_product.php?id=${product.id}" class="product-card" data-id="${product.id}" style="text-decoration: none; color: inherit; display: block;">
            <div class="product-image">
                ${imageSrc}
                ${discountText}
            </div>
            <div class="product-info">
                <div class="product-name">${product.name}</div>
                <div class="product-meta">
                    <span class="category">${product.category || 'Produk'}</span>
                </div>
                <div class="product-price">
                    ${isFlashSale && product.oldPrice ? `<span class="old-price">Rp ${formatPrice(product.oldPrice)}</span>` : ''}
                    <span class="current-price">Rp ${formatPrice(product.price)}</span>
                </div>

            </div>
        </a>
    `;
}

function formatPrice(price) {
    return new Intl.NumberFormat('id-ID').format(price);
}

function addProductListeners() {
    // document.querySelectorAll('.product-card').forEach(card => {
    //     card.addEventListener('click', function(e) {
    //         if (!e.target.classList.contains('wishlist-btn') && !e.target.classList.contains('quick-action-btn')) {
    //             const id = parseInt(this.dataset.id);
    //             openProductModal(id);
    //         }
    //     });
    // });
}

function enhanceProductCards() {
    document.querySelectorAll('.product-card').forEach(card => {
        if(!card.querySelector('.product-quick-actions')) {
            const productId = card.dataset.id;
            const quickActions = document.createElement('div');
            quickActions.className = 'product-quick-actions';
            quickActions.innerHTML = `
                <button class="quick-action-btn" onclick="event.stopPropagation(); quickViewProduct(${productId})" title="Quick View">👁️</button>
                <button class="quick-action-btn" onclick="event.stopPropagation(); addToCartWithAnimation(${productId}, event)" title="Add to Cart">🛒</button>
            `;
            // card.querySelector('.product-image').appendChild(quickActions);
        }
    });
}

// ===== BANNER CAROUSEL =====
function initBannerCarousel() {
    document.getElementById('prevSlide').addEventListener('click', () => {
        currentSlide = (currentSlide - 1 + 3) % 3;
        showSlide(currentSlide);
    });

    document.getElementById('nextSlide').addEventListener('click', () => {
        currentSlide = (currentSlide + 1) % 3;
        showSlide(currentSlide);
    });

    setInterval(() => {
        currentSlide = (currentSlide + 1) % 3;
        showSlide(currentSlide);
    }, 5000);
}

function showSlide(n) {
    const slides = document.querySelectorAll('.banner-slide');
    const dots = document.querySelectorAll('.dot');
    
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    slides[n].classList.add('active');
    dots[n].classList.add('active');
}

function goToSlide(n) {
    currentSlide = n;
    showSlide(n);
}

// ===== TIMER =====
function initTimer() {
    setInterval(updateTimer, 1000);
}

function updateTimer() {
    const hoursEl = document.getElementById('hours');
    const minutesEl = document.getElementById('minutes');
    const secondsEl = document.getElementById('seconds');

    let hours = parseInt(hoursEl.textContent);
    let minutes = parseInt(minutesEl.textContent);
    let seconds = parseInt(secondsEl.textContent);

    seconds--;

    if (seconds < 0) {
        seconds = 59;
        minutes--;
    }

    if (minutes < 0) {
        minutes = 59;
        hours--;
    }

    if (hours < 0) {
        hours = 23;
        minutes = 59;
        seconds = 59;
    }

    hoursEl.textContent = hours.toString().padStart(2, '0');
    minutesEl.textContent = minutes.toString().padStart(2, '0');
    secondsEl.textContent = seconds.toString().padStart(2, '0');
}

// ===== WISHLIST =====
function toggleWishlist(event, productId) {
    event.stopPropagation();
    const index = wishlist.indexOf(productId);
    
    if (index > -1) {
        wishlist.splice(index, 1);
        showEnhancedNotification('Dihapus dari wishlist', '💔');
    } else {
        wishlist.push(productId);
        showEnhancedNotification('Ditambahkan ke wishlist!', '❤️');
        openMiniWishlist();
        setTimeout(closeMiniWishlist, 3000);
    }
    
    renderProducts();
    updateProfileStats();
}

// ===== CART =====
function addToCart(event, productId) {
    event.stopPropagation();
    const product = recommendationProducts.find(p => p.id === productId);
    
    if (!product) return;
    
    const existingItem = cart.find(item => item.id === productId);
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({...product, quantity: 1});
    }
    
    updateCartBadge();
    showEnhancedNotification('Produk ditambahkan ke keranjang!', '✅');
}

function addToCartWithAnimation(productId, event) {
    addToCart(event, productId);
    
    if(event) {
        const rect = event.target.getBoundingClientRect();
        const flyingProduct = document.createElement('div');
        flyingProduct.className = 'flying-product';
        const product = recommendationProducts.find(p => p.id === productId);
        flyingProduct.textContent = product.icon;
        flyingProduct.style.left = rect.left + 'px';
        flyingProduct.style.top = rect.top + 'px';
        
        document.body.appendChild(flyingProduct);
        
        setTimeout(() => flyingProduct.remove(), 1000);
    }
}

function updateCartBadge() {
    const badge = document.getElementById('cartBadge');
    const total = cart.reduce((sum, item) => sum + item.quantity, 0);
    badge.textContent = total;
}

function renderCart() {
    const cartItems = document.getElementById('cartItems');
    
    if (cart.length === 0) {
        cartItems.innerHTML = '<p style="text-align: center; padding: 40px; color: #999;">🛒 Keranjang kosong</p>';
        document.getElementById('cartTotal').textContent = 'Rp 0';
        return;
    }

    cartItems.innerHTML = cart.map(item => `
        <div class="cart-item" data-id="${item.id}">
            <div class="cart-item-image">${item.icon}</div>
            <div class="cart-item-info">
                <div class="cart-item-name">${item.name}</div>
                <div class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</div>
                <div class="cart-item-controls">
                    <button class="qty-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                    <div class="qty-display">${item.quantity}</div>
                    <button class="qty-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                    <span class="remove-btn" onclick="removeFromCart(${item.id})">🗑️ Hapus</span>
                </div>
            </div>
        </div>
    `).join('');

    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    document.getElementById('cartTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function updateQuantity(productId, change) {
    const item = cart.find(i => i.id === productId);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            removeFromCart(productId);
        } else {
            renderCart();
            updateCartBadge();
        }
    }
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    renderCart();
    updateCartBadge();
    showEnhancedNotification('Produk dihapus dari keranjang', '🗑️');
}

// ===== CHECKOUT & CART =====
let currentSelectedAddressId = null;

function showCartModal() {
    renderCart();
    document.getElementById('cartModal').style.display = 'block';
}

function closeCartModal() {
    document.getElementById('cartModal').style.display = 'none';
}

function renderCart() {
    const el = document.getElementById('cartItems');
    if (!el) return;
    el.innerHTML = '';
    let total = 0;
    if (cart.length === 0) {
        el.innerHTML = '<div style="text-align:center; padding:20px; color:#999;">Keranjang kosong</div>';
    } else {
        const table = document.createElement('table');
        table.style.width = '100%';
        table.innerHTML = '<tr style="border-bottom:1px solid #eee;"><th>Produk</th><th>Qty</th><th>Harga</th><th>Total</th><th></th></tr>';
        
        cart.forEach((item, idx) => {
            const itemTotal = item.price * (item.qty || 1);
            const tr = document.createElement('tr');
            tr.style.borderBottom = '1px solid #f0f0f0';
            tr.innerHTML = `
                <td>${item.name}</td>
                <td>${item.qty || 1}</td>
                <td>Rp ${formatPrice(item.price)}</td>
                <td>Rp ${formatPrice(itemTotal)}</td>
                <td><button onclick="removeFromCart(${item.id})" style="background:#f44336; color:#fff; border:none; padding:4px 8px; border-radius:4px; cursor:pointer;">✕</button></td>
            `;
            table.appendChild(tr);
            total += itemTotal;
        });
        el.appendChild(table);
    }
    document.getElementById('cartTotal').innerText = 'Total: Rp ' + formatPrice(total);
}



function renderCheckoutModal(addresses) {
    const el = document.getElementById('checkoutAddressesContainer');
    if (!el) return;
    el.innerHTML = '<h4>Pilih Alamat Pengiriman</h4>';
    
    if (addresses.length === 0) {
        el.innerHTML += '<p>Belum ada alamat. <a href="addresses.php">Tambah alamat</a></p>';
    } else {
        addresses.forEach(addr => {
            const div = document.createElement('div');
            div.style.cssText = 'border:1px solid #ddd; padding:10px; margin:8px 0; border-radius:6px; cursor:pointer; background:' + (addr.is_default == 1 ? '#f0f8ff' : '#fff');
            const checked = addr.is_default == 1 ? 'checked' : '';
            div.innerHTML = `
                <label style="display:flex; align-items:center;">
                    <input type="radio" name="address_choice" value="${addr.address_id}" ${checked} onchange="currentSelectedAddressId = ${addr.address_id}">
                    <div style="margin-left:10px; flex:1;">
                        <strong>${addr.label}</strong> (${addr.recipient})<br>
                        <small>${addr.phone} | ${addr.address}, ${addr.city}</small>
                    </div>
                </label>
            `;
            el.appendChild(div);
            if (addr.is_default == 1) currentSelectedAddressId = addr.address_id;
        });
    }
}

function closeCheckoutModal() {
    document.getElementById('checkoutModal').style.display = 'none';
}

function confirmCheckout() {
    if (!currentSelectedAddressId) {
        showEnhancedNotification('Pilih alamat pengiriman!');
        return;
    }
    
    const notes = document.getElementById('checkoutNotes') ? document.getElementById('checkoutNotes').value : '';
    
    const payload = {
        cart: cart,
        address_id: currentSelectedAddressId,
        notes: notes
    };
    
    fetch('checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            cart = [];
            updateCartBadge();
            closeCheckoutModal();
            showEnhancedNotification('Checkout berhasil! Order #' + data.order_id);
            setTimeout(() => {
                window.location.href = 'orders.php';
            }, 1500);
        } else {
            showEnhancedNotification('Checkout gagal: ' + data.message);
        }
    })
    .catch(err => {
        showEnhancedNotification('Error saat checkout');
        console.error(err);
    });
}

function showEnhancedNotification(msg) {
    const notif = document.createElement('div');
    notif.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #333;
        color: #fff;
        padding: 16px;
        border-radius: 6px;
        z-index: 9999;
        animation: slideIn 0.3s;
    `;
    notif.textContent = msg;
    document.body.appendChild(notif);
    setTimeout(() => notif.remove(), 3000);
}

// ===== CONSOLE LOG =====
console.log('%c🛍️ BekasMart - Perfect Edition', 'font-size: 20px; font-weight: bold; color: #ff6b35;');
console.log('%cWebsite marketplace barang bekas terpercaya!', 'font-size: 14px; color: #666;');
console.log('%cFitur:', 'font-size: 14px; font-weight: bold; color: #333;');
console.log('✅ Flash Sale dengan timer countdown');
console.log('✅ Keranjang belanja & Wishlist');
console.log('✅ Sistem pesanan & tracking');
console.log('✅ Profile & manajemen alamat');
console.log('✅ Chat customer service');
console.log('✅ Voucher & promo');
console.log('✅ Review & rating produk');
console.log('✅ Dark mode toggle');
console.log('✅ Quick view produk');
console.log('✅ Recently viewed');
console.log('✅ Responsive design');
console.log('✅ Smooth animations');