<?php
include 'koneksi.php';

// Cari order yang sudah lewat deadline tapi belum konfirmasi
$stmt = $conn->prepare("
    SELECT * FROM orders 
    WHERE escrow_status = 'held' 
    AND shipping_status = 'shipped' 
    AND buyer_confirm = 0 
    AND confirm_deadline < NOW()
");
$stmt->execute();
$orders = $stmt->get_result();

while ($order = $orders->fetch_assoc()) {
    $order_id = $order['order_id'];
    
    // Auto-release
    $conn->prepare("UPDATE orders SET escrow_status = 'released', buyer_confirm = 1 WHERE order_id = $order_id")->execute();
    
    // Log
    $conn->prepare("INSERT INTO escrow_history (order_id, status_from, status_to, amount, notes) VALUES ($order_id, 'held', 'released', {$order['escrow_amount']}, 'Auto-release karena melewati batas waktu')")->execute();
    
    // Notifikasi seller
    $stmt = $conn->prepare("SELECT p.user_id as seller_id FROM order_items oi JOIN product p ON oi.product_id = p.product_id WHERE oi.order_id = $order_id LIMIT 1");
    $stmt->execute();
    $seller = $stmt->get_result()->fetch_assoc();
    
    $pesan = "Dana dari pesanan #$order_id telah dilepas otomatis (buyer tidak konfirmasi dalam 7 hari).";
    $conn->prepare("INSERT INTO notifikasi (user_id, pesan, status) VALUES ({$seller['seller_id']}, '$pesan', 'unread')")->execute();
}

echo "Auto-release selesai: " . $orders->num_rows . " order diproses.";
?>