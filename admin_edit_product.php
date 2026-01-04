<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Validasi admin
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$product_id = intval($_POST['product_id'] ?? 0);
$nama_produk = trim($_POST['nama_produk'] ?? '');
$harga = floatval($_POST['harga'] ?? 0);
$kondisi = trim($_POST['kondisi'] ?? '');
$status = trim($_POST['status'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');

if (!$product_id || empty($nama_produk) || $harga <= 0 || !in_array($kondisi, ['baru', 'bekas']) || !in_array($status, ['aktif', 'terjual', 'nonaktif'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit();
}

// Cek apakah produk ada
$query_check = "SELECT product_id FROM product WHERE product_id = ?";
$stmt_check = $conn->prepare($query_check);
$stmt_check->bind_param("i", $product_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
    exit();
}

$query = "UPDATE product SET nama_produk = ?, deskripsi = ?, harga = ?, kondisi = ?, status = ? WHERE product_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssdssi", $nama_produk, $deskripsi, $harga, $kondisi, $status, $product_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Produk berhasil diupdate']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal update produk: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>