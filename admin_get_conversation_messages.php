<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Cek apakah admin
// if (!isset($_SESSION['admin_id'])) {
//     echo json_encode(['success' => false, 'message' => 'Unauthorized']);
//     exit;
// }

if (!isset($_GET['user1_id']) || !isset($_GET['user2_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit;
}

$user1_id = intval($_GET['user1_id']);
$user2_id = intval($_GET['user2_id']);

// Query untuk mendapatkan semua pesan antara 2 user
$query = "
    SELECT 
        um.*,
        u.nama as sender_name
    FROM user_messages um
    JOIN users u ON um.sender_id = u.user_id
    WHERE (um.sender_id = ? AND um.receiver_id = ?)
       OR (um.sender_id = ? AND um.receiver_id = ?)
    ORDER BY um.created_at ASC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("iiii", $user1_id, $user2_id, $user2_id, $user1_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = [
        'message_id' => $row['message_id'],
        'sender_id' => $row['sender_id'],
        'receiver_id' => $row['receiver_id'],
        'pesan' => $row['pesan'],
        'is_read' => $row['is_read'],
        'created_at' => $row['created_at'],
        'sender_name' => $row['sender_name']
    ];
}

echo json_encode([
    'success' => true,
    'messages' => $messages
]);
?>
