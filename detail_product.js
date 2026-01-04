// Variabel global untuk menyimpan data produk
let productData = null;

// Fungsi untuk set data produk dari PHP
function setProductData(data) {
    productData = data;
}

// Tambah produk ke keranjang (DATABASE)
async function addToCartDetail(productId) {
    if (!productData) {
        alert('Data produk tidak tersedia');
        return;
    }

    try {
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('product_id', productId);
        formData.append('quantity', 1);

        const response = await fetch('api_cart.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            alert('Produk ditambahkan ke keranjang!');
            updateCartBadge();
        } else {
            alert('' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menambahkan ke keranjang');
    }
}

// Beli sekarang
async function buyNowDetail(productId) {
    if (!productData) {
        alert('Data produk tidak tersedia');
        return;
    }

    // Redirect ke checkout hanya untuk produk ini
    window.location.href = 'checkout.php?buy_now=' + productId;
}

// Update badge keranjang dari database
async function updateCartBadge() {
    try {
        const response = await fetch('api_cart.php?action=count');
        const data = await response.json();
        
        if (data.success) {
            const badge = document.getElementById('cartBadge');
            if (badge) {
                badge.textContent = data.count;
                badge.style.display = data.count > 0 ? 'flex' : 'none';
            }
        }
    } catch (error) {
        console.error('Error updating badge:', error);
    }
}

// Initialize saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    updateCartBadge();
});