<?php
session_start();
include 'koneksi.php';

// Validasi login admin
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Validasi request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Tentukan nama tabel produk
$tabel_produk = '';
if (mysqli_query($conn, "SHOW TABLES LIKE 'product'")->num_rows > 0) {
    $tabel_produk = 'product';
} elseif (mysqli_query($conn, "SHOW TABLES LIKE 'produk'")->num_rows > 0) {
    $tabel_produk = 'produk';
}

// Ambil user_id dari request
$user_id = mysqli_real_escape_string($conn, $_POST['user_id'] ?? '');

// Validasi input
if (empty($user_id)) {
    echo json_encode(['success' => false, 'message' => 'User ID tidak valid']);
    exit();
}

// Cek apakah user_id ada
$check_query = "SELECT user_id, nama, email FROM users WHERE user_id = '$user_id'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
    exit();
}

$user_data = mysqli_fetch_assoc($check_result);
$nama_user = $user_data['nama'];

// Mulai transaction
mysqli_begin_transaction($conn);

try {
    // Hapus data terkait user di tabel lain
    
    // 1. Hapus produk user (jika ada tabel produk)
    if (!empty($tabel_produk)) {
        // Hapus gambar produk terlebih dahulu
        $products_query = mysqli_query($conn, "SELECT image FROM $tabel_produk WHERE user_id = '$user_id'");
        while ($product = mysqli_fetch_assoc($products_query)) {
            if (!empty($product['image']) && file_exists($product['image'])) {
                unlink($product['image']);
            }
        }
        // Hapus data produk
        mysqli_query($conn, "DELETE FROM $tabel_produk WHERE user_id = '$user_id'");
    }
    
    // 2. Hapus dari wishlist
    mysqli_query($conn, "DELETE FROM wishlist WHERE user_id = '$user_id'");
    
    // 3. Hapus notifikasi
    mysqli_query($conn, "DELETE FROM notifikasi WHERE user_id = '$user_id'");
    
    // 4. Hapus live chat messages
    mysqli_query($conn, "DELETE FROM live_chat_messages WHERE user_id = '$user_id'");
    
    // 5. Hapus user messages
    mysqli_query($conn, "DELETE FROM user_messages WHERE sender_id = '$user_id' OR receiver_id = '$user_id'");
    
    // 6. Hapus tiket CS
    mysqli_query($conn, "DELETE FROM tiket_cs WHERE user_id = '$user_id'");
    mysqli_query($conn, "DELETE FROM tiket_cs_balasan WHERE user_id = '$user_id'");
    
    // 7. Hapus laporan
    mysqli_query($conn, "DELETE FROM laporan WHERE user_id = '$user_id'");
    
    // 8. Hapus transaksi
    mysqli_query($conn, "DELETE FROM transaksi WHERE user_id = '$user_id'");
    
    // Terakhir, hapus user
    $delete_query = "DELETE FROM users WHERE user_id = '$user_id'";
    
    if (mysqli_query($conn, $delete_query)) {
        // Commit transaction
        mysqli_commit($conn);
        
        echo json_encode([
            'success' => true, 
            'message' => 'User berhasil dihapus',
            'user_name' => $nama_user
        ]);
    } else {
        throw new Exception('Gagal menghapus user: ' . mysqli_error($conn));
    }
    
} catch (Exception $e) {
    // Rollback jika terjadi error
    mysqli_rollback($conn);
    
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>