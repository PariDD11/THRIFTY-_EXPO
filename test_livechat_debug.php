<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

echo "<h1>🔍 Live Chat Debug Tool</h1>";
echo "<style>
body { font-family: monospace; padding: 20px; background: #f5f5f5; }
.success { color: green; font-weight: bold; }
.error { color: red; font-weight: bold; }
.section { background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #2196F3; }
.code { background: #f0f0f0; padding: 10px; margin: 10px 0; border-radius: 4px; }
button { background: #2196F3; color: white; padding: 10px 20px; border: none; cursor: pointer; margin: 5px; }
button:hover { background: #1976D2; }
</style>";

// ============================================
// 1. CEK SESSION
// ============================================
echo "<div class='section'>";
echo "<h2>1️⃣ Cek Session User</h2>";
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    echo "<p class='success'>✅ User sudah login!</p>";
    echo "<p><strong>User ID:</strong> " . $_SESSION['user_id'] . "</p>";
    echo "<p><strong>Nama:</strong> " . ($_SESSION['nama'] ?? 'Tidak ada') . "</p>";
    echo "<p><strong>Email:</strong> " . ($_SESSION['email'] ?? 'Tidak ada') . "</p>";
    
    $user_id = intval($_SESSION['user_id']);
    $nama = $_SESSION['nama'] ?? 'User';
    $email = $_SESSION['email'] ?? '';
} else {
    echo "<p class='error'>❌ User BELUM login!</p>";
    echo "<p>Silakan login terlebih dahulu di: <a href='login.php'>login.php</a></p>";
    echo "<p><button onclick=\"window.location='login.php'\">Login Sekarang</button></p>";
    exit();
}
echo "</div>";

// ============================================
// 2. CEK KONEKSI DATABASE
// ============================================
echo "<div class='section'>";
echo "<h2>2️⃣ Cek Koneksi Database</h2>";
if ($conn) {
    echo "<p class='success'>✅ Koneksi database berhasil!</p>";
    echo "<p><strong>Host:</strong> " . mysqli_get_host_info($conn) . "</p>";
} else {
    echo "<p class='error'>❌ Koneksi database gagal!</p>";
    echo "<p>Error: " . mysqli_connect_error() . "</p>";
    exit();
}
echo "</div>";

// ============================================
// 3. CEK TABEL pesan_cs
// ============================================
echo "<div class='section'>";
echo "<h2>3️⃣ Cek Tabel pesan_cs</h2>";
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'pesan_cs'");
if (mysqli_num_rows($check_table) > 0) {
    echo "<p class='success'>✅ Tabel pesan_cs sudah ada</p>";
    
    // Cek struktur tabel
    $structure = mysqli_query($conn, "DESCRIBE pesan_cs");
    echo "<p><strong>Struktur tabel:</strong></p>";
    echo "<div class='code'><table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    while ($col = mysqli_fetch_assoc($structure)) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table></div>";
} else {
    echo "<p class='error'>❌ Tabel pesan_cs BELUM ada</p>";
    echo "<p>Membuat tabel...</p>";
    
    $create_table = "CREATE TABLE IF NOT EXISTS pesan_cs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        nama VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        pesan TEXT NOT NULL,
        status ENUM('pending', 'read', 'replied') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user_id (user_id),
        INDEX idx_status (status),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if (mysqli_query($conn, $create_table)) {
        echo "<p class='success'>✅ Tabel berhasil dibuat!</p>";
    } else {
        echo "<p class='error'>❌ Gagal membuat tabel!</p>";
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
}
echo "</div>";

// ============================================
// 4. LIHAT ISI TABEL
// ============================================
echo "<div class='section'>";
echo "<h2>4️⃣ Isi Tabel pesan_cs</h2>";
$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM pesan_cs");
$count = mysqli_fetch_assoc($count_query)['total'];
echo "<p><strong>Total pesan:</strong> $count</p>";

if ($count > 0) {
    echo "<p><strong>10 Pesan Terakhir:</strong></p>";
    $messages = mysqli_query($conn, "SELECT * FROM pesan_cs ORDER BY created_at DESC LIMIT 10");
    echo "<div class='code'><table border='1' cellpadding='5' style='width: 100%;'>";
    echo "<tr><th>ID</th><th>User ID</th><th>Nama</th><th>Email</th><th>Pesan</th><th>Status</th><th>Waktu</th></tr>";
    while ($msg = mysqli_fetch_assoc($messages)) {
        echo "<tr>";
        echo "<td>{$msg['id']}</td>";
        echo "<td>{$msg['user_id']}</td>";
        echo "<td>{$msg['nama']}</td>";
        echo "<td>{$msg['email']}</td>";
        echo "<td>" . substr($msg['pesan'], 0, 50) . "...</td>";
        echo "<td>{$msg['status']}</td>";
        echo "<td>{$msg['created_at']}</td>";
        echo "</tr>";
    }
    echo "</table></div>";
} else {
    echo "<p>Belum ada pesan di database</p>";
}
echo "</div>";

// ============================================
// 5. TEST KIRIM PESAN
// ============================================
echo "<div class='section'>";
echo "<h2>5️⃣ Test Kirim Pesan</h2>";

if (isset($_POST['test_send'])) {
    $test_message = trim($_POST['test_message']);
    
    if (empty($test_message)) {
        echo "<p class='error'>❌ Pesan kosong!</p>";
    } else {
        echo "<p>Mencoba mengirim pesan...</p>";
        
        $pesan_escaped = mysqli_real_escape_string($conn, $test_message);
        $nama_escaped = mysqli_real_escape_string($conn, $nama);
        $email_escaped = mysqli_real_escape_string($conn, $email);
        
        $query = "INSERT INTO pesan_cs (user_id, nama, email, pesan, status, created_at) 
                  VALUES ('$user_id', '$nama_escaped', '$email_escaped', '$pesan_escaped', 'pending', NOW())";
        
        echo "<div class='code'><strong>Query:</strong><br>" . htmlspecialchars($query) . "</div>";
        
        if (mysqli_query($conn, $query)) {
            $insert_id = mysqli_insert_id($conn);
            $affected = mysqli_affected_rows($conn);
            
            echo "<p class='success'>✅ Pesan berhasil dikirim!</p>";
            echo "<p><strong>Insert ID:</strong> $insert_id</p>";
            echo "<p><strong>Affected Rows:</strong> $affected</p>";
            
            // Verifikasi
            $verify = mysqli_query($conn, "SELECT * FROM pesan_cs WHERE id = $insert_id");
            $verify_data = mysqli_fetch_assoc($verify);
            echo "<div class='code'>";
            echo "<strong>Data yang tersimpan:</strong><br>";
            echo "<pre>" . print_r($verify_data, true) . "</pre>";
            echo "</div>";
            
            echo "<p><button onclick=\"window.location='test_livechat_debug.php'\">Refresh Page</button></p>";
        } else {
            echo "<p class='error'>❌ Gagal mengirim pesan!</p>";
            echo "<p><strong>MySQL Error:</strong> " . mysqli_error($conn) . "</p>";
            echo "<p><strong>MySQL Errno:</strong> " . mysqli_errno($conn) . "</p>";
        }
    }
}

echo "<form method='POST'>";
echo "<p><strong>Test kirim pesan:</strong></p>";
echo "<textarea name='test_message' rows='4' style='width: 100%; padding: 10px;' placeholder='Ketik pesan test di sini...' required></textarea>";
echo "<br><button type='submit' name='test_send'>📨 Kirim Test Message</button>";
echo "</form>";
echo "</div>";

// ============================================
// 6. CEK FILE livechat.php
// ============================================
echo "<div class='section'>";
echo "<h2>6️⃣ Cek File livechat.php</h2>";
if (file_exists('livechat.php')) {
    echo "<p class='success'>✅ File livechat.php ada</p>";
    echo "<p><button onclick=\"window.location='livechat.php'\">Buka Live Chat</button></p>";
    
    // Cek permissions
    $perms = fileperms('livechat.php');
    echo "<p><strong>Permissions:</strong> " . decoct($perms & 0777) . "</p>";
} else {
    echo "<p class='error'>❌ File livechat.php tidak ditemukan!</p>";
}
echo "</div>";

// ============================================
// 7. CEK check_new_messages.php
// ============================================
echo "<div class='section'>";
echo "<h2>7️⃣ Cek check_new_messages.php</h2>";
if (file_exists('check_new_messages.php')) {
    echo "<p class='success'>✅ File check_new_messages.php ada</p>";
    
    // Test API
    echo "<p><button onclick=\"testAPI()\">Test API Check Messages</button></p>";
    echo "<div id='apiResult' class='code' style='display:none;'></div>";
    
    echo "<script>
    function testAPI() {
        fetch('check_new_messages.php?user_id=$user_id')
            .then(r => r.json())
            .then(data => {
                document.getElementById('apiResult').style.display = 'block';
                document.getElementById('apiResult').innerHTML = '<strong>API Response:</strong><pre>' + JSON.stringify(data, null, 2) + '</pre>';
            })
            .catch(err => {
                document.getElementById('apiResult').style.display = 'block';
                document.getElementById('apiResult').innerHTML = '<strong class=\"error\">Error:</strong><pre>' + err + '</pre>';
            });
    }
    </script>";
} else {
    echo "<p class='error'>❌ File check_new_messages.php tidak ditemukan!</p>";
    echo "<p>File ini diperlukan untuk auto-refresh pesan baru</p>";
}
echo "</div>";

// ============================================
// 8. QUICK ACTIONS
// ============================================
echo "<div class='section'>";
echo "<h2>8️⃣ Quick Actions</h2>";
echo "<button onclick=\"window.location='livechat.php'\">📱 Buka Live Chat</button>";
echo "<button onclick=\"window.location='dasboardAdmin.php?page=pesan'\">👨‍💼 Buka Admin Dashboard</button>";
echo "<button onclick=\"window.location='test_livechat_debug.php'\">🔄 Refresh Page</button>";
echo "<button onclick=\"if(confirm('Hapus semua pesan test?')) window.location='test_livechat_debug.php?clear=1'\">🗑️ Clear Test Messages</button>";
echo "</div>";

// ============================================
// CLEAR TEST MESSAGES
// ============================================
if (isset($_GET['clear']) && $_GET['clear'] == '1') {
    $delete_test = "DELETE FROM pesan_cs WHERE pesan LIKE '%test%' OR pesan LIKE '%Test%'";
    if (mysqli_query($conn, $delete_test)) {
        echo "<script>alert('✅ Test messages cleared!'); window.location='test_livechat_debug.php';</script>";
    }
}

// ============================================
// 9. SYSTEM INFO
// ============================================
echo "<div class='section'>";
echo "<h2>9️⃣ System Info</h2>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Server:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Current Time:</strong> " . date('Y-m-d H:i:s') . "</p>";
echo "</div>";

mysqli_close($conn);
?>