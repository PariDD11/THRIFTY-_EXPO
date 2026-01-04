<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    die(json_encode([
        'success' => false,
        'message' => 'Anda harus login terlebih dahulu'
    ]));
}

$user_id = $_SESSION['user_id'];

//  AMBIL DATA USER DARI DATABASE (termasuk alamat)
$stmt = $conn->prepare("SELECT nama, no_hp, alamat FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die(json_encode([
        'success' => false,
        'message' => 'Data user tidak ditemukan'
    ]));
}

//  VALIDASI: Alamat harus sudah diisi di profile
$buyer_name = trim($user['nama']);
$buyer_phone = trim($user['no_hp'] ?? '');
$buyer_address = trim($user['alamat'] ?? '');

if (empty($buyer_name) || empty($buyer_phone) || empty($buyer_address)) {
    die(json_encode([
        'success' => false,
        'message' => 'Lengkapi data alamat di profil terlebih dahulu!',
        'redirect' => 'kelolaAkun.php'
    ]));
}

// Validasi nomor HP (format Indonesia)
$buyer_phone = preg_replace('/[^0-9]/', '', $buyer_phone);
if (substr($buyer_phone, 0, 1) === '0') {
    $buyer_phone = '62' . substr($buyer_phone, 1);
} elseif (substr($buyer_phone, 0, 2) !== '62') {
    $buyer_phone = '62' . $buyer_phone;
}

// Escape untuk keamanan
$buyer_name = mysqli_real_escape_string($conn, $buyer_name);
$buyer_phone = mysqli_real_escape_string($conn, $buyer_phone);
$buyer_address = mysqli_real_escape_string($conn, $buyer_address);

// Cek apakah "Beli Sekarang" atau dari keranjang
$buyNowProductId = isset($_POST['buy_now']) ? (int)$_POST['buy_now'] : null;
$sellerId = isset($_POST['seller_id']) ? (int)$_POST['seller_id'] : null;

if ($buyNowProductId) {
    // Mode "Beli Sekarang"
    $stmt = $conn->prepare("SELECT * FROM product WHERE product_id = ? AND status = 'aktif'");
    $stmt->bind_param("i", $buyNowProductId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        die(json_encode([
            'success' => false,
            'message' => 'Produk tidak tersedia!'
        ]));
    }
    
    $product = $result->fetch_assoc();
    $order_items = [
        [
            'product_id' => $product['product_id'],
            'harga' => $product['harga'],
            'quantity' => 1,
            'seller_id' => $product['user_id'],
            'nama_produk' => $product['nama_produk']
        ]
    ];
    $total_price = $product['harga'];
} else {
    // Mode Keranjang
    if ($sellerId) {
        $cart_query = "SELECT c.*, p.nama_produk, p.harga, p.user_id as seller_id, p.status
                       FROM cart c
                       JOIN product p ON c.product_id = p.product_id
                       WHERE c.user_id = '$user_id' AND p.user_id = '$sellerId'";
    } else {
        $cart_query = "SELECT c.*, p.nama_produk, p.harga, p.user_id as seller_id, p.status
                       FROM cart c
                       JOIN product p ON c.product_id = p.product_id
                       WHERE c.user_id = '$user_id'";
    }

    $cart_result = mysqli_query($conn, $cart_query);

    if (mysqli_num_rows($cart_result) == 0) {
        die(json_encode([
            'success' => false,
            'message' => 'Keranjang kosong'
        ]));
    }

    $total_price = 0;
    $order_items = [];

    while ($item = mysqli_fetch_assoc($cart_result)) {
        if ($item['status'] == 'terjual') {
            die(json_encode([
                'success' => false,
                'message' => 'Produk ' . $item['nama_produk'] . ' sudah terjual!'
            ]));
        }
        $total_price += $item['harga'] * $item['quantity'];
        $order_items[] = $item;
    }
}

mysqli_begin_transaction($conn);

try {
    //  INSERT ORDER DENGAN ALAMAT DARI TABEL USERS
    $insert_order = "INSERT INTO orders (user_id, buyer_name, buyer_phone, buyer_address, total_price, status, escrow_status, escrow_amount, created_at, confirm_deadline) 
                     VALUES ('$user_id', '$buyer_name', '$buyer_phone', '$buyer_address', '$total_price', 'pending', 'held', '$total_price', NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY))";
    
    if (!mysqli_query($conn, $insert_order)) {
        throw new Exception('Gagal membuat pesanan: ' . mysqli_error($conn));
    }

    $order_id = mysqli_insert_id($conn);

    // Insert order items
    foreach ($order_items as $item) {
        $product_id = $item['product_id'];
        $price = $item['harga'];
        $qty = $item['quantity'] ?? 1;
        $seller_id = $item['seller_id'];

        $insert_item = "INSERT INTO order_items (order_id, product_id, price, qty) 
                        VALUES ('$order_id', '$product_id', '$price', '$qty')";
        
        if (!mysqli_query($conn, $insert_item)) {
            throw new Exception('Gagal insert order item: ' . mysqli_error($conn));
        }

        // Update status produk
        $update_product = "UPDATE product SET status='terjual' WHERE product_id='$product_id'";
        if (!mysqli_query($conn, $update_product)) {
            throw new Exception('Gagal update status produk: ' . mysqli_error($conn));
        }

        // Log escrow
        $log_escrow = "INSERT INTO escrow_history (order_id, status_from, status_to, amount, notes, created_at)
                       VALUES ('$order_id', 'pending', 'held', '$price', 'Pembayaran diterima, dana ditahan di escrow', NOW())";
        mysqli_query($conn, $log_escrow);

        // Notif seller
        $product_names = array_column($order_items, 'nama_produk');
        $product_list = implode(', ', $product_names);
        
        $notif_seller = "INSERT INTO notifikasi (user_id, pesan, tipe, created_at) 
                         VALUES ('$seller_id', 
                                 'Produk Anda ($product_list) telah dibeli! menunggu pengiriman. Dana Rp " . number_format($total_price, 0, ',', '.') . " telah ditahan di Escrow.', 
                                 'order', 
                                 NOW())";
        mysqli_query($conn, $notif_seller);
    }

    if (!$buyNowProductId) {
        if ($sellerId) {
            $delete_cart = "DELETE c FROM cart c 
                            JOIN product p ON c.product_id = p.product_id 
                            WHERE c.user_id='$user_id' AND p.user_id='$sellerId'";
        } else {
            $delete_cart = "DELETE FROM cart WHERE user_id='$user_id'";
        }
        
        if (!mysqli_query($conn, $delete_cart)) {
            throw new Exception('Gagal hapus keranjang: ' . mysqli_error($conn));
        }
    }

    mysqli_commit($conn);

    echo json_encode([
        'success' => true,
        'message' => 'Checkout berhasil! Pesanan Anda telah dibuat.',
        'order_id' => $order_id
    ]);

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>