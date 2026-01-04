<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['order_id'])) {
    die("Unauthorized");
}

$buyer_id = $_SESSION['user_id'];
$order_id = (int)$_POST['order_id'];

// Cek order milik buyer dan sudah dikirim
$stmt = $conn->prepare("
    SELECT * FROM orders 
    WHERE order_id = ? AND user_id = ? 
    AND shipping_status = 'shipped' 
    AND escrow_status = 'held'
");
$stmt->bind_param("ii", $order_id, $buyer_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order tidak valid");
}

$conn->begin_transaction();

try {
    // 1. Update order status
    $stmt = $conn->prepare("UPDATE orders SET shipping_status = 'delivered', buyer_confirm = 1, escrow_status = 'released' WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    
    // 2. Log escrow
    $stmt = $conn->prepare("INSERT INTO escrow_history (order_id, status_from, status_to, amount, notes) VALUES (?, 'held', 'released', ?, 'Buyer konfirmasi terima barang, dana dilepas ke seller')");
    $stmt->bind_param("id", $order_id, $order['escrow_amount']);
    $stmt->execute();
    
    // 3. Update status produk dari 'nonaktif' → 'terjual'
    $stmt = $conn->prepare("
        UPDATE product p
        JOIN order_items oi ON p.product_id = oi.product_id
        SET p.status = 'terjual'
        WHERE oi.order_id = ?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    
    // 4. Notifikasi ke seller
    $stmt = $conn->prepare("
        SELECT p.user_id as seller_id FROM order_items oi
        JOIN product p ON oi.product_id = p.product_id
        WHERE oi.order_id = ? LIMIT 1
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $seller = $stmt->get_result()->fetch_assoc();
    
    $pesan = "Dana dari pesanan #$order_id telah dilepas! Pembeli telah konfirmasi terima barang.";
    $stmt = $conn->prepare("INSERT INTO notifikasi (user_id, pesan, status) VALUES (?, ?, 'unread')");
    $stmt->bind_param("is", $seller['seller_id'], $pesan);
    $stmt->execute();
    
    $conn->commit();
    
    echo "<script>alert('Terima kasih! Dana telah dilepas ke seller.'); window.location='orders.php';</script>";
    
} catch (Exception $e) {
    $conn->rollback();
    echo "<script>alert('Gagal: " . $e->getMessage() . "'); window.location='orders.php';</script>";
}
?>