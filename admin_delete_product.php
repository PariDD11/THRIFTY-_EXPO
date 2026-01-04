<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Validasi admin
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Validasi input
if (!isset($_POST['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Product ID tidak ditemukan']);
    exit();
}

$product_id = intval($_POST['product_id']);

// Cek apakah produk ada
$check = mysqli_query($conn, "SELECT * FROM product WHERE product_id = $product_id");

if (mysqli_num_rows($check) == 0) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
    exit();
}

// ✅ DISABLE FOREIGN KEY CHECKS
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

// Mulai transaction
mysqli_begin_transaction($conn);

try {
    // 1. Hapus dari cart
    $delete_cart = "DELETE FROM cart WHERE product_id = $product_id";
    if (!mysqli_query($conn, $delete_cart)) {
        throw new Exception('Gagal menghapus dari cart: ' . mysqli_error($conn));
    }
    
    // 2. Hapus dari order_items (HATI-HATI: Ini akan menghapus riwayat pembelian!)
    $delete_order_items = "DELETE FROM order_items WHERE product_id = $product_id";
    if (!mysqli_query($conn, $delete_order_items)) {
        throw new Exception('Gagal menghapus dari order_items: ' . mysqli_error($conn));
    }
    
    // 3. Hapus dari review (jika ada)
    $check_review = mysqli_query($conn, "SHOW TABLES LIKE 'review'");
    if (mysqli_num_rows($check_review) > 0) {
        $delete_review = "DELETE FROM review WHERE product_id = $product_id";
        if (!mysqli_query($conn, $delete_review)) {
            throw new Exception('Gagal menghapus review: ' . mysqli_error($conn));
        }
    }
    
    // ❌ HAPUS QUERY WISHLIST KARENA TABEL TIDAK ADA
    
    // 4. Hapus produk itu sendiri
    $delete_product = "DELETE FROM product WHERE product_id = $product_id";
    if (!mysqli_query($conn, $delete_product)) {
        throw new Exception('Gagal menghapus produk: ' . mysqli_error($conn));
    }
    
    // Commit transaction
    mysqli_commit($conn);
    
    // ✅ RE-ENABLE FOREIGN KEY CHECKS
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
    
    echo json_encode([
        'success' => true,
        'message' => 'Produk berhasil dihapus beserta semua relasinya'
    ]);
    
} catch (Exception $e) {
    // Rollback jika error
    mysqli_rollback($conn);
    
    // Re-enable foreign key checks
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
    
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>