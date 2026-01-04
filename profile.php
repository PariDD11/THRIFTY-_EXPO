<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$namaUser = isset($_SESSION['nama']) ? $_SESSION['nama'] : "User";
$emailUser = isset($_SESSION['email']) ? $_SESSION['email'] : "";

// Ambil data user dari database
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Ambil jumlah produk user
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM product WHERE user_id = ? AND status = 'aktif'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$produk_count = $stmt->get_result()->fetch_assoc()['total'];

// Ambil jumlah produk terjual
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM product WHERE user_id = ? AND status = 'terjual'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$produk_terjual = $stmt->get_result()->fetch_assoc()['total'];

// Ambil jumlah follower (yang mengikuti user ini)
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM user_follows WHERE following_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$follower_count = $stmt->get_result()->fetch_assoc()['total'];

// Ambil jumlah following (yang diikuti user ini)
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM user_follows WHERE follower_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$following_count = $stmt->get_result()->fetch_assoc()['total'];

// Format nomor HP untuk display
$display_no_hp = $user['no_hp'] ?? '';
if (!empty($display_no_hp) && substr($display_no_hp, 0, 2) === '62') {
    $display_no_hp = '0' . substr($display_no_hp, 2);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - THRIFTID</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #1a1a1a;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 1px 0 rgba(0,0,0,0.05);
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
            text-decoration: none;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: white;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            color: #374151;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }

        /* Container */
        .profile-container {
            max-width: 1100px;
            margin: 100px auto 60px;
            padding: 0 40px;
        }

        /* Profile Header */
        .profile-header-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            margin-bottom: 32px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .profile-header-content {
            display: flex;
            align-items: center;
            gap: 32px;
            margin-bottom: 32px;
        }

        .profile-avatar-large {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            font-weight: 800;
            color: white;
            box-shadow: 0 8px 24px rgba(128, 32, 32, 0.2);
            object-fit: cover;
            flex-shrink: 0;
        }

        .profile-info {
            flex: 1;
        }

        .profile-name {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
            color: #111827;
        }

        .profile-email {
            font-size: 15px;
            color: #6b7280;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profile-email i {
            font-size: 13px;
        }

        /* Stats Row - Inline Style */
        .profile-stats-inline {
            display: flex;
            gap: 40px;
            padding: 24px 0 0 0;
            border-top: 1px solid #f3f4f6;
        }

        .stat-item-inline {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .stat-icon-inline {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
        }

        .stat-icon-inline i {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-radius: 8px;
            font-size: 14px;
        }

        .stat-value-inline {
            font-size: 24px;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.5px;
        }

        /* Quick Actions */
        .profile-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .btn-profile {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: white;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            color: #374151;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }

        .btn-profile:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }

        .btn-profile.primary {
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-color: transparent;
        }

        .btn-profile.primary:hover {
            box-shadow: 0 4px 12px rgba(128, 32, 32, 0.25);
        }

        .btn-profile.danger {
            background: white;
            color: #ef4444;
            border-color: #fecaca;
        }

        .btn-profile.danger:hover {
            background: #fef2f2;
            border-color: #fca5a5;
        }

        /* Tabs */
        .profile-tabs {
            background: white;
            border-radius: 16px;
            padding: 8px;
            display: flex;
            gap: 8px;
            margin-bottom: 32px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .profile-tab {
            flex: 1;
            padding: 14px 20px;
            background: transparent;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            color: #6b7280;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .profile-tab:hover {
            background: #f9fafb;
            color: #374151;
        }

        .profile-tab.active {
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(128, 32, 32, 0.25);
        }

        /* Tab Content */
        .tab-content {
            display: none;
            animation: fadeIn 0.3s ease-in;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Section Header */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .section-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.3px;
        }

        .add-product-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(128, 32, 32, 0.25);
        }

        .add-product-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(128, 32, 32, 0.35);
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .product-card-seller {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            transition: all 0.3s;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .product-card-seller:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .product-card-seller img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .product-placeholder {
            width: 100%;
            height: 220px;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #9ca3af;
        }

        .product-info-seller {
            padding: 16px;
        }

        .product-info-seller h4 {
            font-size: 15px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 8px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price-seller {
            font-size: 18px;
            font-weight: 700;
            color: #802020;
            margin-bottom: 10px;
        }

        .product-status {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            background: #10b981;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .product-status.terjual {
            background: #6b7280;
        }

        .product-actions-seller {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #f3f4f6;
        }

        .btn-small {
            flex: 1;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 600;
            background: #802020;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-small:hover {
            background: #521414;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #ef4444;
        }

        .btn-delete:hover {
            background: #dc2626;
        }

        /* Info Card */
        .info-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .info-group {
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid #f3f4f6;
        }

        .info-group:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .info-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 16px;
            color: #111827;
            font-weight: 500;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        .empty-state-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state p {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 24px;
        }

        .empty-state a {
            color: #802020;
            font-weight: 600;
            text-decoration: none;
        }

        .empty-state a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .profile-container {
                padding: 0 24px;
            }

            .profile-stats-inline {
                gap: 24px;
            }
        }

        @media (max-width: 768px) {
            .nav-container {
                padding: 16px 20px;
            }

            .profile-container {
                margin-top: 80px;
                padding: 0 16px;
            }

            .profile-header-card {
                padding: 28px 20px;
            }

            .profile-header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
                margin-bottom: 24px;
            }

            .profile-name {
                font-size: 24px;
            }

            .profile-avatar-large {
                width: 80px;
                height: 80px;
                font-size: 36px;
            }

            .profile-stats-inline {
                gap: 20px;
                overflow-x: auto;
                padding-bottom: 8px;
            }

            .stat-item-inline {
                min-width: 100px;
            }

            .profile-tabs {
                flex-direction: column;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .info-card {
                padding: 20px;
            }

            .profile-actions {
                flex-direction: column;
            }

            .btn-profile {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            .profile-stats-inline {
                gap: 16px;
            }

            .stat-value-inline {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="beranda.php" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
            <a class="logo" href="beranda.php">THRIFTID</a>
        </div>
    </nav>

    <div class="profile-container">
        <!-- Profile Header with Inline Stats -->
        <div class="profile-header-card">
            <div class="profile-header-content">
                <?php if (!empty($user['foto_profile']) && file_exists($user['foto_profile'])): ?>
                    <img src="<?= htmlspecialchars($user['foto_profile']) ?>" alt="Profile" class="profile-avatar-large">
                <?php else: ?>
                    <div class="profile-avatar-large">
                        <?php echo strtoupper(substr($namaUser, 0, 1)); ?>
                    </div>
                <?php endif; ?>
                
                <div class="profile-info">
                    <div class="profile-name"><?php echo htmlspecialchars($namaUser); ?></div>
                    <div class="profile-email">
                        <i class="fas fa-envelope"></i>
                        <?php echo htmlspecialchars($emailUser); ?>
                    </div>
                    <div class="profile-actions">
                        <a href="kelolaAkun.php" class="btn-profile primary">
                            <i class="fas fa-user-edit"></i>
                            Kelola Akun
                        </a>
                        <a href="orders.php" class="btn-profile">
                            <i class="fas fa-shopping-bag"></i>
                            Pesanan Saya
                        </a>
                        <a href="seller_orders.php" class="btn-profile">
                            <i class="fas fa-box"></i>
                            Pesanan Masuk
                        </a>
                        <a href="logout.php" class="btn-profile danger" onclick="return confirm('Yakin ingin logout?')">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Inline (No Card) -->
            <div class="profile-stats-inline">
                <div class="stat-item-inline">
                    <div class="stat-icon-inline">
                        <i class="fas fa-box"></i>
                        <span>Produk Aktif</span>
                    </div>
                    <div class="stat-value-inline"><?php echo $produk_count; ?></div>
                </div>
                <div class="stat-item-inline">
                    <div class="stat-icon-inline">
                        <i class="fas fa-check-circle"></i>
                        <span>Terjual</span>
                    </div>
                    <div class="stat-value-inline"><?php echo $produk_terjual; ?></div>
                </div>
                <div class="stat-item-inline">
                    <div class="stat-icon-inline">
                        <i class="fas fa-users"></i>
                        <span>Pengikut</span>
                    </div>
                    <div class="stat-value-inline"><?php echo $follower_count; ?></div>
                </div>
                <div class="stat-item-inline">
                    <div class="stat-icon-inline">
                        <i class="fas fa-user-friends"></i>
                        <span>Mengikuti</span>
                    </div>
                    <div class="stat-value-inline"><?php echo $following_count; ?></div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="profile-tabs">
            <button class="profile-tab active" onclick="switchTab('produk')">
                <i class="fas fa-box"></i>
                Produk Saya
            </button>
            <button class="profile-tab" onclick="switchTab('info')">
                <i class="fas fa-info-circle"></i>
                Informasi Akun
            </button>
            <button class="profile-tab" onclick="switchTab('alamat')">
                <i class="fas fa-map-marker-alt"></i>
                Alamat
            </button>
        </div>

        <!-- Tab: Produk Saya -->
        <div id="tab-produk" class="tab-content active">
            <div class="section-header">
                <h2>Produk Saya</h2>
                <a href="jualProduk.php" class="add-product-btn">
                    <i class="fas fa-plus"></i>
                    Tambah Produk
                </a>
            </div>

            <?php
            $stmt = $conn->prepare("SELECT * FROM product WHERE user_id = ? ORDER BY tanggal_upload DESC");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $products = $stmt->get_result();

            if ($products->num_rows > 0):
            ?>
                <div class="products-grid">
                    <?php while ($product = $products->fetch_assoc()): ?>
                        <div class="product-card-seller">
                            <?php if ($product['image'] && file_exists($product['image'])): ?>
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>">
                            <?php else: ?>
                                <div class="product-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            <div class="product-info-seller">
                                <h4><?php echo htmlspecialchars($product['nama_produk']); ?></h4>
                                <div class="product-price-seller">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></div>
                                <span class="product-status <?php echo strtolower($product['status']); ?>">
                                    <?php echo ucfirst($product['status']); ?>
                                </span>
                                <div class="product-actions-seller">
                                    <?php if ($product['status'] != 'terjual'): ?>
                                        <a href="jualProduk.php?edit=<?php echo $product['product_id']; ?>" class="btn-small">Edit</a>
                                        <a href="jualProduk.php?delete=<?php echo $product['product_id']; ?>" class="btn-small btn-delete" onclick="return confirm('Hapus produk?')">Hapus</a>
                                    <?php else: ?>
                                        <div class="sold-badge-small">
                                            <i class="fa fa-lock"></i> Terjual
                                        </div>
                                        <a href="jualProduk.php?delete=<?php echo $product['product_id']; ?>" 
                                           class="btn-small btn-delete" 
                                           onclick="return confirm('Produk sudah terjual. Yakin hapus?')">
                                            Hapus
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Belum ada produk yang dijual</p>
                    <a href="jualProduk.php" class="add-product-btn">
                        <i class="fas fa-plus"></i>
                        Mulai Jual Sekarang
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tab: Informasi Akun -->
        <div id="tab-info" class="tab-content">
            <div class="info-card">
                <div class="info-group">
                    <div class="info-label">
                        <i class="fas fa-user"></i>
                        Nama Lengkap
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($namaUser); ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">
                        <i class="fas fa-envelope"></i>
                        Email
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($emailUser); ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">
                        <i class="fas fa-phone"></i>
                        Nomor Telepon / WhatsApp
                    </div>
                    <div class="info-value">
                        <?php echo !empty($display_no_hp) ? htmlspecialchars($display_no_hp) : '<span style="color:#9ca3af;">Belum diisi</span>'; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Alamat -->
        <div id="tab-alamat" class="tab-content">
            <div class="info-card">
                <div class="info-label" style="margin-bottom: 16px;">
                    <i class="fas fa-map-marker-alt"></i>
                    Alamat Pengiriman
                </div>
                <div class="info-value" style="line-height: 1.8; color: #374151;">
                    <?php 
                    if (!empty($user['alamat'])) {
                        echo nl2br(htmlspecialchars($user['alamat']));
                    } else {
                        echo '<span style="color:#9ca3af;">Alamat belum diisi. <a href="kelolaAkun.php" style="color:#802020; font-weight:600;">Lengkapi sekarang</a></span>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            document.querySelectorAll('.profile-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            document.getElementById('tab-' + tabName).classList.add('active');
            event.target.closest('.profile-tab').classList.add('active');
        }
    </script>
</body>
</html>