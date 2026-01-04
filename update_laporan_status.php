<?php
include 'koneksi.php';

header('Content-Type: application/json');

if (isset($_POST['update_laporan_status'])) {
    $laporan_id = mysqli_real_escape_string($conn, $_POST['laporan_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Validasi status
    $valid_status = ['pending', 'diproses', 'selesai'];
    if (!in_array($new_status, $valid_status)) {
        echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
        exit();
    }
    
    // Ambil data laporan dan user_id
    $query_laporan = "SELECT user_id, jenis_laporan, detail_laporan FROM laporan WHERE id = '$laporan_id'";
    $result = mysqli_query($conn, $query_laporan);
    
    if (mysqli_num_rows($result) == 0) {
        echo json_encode(['success' => false, 'message' => 'Laporan tidak ditemukan']);
        exit();
    }
    
    $laporan_data = mysqli_fetch_assoc($result);
    $user_id = $laporan_data['user_id'];
    $jenis_laporan = $laporan_data['jenis_laporan'];
    
    // Update status laporan
    $update_query = "UPDATE laporan SET status = '$new_status' WHERE id = '$laporan_id'";
    
    if (mysqli_query($conn, $update_query)) {
        // Buat pesan notifikasi berdasarkan status
        $status_messages = [
            'pending' => "Laporan Anda tentang '$jenis_laporan' sedang menunggu peninjauan.",
            'diproses' => "Laporan Anda tentang '$jenis_laporan' sedang ditinjau oleh tim kami.",
            'selesai' => "Laporan Anda tentang '$jenis_laporan' telah selesai ditangani. Terima kasih atas laporannya!"
        ];
        
        $pesan_notif = $status_messages[$new_status];
        
        // Kirim notifikasi ke user
        $query_notif = "INSERT INTO notifikasi (user_id, pesan, status, created_at) 
                       VALUES ('$user_id', '$pesan_notif', 'unread', NOW())";
        
        if (mysqli_query($conn, $query_notif)) {
            echo json_encode([
                'success' => true, 
                'message' => 'Status berhasil diupdate dan notifikasi terkirim'
            ]);
        } else {
            echo json_encode([
                'success' => true, 
                'message' => 'Status berhasil diupdate tetapi notifikasi gagal dikirim: ' . mysqli_error($conn)
            ]);
        }
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Gagal mengupdate status: ' . mysqli_error($conn)
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Request tidak valid']);
}
?>