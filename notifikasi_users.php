<?php
session_start();
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$namaUser = $_SESSION['nama'] ?? 'User';

// Cek apakah tabel notifikasi ada
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'notifikasi'");
$table_exists = mysqli_num_rows($table_check) > 0;

if (!$table_exists) {
    $create_table = "CREATE TABLE IF NOT EXISTS notifikasi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        pesan TEXT NOT NULL,
        status ENUM('unread', 'read') DEFAULT 'unread',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX(user_id)
    )";
    mysqli_query($conn, $create_table);
}

// Ambil data notifikasi
$query = $conn->prepare("SELECT * FROM notifikasi WHERE user_id = ? ORDER BY created_at DESC");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$total_notif = $result->num_rows;

// Tandai semua sebagai dibaca
$update_status = $conn->prepare("UPDATE notifikasi SET status = 'read' WHERE user_id = ?");
$update_status->bind_param("i", $user_id);
$update_status->execute();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - THRIFTY</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8f9fb;
            color: #1a1a2e;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ===== HEADER ===== */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            box-shadow: 0 1px 0 rgba(0, 0, 0, 0.05);
            z-index: 1000;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 32px;
        }

        .header-main {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 16px 0;
        }

        .logo {
            font-size: 26px;
            font-weight: 900;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: -0.5px;
            transition: all 0.3s;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .header-icons {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-left: auto;
        }

        .icon-btn {
            padding: 10px 18px;
            background: white;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            color: #374151;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            text-decoration: none;
            font-family: inherit;
        }

        .icon-btn:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }

        .icon-btn.active {
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-color: #802020;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 900px;
            margin: 100px auto 60px;
            padding: 0 32px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-subtitle {
            color: #6b7280;
            font-size: 15px;
            font-weight: 500;
        }

        /* ===== STATS BAR ===== */
        .stats-bar {
            display: flex;
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
        }

        .stat-info {
            flex: 1;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 900;
            color: #111827;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 600;
        }

        /* ===== NOTIFIKASI CARD ===== */
        .notif-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .notif-item {
            padding: 24px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            gap: 16px;
            transition: all 0.2s;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-item:hover {
            background: #fafbfc;
        }

        .notif-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
        }

        .notif-icon.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .notif-icon.warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .notif-icon.info {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .notif-icon.danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .notif-content {
            flex: 1;
            min-width: 0;
        }

        .notif-msg {
            font-size: 15px;
            color: #111827;
            line-height: 1.6;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .notif-msg strong {
            font-weight: 700;
            color: #802020;
        }

        .notif-time {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #9ca3af;
            font-size: 13px;
            font-weight: 500;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-state i {
            font-size: 80px;
            color: #e5e7eb;
            margin-bottom: 24px;
        }

        .empty-state h3 {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .empty-state p {
            font-size: 15px;
            color: #6b7280;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(128, 32, 32, 0.3);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .header-main {
                flex-wrap: wrap;
                padding: 12px 0;
                gap: 12px;
            }

            .logo {
                font-size: 20px;
            }

            .header-icons {
                gap: 6px;
            }

            .icon-btn span {
                display: none;
            }

            .icon-btn {
                padding: 10px 12px;
            }

            .container {
                margin-top: 80px;
                padding: 0 16px;
            }

            .page-title {
                font-size: 24px;
            }

            .stats-bar {
                flex-direction: column;
            }

            .stat-card {
                min-width: 100%;
            }

            .notif-item {
                padding: 16px;
            }

            .notif-icon {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-content">
            <div class="header-main">
                <a class="logo" href="beranda.php">THRIFTY</a>
                <div class="header-icons">
                    <a href="beranda.php" class="icon-btn">
                        <i class="fa fa-home"></i>
                        <span>Beranda</span>
                    </a>
                    <a href="keranjang.php" class="icon-btn">
                        <i class="fa fa-shopping-cart"></i>
                        <span>Keranjang</span>
                    </a>
                    <a href="notifikasi_users.php" class="icon-btn active">
                        <i class="fa fa-bell"></i>
                        <span>Notifikasi</span>
                    </a>
                    <a href="profile.php" class="icon-btn">
                        <i class="fa fa-user"></i>
                        <span><?= htmlspecialchars($namaUser) ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fa fa-bell"></i>
                Notifikasi
            </h1>
            <p class="page-subtitle">Kelola dan pantau semua notifikasi Anda</p>
        </div>

        <!-- Stats Bar -->
        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa fa-envelope"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-value"><?= $total_notif ?></div>
                    <div class="stat-label">Total Notifikasi</div>
                </div>
            </div>
        </div>

        <!-- Notifikasi List -->
        <div class="notif-container">
            <?php if ($total_notif > 0): ?>
                <?php while ($row = $result->fetch_assoc()): 
                    // Deteksi tipe notifikasi berdasarkan pesan
                    $pesan = $row['pesan'];
                    $icon_class = 'notif-icon';
                    $icon = 'fa-bell';
                    
                    if (strpos($pesan, '✅') !== false || strpos($pesan, 'berhasil') !== false) {
                        $icon_class .= ' success';
                        $icon = 'fa-check-circle';
                    } elseif (strpos($pesan, '❌') !== false || strpos($pesan, 'dibatalkan') !== false) {
                        $icon_class .= ' danger';
                        $icon = 'fa-times-circle';
                    } elseif (strpos($pesan, '⚠️') !== false || strpos($pesan, 'peringatan') !== false) {
                        $icon_class .= ' warning';
                        $icon = 'fa-exclamation-triangle';
                    } elseif (strpos($pesan, '') !== false || strpos($pesan, 'info') !== false) {
                        $icon_class .= ' info';
                        $icon = 'fa-info-circle';
                    }
                ?>
                    <div class="notif-item">
                        <div class="<?= $icon_class ?>">
                            <i class="fa <?= $icon ?>"></i>
                        </div>
                        <div class="notif-content">
                            <p class="notif-msg">
                                <?php
                                $pesan = htmlspecialchars($row['pesan']);
                                // Highlight kata penting
                                $pesan = str_replace('Admin:', '<strong>Admin:</strong>', $pesan);
                                $pesan = preg_replace('/Rp\s*[\d.,]+/', '<strong>$0</strong>', $pesan);
                                echo $pesan;
                                ?>
                            </p>
                            <div class="notif-time">
                                <i class="fa fa-clock"></i>
                                <?php 
                                $time = strtotime($row['created_at']);
                                $now = time();
                                $diff = $now - $time;
                                
                                if ($diff < 60) {
                                    echo "Baru saja";
                                } elseif ($diff < 3600) {
                                    echo floor($diff / 60) . " menit yang lalu";
                                } elseif ($diff < 86400) {
                                    echo floor($diff / 3600) . " jam yang lalu";
                                } elseif ($diff < 604800) {
                                    echo floor($diff / 86400) . " hari yang lalu";
                                } else {
                                    echo date('d M Y, H:i', $time);
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fa fa-bell-slash"></i>
                    <h3>Belum Ada Notifikasi</h3>
                    <p>Anda belum memiliki notifikasi saat ini.<br>Notifikasi akan muncul di sini ketika ada aktivitas baru.</p>
                    <a href="beranda.php" class="btn-primary">
                        <i class="fa fa-home"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>