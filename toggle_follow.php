<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Validasi input
if (!isset($_POST['following_id']) || !isset($_POST['action'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$follower_id = $_SESSION['user_id'];
$following_id = intval($_POST['following_id']);
$action = $_POST['action'];

// Validasi tidak bisa follow diri sendiri
if ($follower_id == $following_id) {
    echo json_encode(['success' => false, 'message' => 'Tidak bisa follow diri sendiri']);
    exit;
}

// Cek apakah user yang akan di-follow ada
$check_user = $conn->prepare("SELECT user_id FROM users WHERE user_id = ?");
$check_user->bind_param("i", $following_id);
$check_user->execute();
if ($check_user->get_result()->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
    exit;
}

if ($action === 'follow') {
    // Cek apakah sudah follow
    $check = $conn->prepare("SELECT * FROM user_follows WHERE follower_id = ? AND following_id = ?");
    $check->bind_param("ii", $follower_id, $following_id);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Sudah mengikuti user ini']);
        exit;
    }
    
    // Insert follow
    $stmt = $conn->prepare("INSERT INTO user_follows (follower_id, following_id, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $follower_id, $following_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Berhasil mengikuti user',
            'action' => 'followed'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengikuti user']);
    }
    
} elseif ($action === 'unfollow') {
    // Delete follow
    $stmt = $conn->prepare("DELETE FROM user_follows WHERE follower_id = ? AND following_id = ?");
    $stmt->bind_param("ii", $follower_id, $following_id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Berhasil berhenti mengikuti user',
                'action' => 'unfollowed'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Anda tidak mengikuti user ini']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal berhenti mengikuti user']);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>