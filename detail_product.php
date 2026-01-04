<?php
session_start();
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: beranda.php');
    exit;
}

$product_id = (int)$_GET['id'];

// ✅ TAMBAH u.no_hp DI QUERY
$stmt = $conn->prepare("SELECT p.*, c.nama_kategori, 
                        u.user_id as seller_id, 
                        u.nama as seller_name, 
                        u.email as seller_email,
                        u.no_hp as seller_whatsapp, /* ✅ TAMBAH INI */
                        u.foto_profile as seller_photo 
                        FROM product p 
                        LEFT JOIN category c ON p.category_id = c.category_id 
                        LEFT JOIN users u ON p.user_id = u.user_id
                        WHERE p.product_id = ? AND p.status = 'aktif'");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: beranda.php');
    exit;
}

$product = $result->fetch_assoc();
$isLoggedIn = isset($_SESSION['user_id']);
$current_user_id = $isLoggedIn ? $_SESSION['user_id'] : 0;

// Cek follow status
$isFollowing = false;
if ($isLoggedIn && $product['seller_id'] != $current_user_id) {
    $stmt_follow = $conn->prepare("SELECT * FROM user_follows WHERE follower_id = ? AND following_id = ?");
    $stmt_follow->bind_param("ii", $current_user_id, $product['seller_id']);
    $stmt_follow->execute();
    $isFollowing = $stmt_follow->get_result()->num_rows > 0;
}

// Hitung followers
$stmt_followers = $conn->prepare("SELECT COUNT(*) as total FROM user_follows WHERE following_id = ?");
$stmt_followers->bind_param("i", $product['seller_id']);
$stmt_followers->execute();
$followers_result = $stmt_followers->get_result();
$followers_count = $followers_result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['nama_produk']); ?> - Thrifty</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
            overflow-x: hidden;
        }

        /* ========================================
           DETAIL CONTAINER
           ======================================== */
        .detail-container {
            max-width: 1400px;
            margin: 100px auto 60px;
            padding: 0 24px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            color: #666;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
            padding: 8px 16px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .back-link:hover {
            color: #802020;
            transform: translateX(-4px);
            box-shadow: 0 4px 12px rgba(128,32,32,0.15);
        }

        /* ========================================
           PRODUCT DETAIL GRID
           ======================================== */
        .product-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }

        /* ========================================
           IMAGE SECTION
           ======================================== */
        .product-image-section {
            position: relative;
        }

        .product-image-large {
            width: 100%;
            height: 500px;
            object-fit: cover;
            background: #f5f5f5;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }

        .product-image-large:hover {
            transform: scale(1.02);
        }

        /* ========================================
           PRODUCT INFO
           ======================================== */
        .product-info-detail h1 {
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 16px;
            color: #181818;
            line-height: 1.3;
        }

        .product-category-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(128,32,32,0.1);
            color: #802020;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        /* ========================================
           PRICE SECTION
           ======================================== */
        .price-section {
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            padding: 24px;
            border-radius: 16px;
            margin: 24px 0;
            box-shadow: 0 8px 24px rgba(128,32,32,0.3);
        }

        .price-main {
            font-size: 42px;
            font-weight: 900;
            color: white;
            margin-bottom: 8px;
        }

        .price-label {
            color: rgba(255,255,255,0.9);
            font-size: 14px;
            font-weight: 600;
        }

        /* ========================================
           META INFO
           ======================================== */
        .product-meta-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin: 24px 0;
        }

        .meta-item {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }

        .meta-item:hover {
            border-color: #802020;
            background: rgba(128,32,32,0.05);
            transform: translateY(-2px);
        }

        .meta-item strong {
            display: block;
            font-size: 13px;
            color: #666;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .meta-item span {
            font-size: 16px;
            font-weight: 700;
            color: #181818;
        }

        /* ========================================
           SELLER SECTION
           ======================================== */
        .seller-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 24px;
            border-radius: 16px;
            margin: 24px 0;
            border: 2px solid #e9ecef;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        }

        .seller-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 2px solid #e9ecef;
        }

        .seller-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            font-size: 26px;
            font-weight: 900;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 4px solid white;
            box-shadow: 0 4px 16px rgba(128,32,32,0.3);
            flex-shrink: 0;
        }

        .seller-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .seller-info {
            flex: 1;
        }

        .seller-info h3 {
            margin: 0 0 8px 0;
            font-size: 20px;
            font-weight: 700;
            color: #181818;
        }

        .seller-stats {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #666;
            font-weight: 600;
        }

        .seller-stats i {
            color: #802020;
        }

        /* ========================================
           SELLER ACTIONS
           ======================================== */
        .seller-actions {
            display: flex;
            gap: 12px;
            margin-top: 16px;
        }

        .btn-chat-seller {
            flex: 1;
            padding: 14px 20px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            box-shadow: 0 4px 16px rgba(128,32,32,0.3);
        }

        .btn-chat-seller:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(128,32,32,0.4);
        }

        .btn-follow {
            padding: 14px 24px;
            background: white;
            color: #802020;
            border: 2px solid #802020;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            font-size: 15px;
            transition: all 0.3s;
        }

        .btn-follow:hover,
        .btn-follow.following {
            background: #802020;
            color: white;
            transform: translateY(-2px);
        }

        /* ========================================
           DESCRIPTION SECTION
           ======================================== */
        .description-section {
            margin: 32px 0;
            padding: 24px;
            background: white;
            border-radius: 16px;
            border: 2px solid #e9ecef;
        }

        .description-section h3 {
            font-size: 20px;
            font-weight: 700;
            color: #181818;
            margin-bottom: 16px;
            position: relative;
            padding-left: 20px;
        }

        .description-section h3::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 24px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            border-radius: 3px;
        }

        .description-section p {
            line-height: 1.8;
            color: #666;
            font-size: 15px;
        }

        /* ========================================
           ACTION BUTTONS
           ======================================== */
        .action-buttons {
            display: flex;
            gap: 16px;
            margin-top: 32px;
            position: sticky;
            bottom: 24px;
            background: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 -4px 24px rgba(0,0,0,0.12);
        }

        .btn-add-cart,
        .btn-buy-now {
            flex: 1;
            padding: 16px 24px;
            font-size: 16px;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-add-cart {
            background: white;
            color: #802020;
            border: 2px solid #802020;
        }

        .btn-add-cart:hover {
            background: #802020;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(128,32,32,0.3);
        }

        .btn-buy-now {
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            box-shadow: 0 4px 16px rgba(128,32,32,0.3);
        }

        .btn-buy-now:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(128,32,32,0.4);
        }

        /* ========================================
           RESPONSIVE DESIGN
           ======================================== */
        @media (max-width: 1200px) {
            .detail-container {
                max-width: 1100px;
            }

            .product-detail-grid {
                gap: 32px;
                padding: 32px;
            }

            .product-image-large {
                height: 450px;
            }
        }

        @media (max-width: 900px) {
            .detail-container {
                margin-top: 90px;
                padding: 16px;
            }

            .product-detail-grid {
                grid-template-columns: 1fr;
                padding: 24px;
                gap: 24px;
            }

            .product-image-large {
                height: 350px;
            }

            .product-info-detail h1 {
                font-size: 26px;
            }

            .price-main {
                font-size: 36px;
            }

            .product-meta-info {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .detail-container {
                margin-top: 80px;
            }

            .product-detail-grid {
                padding: 20px;
                border-radius: 16px;
            }

            .product-image-large {
                height: 300px;
                border-radius: 12px;
            }

            .product-info-detail h1 {
                font-size: 22px;
            }

            .price-section {
                padding: 20px;
            }

            .price-main {
                font-size: 32px;
            }

            .seller-header {
                flex-direction: row;
                align-items: center;
            }

            .seller-avatar {
                width: 56px;
                height: 56px;
                font-size: 22px;
            }

            .seller-actions {
                flex-direction: column;
            }

            .btn-follow {
                width: 100%;
            }

            .action-buttons {
                flex-direction: column;
                position: static;
                padding: 16px;
                margin-top: 24px;
            }

            .btn-add-cart,
            .btn-buy-now {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .detail-container {
                margin-top: 70px;
                padding: 12px;
            }

            .back-link {
                font-size: 14px;
                padding: 6px 12px;
            }

            .product-detail-grid {
                padding: 16px;
            }

            .product-image-large {
                height: 240px;
            }

            .product-info-detail h1 {
                font-size: 20px;
            }

            .product-category-badge {
                font-size: 12px;
                padding: 6px 12px;
            }

            .price-main {
                font-size: 28px;
            }

            .meta-item {
                padding: 16px;
            }

            .meta-item strong {
                font-size: 12px;
            }

            .meta-item span {
                font-size: 14px;
            }

            .seller-section {
                padding: 20px;
            }

            .seller-avatar {
                width: 48px;
                height: 48px;
                font-size: 20px;
            }

            .seller-info h3 {
                font-size: 16px;
            }

            .seller-stats {
                font-size: 13px;
            }

            .description-section {
                padding: 20px;
            }

            .description-section h3 {
                font-size: 18px;
            }

            .description-section p {
                font-size: 14px;
            }

            .btn-chat-seller,
            .btn-follow,
            .btn-add-cart,
            .btn-buy-now {
                padding: 12px 16px;
                font-size: 14px;
            }
        }

        @media (max-width: 360px) {
            .detail-container {
                margin-top: 75px;
            }

            .product-image-large {
                height: 200px;
            }

            .product-info-detail h1 {
                font-size: 18px;
            }

            .price-main {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-content">
            <div class="header-main">
                <a href="beranda.php" class="logo">THRIFTY</a>
                <div class="header-icons">
                    <button class="icon-btn" onclick="location.href='beranda.php'">
                        <i class="fa-solid fa-angle-left fa-lg" style="color: #ffffffff;"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="detail-container">

        <div class="product-detail-grid">
            <!-- Left Column: Image -->
            <div class="product-image-section">
                <?php if ($product['image']): ?>
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                        alt="<?php echo htmlspecialchars($product['nama_produk']); ?>" 
                        class="product-image-large">
                <?php else: ?>
                    <div class="product-image-large" style="display:flex; align-items:center; justify-content:center; font-size:80px; color:#ccc;">
                        <i class="fas fa-image"></i>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Info -->
            <div class="product-info-detail">
                <!-- Category Badge -->
                <div class="product-category-badge">
                    <i class="fas fa-tag"></i>
                    <?php echo htmlspecialchars($product['nama_kategori'] ?? 'Lainnya'); ?>
                </div>

                <!-- Product Name -->
                <h1><?php echo htmlspecialchars($product['nama_produk']); ?></h1>

                <!-- Price Section -->
                <div class="price-section">
                    <div class="price-label">Harga</div>
                    <div class="price-main">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></div>
                </div>

                <!-- Meta Info -->
                <div class="product-meta-info">
                    <div class="meta-item">
                        <strong><i class="fas fa-box"></i> Kondisi</strong>
                        <span><?php echo htmlspecialchars($product['kondisi'] ?? 'Tidak tersedia'); ?></span>
                    </div>
                    <div class="meta-item">
                        <strong><i class="fas fa-check-circle"></i> Status</strong>
                        <span style="color: #4CAF50;">Tersedia</span>
                    </div>
                </div>

                <!-- Seller Section -->
                <?php if ($product['seller_id'] != $current_user_id): ?>
                <div class="seller-section">
                    <div class="seller-header">
                        <?php if (!empty($product['seller_photo']) && file_exists($product['seller_photo'])): ?>
                            <div class="seller-avatar">
                                <img src="<?= htmlspecialchars($product['seller_photo']) ?>" 
                                     alt="<?= htmlspecialchars($product['seller_name']) ?>">
                            </div>
                        <?php else: ?>
                            <div class="seller-avatar">
                                <?php echo strtoupper(substr($product['seller_name'], 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="seller-info">
                            <h3><?php echo htmlspecialchars($product['seller_name']); ?></h3>
                            <div class="seller-stats">
                                <i class="fas fa-users"></i>
                                <span><?php echo $followers_count; ?> Pengikut</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="seller-actions">
                        <!--  WHATSAPP BUTTON -->
                        <?php if (!empty($product['seller_whatsapp'])): ?>
                            <?php 
                            // Format nomor WA
                            $wa_number = $product['seller_whatsapp'];
                            
                            
                            $product_name = urlencode($product['nama_produk']);
                            $product_price = number_format($product['harga'], 0, ',', '.');
                            $wa_message = urlencode("Halo, saya tertarik dengan produk *{$product['nama_produk']}* (Rp {$product_price}). Apakah masih tersedia?");
                            ?>
                            
                            <a href="https://wa.me/<?php echo $wa_number; ?>?text=<?php echo $wa_message; ?>" 
                               class="btn-chat-seller" 
                               target="_blank"
                               rel="noopener noreferrer">
                                <i class="fab fa-whatsapp"></i>
                                Chat via WhatsApp
                            </a>
                        <?php else: ?>
                            <button class="btn-chat-seller btn-chat-disabled" 
                                    onclick="alert('Penjual belum mengatur nomor WhatsApp.')">
                                <i class="fas fa-comment-slash"></i>
                                WhatsApp Tidak Tersedia
                            </button>
                        <?php endif; ?>
                        
                        <?php if ($isLoggedIn): ?>
                        <button class="btn-follow <?php echo $isFollowing ? 'following' : ''; ?>" 
                                id="followBtn" 
                                onclick="toggleFollow()">
                            <i class="fas fa-<?php echo $isFollowing ? 'check' : 'plus'; ?>"></i>
                            <?php echo $isFollowing ? 'Mengikuti' : 'Ikuti'; ?>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Description -->
                <div class="description-section">
                    <h3>Deskripsi Produk</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['deskripsi'] ?? 'Tidak ada deskripsi.')); ?></p>
                </div>

                <!-- Action Buttons -->
                <?php if ($product['seller_id'] != $current_user_id): ?>
                <div class="action-buttons">
                    <button class="btn-add-cart" onclick="addToCartDetail(<?php echo $product['product_id']; ?>)">
                        <i class="fas fa-shopping-cart"></i>
                        Tambah Keranjang
                    </button>
                    <button class="btn-buy-now" onclick="buyNowDetail(<?php echo $product['product_id']; ?>)">
                        <i class="fas fa-bolt"></i>
                        Beli Sekarang
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Load JavaScript eksternal -->
    <script src="detail_product.js"></script>
    <script>
        const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
        const sellerId = <?php echo $product['seller_id']; ?>;
        const sellerName = <?php echo json_encode($product['seller_name']); ?>;
        const currentUserId = <?php echo $current_user_id; ?>;
        let isFollowing = <?php echo $isFollowing ? 'true' : 'false'; ?>;

        // Set data produk dari PHP ke JavaScript
        setProductData(<?php echo json_encode([
            'id' => $product['product_id'],
            'name' => $product['nama_produk'],
            'price' => (int)$product['harga'],
            'image' => $product['image'],
            'category' => $product['nama_kategori'] ?? 'Lainnya'
        ]); ?>);

        // Toggle Follow (TETAP ADA)
        async function toggleFollow() {
            if (!isLoggedIn) {
                alert('Silakan login terlebih dahulu');
                window.location.href = 'login.php';
                return;
            }

            const btn = document.getElementById('followBtn');
            btn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('following_id', sellerId);
                formData.append('action', isFollowing ? 'unfollow' : 'follow');

                const response = await fetch('toggle_follow.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    isFollowing = !isFollowing;
                    btn.innerHTML = `<i class="fas fa-${isFollowing ? 'check' : 'plus'}"></i> ${isFollowing ? 'Mengikuti' : 'Ikuti'}`;
                    btn.classList.toggle('following', isFollowing);
                    
                    const statsDiv = document.querySelector('.seller-stats');
                    if (statsDiv) {
                        const currentCount = parseInt(statsDiv.textContent.match(/\d+/)[0]);
                        const newCount = isFollowing ? currentCount + 1 : currentCount - 1;
                        statsDiv.innerHTML = `<i class="fas fa-users"></i> ${newCount} Pengikut`;
                    }
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            } finally {
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>