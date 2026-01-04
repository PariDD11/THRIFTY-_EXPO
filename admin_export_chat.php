<?php
session_start();
include 'koneksi.php';

// Cek apakah admin
// if (!isset($_SESSION['admin_id'])) {
//     die('Unauthorized access');
// }

if (!isset($_GET['user1_id']) || !isset($_GET['user2_id'])) {
    die('Invalid parameters');
}

$user1_id = intval($_GET['user1_id']);
$user2_id = intval($_GET['user2_id']);

// Ambil data users
$query_users = "SELECT user_id, nama, email FROM users WHERE user_id IN (?, ?)";
$stmt = $conn->prepare($query_users);
$stmt->bind_param("ii", $user1_id, $user2_id);
$stmt->execute();
$result_users = $stmt->get_result();

$users = [];
while ($row = $result_users->fetch_assoc()) {
    $users[$row['user_id']] = $row;
}

// Ambil semua pesan
$query_messages = "
    SELECT 
        um.*,
        u.nama as sender_name
    FROM user_messages um
    JOIN users u ON um.sender_id = u.user_id
    WHERE (um.sender_id = ? AND um.receiver_id = ?)
       OR (um.sender_id = ? AND um.receiver_id = ?)
    ORDER BY um.created_at ASC
";

$stmt = $conn->prepare($query_messages);
$stmt->bind_param("iiii", $user1_id, $user2_id, $user2_id, $user1_id);
$stmt->execute();
$result_messages = $stmt->get_result();

// Set header untuk download
header('Content-Type: text/plain; charset=utf-8');
header('Content-Disposition: attachment; filename="chat_export_' . $user1_id . '_' . $user2_id . '_' . date('Ymd_His') . '.txt"');

// Output header
echo "========================================\n";
echo "THRIFTY - EXPORT CHAT HISTORY\n";
echo "========================================\n\n";
echo "Percakapan antara:\n";
echo "User 1: " . $users[$user1_id]['nama'] . " (ID: $user1_id)\n";
echo "        " . $users[$user1_id]['email'] . "\n\n";
echo "User 2: " . $users[$user2_id]['nama'] . " (ID: $user2_id)\n";
echo "        " . $users[$user2_id]['email'] . "\n\n";
echo "Tanggal Export: " . date('d F Y, H:i:s') . "\n";
echo "========================================\n\n";

// Output messages
$message_count = 0;
while ($row = $result_messages->fetch_assoc()) {
    $message_count++;
    $sender = $users[$row['sender_id']]['nama'];
    $time = date('d/m/Y H:i:s', strtotime($row['created_at']));
    $read_status = $row['is_read'] == 1 ? '✓✓' : '✓';
    
    echo "[$time] $sender $read_status\n";
    echo $row['pesan'] . "\n\n";
}

echo "========================================\n";
echo "Total: $message_count pesan\n";
echo "========================================\n";

exit;
?>
