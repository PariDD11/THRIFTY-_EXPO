<?php
session_start();
include 'koneksi.php';

// Logika login
$isLoggedIn = isset($_SESSION['user_id']);
$unread_count = 0;
$uid = 0;

if ($isLoggedIn) {
    $uid = $_SESSION['user_id'];
    $stmt_count = $conn->prepare("SELECT COUNT(*) as total FROM notifikasi WHERE user_id = ? AND status = 'unread'");
    $stmt_count->bind_param("i", $uid);
    $stmt_count->execute();
    $res_count = $stmt_count->get_result();
    if ($row_count = $res_count->fetch_assoc()) {
        $unread_count = $row_count['total'];
    }
}

// Ambil query pencarian
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// Query produk berdasarkan nama
$produk_list = [];
if ($q !== '') {
    $stmt = $conn->prepare("SELECT * FROM product WHERE status = 'aktif' AND nama_produk LIKE ? AND user_id != ?");
    $like = '%' . $q . '%';
    $stmt->bind_param("si", $like, $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $produk_list[] = $row;
    }
} else {
    // Jika tidak ada pencarian, tampilkan semua produk aktif
    $stmt = $conn->prepare("SELECT * FROM product WHERE status = 'aktif' AND user_id != ? ORDER BY tanggal_upload DESC");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $produk_list[] = $row;
    }
}

// Fungsi kategori
function getCategoryName($cat_id) {
    $categories = [1 => 'Elektronik & Gadget', 2 => 'Fashion', 3 => 'Hobi', 4 => 'Perabotan'];
    return $categories[$cat_id] ?? 'Lainnya';
}

function getCategoryIcon($cat_id) {
    $icons = [
        1 => '<i class="fa-solid fa-mobile-screen"></i>',
        2 => '<i class="fa-solid fa-shirt"></i>',
        3 => '<i class="fa-solid fa-book"></i>',
        4 => '<i class="fa-solid fa-bed"></i>'
    ];
    return $icons[$cat_id] ?? '<i class="fa-solid fa-box"></i>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Produk - THRIFTY</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8f9fb;
            color: #1a1a2e;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ===== HEADER MODERN ===== */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            box-shadow: 0 1px 0 rgba(0, 0, 0, 0.05);
            z-index: 1000;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 32px;
        }

        .header-main {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 16px 0;
        }

        .logo {
            font-size: 26px;
            font-weight: 900;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: -0.5px;
            transition: all 0.3s;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .search-bar {
            flex: 1;
            max-width: 600px;
            display: flex;
            background: #f5f6f8;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid transparent;
            transition: all 0.3s;
        }

        .search-bar:focus-within {
            background: white;
            border-color: #802020;
            box-shadow: 0 0 0 4px rgba(128, 32, 32, 0.08);
        }

        .search-input {
            flex: 1;
            padding: 12px 18px;
            border: none;
            background: transparent;
            font-size: 14px;
            outline: none;
            font-family: inherit;
        }

        .search-input::placeholder {
            color: #9ca3af;
        }

        .search-btn {
            padding: 12px 24px;
            background: transparent;
            border: none;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 16px;
        }

        .search-btn:hover {
            color: #802020;
        }

        .header-icons {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .icon-btn {
            padding: 10px 18px;
            background: white;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            color: #374151;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            position: relative;
            text-decoration: none;
            font-family: inherit;
        }

        .icon-btn:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }

        .icon-btn i {
            font-size: 16px;
        }

        .badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1400px;
            margin: 80px auto 60px;
            padding: 0 32px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            margin-bottom: 40px;
            padding: 32px 0;
            border-bottom: 2px solid #f0f0f0;
        }

        .page-header h1 {
            font-size: 32px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .page-header .search-info {
            font-size: 16px;
            color: #6b7280;
        }

        .page-header .search-query {
            color: #802020;
            font-weight: 600;
        }

        .results-count {
            font-size: 14px;
            color: #9ca3af;
            margin-top: 4px;
        }

        /* ===== FILTER BAR ===== */
        .filter-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 40px;
            flex-wrap: wrap;
            padding: 20px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        }

        .filter-select {
            padding: 12px 18px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            background: white;
            color: #374151;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            min-width: 160px;
            font-family: inherit;
        }

        .filter-select:hover {
            border-color: #802020;
        }

        .filter-select:focus {
            outline: none;
            border-color: #802020;
            box-shadow: 0 0 0 4px rgba(128, 32, 32, 0.08);
        }

        /* ===== PRODUCT GRID ===== */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
        }

        /* ===== PRODUCT CARD MODERN ===== */
        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 32px rgba(128, 32, 32, 0.12);
            border-color: rgba(128, 32, 32, 0.2);
        }

        .product-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            background: #f5f6f8;
        }

        .product-info {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
        }

        .product-category {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(128, 32, 32, 0.08);
            color: #802020;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            width: fit-content;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .product-name {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            line-height: 1.4;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            min-height: 44px;
        }

        .product-price {
            font-size: 22px;
            font-weight: 900;
            color: #802020;
            margin-top: auto;
            letter-spacing: -0.5px;
        }

        .product-condition {
            display: inline-block;
            padding: 5px 12px;
            background: #ecfdf5;
            color: #10b981;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            width: fit-content;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        .empty-state i {
            font-size: 64px;
            color: #d1d5db;
            margin-bottom: 24px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 12px;
        }

        .empty-state p {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 24px;
        }

        .empty-state a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .empty-state a:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(128, 32, 32, 0.3);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .header-main {
                flex-wrap: wrap;
                padding: 12px 0;
                gap: 12px;
            }

            .logo {
                font-size: 20px;
            }

            .search-bar {
                order: 3;
                width: 100%;
                max-width: 100%;
            }

            .header-icons {
                margin-left: auto;
                gap: 6px;
            }

            .icon-btn span:not(.badge) {
                display: none;
            }

            .icon-btn {
                padding: 10px 12px;
            }

            .container {
                margin-top: 120px;
                padding: 0 16px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }

            .product-card img {
                height: 180px;
            }

            .filter-bar {
                padding: 16px;
            }

            .filter-select {
                min-width: 120px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .page-header h1 {
                font-size: 20px;
            }

            .product-grid {
                gap: 12px;
            }

            .product-card img {
                height: 160px;
            }

            .product-info {
                padding: 16px;
            }

            .product-name {
                font-size: 14px;
            }

            .product-price {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="header-main">
                <a class="logo" href="beranda.php">THRIFTY</a>
                <form action="cari.php" method="get" class="search-bar">
                    <input type="text" name="q" placeholder="Cari produk..." class="search-input" value="<?php echo htmlspecialchars($q); ?>">
                    <button type="submit" class="search-btn">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
                <div class="header-icons">
                    <button class="icon-btn" id="notifBtn" onclick="location.href='notifikasi_users.php'">
                        <i class="fa-solid fa-bell"></i>
                        <span>Notifikasi</span>
                        <?php if ($unread_count > 0): ?>
                            <span class="badge"><?php echo $unread_count; ?></span>
                        <?php endif; ?>
                    </button>

                    <button class="icon-btn" id="cartBtn" onclick="location.href='keranjang.php'">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span>Keranjang</span>
                    </button>

                    <?php if ($isLoggedIn): ?>
                        <button class="icon-btn" id="profileBtn" onclick="location.href='profile.php'">
                            <i class="fa-regular fa-user"></i>
                            <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="icon-btn" id="loginLink">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            <span>Login</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <?php if ($q !== ''): ?>
                <h1>Hasil Pencarian</h1>
                <p class="search-info">Menampilkan hasil untuk: <span class="search-query">"<?php echo htmlspecialchars($q); ?>"</span></p>
                <p class="results-count"><?php echo count($produk_list); ?> produk ditemukan</p>
            <?php else: ?>
                <h1>Semua Produk</h1>
                <p class="search-info">Jelajahi seluruh produk yang tersedia</p>
                <p class="results-count"><?php echo count($produk_list); ?> produk tersedia</p>
            <?php endif; ?>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <select class="filter-select" id="sortFilter">
                <option value="">Urutkan</option>
                <option value="popular">Terbaru</option>
                <option value="price-low">Harga Terendah</option>
                <option value="price-high">Harga Tertinggi</option>
            </select>
            <select class="filter-select" id="priceFilter">
                <option value="">Harga</option>
                <option value="0-500000">< Rp 500.000</option>
                <option value="500000-2000000">Rp 500rb - 2jt</option>
                <option value="2000000+">> Rp 2.000.000</option>
            </select>
            <select class="filter-select" id="conditionFilter">
                <option value="">Kondisi</option>
                <option value="Baru">Baru (New/Sealed)</option>
                <option value="Bekas">Bekas (Used/Open Box)</option>
            </select>
            <select class="filter-select" id="categoryFilter">
                <option value="">Kategori</option>
                <option value="Elektronik & Gadget">Elektronik & Gadget</option>
                <option value="Fashion">Fashion</option>
                <option value="Hobi">Hobi</option>
                <option value="Perabotan">Perabotan</option>
            </select>
        </div>

        <!-- Product Grid -->
        <div class="product-grid" id="recommendationGrid">
            <?php foreach ($produk_list as $produk): ?>
                <?php if ($isLoggedIn): ?>
                    <a href="detail_product.php?id=<?= $produk['product_id'] ?>" class="product-card">
                <?php else: ?>
                    <div class="product-card product-card-locked" onclick="showLoginAlert(event)">
                        <div class="lock-overlay">
                            <i class="fas fa-lock"></i>
                            <span>Login untuk melihat</span>
                        </div>
                <?php endif; ?>
                
                        <img src="<?= htmlspecialchars($produk['image']) ?>" alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
                        <div class="product-info">
                            <div class="product-category">
                                <?= getCategoryIcon($produk['category_id']) ?>
                                <?= htmlspecialchars(getCategoryName($produk['category_id'])) ?>
                            </div>
                            <div class="product-name"><?= htmlspecialchars($produk['nama_produk']) ?></div>
                            <div class="product-price">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></div>
                            <div class="product-condition"><?= htmlspecialchars(ucfirst(strtolower($produk['kondisi']))) ?></div>
                        </div>
                
                <?php if ($isLoggedIn): ?>
                    </a>
                <?php else: ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
            
            <?php if (empty($produk_list)): ?>
                <div class="empty-state" style="grid-column: 1/-1;">
                    <i class="fas fa-search"></i>
                    <h3>Produk Tidak Ditemukan</h3>
                    <p>Maaf, kami tidak dapat menemukan produk yang sesuai dengan pencarian Anda.</p>
                    <a href="beranda.php">
                        <i class="fas fa-home"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const recommendationProducts = <?php
            $jsProduk = [];
            foreach ($produk_list as $produk) {
                $jsProduk[] = [
                    'id' => (int)$produk['product_id'],
                    'name' => $produk['nama_produk'],
                    'price' => (int)$produk['harga'],
                    'category' => getCategoryName($produk['category_id']),
                    'condition' => ucfirst(strtolower(trim($produk['kondisi']))),
                    'image' => $produk['image'],
                    'description' => $produk['deskripsi'] ?? '',
                ];
            }
            echo json_encode($jsProduk, JSON_UNESCAPED_UNICODE);
        ?>;

        const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;

        // ✅ Fungsi alert untuk user yang belum login
        function showLoginAlert(event) {
            event.preventDefault();
            event.stopPropagation();
            
            const alertHtml = `
                <div class="custom-alert-overlay" id="loginAlertOverlay">
                    <div class="custom-alert-box">
                        <div class="alert-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h3>Login Diperlukan</h3>
                        <p>Anda harus login terlebih dahulu untuk melihat detail produk</p>
                        <div class="alert-actions">
                            <button onclick="window.location.href='login.php'" class="btn-alert-primary">
                                <i class="fas fa-sign-in-alt"></i> Login Sekarang
                            </button>
                            <button onclick="closeLoginAlert()" class="btn-alert-secondary">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', alertHtml);
            document.body.style.overflow = 'hidden';
        }
        
        function closeLoginAlert() {
            const overlay = document.getElementById('loginAlertOverlay');
            if (overlay) {
                overlay.remove();
                document.body.style.overflow = '';
            }
        }
    </script>
    <script src="filter.js"></script>
</body>
</html>