<?php
/**
 * AJAX Notification Checker
 * File ini digunakan untuk cek notifikasi baru tanpa reload halaman
 */
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'count' => 0]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Cek jumlah notifikasi unread
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM notifikasi WHERE user_id = ? AND status = 'unread'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Ambil notifikasi terbaru
$stmt2 = $conn->prepare("SELECT pesan, created_at FROM notifikasi WHERE user_id = ? AND status = 'unread' ORDER BY created_at DESC LIMIT 1");
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$result2 = $stmt2->get_result();
$latest = $result2->fetch_assoc();

echo json_encode([
    'success' => true,
    'count' => (int)$row['total'],
    'latest_message' => $latest ? $latest['pesan'] : null,
    'timestamp' => $latest ? $latest['created_at'] : null
]);
?>