<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['order_id'])) {
    die("Unauthorized");
}

$seller_id = $_SESSION['user_id'];
$order_id = (int)$_POST['order_id'];
$tracking_number = trim($_POST['tracking_number']);

// Cek apakah order ini milik seller
$stmt = $conn->prepare("
    SELECT o.* FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN product p ON oi.product_id = p.product_id
    WHERE o.order_id = ? AND p.user_id = ? AND o.escrow_status = 'held'
");
$stmt->bind_param("ii", $order_id, $seller_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order tidak ditemukan atau tidak berhak");
}

// Update status pengiriman
$stmt = $conn->prepare("UPDATE orders SET shipping_status = 'shipped', tracking_number = ? WHERE order_id = ?");
$stmt->bind_param("si", $tracking_number, $order_id);
$stmt->execute();

// Notifikasi ke buyer
$buyer_id = $order['user_id'];
$pesan = "Pesanan #$order_id telah dikirim! Nomor resi: $tracking_number. Konfirmasi penerimaan setelah barang tiba.";
$stmt = $conn->prepare("INSERT INTO notifikasi (user_id, pesan, status) VALUES (?, ?, 'unread')");
$stmt->bind_param("is", $buyer_id, $pesan);
$stmt->execute();

echo "<script>alert('Pesanan telah ditandai dikirim!'); window.location='orders.php';</script>";
?>