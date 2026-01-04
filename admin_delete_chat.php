<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Validasi admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user1_id = isset($_POST['user1_id']) ? intval($_POST['user1_id']) : 0;
$user2_id = isset($_POST['user2_id']) ? intval($_POST['user2_id']) : 0;

if ($user1_id <= 0 || $user2_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user IDs']);
    exit();
}

// Cek apakah tabel user_messages ada
$check_table = "SHOW TABLES LIKE 'user_messages'";
$table_exists = mysqli_query($conn, $check_table);

if (mysqli_num_rows($table_exists) == 0) {
    echo json_encode(['success' => false, 'message' => 'Table not found']);
    exit();
}

// Hapus semua pesan dalam percakapan
$query = "
    DELETE FROM user_messages
    WHERE (sender_id = ? AND receiver_id = ?)
       OR (sender_id = ? AND receiver_id = ?)
";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "iiii", $user1_id, $user2_id, $user2_id, $user1_id);

if (mysqli_stmt_execute($stmt)) {
    $deleted_count = mysqli_stmt_affected_rows($stmt);
    echo json_encode([
        'success' => true,
        'message' => "Berhasil menghapus $deleted_count pesan"
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal menghapus chat: ' . mysqli_error($conn)
    ]);
}
?>