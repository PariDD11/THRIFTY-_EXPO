<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$current_user_id = $_SESSION['user_id'];

// Query untuk mendapatkan daftar user yang pernah chat dengan user saat ini
$query = "
    SELECT 
        u.user_id,
        u.nama,
        u.email,
        (SELECT pesan FROM user_messages 
         WHERE (sender_id = u.user_id AND receiver_id = ?) 
            OR (sender_id = ? AND receiver_id = u.user_id)
         ORDER BY created_at DESC LIMIT 1) as last_message,
        (SELECT created_at FROM user_messages 
         WHERE (sender_id = u.user_id AND receiver_id = ?) 
            OR (sender_id = ? AND receiver_id = u.user_id)
         ORDER BY created_at DESC LIMIT 1) as last_message_time,
        (SELECT COUNT(*) FROM user_messages 
         WHERE sender_id = u.user_id 
            AND receiver_id = ? 
            AND is_read = 0) as unread_count
    FROM users u
    WHERE u.user_id != ?
    AND EXISTS (
        SELECT 1 FROM user_messages 
        WHERE (sender_id = u.user_id AND receiver_id = ?)
           OR (sender_id = ? AND receiver_id = u.user_id)
    )
    ORDER BY last_message_time DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("iiiiiiii", 
    $current_user_id, $current_user_id, 
    $current_user_id, $current_user_id, 
    $current_user_id, $current_user_id,
    $current_user_id, $current_user_id
);
$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = [
        'user_id' => $row['user_id'],
        'nama' => $row['nama'],
        'email' => $row['email'],
        'last_message' => $row['last_message'],
        'last_message_time' => $row['last_message_time'],
        'unread_count' => (int)$row['unread_count']
    ];
}

echo json_encode([
    'success' => true,
    'users' => $users
]);