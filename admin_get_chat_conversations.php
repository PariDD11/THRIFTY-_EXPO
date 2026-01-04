<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Validasi admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Cek apakah tabel user_messages ada
$check_table = "SHOW TABLES LIKE 'user_messages'";
$table_exists = mysqli_query($conn, $check_table);

if (mysqli_num_rows($table_exists) == 0) {
    echo json_encode(['success' => true, 'conversations' => []]);
    exit();
}

// Query untuk mendapatkan semua percakapan unik antara users
$query = "
    SELECT 
        LEAST(sender_id, receiver_id) as user1_id,
        GREATEST(sender_id, receiver_id) as user2_id,
        u1.nama as user1_name,
        u2.nama as user2_name,
        MAX(um.created_at) as last_message_time,
        COUNT(*) as message_count,
        (SELECT pesan FROM user_messages 
         WHERE (sender_id = LEAST(um.sender_id, um.receiver_id) AND receiver_id = GREATEST(um.sender_id, um.receiver_id))
            OR (sender_id = GREATEST(um.sender_id, um.receiver_id) AND receiver_id = LEAST(um.sender_id, um.receiver_id))
         ORDER BY created_at DESC LIMIT 1) as last_message
    FROM user_messages um
    JOIN users u1 ON u1.user_id = LEAST(um.sender_id, um.receiver_id)
    JOIN users u2 ON u2.user_id = GREATEST(um.sender_id, um.receiver_id)
    GROUP BY user1_id, user2_id
    ORDER BY last_message_time DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    exit();
}

$conversations = [];
while ($row = mysqli_fetch_assoc($result)) {
    $conversations[] = [
        'user1_id' => $row['user1_id'],
        'user2_id' => $row['user2_id'],
        'user1_name' => $row['user1_name'],
        'user2_name' => $row['user2_name'],
        'last_message_time' => $row['last_message_time'],
        'message_count' => $row['message_count'],
        'last_message' => $row['last_message']
    ];
}

echo json_encode([
    'success' => true,
    'conversations' => $conversations
]);
?>