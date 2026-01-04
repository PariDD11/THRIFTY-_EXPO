<?php
session_start();
header('Content-Type: application/json');

include 'koneksi.php';

// Validasi user login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = intval($_GET['user_id'] ?? $_SESSION['user_id']);

//  CEK PESAN BARU DARI live_chat_messages
$query = "SELECT COUNT(*) as new_count 
          FROM live_chat_messages 
          WHERE user_id = $user_id 
          AND sender_type = 'admin' 
          AND is_read = 0";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

echo json_encode([
    'success' => true,
    'has_new' => ($data['new_count'] ?? 0) > 0,
    'new_admin_messages' => $data['new_count'] ?? 0
]);

mysqli_close($conn);
?>