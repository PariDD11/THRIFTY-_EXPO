// Load cart dari database (HANYA MILIK USER YANG LOGIN)
async function loadCart() {
    try {
        const response = await fetch('api_cart.php?action=get');
        const data = await response.json();
        
        console.log('Cart data loaded:', data); // Debug
        
        if (data.success) {
            renderCart(data.items);
        } else {
            showError(data.message || 'Gagal memuat keranjang');
        }
    } catch (error) {
        console.error('Error loading cart:', error);
        showError('Terjadi kesalahan saat memuat keranjang');
    }
}

function renderCart(items) {
    const container = document.getElementById('cartItemsContainer');
    
    if (items.length === 0) {
        container.innerHTML = `
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h3>Keranjang Belanja Kosong</h3>
                <p>Yuk, isi keranjangmu dengan produk menarik!</p>
                <a href="beranda.php" class="btn-primary">
                    <i class="fa fa-shopping-bag"></i>
                    Mulai Belanja
                </a>
            </div>
        `;
        return;
    }
    
    // Group by seller
    const grouped = groupBySeller(items);
    
    container.innerHTML = Object.keys(grouped).map(seller => {
        const sellerItems = grouped[seller];
        const sellerTotal = sellerItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const totalItems = sellerItems.reduce((sum, item) => sum + item.quantity, 0);
        const sellerId = sellerItems[0].seller_id;
        
        // ✅ AMBIL DATA FOTO SELLER DARI ITEM PERTAMA
        const sellerPhoto = sellerItems[0].seller_photo;
        const sellerName = sellerItems[0].seller;
        
        // ✅ BUAT AVATAR HTML
        const avatarHtml = sellerPhoto && sellerPhoto !== '' && sellerPhoto !== null ?
            `<img src="${sellerPhoto}" alt="${sellerName}" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">` :
            `<div class="seller-avatar" style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 20px; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                ${sellerName[0].toUpperCase()}
            </div>`;
        
        return `
            <div class="cart-seller-group">
                <div class="seller-header">
                    ${avatarHtml}
                    <div class="seller-info">
                        <div class="seller-name">${sellerName}</div>
                        <span class="seller-badge">
                            <i class="fa fa-store"></i> Seller Terverifikasi
                        </span>
                    </div>
                </div>
                
                ${sellerItems.map(item => renderCartItem(item)).join('')}
                
                <div class="seller-footer">
                    <div class="seller-total">
                        <div class="seller-total-label">
                            <i class="fa fa-receipt"></i> Total Belanja (${totalItems} item)
                        </div>
                        <div class="seller-total-price">Rp ${formatPrice(sellerTotal)}</div>
                    </div>
                    <button class="btn-checkout-seller" onclick="checkoutSeller(${sellerId})">
                        <i class="fas fa-shopping-cart"></i> Checkout Sekarang
                    </button>
                </div>
            </div>
        `;
    }).join('');
}

function groupBySeller(items) {
    const groups = {};
    items.forEach(item => {
        const seller = item.seller;
        if (!groups[seller]) groups[seller] = [];
        groups[seller].push(item);
    });
    return groups;
}

function renderCartItem(item) {
    const imageHtml = item.image ? 
        `<img src="${item.image}" class="product-image-cart" alt="${item.name}">` :
        `<div class="product-image-cart" style="display:flex; align-items:center; justify-content:center; font-size:48px; color:#ccc;">📦</div>`;
    
    return `
        <div class="cart-product-item" data-cart-id="${item.cart_id}">
            ${imageHtml}
            <div class="product-details-cart">
                <div class="product-name-cart">${item.name}</div>
                <div class="product-price-cart">Rp ${formatPrice(item.price)}</div>
                <div class="product-actions-cart">
                    <button class="btn-remove-cart" onclick="removeItem(${item.cart_id})">
                        <i class="fas fa-trash-alt"></i> Hapus
                    </button>
                </div>
            </div>
        </div>
    `;
}

async function updateQuantity(cartId, newQty) {
    if (newQty < 1) {
        removeItem(cartId);
        return;
    }

    try {
        const formData = new FormData();
        formData.append('action', 'update');
        formData.append('cart_id', cartId);
        formData.append('quantity', newQty);

        const response = await fetch('api_cart.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.success) {
            loadCart(); // Reload cart
        } else {
            alert('❌ ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('❌ Terjadi kesalahan');
    }
}

async function removeItem(cartId) {
    if (!confirm('Hapus produk dari keranjang?')) return;

    try {
        const formData = new FormData();
        formData.append('action', 'remove');
        formData.append('cart_id', cartId);

        const response = await fetch('api_cart.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.success) {
            loadCart(); // Reload cart
        } else {
            alert('❌ ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('❌ Terjadi kesalahan');
    }
}

// ✅ FUNGSI BARU: Checkout seller tertentu
async function checkoutSeller(sellerId) {
    try {
        // Redirect ke checkout dengan parameter seller_id
        window.location.href = `checkout.php?seller_id=${sellerId}`;
    } catch (error) {
        console.error('Error:', error);
        alert('❌ Terjadi kesalahan saat checkout');
    }
}

function formatPrice(price) {
    return new Intl.NumberFormat('id-ID').format(price);
}

function showError(message) {
    document.getElementById('cartItemsContainer').innerHTML = `
        <div style="text-align: center; padding: 60px 20px; color: #f44336; background: white; border-radius: 16px; box-shadow: 0 4px 24px rgba(80,80,120,0.09);">
            <i class="fas fa-exclamation-circle" style="font-size: 64px; margin-bottom: 20px; opacity: 0.5;"></i>
            <h3 style="font-size: 22px; margin-bottom: 12px; color: #181818;">Terjadi Kesalahan</h3>
            <p style="font-size: 16px; color: #666; margin-bottom: 24px;">${message}</p>
            <button onclick="loadCart()" class="btn-primary">
                <i class="fa fa-refresh"></i> Coba Lagi
            </button>
        </div>
    `;
}

// Load cart saat halaman dimuat
document.addEventListener('DOMContentLoaded', loadCart);