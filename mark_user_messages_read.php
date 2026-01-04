<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_POST['other_user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$current_user_id = $_SESSION['user_id'];
$other_user_id = intval($_POST['other_user_id']);

// Update semua pesan dari other_user_id ke current_user_id menjadi read
$query = "UPDATE user_messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ? AND is_read = 0";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $other_user_id, $current_user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mengupdate status pesan']);
}
?>