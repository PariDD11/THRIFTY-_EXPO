<?php
session_start();
include 'koneksi.php';

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Content-Type: application/json');

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit();
}

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        // Tambah produk ke keranjang
        try {
            $product_id = intval($_POST['product_id'] ?? $_GET['product_id'] ?? 0);
            if (!$product_id) {
                echo json_encode(['success' => false, 'message' => 'ID produk tidak valid']);
                exit();
            }

            // Cek apakah produk sudah ada di keranjang user
            $stmt = $conn->prepare("SELECT cart_id FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $user_id, $product_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                // Produk sudah ada di keranjang, jangan tambah quantity
                echo json_encode(['success' => false, 'message' => 'Produk sudah ada di keranjang!']);
                exit();
            }

            // Jika belum ada, tambahkan ke keranjang dengan quantity 1
            $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
            $stmt->bind_param("ii", $user_id, $product_id);
            $stmt->execute();

            echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan ke keranjang']);
            exit();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Gagal menambah produk ke keranjang']);
            exit();
        }
        break;
        
    case 'get':
        // Ambil semua item di keranjang user (HANYA MILIK USER INI)
        try {
            $stmt = $conn->prepare("
                SELECT c.cart_id, c.quantity, c.product_id, c.added_at,
                       p.nama_produk, p.harga, p.image, p.kondisi, p.status,
                       u.nama as seller_name, u.user_id as seller_id,
                       u.foto_profile as seller_photo
                FROM cart c
                JOIN product p ON c.product_id = p.product_id
                JOIN users u ON p.user_id = u.user_id
                WHERE c.user_id = ?
                ORDER BY c.added_at DESC
            ");
            
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $cart_items = [];
            $inactive_count = 0;
            
            while ($row = $result->fetch_assoc()) {
                // Skip produk yang tidak aktif
                if ($row['status'] !== 'aktif') {
                    $inactive_count++;
                    continue;
                }
                
                $cart_items[] = [
                    'cart_id' => $row['cart_id'],
                    'product_id' => $row['product_id'],
                    'name' => $row['nama_produk'],
                    'price' => (float)$row['harga'],
                    'quantity' => $row['quantity'],
                    'image' => $row['image'],
                    'condition' => $row['kondisi'],
                    'seller' => $row['seller_name'],
                    'seller_id' => $row['seller_id'],
                    'seller_photo' => $row['seller_photo'], // ✅ TAMBAHKAN INI
                    'added_at' => $row['added_at']
                ];
            }
            
            $response = [
                'success' => true,
                'items' => $cart_items,
                'total_items' => count($cart_items),
                'user_id' => $user_id
            ];
            
            if ($inactive_count > 0) {
                $response['message'] = "$inactive_count produk tidak ditampilkan karena sudah tidak aktif";
            }
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Gagal mengambil data keranjang: ' . $e->getMessage()
            ]);
        }
        break;
        
    case 'update':
        // Update quantity item (HANYA MILIK USER INI)
        try {
            $cart_id = (int)$_POST['cart_id'];
            $quantity = (int)$_POST['quantity'];
            
            if ($quantity <= 0) {
                throw new Exception('Quantity minimal 1');
            }
            
            // Pastikan cart_id milik user ini
            $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ? AND user_id = ?");
            $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
            
            if (!$stmt->execute()) {
                throw new Exception('Gagal update quantity');
            }
            
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Quantity berhasil diupdate']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan atau bukan milik Anda']);
            }
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
        
    case 'remove':
        // Hapus item dari keranjang (HANYA MILIK USER INI)
        try {
            $cart_id = (int)$_POST['cart_id'];
            
            // Pastikan cart_id milik user ini
            $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ? AND user_id = ?");
            $stmt->bind_param("ii", $cart_id, $user_id);
            
            if (!$stmt->execute()) {
                throw new Exception('Gagal menghapus produk');
            }
            
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Produk berhasil dihapus dari keranjang']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan']);
            }
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
        
    case 'clear':
        // Kosongkan keranjang (HANYA MILIK USER INI)
        try {
            $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            
            if (!$stmt->execute()) {
                throw new Exception('Gagal mengosongkan keranjang');
            }
            
            echo json_encode(['success' => true, 'message' => 'Keranjang berhasil dikosongkan']);
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
        
    case 'count':
        // Hitung total item di keranjang (HANYA MILIK USER INI, hanya produk aktif)
        try {
            $stmt = $conn->prepare("
                SELECT SUM(c.quantity) as total 
                FROM cart c
                JOIN product p ON c.product_id = p.product_id
                WHERE c.user_id = ? AND p.status = 'aktif'
            ");
            
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            
            echo json_encode(['success' => true, 'count' => (int)($row['total'] ?? 0)]);
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage(), 'count' => 0]);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
}
?>