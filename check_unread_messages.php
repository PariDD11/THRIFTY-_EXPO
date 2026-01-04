<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$current_user_id = $_SESSION['user_id'];

// Hitung total pesan yang belum dibaca
$query = "SELECT COUNT(*) as unread_count FROM user_messages WHERE receiver_id = ? AND is_read = 0";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$unread_count = (int) $row['unread_count'];

echo json_encode([
    'success' => true,
    'unread_count' => $unread_count
]);
?>