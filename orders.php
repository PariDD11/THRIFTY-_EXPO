<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$namaUser = $_SESSION['nama'] ?? 'User';

// Query orders
$stmt = $conn->prepare("
    SELECT o.*, 
           GROUP_CONCAT(p.nama_produk SEPARATOR ', ') as produk_list,
           GROUP_CONCAT(DISTINCT u.nama SEPARATOR ', ') as seller_names
    FROM orders o
    LEFT JOIN order_items oi ON o.order_id = oi.order_id
    LEFT JOIN product p ON oi.product_id = p.product_id
    LEFT JOIN users u ON p.user_id = u.user_id
    WHERE o.user_id = ?
    GROUP BY o.order_id
    ORDER BY o.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - THRIFTID</title>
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
            transition: box-shadow 0.2s;
        }

        .order-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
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

        .order-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .order-date {
            font-size: 15px;
            font-weight: 700;
            color: #181818;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .order-date i {
            color: #802020;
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

        /* Status Pembayaran */
        .badge-lunas { background: #e8f5e9; color: #2e7d32; }
        .badge-pending { background: #fff3e0; color: #e65100; }

        /* Status Escrow */
        .badge-escrow-pending { background: #e3f2fd; color: #1565c0; }
        .badge-escrow-held { background: #fff3e0; color: #e65100; }
        .badge-escrow-released { background: #e8f5e9; color: #2e7d32; }
        .badge-escrow-refunded { background: #ffebee; color: #c62828; }
        .badge-escrow-cancelled { background: #f5f5f5; color: #616161; }
        
        /* Status Pengiriman */
        .badge-shipping-pending { background: #f5f5f5; color: #616161; }
        .badge-shipping-shipped { background: #e3f2fd; color: #1565c0; }
        .badge-shipping-delivered { background: #e8f5e9; color: #2e7d32; }
        .badge-shipping-cancelled { background: #ffebee; color: #c62828; }

        .order-body {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .order-section {
            background: #fafbff;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid #f0f0f0;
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

        .timeline {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 12px;
        }

        .timeline-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .timeline-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
        }

        .timeline-icon.active { background: #4caf50; color: white; }
        .timeline-icon.pending { background: #f5f5f5; color: #999; }

        .timeline-text {
            flex: 1;
        }

        .timeline-label {
            font-size: 14px;
            font-weight: 600;
            color: #181818;
        }

        .timeline-time {
            font-size: 12px;
            color: #888;
            margin-top: 2px;
        }

        .order-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 1.5px solid #f0f0f0;
            margin-top: 16px;
        }

        .total-label {
            font-size: 16px;
            font-weight: 600;
            color: #666;
        }

        .total-amount {
            font-size: 22px;
            font-weight: 700;
            color: #4caf50;
        }

        .order-actions {
            display: flex;
            gap: 10px;
            margin-top: 16px;
            flex-wrap: wrap;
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

        .btn-danger { background: #f44336; color: white; }
        .btn-danger:hover { background: #e53935; transform: translateY(-2px); }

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
        }

        .alert-warning {
            background: #fff3e0;
            border: 1.5px solid #ff9800;
            color: #e65100;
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

        @media (max-width: 768px) {
            .orders-container { padding: 16px 10px; margin-top: 80px; }
            .order-card { padding: 16px; }
            .order-header { flex-direction: column; align-items: flex-start; }
            .badge { font-size: 11px; padding: 4px 10px; }
            .order-actions { flex-direction: column; }
            .btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="header-main">
                <a class="logo" href="beranda.php">THRIFTID</a>
                <div style="flex: 1;"></div>
                <div class="header-icons">
                    <button class="icon-btn" onclick="location.href='beranda.php'">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="orders-container">
        <h1 class="page-title">Pesanan Saya</h1>
        <p class="page-subtitle">Kelola dan lacak pesanan Anda</p>

        <?php if ($orders->num_rows > 0): ?>
            <?php while ($order = $orders->fetch_assoc()): ?>
                <div class="order-card">
                    <!-- Header -->
                    <div class="order-header">
                        <div class="order-info">
                            <div class="order-date">
                                <i class="fa fa-calendar-alt"></i> 
                                <?= date('d M Y', strtotime($order['created_at'])) ?>
                            </div>
                        </div>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <!-- Status Pembayaran -->
                            <span class="badge badge-<?= $order['status'] ?>">
                                <?= $order['status'] == 'pending' ? 'Belum Bayar' : 'Lunas' ?>
                            </span>

                            <!-- Status Escrow -->
                            <?php if ($order['escrow_status']): ?>
                                <span class="badge badge-escrow-<?= $order['escrow_status'] ?>">
                                    <?php
                                    $escrow_icons = [
                                        'pending' => '',
                                        'held' => '',
                                        'released' => '',
                                        'refunded' => '',
                                        'cancelled' => ''
                                    ];
                                    $escrow_labels = [
                                        'pending' => 'Pending',
                                        'held' => 'Ditahan',
                                        'released' => 'Dilepas',
                                        'refunded' => 'Refunded',
                                        'cancelled' => 'Dibatalkan'
                                    ];
                                    echo $escrow_icons[$order['escrow_status']] . ' ' . $escrow_labels[$order['escrow_status']];
                                    ?>
                                </span>
                            <?php endif; ?>

                            <!-- Status Pengiriman -->
                            <?php if ($order['shipping_status']): ?>
                                <span class="badge badge-shipping-<?= $order['shipping_status'] ?>">
                                    <?php
                                    $shipping_icons = [
                                        'pending' => '',
                                        'shipped' => '',
                                        'delivered' => '',
                                        'cancelled' => ''
                                    ];
                                    $shipping_labels = [
                                        'pending' => 'Menunggu Pengiriman',
                                        'shipped' => 'Sedang Dikirim',
                                        'delivered' => 'Terkirim',
                                        'cancelled' => 'Dibatalkan'
                                    ];
                                    echo $shipping_icons[$order['shipping_status']] . ' ' . $shipping_labels[$order['shipping_status']];
                                    ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="order-body">
                        <!-- Produk -->
                        <div class="order-section">
                            <div class="section-title">
                                <i class="fa fa-box"></i> Produk yang Dibeli
                            </div>
                            <div class="section-content">
                                <?= htmlspecialchars($order['produk_list']) ?>
                            </div>
                        </div>

                        <!-- Penjual -->
                        <?php if ($order['seller_names']): ?>
                        <div class="order-section">
                            <div class="section-title">
                                <i class="fa fa-store"></i> Penjual
                            </div>
                            <div class="section-content">
                                <?= htmlspecialchars($order['seller_names']) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Timeline Escrow -->
                        <?php if ($order['escrow_status'] && $order['escrow_status'] != 'pending' && $order['escrow_status'] != 'cancelled'): ?>
                        <div class="order-section">
                            <div class="section-title">
                                <i class="fa fa-shield-alt"></i> Status Escrow System
                            </div>
                            <div class="timeline">
                                <!-- Pembayaran Diterima -->
                                <div class="timeline-item">
                                    <div class="timeline-icon <?= in_array($order['escrow_status'], ['held', 'released']) ? 'active' : 'pending' ?>">
                                        <i class="fa fa-check"></i>
                                    </div>
                                    <div class="timeline-text">
                                        <div class="timeline-label">Dana Ditahan di Escrow</div>
                                        <div class="timeline-time">
                                            <?php if (in_array($order['escrow_status'], ['held', 'released'])): ?>
                                                Rp <?= number_format($order['escrow_amount'], 0, ',', '.') ?> 
                                                - <?= date('d M Y', strtotime($order['created_at'])) ?>
                                            <?php else: ?>
                                                Menunggu pembayaran
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pengiriman -->
                                <div class="timeline-item">
                                    <div class="timeline-icon <?= in_array($order['shipping_status'], ['shipped', 'delivered']) ? 'active' : 'pending' ?>">
                                        <i class="fa fa-truck"></i>
                                    </div>
                                    <div class="timeline-text">
                                        <div class="timeline-label">Barang Dikirim</div>
                                        <div class="timeline-time">
                                            <?php if ($order['tracking_number']): ?>
                                                Resi: <?= htmlspecialchars($order['tracking_number']) ?>
                                            <?php elseif ($order['shipping_status'] == 'pending'): ?>
                                                Penjual belum mengirim barang
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Konfirmasi Penerimaan -->
                                <div class="timeline-item">
                                    <div class="timeline-icon <?= $order['buyer_confirm'] == 1 ? 'active' : 'pending' ?>">
                                        <i class="fa fa-check-double"></i>
                                    </div>
                                    <div class="timeline-text">
                                        <div class="timeline-label">Konfirmasi Penerimaan</div>
                                        <div class="timeline-time">
                                            <?php if ($order['buyer_confirm'] == 1): ?>
                                                Dikonfirmasi - Dana telah dilepas ke penjual
                                            <?php else: ?>
                                                Menunggu konfirmasi dari Anda
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Alert Info -->
                        <?php if ($order['escrow_status'] == 'held' && $order['shipping_status'] == 'shipped' && $order['buyer_confirm'] == 0): ?>
                        <div class="alert-info alert-warning">
                            <i class="fa fa-clock"></i>
                            <div>
                                <strong>Perhatian!</strong><br>
                                Barang telah dikirim. Silakan konfirmasi setelah menerima barang.<br>
                                Batas waktu konfirmasi: <strong><?= date('d M Y', strtotime($order['confirm_deadline'])) ?></strong><br>
                                <small>Jika tidak dikonfirmasi, dana akan otomatis dilepas ke penjual setelah deadline.</small>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($order['escrow_status'] == 'held' && $order['shipping_status'] == 'pending'): ?>
                        <div class="alert-info">
                            <i class="fa fa-info-circle"></i>
                            <div>
                                <strong>Info:</strong><br>
                                Penjual akan segera mengirim barang.
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Total -->
                    <div class="order-total">
                        <span class="total-label">Total Pembayaran</span>
                        <span class="total-amount">Rp <?= number_format($order['total_price'] ?? 0, 0, ',', '.') ?></span>
                    </div>

                    <!-- Actions -->
                    <div class="order-actions">
                        <?php if ($order['shipping_status'] == 'shipped' && $order['buyer_confirm'] == 0): ?>
                            <form method="POST" action="buyer_confirm_receipt.php" style="flex: 1;">
                                <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                <button type="submit" class="btn btn-primary" onclick="return confirm('Konfirmasi bahwa barang sudah diterima dengan baik?')" style="width: 100%;">
                                    <i class="fa fa-check-circle"></i> Konfirmasi Terima Barang
                                </button>
                            </form>
                        <?php endif; ?>

                        <?php if ($order['escrow_status'] == 'held' && $order['shipping_status'] == 'pending'): ?>
                            <button class="btn btn-danger" onclick="cancelOrder(<?= $order['order_id'] ?>)">
                                <i class="fa fa-times-circle"></i> Batalkan Pesanan
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa fa-shopping-bag"></i>
                <h3>Belum Ada Pesanan</h3>
                <p>Yuk, mulai belanja sekarang!</p>
                <button class="btn btn-primary" onclick="location.href='beranda.php'" style="margin-top: 20px;">
                    <i class="fa fa-shopping-cart"></i> Mulai Belanja
                </button>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function cancelOrder(orderId) {
            if (confirm('Batalkan Pesanan?\n\n✓ Pesanan akan dibatalkan\n✓ Produk kembali ke toko dan bisa dijual lagi\n\nLanjutkan?')) {
                window.location.href = `refund_request.php?order_id=${orderId}`;
            }
        }
    </script>
</body>
</html>