<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_GET['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$user_id = intval($_GET['user_id']);

// Get user info
$stmt = $conn->prepare("SELECT user_id, nama, email FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        'user_id' => $user['user_id'],
        'nama' => $user['nama'],
        'email' => $user['email']
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
}
?>