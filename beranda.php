<?php
session_start();
include 'koneksi.php';

// --- LOGIKA CEK LOGIN ---
$isLoggedIn = isset($_SESSION['user_id']);
$unread_count = 0;
$uid = 0; //  INISIALISASI DEFAULT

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
$namaUser = isset($_SESSION['nama']) ? $_SESSION['nama'] : "Pengunjung";
$emailUser = isset($_SESSION['email']) ? $_SESSION['email'] : "Email tidak tersedia";

// --- AMBIL SEMUA PRODUK AKTIF DARI DATABASE ---
$produk_list = [];
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 15;
$offset = ($page - 1) * $perPage;

//  CEK FILTER FOLLOWING
$filterFollowing = isset($_GET['following']) && $_GET['following'] === '1';

// Query dasar
$baseQuery = "SELECT product_id, nama_produk, deskripsi, harga, kondisi, image, category_id, user_id 
              FROM product 
              WHERE status = 'aktif' AND user_id != ?";

// Jika filter following aktif dan user login
if ($filterFollowing && $isLoggedIn) {
    $baseQuery .= " AND user_id IN (
        SELECT following_id FROM user_follows WHERE follower_id = ?
    )";
}

$baseQuery .= " ORDER BY tanggal_upload DESC LIMIT ? OFFSET ?";

// Hitung total produk
$countQuery = "SELECT COUNT(*) as total FROM product WHERE status = 'aktif' AND user_id != ?";
if ($filterFollowing && $isLoggedIn) {
    $countQuery .= " AND user_id IN (
        SELECT following_id FROM user_follows WHERE follower_id = ?
    )";
}

if ($filterFollowing && $isLoggedIn) {
    $stmtTotal = $conn->prepare($countQuery);
    $stmtTotal->bind_param("ii", $uid, $uid);
} else {
    $stmtTotal = $conn->prepare($countQuery);
    $stmtTotal->bind_param("i", $uid);
}

$stmtTotal->execute();
$totalProduk = $stmtTotal->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalProduk / $perPage);

// Ambil data produk
if ($filterFollowing && $isLoggedIn) {
    $stmt = $conn->prepare($baseQuery);
    $stmt->bind_param("iiii", $uid, $uid, $perPage, $offset);
} else {
    $stmt = $conn->prepare($baseQuery);
    $stmt->bind_param("iii", $uid, $perPage, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $produk_list[] = [
        'id' => $row['product_id'],
        'name' => $row['nama_produk'],
        'price' => (int) $row['harga'],
        'description' => $row['deskripsi'] ?? 'Deskripsi tidak tersedia.',
        'condition' => ucfirst(strtolower(trim($row['kondisi'] ?? ''))),
        'icon' => getCategoryIcon($row['category_id']),
        'category' => getCategoryName($row['category_id']),
        'image' => $row['image']
    ];
}

function getCategoryIcon($cat_id)
{
    $icons = [
        1 => '<i class="fa-solid fa-mobile-screen"></i>',
        2 => '<i class="fa-solid fa-shirt"></i>',
        3 => '<i class="fa-solid fa-book"></i>',
        4 => '<i class="fa-solid fa-bed"></i>'
    ];
    return $icons[$cat_id] ?? '<i class="fa-solid fa-box"></i>';
}

function getCategoryName($cat_id)
{
    $categories = [
        1 => 'Elektronik & Gadget',
        2 => 'Fashion',
        3 => 'Hobi',
        4 => 'Perabotan'
    ];
    return $categories[$cat_id] ?? 'Lainnya';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THRIFTID - Marketplace Barang Bekas Terpercaya</title>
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

        /* ===== HERO BANNER ===== */
        .hero-banner {
            position: relative;
            height: 400px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 60px rgba(128, 32, 32, 0.2);
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            border-radius: 50%;
            top: -300px;
            right: -200px;
            animation: pulse 20s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.1) rotate(180deg); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            padding: 0 40px;
        }

        .hero-content h1 {
            font-size: 56px;
            font-weight: 900;
            margin-bottom: 16px;
            letter-spacing: -1px;
            text-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .hero-content p {
            font-size: 18px;
            opacity: 0.95;
            font-weight: 500;
        }

        /* ===== FILTER BAR MODERN ===== */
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

        /* ===== PRODUCT SECTION ===== */
        .product-section {
            margin-bottom: 60px;
        }

        .section-title {
            font-size: 28px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 24px;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 32px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            border-radius: 2px;
        }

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

        /* ===== PAGINATION MODERN ===== */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 48px 0;
        }

        .page-btn {
            padding: 10px 16px;
            border-radius: 10px;
            background: white;
            color: #374151;
            border: 1.5px solid #e5e7eb;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s;
            min-width: 44px;
            text-align: center;
        }

        .page-btn.active {
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-color: #802020;
        }

        .page-btn:hover:not(.active) {
            background: #f9fafb;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }

        /* ===== FOOTER MODERN ===== */
        footer {
            background: #111827;
            color: white;
            padding: 60px 32px 32px;
            margin-top: 80px;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 48px;
            margin-bottom: 40px;
        }

        .footer-section h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 12px;
        }

        .footer-section ul li a {
            color: #9ca3af;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .footer-section ul li a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 24px;
            border-top: 1px solid #374151;
            color: #6b7280;
            font-size: 13px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* ===== RESPONSIVE ===== */
        @media only screen and (max-width: 768px) {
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

            .hero-banner {
                height: 240px;
                margin-bottom: 32px;
            }

            /* gabungan dari 480px -> pakai clamp biar fleksibel */
            .hero-content h1 {
                font-size: clamp(24px, 6vw, 32px);
                line-height: 1.15;
            }

            .hero-content p {
                font-size: 14px;
            }

            /* grid adaptif: kalau layar sempit, otomatis bisa jadi 1 kolom tanpa breakpoint 480 */
            .product-grid {
                grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
                gap: 12px;
            }

            .product-card img {
                height: clamp(160px, 34vw, 180px);
            }

            .product-info {
                padding: 16px;
            }

            .product-name {
                font-size: 14px;
            }

            .product-price {
                font-size: clamp(18px, 4.6vw, 22px);
            }

            .filter-bar {
                padding: 16px;
            }

            .filter-select {
                min-width: 120px;
                font-size: 13px;
            }
        }

        /*  FILTER FOLLOWING TOGGLE */
        .filter-following {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: white;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 600;
            font-size: 14px;
            color: #374151;
            user-select: none;
        }

        .filter-following:hover {
            border-color: #802020;
            background: #fef2f2;
        }

        .filter-following.active {
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-color: #802020;
        }

        .filter-following input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: white;
        }

        .filter-following.active input[type="checkbox"] {
            accent-color: white;
        }

        .filter-following i {
            font-size: 16px;
        }

        /*  BADGE UNTUK JUMLAH TOKO DIIKUTI */
        .following-count {
            background: #ef4444;
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
            margin-left: 4px;
        }

        /*  EMPTY STATE UNTUK FILTER FOLLOWING */
        .no-following-products {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 16px;
            margin: 40px 0;
        }

        .no-following-products i {
            font-size: 64px;
            color: #d1d5db;
            margin-bottom: 20px;
        }

        .no-following-products h3 {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 12px;
        }

        .no-following-products p {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 24px;
        }

        .no-following-products .btn-explore {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .no-following-products .btn-explore:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(128, 32, 32, 0.3);
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="header-main">
                <a class="logo" href="beranda.php">THRIFTID</a>
                <form action="cari.php" method="get" class="search-bar">
                    <input type="text" name="q" placeholder="Cari produk..." class="search-input">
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
                            <span><?php echo htmlspecialchars($namaUser); ?></span>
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

    <div class="container" id="mainContent">
        <!-- Hero Banner -->
        <div class="hero-banner">
            <div class="hero-content">
                <h1>Selamat Datang di THRIFTID</h1>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <?php if ($isLoggedIn): ?>
                <?php
                // Hitung jumlah toko yang diikuti
                $stmtFollowingCount = $conn->prepare("SELECT COUNT(*) as total FROM user_follows WHERE follower_id = ?");
                $stmtFollowingCount->bind_param("i", $uid);
                $stmtFollowingCount->execute();
                $followingCount = $stmtFollowingCount->get_result()->fetch_assoc()['total'];
                ?>
                <label class="filter-following <?= $filterFollowing ? 'active' : '' ?>" id="filterFollowingToggle">
                    <input 
                        type="checkbox" 
                        id="followingCheckbox" 
                        <?= $filterFollowing ? 'checked' : '' ?>
                        onchange="toggleFollowingFilter(this.checked)"
                    >
                    <i class="fa-solid fa-heart"></i>
                    <span>Toko yang Diikuti</span>
                    <?php if ($followingCount > 0): ?>
                        <span class="following-count"><?= $followingCount ?></span>
                    <?php endif; ?>
                </label>
            <?php endif; ?>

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

        <!-- Recommendations -->
        <div class="product-section">
            <div class="section-title">
                <?php if ($filterFollowing && $isLoggedIn): ?>
                    <i class="fa-solid fa-heart"></i> Produk dari Toko yang Diikuti
                <?php else: ?>
                    Rekomendasi Untuk Anda
                <?php endif; ?>
            </div>
            
            <?php if (empty($produk_list) && $filterFollowing): ?>
                <!--  EMPTY STATE JIKA TIDAK ADA PRODUK DARI TOKO YANG DIIKUTI -->
                <div class="no-following-products">
                    <i class="fa-solid fa-heart-crack"></i>
                    <h3>Belum Ada Produk</h3>
                    <p>Anda Belum mengikuti toko manapun atau toko yang Anda ikuti belum memiliki produk aktif saat ini.<br>Coba jelajahi toko lain dan follow untuk mendapatkan update produk terbaru!</p>
                    <a href="?following=0" class="btn-explore" onclick="document.getElementById('followingCheckbox').checked = false;">
                        <i class="fa-solid fa-compass"></i>
                        Jelajahi Semua Produk
                    </a>
                </div>
            <?php else: ?>
                <div class="product-grid" id="recommendationGrid">
                    <?php foreach ($produk_list as $produk): ?>
                        <?php if ($isLoggedIn): ?>
                            <a href="detail_product.php?id=<?= $produk['id'] ?>" class="product-card">
                        <?php else: ?>
                            <div class="product-card product-card-locked" onclick="showLoginAlert(event)">
                                <div class="lock-overlay">
                                    <i class="fas fa-lock"></i>
                                    <span>Login untuk melihat</span>
                                </div>
                        <?php endif; ?>
                        
                                <div class="product-image">
                                    <img src="<?= htmlspecialchars($produk['image']) ?>" alt="<?= htmlspecialchars($produk['name']) ?>">
                                </div>
                                <div class="product-info">
                                    <div class="product-category">
                                        <?= $produk['icon'] ?>
                                        <?= htmlspecialchars($produk['category']) ?>
                                    </div>
                                    <div class="product-name"><?= htmlspecialchars($produk['name']) ?></div>
                                    <div class="product-price">Rp <?= number_format($produk['price'], 0, ',', '.') ?></div>
                                    <div class="product-condition"><?= htmlspecialchars($produk['condition']) ?></div>
                                </div>
                        
                        <?php if ($isLoggedIn): ?>
                            </a>
                        <?php else: ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page-1; ?>" class="page-btn">&laquo;</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= min($totalPages, 5); $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="page-btn<?php if ($i == $page) echo ' active'; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page+1; ?>" class="page-btn">&raquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>LAYANAN PELANGGAN</h3>
                <ul>
                    <li><a href="report.php">Laporan</a></li>
                    <li><a href="customerservice.php">Customer Service</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>TENTANG THRIFTID</h3>
                <ul>
                    <li><a href="index.php">Tentang Kami</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>IKUTI KAMI</h3>
                <ul>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="https://www.instagram.com/barkas.jogjaofficial">Instagram</a></li>
                    <li><a href="#">Twitter</a></li>
                    <li><a href="#">YouTube</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            © 2025 THRIFTID. Platform Jual Beli Barang Bekas Terpercaya di Indonesia.
        </div>
    </footer>

    <script>
        const databaseProducts = <?php echo json_encode($produk_list); ?>;
        const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
        const userId = <?php echo $isLoggedIn ? $_SESSION['user_id'] : 'null'; ?>;

        //  TOGGLE FILTER FOLLOWING
        function toggleFollowingFilter(isChecked) {
            const currentUrl = new URL(window.location.href);
            
            if (isChecked) {
                currentUrl.searchParams.set('following', '1');
            } else {
                currentUrl.searchParams.delete('following');
            }
            
            // Reset page ke 1 saat toggle filter
            currentUrl.searchParams.delete('page');
            
            window.location.href = currentUrl.toString();
        }

        //  UPDATE ACTIVE STATE TOGGLE
        document.addEventListener('DOMContentLoaded', function() {
            const checkbox = document.getElementById('followingCheckbox');
            const toggle = document.getElementById('filterFollowingToggle');
            
            if (checkbox && toggle) {
                if (checkbox.checked) {
                    toggle.classList.add('active');
                }
            }
        });

        // ... existing scripts (showLoginAlert, etc) ...
    </script>
    <script src="script.js"></script>
    <script src="filter.js"></script>
</body>
</html>