<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// DEBUG
error_log("=== REFUND REQUEST ===");
error_log("User ID: $user_id");
error_log("Order ID: $order_id");

// Validasi order
$stmt = $conn->prepare("
    SELECT o.*, 
           u.user_id as seller_id
    FROM orders o
    LEFT JOIN order_items oi ON o.order_id = oi.order_id
    LEFT JOIN product p ON oi.product_id = p.product_id
    LEFT JOIN users u ON p.user_id = u.user_id
    WHERE o.order_id = ? AND o.user_id = ?
    LIMIT 1
");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    error_log("ERROR: Order tidak ditemukan");
    echo "<script>alert('❌ Order tidak ditemukan!'); window.location='orders.php';</script>";
    exit();
}

$order = $result->fetch_assoc();

// DEBUG
error_log("Escrow Status: " . $order['escrow_status']);
error_log("Shipping Status: " . $order['shipping_status']);
error_log("Seller ID: " . $order['seller_id']);

// Cek apakah boleh cancel
if ($order['escrow_status'] !== 'held' || $order['shipping_status'] !== 'pending') {
    error_log("ERROR: Status tidak memenuhi syarat");
    echo "<script>alert('❌ Pesanan ini tidak dapat dibatalkan!\\n\\nStatus Escrow: {$order['escrow_status']}\\nStatus Shipping: {$order['shipping_status']}'); window.location='orders.php';</script>";
    exit();
}

// Proses pembatalan & kembalikan produk
$conn->begin_transaction();

try {
    // 1. Update order status jadi cancelled
    $stmt = $conn->prepare("UPDATE orders SET escrow_status = 'cancelled', shipping_status = 'cancelled' WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    if (!$stmt->execute()) {
        throw new Exception("Gagal update orders: " . $stmt->error);
    }
    error_log("Order status updated");

    // 2. KEMBALIKAN PRODUK JADI AKTIF (cara eksplisit)
    $stmt = $conn->prepare("SELECT product_id FROM order_items WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $items = $stmt->get_result();

    $product_ids = [];
    while ($item = $items->fetch_assoc()) {
        $product_ids[] = $item['product_id'];
    }

    error_log("Product IDs to update: " . implode(', ', $product_ids));

    foreach ($product_ids as $product_id) {
        $stmt = $conn->prepare("UPDATE product SET status = 'aktif' WHERE product_id = ?");
        $stmt->bind_param("i", $product_id);
        if (!$stmt->execute()) {
            throw new Exception("Gagal update product $product_id: " . $stmt->error);
        }
        error_log("Product $product_id updated");
    }

    // 3. Notifikasi ke seller (jika ada)
    if ($order['seller_id']) {
        $pesan_seller = "Pembeli telah membatalkan pesanan. Produk Anda telah dikembalikan ke status aktif dan dapat dijual kembali.";
        $stmt = $conn->prepare("INSERT INTO notifikasi (user_id, pesan, status) VALUES (?, ?, 'unread')");
        $stmt->bind_param("is", $order['seller_id'], $pesan_seller);
        $stmt->execute();
        error_log("Seller notified");
    }

    // 4. Notifikasi ke buyer
    $pesan_buyer = "Pesanan berhasil dibatalkan. Produk telah dikembalikan ke toko penjual.";
    $stmt = $conn->prepare("INSERT INTO notifikasi (user_id, pesan, status) VALUES (?, ?, 'unread')");
    $stmt->bind_param("is", $user_id, $pesan_buyer);
    $stmt->execute();
    error_log("Buyer notified");

    $conn->commit();
    error_log(" Transaction committed");

    echo "<script>
        alert('Pesanan Berhasil Dibatalkan!\\n\\nProduk telah dikembalikan ke toko dan dapat dijual kembali.');
        window.location.href='orders.php';
    </script>";

} catch (Exception $e) {
    $conn->rollback();
    error_log("ROLLBACK: " . $e->getMessage());
    echo "<script>alert('Gagal membatalkan pesanan: " . addslashes($e->getMessage()) . "'); window.location='orders.php';</script>";
}
?>