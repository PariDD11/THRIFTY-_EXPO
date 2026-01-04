<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Validasi login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit();
}

// Validasi input
if (!isset($_POST['jenis_laporan']) || !isset($_POST['detail_laporan'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit();
}

$user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);
$nama = mysqli_real_escape_string($conn, $_SESSION['nama'] ?? 'User');
$email = mysqli_real_escape_string($conn, $_SESSION['email'] ?? '');
$jenis_laporan = mysqli_real_escape_string($conn, $_POST['jenis_laporan']);
$detail_laporan = mysqli_real_escape_string($conn, $_POST['detail_laporan']);

// Buat tabel laporan jika belum ada
$create_table = "CREATE TABLE IF NOT EXISTS laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    jenis_laporan VARCHAR(50) NOT NULL,
    detail_laporan TEXT NOT NULL,
    status ENUM('pending', 'diproses', 'selesai') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(user_id),
    INDEX(status)
)";

if (!mysqli_query($conn, $create_table)) {
    error_log("Error creating table: " . mysqli_error($conn));
}

// Simpan laporan dengan prepared statement untuk keamanan lebih baik
$query = "INSERT INTO laporan (user_id, nama, email, jenis_laporan, detail_laporan, status, created_at) 
          VALUES (?, ?, ?, ?, ?, 'pending', NOW())";

$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "issss", $user_id, $nama, $email, $jenis_laporan, $detail_laporan);
    
    if (mysqli_stmt_execute($stmt)) {
        // Kirim notifikasi ke user
        $pesan_notif = "Laporan Anda tentang '" . $jenis_laporan . "' telah kami terima dan sedang ditinjau oleh tim kami.";
        $pesan_notif_escaped = mysqli_real_escape_string($conn, $pesan_notif);
        
        $notif_query = "INSERT INTO notifikasi (user_id, pesan, status, created_at) 
                        VALUES (?, ?, 'unread', NOW())";
        
        $notif_stmt = mysqli_prepare($conn, $notif_query);
        if ($notif_stmt) {
            mysqli_stmt_bind_param($notif_stmt, "is", $user_id, $pesan_notif_escaped);
            mysqli_stmt_execute($notif_stmt);
            mysqli_stmt_close($notif_stmt);
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Laporan berhasil dikirim dan sedang ditinjau oleh tim kami'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal mengirim laporan. Silakan coba lagi.'
        ]);
        error_log("Error executing statement: " . mysqli_stmt_error($stmt));
    }
    
    mysqli_stmt_close($stmt);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
    ]);
    error_log("Error preparing statement: " . mysqli_error($conn));
}

mysqli_close($conn);
?>