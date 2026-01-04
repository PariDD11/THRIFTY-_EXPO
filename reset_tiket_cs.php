<?php
// File: reset_tiket_cs.php
// Jalankan file ini sekali untuk reset tabel tiket_cs

include 'koneksi.php';

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Reset Tabel Tiket CS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success {
            color: #28a745;
            padding: 15px;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin: 10px 0;
        }
        .error {
            color: #dc3545;
            padding: 15px;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            margin: 10px 0;
        }
        .info {
            color: #004085;
            padding: 15px;
            background: #cce5ff;
            border: 1px solid #b8daff;
            border-radius: 5px;
            margin: 10px 0;
        }
        h1 {
            color: #333;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class='box'>
        <h1>🔄 Reset Tabel Tiket CS</h1>";

// Nonaktifkan foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
echo "<div class='info'>✓ Foreign key checks dinonaktifkan</div>";

// Hapus tabel lama
if (mysqli_query($conn, "DROP TABLE IF EXISTS tiket_cs")) {
    echo "<div class='success'>✓ Tabel lama berhasil dihapus</div>";
} else {
    echo "<div class='error'>✗ Error menghapus tabel: " . mysqli_error($conn) . "</div>";
}

// Aktifkan kembali foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
echo "<div class='info'>✓ Foreign key checks diaktifkan kembali</div>";

// Buat tabel baru dengan struktur yang benar
$create_table = "CREATE TABLE tiket_cs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    subjek VARCHAR(255) NOT NULL,
    pesan TEXT NOT NULL,
    prioritas ENUM('rendah', 'sedang', 'tinggi') DEFAULT 'rendah',
    status ENUM('pending', 'progress', 'resolved', 'closed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conn, $create_table)) {
    echo "<div class='success'>✓ Tabel baru berhasil dibuat dengan struktur yang benar!</div>";
    echo "<div class='success'><strong>✅ RESET BERHASIL!</strong></div>";
    echo "<p>Tabel <code>tiket_cs</code> telah direset dengan struktur yang benar.</p>";
    echo "<p>Sekarang Anda bisa kembali ke halaman Customer Service.</p>";
    echo "<a href='costumerservice.php' class='btn'>← Kembali ke Customer Service</a>";
} else {
    echo "<div class='error'>✗ Error membuat tabel: " . mysqli_error($conn) . "</div>";
}

echo "
    </div>
</body>
</html>";

mysqli_close($conn);
?>