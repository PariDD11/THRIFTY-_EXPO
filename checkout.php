<?php
// filepath: /home/domi/THRIFTY/apache/www/checkout.php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$namaUser = $_SESSION['nama'];

// AMBIL DATA ALAMAT USER DARI DATABASE
$stmt = $conn->prepare("SELECT nama, no_hp, alamat FROM users WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();

// CEK APAKAH ALAMAT SUDAH LENGKAP
$isAddressComplete = !empty($userData['alamat']) && !empty($userData['no_hp']);

$sellerId = isset($_GET['seller_id']) ? (int)$_GET['seller_id'] : null;
$buyNowProductId = isset($_GET['buy_now']) ? (int)$_GET['buy_now'] : null;

// Cek apakah dibuka dari tombol Beli Sekarang
if ($buyNowProductId) {
    $stmt = $conn->prepare("SELECT * FROM product WHERE product_id = ? AND status = 'aktif'");
    $stmt->bind_param("i", $buyNowProductId);
    $stmt->execute();
    $result = $stmt->get_result();
    $cartItems = [];
    
    if ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
        $totalPrice = $row['harga'];
    } else {
        echo "<script>alert(' Produk tidak tersedia!'); window.location='beranda.php';</script>";
        exit();
    }
} else {
    // Query cart berdasarkan seller_id
    if ($sellerId) {
        $stmt = $conn->prepare("
            SELECT 
                c.cart_id,
                c.quantity,
                p.product_id,
                p.nama_produk,
                p.harga,
                p.image,
                p.user_id as seller_id,
                u.nama as seller_name
            FROM cart c
            JOIN product p ON c.product_id = p.product_id
            JOIN users u ON p.user_id = u.user_id
            WHERE c.user_id = ? AND p.user_id = ?
            ORDER BY c.added_at DESC
        ");
        $stmt->bind_param("ii", $userId, $sellerId);
    } else {
        $stmt = $conn->prepare("
            SELECT 
                c.cart_id,
                c.quantity,
                p.product_id,
                p.nama_produk,
                p.harga,
                p.image,
                p.user_id as seller_id,
                u.nama as seller_name
            FROM cart c
            JOIN product p ON c.product_id = p.product_id
            JOIN users u ON p.user_id = u.user_id
            WHERE c.user_id = ?
            ORDER BY c.added_at DESC
        ");
        $stmt->bind_param("i", $userId);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $cartItems = [];
    $totalPrice = 0;

    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
        $totalPrice += $row['harga'];
    }

    if (empty($cartItems)) {
        header("Location: keranjang.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - THRIFTID</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .checkout-container {
            max-width: 1200px;
            margin: 100px auto 20px;
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 20px;
        }

        .checkout-left {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .checkout-right {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .section-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .product-checkout-item {
            display: flex;
            gap: 15px;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .product-checkout-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }

        .product-checkout-info {
            flex: 1;
        }

        .product-checkout-name {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .product-checkout-price {
            color: #ff6b35;
            font-weight: bold;
        }

        .address-box {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .address-box h4 {
            margin-bottom: 10px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .summary-total {
            font-size: 24px;
            font-weight: bold;
            color: #ff6b35;
            padding: 20px 0;
            border-top: 2px solid #333;
            margin-top: 10px;
        }

        .btn-place-order {
            width: 100%;
            padding: 15px;
            background: #000;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-place-order:hover {
            background: #333;
            transform: translateY(-2px);
        }

        .address-section {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .address-section h2 {
            color: #802020;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #802020;
        }

        .form-group small {
            display: block;
            margin-top: 5px;
            color: #666;
            font-size: 12px;
        }

        .alert-warning {
            background: #fff3cd;
            border: 2px solid #ffc107;
            color: #856404;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .alert-warning i {
            font-size: 32px;
            color: #ffc107;
        }

        .btn-update-address {
            background: #ffc107;
            color: #000;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-top: 10px;
            transition: all 0.3s;
        }

        .btn-update-address:hover {
            background: #ffca2c;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
                margin-top: 80px;
            }

            .checkout-right {
                position: relative;
                top: 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="header-main">
                <a class="logo" href="beranda.php">THRIFTID</a>
                <div class="header-icons">
                    <button class="icon-btn" onclick="location.href='<?php echo $buyNowProductId ? "detail_product.php?id=$buyNowProductId" : "keranjang.php"; ?>'">
                        <i class="fa-solid fa-angle-left"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="checkout-container">
        <!-- LEFT: Alamat & Produk -->
        <div class="checkout-left">
            <!-- PERINGATAN JIKA ALAMAT BELUM LENGKAP -->
            <?php if (!$isAddressComplete): ?>
                <div class="alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>⚠️ Alamat Pengiriman Belum Lengkap!</strong>
                        <p style="margin: 8px 0 0 0;">Silakan lengkapi alamat dan nomor HP di profil Anda terlebih dahulu untuk melanjutkan checkout.</p>
                        <a href="kelolaAkun.php" class="btn-update-address">
                            <i class="fas fa-edit"></i> Lengkapi Alamat Sekarang
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <div class="section-title">
                <i class="fas fa-map-marker-alt"></i> Alamat Pengiriman
            </div>

            <div class="address-box">
                <h4><?php echo htmlspecialchars($userData['nama']); ?></h4>
                <p><?php echo nl2br(htmlspecialchars($userData['alamat'] ?? 'Alamat belum diatur')); ?></p>
                <p>📞 <?php echo htmlspecialchars($userData['no_hp'] ?? 'Nomor HP belum diatur'); ?></p>
                <a href="kelolaAkun.php" style="color: #802020; text-decoration: underline; font-size: 14px; margin-top: 10px; display: inline-block;">
                    <i class="fas fa-edit"></i> Ubah Alamat
                </a>
            </div>

            <div class="section-title" style="margin-top: 30px;">
                <i class="fas fa-shopping-bag"></i> Produk yang Dibeli
                <?php if ($sellerId && !empty($cartItems)): ?>
                    <span style="font-size: 14px; color: #666; font-weight: normal;">
                        (dari: <?php echo htmlspecialchars($cartItems[0]['seller_name']); ?>)
                    </span>
                <?php endif; ?>
            </div>

            <?php foreach ($cartItems as $item): ?>
                <div class="product-checkout-item">
                    <?php if ($item['image']): ?>
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" class="product-checkout-image" alt="<?php echo htmlspecialchars($item['nama_produk']); ?>">
                    <?php else: ?>
                        <div class="product-checkout-image" style="display:flex; align-items:center; justify-content:center; background:#f0f0f0;">
                            📦
                        </div>
                    <?php endif; ?>

                    <div class="product-checkout-info">
                        <div class="product-checkout-name"><?php echo htmlspecialchars($item['nama_produk']); ?></div>
                        <div class="product-checkout-price">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- RIGHT: Summary -->
        <div class="checkout-right">
            <div class="section-title">
                <i class="fas fa-receipt"></i> Ringkasan Belanja
            </div>

            <div class="summary-row">
                <span>Total Item</span>
                <span><?php echo count($cartItems); ?> produk</span>
            </div>

            <div class="summary-row">
                <span>Subtotal</span>
                <span>Rp <?php echo number_format($totalPrice, 0, ',', '.'); ?></span>
            </div>

            <div class="summary-row">
                <span>Ongkir</span>
                <span>Rp 0</span>
            </div>

            <div class="summary-row summary-total">
                <span>Total Bayar</span>
                <span>Rp <?php echo number_format($totalPrice, 0, ',', '.'); ?></span>
            </div>

            <!-- Metode Pembayaran -->
            <div class="payment-card" style="margin-top:30px; background:#f8f9fa; border-radius:12px; padding:20px;">
                <div style="font-weight:bold; font-size:18px; margin-bottom:15px;">
                    <i class="fa-solid fa-credit-card"></i> Metode Pembayaran
                </div>
                <div class="form-group" style="margin-bottom:15px;">
                    <select name="metode_pembayaran" id="metode_pembayaran" style="width:100%; padding:12px; border-radius:8px; border:1px solid #ddd;" required <?php echo !$isAddressComplete ? 'disabled' : ''; ?>>
                        <option value="" disabled selected>Pilih metode pembayaran</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="ewallet">E-Wallet (OVO, GoPay, DANA)</option>
                    </select>
                </div>
                <small style="color:#666;">Pilih metode pembayaran yang Anda inginkan.</small>
            </div>

            <form method="POST" action="process_checkout.php" id="checkoutForm">
                <?php if ($buyNowProductId): ?>
                    <input type="hidden" name="buy_now" value="<?php echo $buyNowProductId; ?>">
                <?php else: ?>
                    <input type="hidden" name="seller_id" value="<?php echo $sellerId ?? ''; ?>">
                <?php endif; ?>
                
                <input type="hidden" name="metode_pembayaran_hidden" id="metode_pembayaran_hidden" value="">
                
                <button type="submit" class="btn-place-order" <?php echo !$isAddressComplete ? 'disabled style="opacity:0.5; cursor:not-allowed;"' : ''; ?>>
                    <i class="fa-solid fa-<?php echo $isAddressComplete ? 'paper-plane' : 'lock'; ?>"></i> 
                    <?php echo $isAddressComplete ? 'Buat Pesanan' : 'Lengkapi Alamat Terlebih Dahulu'; ?>
                </button>
            </form>

            <script>
                document.getElementById('metode_pembayaran').addEventListener('change', function() {
                    document.getElementById('metode_pembayaran_hidden').value = this.value;
                });

                // UBAH MENJADI AJAX SUBMIT
                document.getElementById('checkoutForm').addEventListener('submit', function(e) {
                    e.preventDefault(); // PREVENT DEFAULT FORM SUBMIT
                    
                    var metode = document.getElementById('metode_pembayaran').value;
                    if (!metode) {
                        alert(' Silakan pilih metode pembayaran terlebih dahulu!');
                        return false;
                    }

                    var isComplete = <?php echo $isAddressComplete ? 'true' : 'false'; ?>;
                    if (!isComplete) {
                        alert(' Mohon lengkapi alamat pengiriman terlebih dahulu!');
                        window.location.href = 'kelolaAkun.php';
                        return false;
                    }

                    // KIRIM DATA VIA AJAX
                    var formData = new FormData(this);
                    var submitBtn = document.querySelector('.btn-place-order');
                    
                    // Disable button dan tampilkan loading
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses Pesanan...';

                    fetch('process_checkout.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // TAMPILKAN ALERT SUKSES
                            alert('' + data.message + '\n\nAnda akan diarahkan ke halaman pesanan...');
                            
                            // REDIRECT KE ORDERS.PHP
                            window.location.href = 'orders.php';
                        } else {
                            // TAMPILKAN ERROR
                            alert(' ' + data.message);
                            
                            // Jika ada redirect
                            if (data.redirect) {
                                if (confirm('Apakah Anda ingin melengkapi data sekarang?')) {
                                    window.location.href = data.redirect;
                                }
                            }
                            
                            // Re-enable button
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Buat Pesanan';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert(' Terjadi kesalahan sistem!\n\nMohon coba lagi atau hubungi customer service.');
                        
                        // Re-enable button
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Buat Pesanan';
                    });
                });
            </script>
        </div>
    </div>
</body>
</html>