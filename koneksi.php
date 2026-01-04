<?php
$host = 'Thriftid_dbserver';  // Ubah dari 'db' ke 'localhost'
$user = 'appuser';        // User default XAMPP
$pass = 'secret123';            // Password default XAMPP (kosong)
$dbname = 'db_preloved';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset untuk menghindari masalah encoding
$conn->set_charset("utf8mb4");
?>