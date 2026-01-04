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

// Ambil data dari form
$user_id = mysqli_real_escape_string($conn, $_POST['user_id'] ?? '');
$nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
$email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
$no_hp = mysqli_real_escape_string($conn, $_POST['no_hp'] ?? '');
$alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
$status_verifikasi = mysqli_real_escape_string($conn, $_POST['status_verifikasi'] ?? '0');

// Validasi input
if (empty($user_id) || empty($nama) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit();
}

// Validasi email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Format email tidak valid']);
    exit();
}

// Cek apakah user_id ada
$check_query = "SELECT user_id FROM users WHERE user_id = '$user_id'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
    exit();
}

// Cek apakah email sudah digunakan oleh user lain
$email_check_query = "SELECT user_id FROM users WHERE email = '$email' AND user_id != '$user_id'";
$email_check_result = mysqli_query($conn, $email_check_query);

if (mysqli_num_rows($email_check_result) > 0) {
    echo json_encode(['success' => false, 'message' => 'Email sudah digunakan oleh user lain']);
    exit();
}

// Update data user
$update_query = "UPDATE users SET 
    nama = '$nama',
    email = '$email',
    no_hp = '$no_hp',
    alamat = '$alamat',
    status_verifikasi = '$status_verifikasi'
    WHERE user_id = '$user_id'";

if (mysqli_query($conn, $update_query)) {
    // Kirim notifikasi ke user jika status verifikasi berubah
    if ($status_verifikasi == '1') {
        $pesan_notif = mysqli_real_escape_string($conn, "Selamat! Akun Anda telah diverifikasi oleh Admin. Anda sekarang dapat menggunakan semua fitur Thrifty.");
        
        $notif_query = "INSERT INTO notifikasi (user_id, pesan, status, created_at) 
                       VALUES ('$user_id', '$pesan_notif', 'unread', NOW())";
        mysqli_query($conn, $notif_query);
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Data user berhasil diupdate',
        'user_id' => $user_id
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Gagal mengupdate data: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>