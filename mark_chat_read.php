<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Update status pesan dari Admin menjadi 'read'
$query = $conn->prepare("UPDATE pesan_cs 
                        SET status = 'read' 
                        WHERE user_id = ? 
                        AND nama = 'Admin' 
                        AND status = 'pending'");
$query->bind_param("i", $user_id);

if ($query->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to mark as read']);
}
?>