<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$message = '';
$edit_product = null;

// Ambil data produk user
$stmt = $conn->prepare("SELECT * FROM product WHERE user_id = ? ORDER BY product_id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Ambil data produk untuk diedit jika ada parameter edit
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM product WHERE product_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $edit_id, $user_id);
    $stmt->execute();
    $edit_product = $stmt->get_result()->fetch_assoc();
}

// Proses tambah/edit produk
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_produk']);
    $harga = intval($_POST['harga']);
    $deskripsi = trim($_POST['deskripsi']);
    $kategori = intval($_POST['category_id']);
    $kondisi = $_POST['kondisi'];
    $status = $_POST['status'];
    $image = '';

    // Upload gambar jika ada
    if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
        $img_name = time() . '_' . basename($_FILES['image']['name']);
        $target = 'uploads/' . $img_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image = $target;
        }
    }

    // Edit produk
    if (isset($_POST['edit_id']) && $_POST['edit_id']) {
        $edit_id = intval($_POST['edit_id']);
        if ($image) {
            $stmt = $conn->prepare("UPDATE product SET nama_produk=?, harga=?, deskripsi=?, category_id=?, kondisi=?, status=?, image=? WHERE product_id=? AND user_id=?");
            $stmt->bind_param("sisissii", $nama, $harga, $deskripsi, $kategori, $kondisi, $status, $image, $edit_id, $user_id);
        } else {
            $stmt = $conn->prepare("UPDATE product SET nama_produk=?, harga=?, deskripsi=?, category_id=?, kondisi=?, status=? WHERE product_id=? AND user_id=?");
            $stmt->bind_param("sisissii", $nama, $harga, $deskripsi, $kategori, $kondisi, $status, $edit_id, $user_id);
        }
        if ($stmt->execute()) {
            echo "<script>alert('Produk berhasil diperbarui!'); window.location.href='jualProduk.php';</script>";
            exit();
        } else {
            $message = "Gagal memperbarui produk.";
        }
    }
    // Tambah produk baru
    else {
        $stmt = $conn->prepare("INSERT INTO product (user_id, nama_produk, harga, deskripsi, category_id, kondisi, status, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isisssss", $user_id, $nama, $harga, $deskripsi, $kategori, $kondisi, $status, $image);
        if ($stmt->execute()) {
            echo "<script>alert('✅ Produk berhasil ditambahkan!'); window.location.href='jualProduk.php';</script>";
            exit();
        } else {
            $message = "Gagal menambah produk.";
        }
    }
}

// Hapus produk
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM product WHERE product_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $del_id, $user_id);
    if ($stmt->execute()) {
        echo "<script>alert(' Produk berhasil dihapus!'); window.location.href='jualProduk.php';</script>";
        exit();
    } else {
        $message = "Gagal menghapus produk.";
    }
}

// Kategori
function getCategoryName($id) {
    $cat = [1 => 'Elektronik & Gadget', 2 => 'Fashion', 3 => 'Hobi', 4 => 'Perabotan', 5 => 'Lainnya'];
    return $cat[$id] ?? 'Lainnya';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jual Produk - THRIFTID</title>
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

        /* ✅ Navigation - LOGO KIRI, TOMBOL KANAN */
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
            cursor: pointer;
        }

        .btn-back:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }

        /* Container */
        .seller-container {
            max-width: 1400px;
            margin: 100px auto 60px;
            padding: 0 40px;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .page-header h1 {
            font-size: 36px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .page-header p {
            font-size: 16px;
            color: #6b7280;
        }

        /* Alert */
        .alert {
            max-width: 600px;
            margin: 0 auto 32px;
            background: white;
            border-radius: 16px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border-left: 4px solid #ff9800;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert i {
            color: #f59e0b;
            font-size: 20px;
        }

        .alert span {
            color: #92400e;
            font-weight: 600;
        }

        /* Main Layout */
        .main-layout {
            display: grid;
            grid-template-columns: 480px 1fr;
            gap: 32px;
            align-items: start;
        }

        /* Form Section */
        .form-section {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 120px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 32px;
            letter-spacing: -0.3px;
        }

        .section-title i {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-radius: 12px;
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
            color: #374151;
            margin-bottom: 8px;
            letter-spacing: -0.1px;
        }

        .required {
            color: #ef4444;
        }

        .form-input,
        .form-textarea,
        .form-select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            font-family: inherit;
            color: #111827;
            background: #fafafa;
            transition: all 0.2s;
        }

        .form-input:focus,
        .form-textarea:focus,
        .form-select:focus {
            outline: none;
            border-color: #802020;
            background: white;
            box-shadow: 0 0 0 4px rgba(128, 32, 32, 0.05);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-hint {
            font-size: 13px;
            color: #6b7280;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* File Upload */
        .file-upload-wrapper {
            margin-top: 8px;
        }

        .custom-file-upload {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(128, 32, 32, 0.25);
        }

        .custom-file-upload:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(128, 32, 32, 0.35);
        }

        input[type="file"] {
            display: none;
        }

        #file-name {
            font-size: 13px;
            color: #6b7280;
            margin-top: 8px;
            display: block;
        }

        #image-preview {
            margin-top: 16px;
        }

        #image-preview img {
            max-width: 100%;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 32px;
            padding-top: 32px;
            border-top: 1px solid #f3f4f6;
        }

        .btn {
            flex: 1;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: -0.2px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            box-shadow: 0 4px 16px rgba(128, 32, 32, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(128, 32, 32, 0.35);
        }

        .btn-secondary {
            background: white;
            color: #374151;
            border: 2px solid #e5e7eb;
        }

        .btn-secondary:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }

        /* Products Section */
        .products-section {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 24px;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            transition: all 0.3s;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-placeholder {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #9ca3af;
        }

        .product-card-info {
            padding: 20px;
        }

        .product-card-info h4 {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 12px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            font-size: 20px;
            font-weight: 700;
            color: #802020;
            margin-bottom: 12px;
        }

        .product-meta {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .status-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .status-aktif {
            background: #10b981;
        }

        .status-nonaktif {
            background: #6b7280;
        }

        .status-terjual {
            background: #f59e0b;
        }

        .product-actions {
            display: flex;
            gap: 8px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #f3f4f6;
        }

        .btn-sm {
            flex: 1;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-edit {
            background: #802020;
            color: white;
        }

        .btn-edit:hover {
            background: #521414;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #ef4444;
            color: white;
        }

        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
        }

        .empty-state-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state h3 {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 15px;
            color: #6b7280;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .main-layout {
                grid-template-columns: 420px 1fr;
            }
        }

        @media (max-width: 1024px) {
            .seller-container {
                padding: 0 24px;
            }

            .main-layout {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .form-section {
                position: relative;
                top: 0;
            }
        }

        @media (max-width: 768px) {
            .nav-container {
                padding: 16px 20px;
            }

            .seller-container {
                margin-top: 80px;
                padding: 0 16px;
            }

            .page-header h1 {
                font-size: 28px;
            }

            .form-section,
            .products-section {
                padding: 28px 20px;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }

            .product-card img,
            .product-placeholder {
                height: 160px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- ✅ Navigation - Logo Kiri, Tombol Kanan -->
    <nav class="navbar">
        <div class="nav-container">
            <button class="btn-back" onclick="location.href='profile.php'">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Profil
            </button>
            <a class="logo" href="beranda.php">THRIFTID</a>
        </div>
    </nav>

    <div class="seller-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><?php echo $edit_product ? 'Edit Produk' : 'Jual Produk'; ?></h1>
            <p><?php echo $edit_product ? 'Perbarui informasi produk Anda' : 'Mulai jual barang bekasmu sekarang'; ?></p>
        </div>

        <!-- Alert -->
        <?php if ($message): ?>
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Main Layout -->
        <div class="main-layout">
            <!-- Left: Form Section -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-<?php echo $edit_product ? 'edit' : 'plus-circle'; ?>"></i>
                    <span><?php echo $edit_product ? 'Edit Produk' : 'Tambah Produk'; ?></span>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <?php if ($edit_product): ?>
                        <input type="hidden" name="edit_id" value="<?php echo $edit_product['product_id']; ?>">
                        <div class="alert" style="margin-bottom: 24px;">
                            <i class="fas fa-info-circle"></i>
                            <span>Mengedit: <strong><?php echo htmlspecialchars($edit_product['nama_produk']); ?></strong></span>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag"></i>
                            Nama Produk <span class="required">*</span>
                        </label>
                        <input type="text" name="nama_produk" class="form-input" required 
                               placeholder="Contoh: Laptop Asus Vivobook" 
                               value="<?php echo $edit_product ? htmlspecialchars($edit_product['nama_produk']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-list"></i>
                            Kategori <span class="required">*</span>
                        </label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="1" <?php echo $edit_product && $edit_product['category_id'] == 1 ? 'selected' : ''; ?>>Elektronik & Gadget</option>
                            <option value="2" <?php echo $edit_product && $edit_product['category_id'] == 2 ? 'selected' : ''; ?>>Fashion</option>
                            <option value="3" <?php echo $edit_product && $edit_product['category_id'] == 3 ? 'selected' : ''; ?>>Hobi</option>
                            <option value="4" <?php echo $edit_product && $edit_product['category_id'] == 4 ? 'selected' : ''; ?>>Perabotan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-align-left"></i>
                            Deskripsi Produk <span class="required">*</span>
                        </label>
                        <textarea name="deskripsi" class="form-textarea" required 
                                  placeholder="Jelaskan kondisi, kelengkapan, dan detail produk..."><?php echo $edit_product ? htmlspecialchars($edit_product['deskripsi']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-money-bill-wave"></i>
                            Harga (Rp) <span class="required">*</span>
                        </label>
                        <input type="number" name="harga" class="form-input" required 
                               placeholder="Contoh: 500000" 
                               value="<?php echo $edit_product ? $edit_product['harga'] : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-box"></i>
                            Kondisi <span class="required">*</span>
                        </label>
                        <select name="kondisi" class="form-select" required>
                            <option value="baru" <?php echo $edit_product && $edit_product['kondisi'] == 'baru' ? 'selected' : ''; ?>>Baru (Sealed)</option>
                            <option value="bekas" <?php echo $edit_product && $edit_product['kondisi'] == 'bekas' ? 'selected' : ''; ?>>Bekas (Used)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-toggle-on"></i>
                            Status Produk <span class="required">*</span>
                        </label>
                        <select name="status" class="form-select" required>
                            <option value="aktif" <?php echo $edit_product && $edit_product['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif (Tampil)</option>
                            <option value="nonaktif" <?php echo $edit_product && $edit_product['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif (Sembunyikan)</option>
                            <option value="terjual" <?php echo $edit_product && $edit_product['status'] == 'terjual' ? 'selected' : ''; ?>>Terjual</option>
                        </select>
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            Produk nonaktif tidak muncul di beranda
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-camera"></i>
                            Foto Produk <?php echo $edit_product ? '' : '<span class="required">*</span>'; ?>
                        </label>
                        <div class="file-upload-wrapper">
                            <label for="file-upload" class="custom-file-upload">
                                <i class="fas fa-cloud-upload-alt"></i>
                                Pilih Gambar
                            </label>
                            <input id="file-upload" type="file" name="image" accept="image/*" 
                                   <?php echo !$edit_product ? 'required' : ''; ?> 
                                   onchange="previewImage(this)">
                            <span id="file-name"></span>
                            
                            <?php if ($edit_product && $edit_product['image']): ?>
                                <div class="form-hint">
                                    <i class="fas fa-image"></i>
                                    Gambar saat ini: <?php echo basename($edit_product['image']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div id="image-preview"></div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-<?php echo $edit_product ? 'save' : 'upload'; ?>"></i>
                            <?php echo $edit_product ? 'Update Produk' : 'Upload Produk'; ?>
                        </button>
                        <?php if ($edit_product): ?>
                            <a href="jualProduk.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                                Batal
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Right: Products List -->
            <div class="products-section">
                <div class="section-title">
                    <i class="fas fa-box-open"></i>
                    <span>Produk Saya (<?php echo count($products); ?>)</span>
                </div>

                <?php if (count($products) > 0): ?>
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <?php if ($product['image'] && file_exists($product['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>">
                                <?php else: ?>
                                    <div class="product-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>

                                <div class="product-card-info">
                                    <h4><?php echo htmlspecialchars($product['nama_produk']); ?></h4>
                                    <div class="product-price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></div>
                                    <div class="product-meta">
                                        <i class="fas fa-box"></i>
                                        <?php echo ucfirst($product['kondisi']); ?>
                                    </div>
                                    <div class="product-meta">
                                        <span class="status-badge status-<?php echo $product['status']; ?>">
                                            <?php echo ucfirst($product['status']); ?>
                                        </span>
                                    </div>
                                    <div class="product-meta">
                                        <i class="fas fa-clock"></i>
                                        <?php echo date('d/m/Y H:i', strtotime($product['tanggal_upload'])); ?>
                                    </div>

                                    <div class="product-actions">
                                        <?php if ($product['status'] != 'terjual'): ?>
                                            <a href="?edit=<?php echo $product['product_id']; ?>" class="btn-sm btn-edit">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>
                                            <a href="?delete=<?php echo $product['product_id']; ?>" 
                                               class="btn-sm btn-delete" 
                                               onclick="return confirm('Yakin hapus produk ini?')">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </a>
                                        <?php else: ?>
                                            <div class="sold-badge" style="flex: 1; text-align: center; padding: 10px; background: #f59e0b; color: white; border-radius: 8px; font-weight: 600; font-size: 13px;">
                                                <i class="fas fa-lock"></i> Terjual
                                            </div>
                                            <a href="?delete=<?php echo $product['product_id']; ?>" 
                                               class="btn-sm btn-delete" 
                                               onclick="return confirm('Produk sudah terjual. Yakin hapus?')">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon"></div>
                        <h3>Belum Ada Produk</h3>
                        <p>Mulai jual produk bekasmu sekarang!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const fileName = input.files[0]?.name;
            document.getElementById('file-name').textContent = fileName ? ' ' + fileName : '';
            
            const preview = document.getElementById('image-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '">';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>