<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Cek apakah admin (bisa ditambahkan validasi role admin)
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Ambil semua laporan dengan informasi user
$query = "SELECT l.*, u.nama as user_nama, u.email as user_email 
          FROM laporan l 
          LEFT JOIN users u ON l.user_id = u.user_id 
          ORDER BY l.created_at DESC";

$result = mysqli_query($conn, $query);

$reports = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $reports[] = $row;
    }
}

echo json_encode([
    'success' => true,
    'reports' => $reports
]);
?>