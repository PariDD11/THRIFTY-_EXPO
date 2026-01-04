// ========================================
// FILTER & SORTING FUNCTIONS
// ========================================

// Variable untuk menyimpan semua card produk
let allProductCards = [];

// Inisialisasi - ambil semua card yang sudah ada dari HTML
function initializeFilter() {
    const grid = document.getElementById('recommendationGrid');
    if (!grid) return;
    
    // Simpan semua card produk yang sudah di-render script.js
    // Menggunakan selector 'a.product-card' karena script.js membuat card sebagai <a>
    allProductCards = Array.from(grid.querySelectorAll('a.product-card'));
    
    console.log('Filter initialized with', allProductCards.length, 'products');
    
    // Setup event listeners
    initializeFilterListeners();
}

// Apply all filters
function applyFilters() {
    const grid = document.getElementById('recommendationGrid');
    if (!grid || allProductCards.length === 0) return;
    
    // Clone array untuk manipulasi
    let visibleCards = [...allProductCards];
    
    // Filter by Category
    const categoryFilter = document.getElementById('categoryFilter').value;
    if (categoryFilter) {
        visibleCards = visibleCards.filter(card => {
            // Ambil dari .category span yang dibuat script.js
            const category = card.querySelector('.category')?.textContent.trim();
            return category && category.includes(categoryFilter);
        });
    }
    
    // Filter by Condition
    const conditionFilter = document.getElementById('conditionFilter').value;
    if (conditionFilter) {
        visibleCards = visibleCards.filter(card => {
            // Cek di meta info atau bisa juga cek dari data produk
            // Karena kondisi tidak ditampilkan di card script.js, kita ambil dari data
            const productId = parseInt(card.dataset.id);
            const product = recommendationProducts.find(p => p.id === productId);
            return product && product.condition === conditionFilter;
        });
    }
    
    // Filter by Price Range
    const priceFilter = document.getElementById('priceFilter').value;
    if (priceFilter) {
        visibleCards = visibleCards.filter(card => {
            // Ambil harga dari .current-price
            const priceText = card.querySelector('.current-price')?.textContent.trim();
            const price = parseInt(priceText.replace(/[^\d]/g, ''));
            
            if (priceFilter === '0-500000') {
                return price < 500000;
            } else if (priceFilter === '500000-2000000') {
                return price >= 500000 && price <= 2000000;
            } else if (priceFilter === '2000000+') {
                return price > 2000000;
            }
            return true;
        });
    }
    
    // Apply Sorting
    const sortFilter = document.getElementById('sortFilter').value;
    if (sortFilter === 'price-low') {
        visibleCards.sort((a, b) => {
            const priceA = parseInt(a.querySelector('.current-price')?.textContent.replace(/[^\d]/g, '') || '0');
            const priceB = parseInt(b.querySelector('.current-price')?.textContent.replace(/[^\d]/g, '') || '0');
            return priceA - priceB;
        });
    } else if (sortFilter === 'price-high') {
        visibleCards.sort((a, b) => {
            const priceA = parseInt(a.querySelector('.current-price')?.textContent.replace(/[^\d]/g, '') || '0');
            const priceB = parseInt(b.querySelector('.current-price')?.textContent.replace(/[^\d]/g, '') || '0');
            return priceB - priceA;
        });
    }
    // 'popular' / 'terbaru' tetap urutan default dari database
    
    // Sembunyikan semua card terlebih dahulu
    allProductCards.forEach(card => {
        card.style.display = 'none';
    });
    
    // Tampilkan dan susun ulang card yang lolos filter
    if (visibleCards.length === 0) {
        grid.innerHTML = `
            <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; color: #999;">
                <i class="fas fa-search" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
                <h3 style="margin: 0 0 10px;">Produk Tidak Ditemukan</h3>
                <p>Coba ubah filter pencarian Anda</p>
            </div>
        `;
    } else {
        // Hapus pesan "tidak ditemukan" jika ada
        const emptyMessage = grid.querySelector('div[style*="grid-column"]');
        if (emptyMessage) emptyMessage.remove();
        
        // Tampilkan card yang lolos filter dengan urutan baru
        visibleCards.forEach(card => {
            card.style.display = 'block'; // Gunakan 'block' karena <a> element
            grid.appendChild(card); // Re-append untuk mengubah urutan
        });
    }
}

// Reset filter - tampilkan semua produk dengan urutan asli
function resetFilters() {
    const grid = document.getElementById('recommendationGrid');
    if (!grid) return;
    
    // Hapus pesan "tidak ditemukan" jika ada
    const emptyMessage = grid.querySelector('div[style*="grid-column"]');
    if (emptyMessage) emptyMessage.remove();
    
    // Tampilkan semua card dengan urutan asli
    allProductCards.forEach(card => {
        card.style.display = 'block';
        grid.appendChild(card);
    });
}

// Event listeners untuk semua filter
function initializeFilterListeners() {
    const sortFilter = document.getElementById('sortFilter');
    const priceFilter = document.getElementById('priceFilter');
    const conditionFilter = document.getElementById('conditionFilter');
    const categoryFilter = document.getElementById('categoryFilter');
    
    if (sortFilter) sortFilter.addEventListener('change', applyFilters);
    if (priceFilter) priceFilter.addEventListener('change', applyFilters);
    if (conditionFilter) conditionFilter.addEventListener('change', applyFilters);
    if (categoryFilter) categoryFilter.addEventListener('change', applyFilters);
    
    console.log('Filter listeners initialized');
}

// Auto-initialize saat DOM ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('Filter.js: DOM Content Loaded');
    
    // Tunggu sebentar untuk memastikan produk sudah di-render oleh script.js
    setTimeout(() => {
        initializeFilter();
    }, 800); // Tambah delay sedikit untuk memastikan script.js selesai render
});