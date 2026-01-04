<?php
// filepath: /home/domi/THRIFTY/apache/www/seller_orders.php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];
$namaUser = $_SESSION['nama'] ?? 'User';

// QUERY DIPERBAIKI: Ambil alamat dari kolom orders, bukan dari users
$stmt = $conn->prepare("
    SELECT DISTINCT 
        o.order_id,
        o.user_id,
        o.buyer_name,
        o.buyer_phone,
        o.buyer_address,
        o.total_price,
        o.status,
        o.escrow_status,
        o.shipping_status,
        o.tracking_number,
        o.created_at,
        o.confirm_deadline,
        GROUP_CONCAT(p.nama_produk SEPARATOR ', ') as produk_list
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN product p ON oi.product_id = p.product_id
    WHERE p.user_id = ?
    GROUP BY o.order_id
    ORDER BY o.created_at DESC
");
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - THRIFTY Seller</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f6fa; }
        .orders-container { max-width: 1100px; margin: 60px auto 0; padding: 32px 16px; }
        
        .page-title { 
            font-size: 28px; 
            font-weight: 700; 
            margin-bottom: 8px; 
            color: #181818; 
        }
        
        .page-subtitle {
            color: #666;
            margin-bottom: 32px;
            font-size: 15px;
        }

        .order-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border: 1.5px solid #f0f0f0;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 16px;
            border-bottom: 1.5px solid #f0f0f0;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .order-id {
            font-size: 16px;
            font-weight: 700;
            color: #181818;
        }

        .order-date {
            font-size: 13px;
            color: #888;
            margin-top: 4px;
        }

        .badge {
            padding: 6px 14px;
            border-radius: 16px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-pending { background: #fff3e0; color: #e65100; }
        .badge-held { background: #e3f2fd; color: #1565c0; }
        .badge-shipped { background: #e3f2fd; color: #1565c0; }
        .badge-delivered { background: #e8f5e9; color: #2e7d32; }
        .badge-released { background: #e8f5e9; color: #2e7d32; }

        .order-section {
            background: #fafbff;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid #f0f0f0;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #666;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-content {
            font-size: 15px;
            color: #181818;
            line-height: 1.6;
        }

        .order-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 1.5px solid #f0f0f0;
            margin-top: 16px;
        }

        .total-amount {
            font-size: 22px;
            font-weight: 700;
            color: #4caf50;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary { background: #4caf50; color: white; }
        .btn-primary:hover { background: #43a047; transform: translateY(-2px); }

        .btn-secondary { background: #f5f5f5; color: #181818; }
        .btn-secondary:hover { background: #e0e0e0; }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #4caf50;
        }

        .alert-info {
            background: #e3f2fd;
            border: 1.5px solid #1976d2;
            color: #0d47a1;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.5;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 16px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .buyer-info {
            background: linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%);
            padding: 18px;
            border-radius: 12px;
            margin: 15px 0;
            border-left: 4px solid #802020;
            box-shadow: 0 2px 8px rgba(128, 32, 32, 0.1);
        }

        .buyer-info h4 {
            color: #802020;
            margin-bottom: 12px;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .buyer-info p {
            margin: 8px 0;
            font-size: 14px;
            color: #333;
            line-height: 1.6;
        }

        .buyer-info strong {
            color: #802020;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .orders-container { padding: 16px 10px; margin-top: 80px; }
            .order-card { padding: 16px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="header-main">
                <a class="logo" href="beranda.php">THRIFTY</a>
                <div style="flex: 1;"></div>
                <div class="header-icons">
                    <button class="icon-btn" onclick="location.href='profile.php'">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="orders-container">
        <h1 class="page-title">Kelola Pesanan Seller</h1>
        <p class="page-subtitle">Kelola pesanan produk Anda</p>

        <?php if ($orders->num_rows > 0): ?>
            <?php while ($order = $orders->fetch_assoc()): ?>
                <div class="order-card">
                    <!-- Header -->
                    <div class="order-header">
                        <div>
                            <div class="order-id">#<?= $order['order_id'] ?></div>
                            <div class="order-date">
                                <i class="fa fa-calendar"></i> 
                                <?= date('d M Y, H:i', strtotime($order['created_at'])) ?>
                            </div>
                        </div>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <!-- Status Escrow -->
                            <span class="badge badge-<?= $order['escrow_status'] ?>">
                                <?php
                                $escrow_icons = [
                                    'pending' => '⏳',
                                    'held' => '🔒',
                                    'released' => '✅',
                                    'refunded' => '↩️'
                                ];
                                echo ($escrow_icons[$order['escrow_status']] ?? '❓') . ' ' . ucfirst($order['escrow_status']);
                                ?>
                            </span>

                            <!-- Status Pengiriman -->
                            <span class="badge badge-<?= $order['shipping_status'] ?? 'pending' ?>">
                                <?php
                                $shipping_status = $order['shipping_status'] ?? 'pending';
                                $shipping_labels = [
                                    'pending' => '📦 Menunggu Pengiriman',
                                    'shipped' => '🚚 Sedang Dikirim',
                                    'delivered' => 'Terkirim'
                                ];
                                echo $shipping_labels[$shipping_status] ?? '📦 Pending';
                                ?>
                            </span>
                        </div>
                    </div>

                    <!-- Produk -->
                    <div class="order-section">
                        <div class="section-title">
                            <i class="fa fa-box"></i> Produk yang Dibeli
                        </div>
                        <div class="section-content">
                            <?= htmlspecialchars($order['produk_list']) ?>
                        </div>
                    </div>

                    <!-- ALAMAT PENGIRIMAN (Dari kolom orders) -->
                    <div class="buyer-info">
                        <h4><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</h4>
                        <p><strong>Nama Penerima:</strong> <?= htmlspecialchars($order['buyer_name'] ?? 'Tidak ada data') ?></p>
                        <p><strong>Nomor HP:</strong> <?= htmlspecialchars($order['buyer_phone'] ?? 'Tidak ada data') ?></p>
                        <p><strong>Alamat Lengkap:</strong><br><?= nl2br(htmlspecialchars($order['buyer_address'] ?? 'Tidak ada data')) ?></p>
                    </div>

                    <!-- Total -->
                    <div class="order-total">
                        <span style="font-size: 16px; font-weight: 600; color: #666;">Total Pembayaran</span>
                        <span class="total-amount">Rp <?= number_format($order['total_price'] ?? 0, 0, ',', '.') ?></span>
                    </div>

                    <!-- FORM KIRIM BARANG (Hanya muncul jika status = held & shipping = pending) -->
                    <?php if ($order['escrow_status'] == 'held' && ($order['shipping_status'] ?? 'pending') == 'pending'): ?>
                        <div class="alert-info" style="margin-top: 20px;">
                            <i class="fa fa-info-circle"></i>
                            <div>
                                <strong>Dana telah ditahan di Escrow!</strong><br>
                                Silakan kirim barang dan masukkan nomor resi pengiriman di bawah ini.
                            </div>
                        </div>

                        <form method="POST" action="seller_ship_order.php" style="margin-top: 16px; background: #f8f9fa; padding: 20px; border-radius: 12px;">
                            <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                            
                            <div class="form-group">
                                <label><i class="fas fa-truck"></i> Nomor Resi Pengiriman <span style="color: red;">*</span></label>
                                <input type="text" name="tracking_number" placeholder="Contoh: JNE1234567890 atau JNTXXXX" required>
                                <small style="color: #666; display: block; margin-top: 8px;">
                                    Masukkan nomor resi dari ekspedisi yang Anda gunakan (JNE, J&T, SiCepat, dll)
                                </small>
                            </div>

                            <button type="submit" class="btn btn-primary" onclick="return confirm('⚠️ Konfirmasi bahwa barang sudah dikirim dan nomor resi sudah benar?')">
                                <i class="fa fa-paper-plane"></i> Tandai Sudah Dikirim
                            </button>
                        </form>
                    <?php endif; ?>

                    <!-- Status Barang Sudah Dikirim -->
                    <?php if (($order['shipping_status'] ?? '') == 'shipped'): ?>
                        <div class="alert-info" style="background: #e8f5e9; border-color: #4caf50; color: #2e7d32; margin-top: 20px;">
                            <i class="fa fa-check-circle"></i>
                            <div>
                                <strong>Barang sudah dikirim!</strong><br>
                                Nomor Resi: <strong><?= htmlspecialchars($order['tracking_number'] ?? '-') ?></strong><br>
                                <small>Menunggu konfirmasi penerimaan dari buyer. Dana akan dilepas setelah buyer konfirmasi.</small>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Status Dana Dilepas -->
                    <?php if ($order['escrow_status'] == 'released'): ?>
                        <div class="alert-info" style="background: #e8f5e9; border-color: #4caf50; color: #2e7d32; margin-top: 20px;">
                            <i class="fa fa-check-circle"></i>
                            <div>
                                <strong>Dana telah dilepas ke akun Anda!</strong><br>
                                Buyer telah konfirmasi penerimaan barang. Transaksi selesai.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa fa-shopping-bag"></i>
                <h3>Belum Ada Pesanan</h3>
                <p>Belum ada yang membeli produk Anda.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>