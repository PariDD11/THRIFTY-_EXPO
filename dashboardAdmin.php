<?php
session_start();
include 'koneksi.php';

// Validasi login admin
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit();
}

// Fungsi Cek Tabel
if (!function_exists('tableExists')) {
    function tableExists($conn, $table)
    {
        $res = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
        return mysqli_num_rows($res) > 0;
    }
}

// Buat tabel notifikasi jika belum ada
if (!tableExists($conn, 'notifikasi')) {
    $create_notif = "CREATE TABLE IF NOT EXISTS notifikasi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        pesan TEXT NOT NULL,
        status ENUM('unread', 'read') DEFAULT 'unread',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX(user_id)
    )";
    mysqli_query($conn, $create_notif);
}

// Buat tabel tiket_cs_balasan jika belum ada
if (!tableExists($conn, 'tiket_cs_balasan')) {
    $create_balasan = "CREATE TABLE IF NOT EXISTS tiket_cs_balasan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tiket_id INT NOT NULL,
        user_id INT NOT NULL,
        pesan TEXT NOT NULL,
        pengirim ENUM('admin', 'user') DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX(tiket_id)
    )";
    mysqli_query($conn, $create_balasan);
}

// LOGIKA BALAS PESAN CS (dari file pertama)
if (isset($_POST['kirim_balasan'])) {
    $id_pesan = mysqli_real_escape_string($conn, $_POST['id_pesan']);
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $nama_user = mysqli_real_escape_string($conn, $_POST['nama_user']);
    $balasan = mysqli_real_escape_string($conn, $_POST['isi_balasan']);

    if (empty($balasan)) {
        echo "<script>alert(\"Balasan tidak boleh kosong!\"); window.location=\"dasboardAdmin.php?page=pesan\";</script>";
        exit();
    }

    $success = true;
    $error_msg = '';

    $balasan_escaped = mysqli_real_escape_string($conn, $balasan);

    $query_balas = "INSERT INTO live_chat_messages (user_id, sender_name, sender_type, message, is_read, created_at) 
                    VALUES ('$user_id', 'Admin', 'admin', '$balasan_escaped', 1, NOW())";

    if (!mysqli_query($conn, $query_balas)) {
        $success = false;
        $error_msg = "Gagal menyimpan balasan: " . mysqli_error($conn);
    }

    if ($success && $user_id > 0) {
        $pesan_preview = (strlen($balasan) > 50 ? substr($balasan, 0, 50) . '...' : $balasan);
        $pesan_notif = mysqli_real_escape_string($conn, "Pesan baru dari Admin: " . $pesan_preview);

        $query_notif = "INSERT INTO notifikasi (user_id, pesan, status, created_at) 
                       VALUES ('$user_id', '$pesan_notif', 'unread', NOW())";

        if (!mysqli_query($conn, $query_notif)) {
            $success = false;
            $error_msg = "Gagal kirim notifikasi: " . mysqli_error($conn);
        }
    }

    if ($success) {
        $q_update = "UPDATE live_chat_messages SET is_read = 1 WHERE id = '$id_pesan'";
        if (!mysqli_query($conn, $q_update)) {
            $success = false;
            $error_msg = "Gagal update status: " . mysqli_error($conn);
        }
    }

    if ($success) {
        $nama_escaped = htmlspecialchars($nama_user);
        echo "<script>
            alert(\"Balasan berhasil terkirim!\\n\\nDikirim ke: {$nama_escaped} (ID: {$user_id})\\nNotifikasi telah dikirim ke user.\");
            window.location = \"dasboardAdmin.php?page=pesan\";
        </script>";
    } else {
        $error_escaped = addslashes($error_msg);
        echo "<script>
            alert(\"Gagal mengirim balasan!\\n\\nError: {$error_escaped}\");
            window.location = \"dasboardAdmin.php?page=pesan\";
        </script>";
    }
    exit();
}

// LOGIKA UPDATE STATUS TIKET CS (dari file kedua)
if (isset($_POST['update_status_tiket'])) {
    $tiket_id = mysqli_real_escape_string($conn, $_POST['tiket_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan'] ?? '');

    $valid_status = ['pending', 'progress', 'resolved', 'closed'];
    if (!in_array($new_status, $valid_status)) {
        echo "<script>alert(\"Status tidak valid!\"); window.location=\"dasboardAdmin.php?page=customer_service\";</script>";
        exit();
    }

    $query_tiket = "SELECT user_id, nama, kategori, subjek FROM tiket_cs WHERE id = '$tiket_id'";
    $result = mysqli_query($conn, $query_tiket);

    if (mysqli_num_rows($result) > 0) {
        $tiket_data = mysqli_fetch_assoc($result);
        $user_id = $tiket_data['user_id'];
        $kategori = $tiket_data['kategori'];

        $update_query = "UPDATE tiket_cs SET status = '$new_status', updated_at = NOW() WHERE id = '$tiket_id'";

        if (mysqli_query($conn, $update_query)) {
            $status_text = [
                'pending' => 'sedang menunggu penanganan',
                'progress' => 'sedang dalam proses penanganan',
                'resolved' => 'telah diselesaikan',
                'closed' => 'telah ditutup'
            ];

            $pesan_notif = "Tiket #$tiket_id Anda tentang \"$kategori\" " . $status_text[$new_status] . ".";

            if (!empty($keterangan)) {
                $pesan_notif .= " Keterangan: " . $keterangan;
            }

            if ($new_status == 'resolved') {
                $pesan_notif .= " Terima kasih telah menghubungi Customer Service THRIFTY!";
            }

            $pesan_notif_escaped = mysqli_real_escape_string($conn, $pesan_notif);

            $query_notif = "INSERT INTO notifikasi (user_id, pesan, status, created_at) 
                           VALUES ('$user_id', '$pesan_notif_escaped', 'unread', NOW())";

            if (mysqli_query($conn, $query_notif)) {
                $success_msg = addslashes("Status tiket berhasil diupdate!\n\nNotifikasi telah dikirim ke user.");
                echo "<script>
                    alert(\"$success_msg\");
                    window.location = \"dasboardAdmin.php?page=customer_service\";
                </script>";
            } else {
                $error_msg = addslashes("Status berhasil diupdate tetapi notifikasi gagal dikirim!\n\nError: " . mysqli_error($conn));
                echo "<script>
                    alert(\"$error_msg\");
                    window.location = \"dasboardAdmin.php?page=customer_service\";
                </script>";
            }
        } else {
            $error_msg = addslashes("Gagal mengupdate status!\n\nError: " . mysqli_error($conn));
            echo "<script>
                alert(\"$error_msg\");
                window.location = \"dasboardAdmin.php?page=customer_service\";
            </script>";
        }
    } else {
        echo "<script>alert(\"Tiket tidak ditemukan!\"); window.location=\"dasboardAdmin.php?page=customer_service\";</script>";
    }
    exit();
}

// LOGIKA BALAS TIKET CS (dari file kedua)
if (isset($_POST['balas_tiket'])) {
    $tiket_id = mysqli_real_escape_string($conn, $_POST['tiket_id']);
    $balasan = mysqli_real_escape_string($conn, $_POST['balasan']);
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);

    if (empty($balasan)) {
        echo "<script>alert(\"Balasan tidak boleh kosong!\"); window.location=\"dasboardAdmin.php?page=customer_service\";</script>";
        exit();
    }

    $query_balasan = "INSERT INTO tiket_cs_balasan (tiket_id, user_id, pesan, pengirim, created_at) 
                      VALUES ('$tiket_id', '$user_id', '$balasan', 'admin', NOW())";

    if (mysqli_query($conn, $query_balasan)) {
        mysqli_query($conn, "UPDATE tiket_cs SET status = 'progress', updated_at = NOW() WHERE id = '$tiket_id' AND status = 'pending'");

        $pesan_preview = (strlen($balasan) > 50 ? substr($balasan, 0, 50) . '...' : $balasan);
        $pesan_notif = mysqli_real_escape_string($conn, "Balasan dari Admin untuk Tiket #$tiket_id: " . $pesan_preview);

        $query_notif = "INSERT INTO notifikasi (user_id, pesan, status, created_at) 
                       VALUES ('$user_id', '$pesan_notif', 'unread', NOW())";
        mysqli_query($conn, $query_notif);

        $success_msg = addslashes("Balasan berhasil dikirim!\n\nUser akan menerima notifikasi.");
        echo "<script>
            alert(\"$success_msg\");
            window.location = \"dasboardAdmin.php?page=customer_service\";
        </script>";
    } else {
        $error_msg = addslashes("Gagal mengirim balasan!\n\nError: " . mysqli_error($conn));
        echo "<script>
            alert(\"$error_msg\");
            window.location = \"dasboardAdmin.php?page=customer_service\";
        </script>";
    }
    exit();
}

// LOGIKA UPDATE STATUS LAPORAN
if (isset($_POST['update_status_laporan'])) {
    $laporan_id = mysqli_real_escape_string($conn, $_POST['laporan_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);
    $keterangan_raw = $_POST['keterangan'] ?? '';
    $keterangan = mysqli_real_escape_string($conn, $keterangan_raw);

    $valid_status = ['pending', 'diproses', 'selesai'];
    if (!in_array($new_status, $valid_status)) {
        echo "<script>alert(\"Status tidak valid!\"); window.location=\"dasboardAdmin.php?page=laporan\";</script>";
        exit();
    }

    $query_laporan = "SELECT user_id, jenis_laporan, detail_laporan FROM laporan WHERE id = '$laporan_id'";
    $result = mysqli_query($conn, $query_laporan);

    if (mysqli_num_rows($result) > 0) {
        $laporan_data = mysqli_fetch_assoc($result);
        $user_id = $laporan_data['user_id'];
        $jenis_laporan = $laporan_data['jenis_laporan'];

        $update_query = "UPDATE laporan SET status = '$new_status' WHERE id = '$laporan_id'";

        if (mysqli_query($conn, $update_query)) {
            $status_text = [
                'pending' => 'sedang menunggu peninjauan',
                'diproses' => 'sedang ditinjau oleh tim kami',
                'selesai' => 'telah selesai ditangani'
            ];

            $pesan_notif = "Laporan Anda tentang \"" . $jenis_laporan . "\" " . $status_text[$new_status] . ".";

            if (!empty($keterangan_raw)) {
                $pesan_notif .= " Keterangan: " . $keterangan_raw;
            }

            if ($new_status == 'selesai') {
                $pesan_notif .= " Terima kasih atas laporannya!";
            }

            $pesan_notif_escaped = mysqli_real_escape_string($conn, $pesan_notif);

            $query_notif = "INSERT INTO notifikasi (user_id, pesan, status, created_at) 
                           VALUES ('$user_id', '$pesan_notif_escaped', 'unread', NOW())";

            if (mysqli_query($conn, $query_notif)) {
                $success_msg = addslashes("Status laporan berhasil diupdate!\n\nNotifikasi telah dikirim ke user.");
                echo "<script>
                    alert(\"$success_msg\");
                    window.location = \"dasboardAdmin.php?page=laporan\";
                </script>";
            } else {
                $error_msg = addslashes("Status berhasil diupdate tetapi notifikasi gagal dikirim!\n\nError: " . mysqli_error($conn));
                echo "<script>
                    alert(\"$error_msg\");
                    window.location = \"dasboardAdmin.php?page=laporan\";
                </script>";
            }
        } else {
            $error_msg = addslashes("Gagal mengupdate status!\n\nError: " . mysqli_error($conn));
            echo "<script>
                alert(\"$error_msg\");
                window.location = \"dasboardAdmin.php?page=laporan\";
            </script>";
        }
    } else {
        echo "<script>alert(\"Laporan tidak ditemukan!\"); window.location=\"dasboardAdmin.php?page=laporan\";</script>";
    }
    exit();
}

// Ambil Data Statistik - VERSI YANG DIPERBAIKI
$jml_user = 0;
$jml_produk = 0;
$jml_pesan = 0;
$jml_tiket_cs = 0;
$jml_chat = 0;
$jml_laporan = 0;

// 1. Total User
if (tableExists($conn, 'users')) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as t FROM users");
    if ($result) {
        $jml_user = mysqli_fetch_assoc($result)['t'];
    }
}

// 2. Total Produk
$tabel_produk = '';
if (tableExists($conn, 'product')) {
    $tabel_produk = 'product';
} elseif (tableExists($conn, 'produk')) {
    $tabel_produk = 'produk';
}

if ($tabel_produk != '') {
    $result = mysqli_query($conn, "SELECT COUNT(*) as t FROM $tabel_produk");
    if ($result) {
        $jml_produk = mysqli_fetch_assoc($result)['t'];
    }
}

// 3. Total Pesan CS - DIPERBAIKI!
if (tableExists($conn, 'live_chat_messages')) {
    // Cek kolom yang tersedia
    $check = mysqli_query($conn, "SHOW COLUMNS FROM live_chat_messages");
    $has_sender_type = false;
    $has_sender_name = false;

    while ($col = mysqli_fetch_assoc($check)) {
        if ($col['Field'] == 'sender_type') {
            $has_sender_type = true;
        }
        if ($col['Field'] == 'sender_name') {
            $has_sender_name = true;
        }
    }

    if ($has_sender_type) {
        $result = mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as t FROM live_chat_messages WHERE sender_type = 'user'");
    } elseif ($has_sender_name) {
        $result = mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as t FROM live_chat_messages WHERE sender_name != 'Admin'");
    } else {
        $result = mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as t FROM live_chat_messages");
    }

    if ($result) {
        $jml_pesan = mysqli_fetch_assoc($result)['t'];
    }
}

// 4. Total Tiket CS
if (tableExists($conn, 'tiket_cs')) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as t FROM tiket_cs WHERE status IN ('pending', 'progress')");
    if ($result) {
        $jml_tiket_cs = mysqli_fetch_assoc($result)['t'];
    }
}



// 5. Total Laporan
if (tableExists($conn, 'laporan')) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as t FROM laporan WHERE status = 'pending'");
    if ($result) {
        $jml_laporan = mysqli_fetch_assoc($result)['t'];
    }
}

$page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrifty Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="dashboardAdmin.css">
</head>

<body>
    <div class="sidebar">
        <div class="brand"><i class="fas fa-store"></i> THRIFTY</div>
        <div class="menu">
            <a href="?page=dashboard" class="<?= $page == 'dashboard' ? 'active' : '' ?>">
                <i class="fa fa-chart-line"></i> Dashboard
            </a>
            <a href="?page=users" class="<?= $page == 'users' ? 'active' : '' ?>">
                <i class="fa fa-users"></i> Kelola User
            </a>
            <a href="?page=produk" class="<?= $page == 'produk' ? 'active' : '' ?>">
                <i class="fa fa-box"></i> Semua Produk
            </a>
            <a href="?page=pesan" class="<?= $page == 'pesan' ? 'active' : '' ?>">
                <i class="fa fa-comment-dots"></i> Pesan Customer Service
                <?php if ($jml_pesan > 0): ?>
                    <span class="badge"><?= $jml_pesan ?></span>
                <?php endif; ?>
            </a>
            <a href="?page=customer_service" class="<?= $page == 'customer_service' ? 'active' : '' ?>">
                <i class="fa fa-headset"></i> Customer Service
                <?php if ($jml_tiket_cs > 0): ?>
                    <span class="badge"><?= $jml_tiket_cs ?></span>
                <?php endif; ?>
            </a>
            <a href="?page=laporan" class="<?= $page == 'laporan' ? 'active' : '' ?>">
                <i class="fa fa-flag"></i> Laporan Users
                <?php if ($jml_laporan > 0): ?>
                    <span class="badge"><?= $jml_laporan ?></span>
                <?php endif; ?>
            </a>
            <a href="logout.php">
                <i class="fa fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <div class="content">
        <div class="stats">
            <div class="card">
                <h3>Total User</h3>
                <p><?= $jml_user; ?></p>
            </div>
            <div class="card" style="border-color: var(--blue)">
                <h3>Produk</h3>
                <p><?= $jml_produk; ?></p>
            </div>
            <div class="card" style="border-color: var(--green)">
                <h3>Pesan CS</h3>
                <p><?= $jml_pesan; ?></p>
            </div>
            <div class="card" style="border-color: var(--purple)">
                <h3>Tiket CS</h3>
                <p><?= $jml_tiket_cs; ?></p>
            </div>
            <div class="card" style="border-color: var(--red)">
                <h3>Laporan</h3>
                <p><?= $jml_laporan; ?></p>
            </div>
        </div>

        <div class="table-section">
            <?php if ($page == 'pesan'): ?>
                <div class="section-header">
                    <h3><i class="fas fa-comment-dots"></i> Pesan dari Users</h3>
                    <div class="info-box">
                        <i class="fa fa-info-circle"></i> Klik <strong>"Buka Chat"</strong> untuk membuka chat room
                    </div>
                </div>


                <?php
                $columns_check = mysqli_query($conn, "SHOW COLUMNS FROM live_chat_messages");
                $available_columns = [];
                while ($col = mysqli_fetch_assoc($columns_check)) {
                    $available_columns[] = $col['Field'];
                }

                $has_nama = in_array('nama', $available_columns);
                $has_sender_name = in_array('sender_name', $available_columns);
                $has_sender_type = in_array('sender_type', $available_columns);
                $has_email = in_array('email', $available_columns);
                $has_message = in_array('message', $available_columns);
                $has_pesan = in_array('pesan', $available_columns);

                $select_nama = $has_sender_name ? 'sender_name as nama' : ($has_nama ? 'nama' : "'Unknown' as nama");
                $select_message = $has_message ? 'message' : ($has_pesan ? 'pesan as message' : "'No message' as message");

                $where_condition = '';
                if ($has_sender_type) {
                    $where_condition = "WHERE sender_type = 'user'";
                } elseif ($has_sender_name) {
                    $where_condition = "WHERE sender_name != 'Admin'";
                } elseif ($has_nama) {
                    $where_condition = "WHERE nama != 'Admin'";
                }


                $query = "SELECT 
                lcm.user_id, 
                $select_nama,
                MAX(lcm.id) as last_id,
                COUNT(*) as total_messages,
                SUM(CASE WHEN lcm.is_read = 0 AND lcm.sender_type = 'user' THEN 1 ELSE 0 END) as unread_count,
                MAX(lcm.created_at) as last_message_time
              FROM live_chat_messages lcm
              $where_condition
              GROUP BY lcm.user_id
              ORDER BY last_message_time DESC";

                $res = mysqli_query($conn, $query);

                if (!$res) {
                    echo "<div style='color: red; padding: 20px; background: #ffebee; border-radius: 8px; margin: 20px 0;'>";
                    echo "<strong><i class='fa fa-exclamation-triangle'></i> ERROR Query:</strong><br>";
                    echo htmlspecialchars(mysqli_error($conn));
                    echo "</div>";
                    $conversation_count = 0;
                } else {
                    $conversation_count = mysqli_num_rows($res);
                }
                ?>

                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Pesan Terakhir</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($conversation_count > 0) {
                            while ($p = mysqli_fetch_assoc($res)) {
                                $u_id = $p['user_id'];
                                $nama = htmlspecialchars($p['nama']);
                                $last_id = $p['last_id'];
                                $unread = $p['unread_count'];
                                $total_msg = $p['total_messages'];
                                $last_time = date('d M, H:i', strtotime($p['last_message_time']));

                                // Ambil info user dari tabel users
                                $user_query = mysqli_query($conn, "SELECT email FROM users WHERE user_id = '$u_id'");
                                $user_data = mysqli_fetch_assoc($user_query);
                                $email = $user_data ? htmlspecialchars($user_data['email']) : 'no-email@unknown.com';

                                // Ambil pesan terakhir
                                $msg_column = $has_message ? 'message' : 'pesan';
                                $sender_column = $has_sender_name ? 'sender_name' : ($has_nama ? 'nama' : "'Unknown'");

                                $last_msg_q = mysqli_query($conn, "SELECT $msg_column as message, $sender_column as sender FROM live_chat_messages WHERE id = '$last_id'");
                                $last_msg_data = mysqli_fetch_assoc($last_msg_q);
                                $last_msg = $last_msg_data['message'] ?? 'No message';
                                $last_sender = $last_msg_data['sender'] ?? 'Unknown';
                                $preview = strlen($last_msg) > 60 ? substr($last_msg, 0, 60) . '...' : $last_msg;

                                $status_html = ($unread > 0)
                                    ? "<span class='status-badge status-pending'><i class='fa fa-clock'></i> $unread Belum Dibaca</span>"
                                    : "<span class='status-badge status-replied'><i class='fa fa-check-circle'></i> Terbaca</span>";

                                $sender_icon = ($last_sender == 'Admin') ? '<i class="fas fa-user-tie"></i>' : '<i class="fas fa-user"></i>';

                                echo "<tr class='clickable-row' onclick=\"window.location.href='livechat_admin.php?user_id={$u_id}'\" style='cursor: pointer;'>
                        <td>
                            <div class='user-info'>
                                <span class='user-name'>{$nama}</span>
                                <span class='user-meta'>ID: {$u_id}</span>
                                <span class='user-meta'>{$email}</span>
                            </div>
                        </td>
                        <td>
                            <div class='message-preview'>
                                <span class='sender-badge'>{$sender_icon} {$last_sender}</span>
                            </div>
                            <div class='message-text'>" . htmlspecialchars($preview) . "</div>
                            <div class='message-meta'>
                                <span class='time-stamp'>
                                    <i class='fa fa-clock'></i> {$last_time}
                                </span>
                                <span style='margin-left: 10px; color: #999; font-size: 12px;'>
                                    <i class='fa fa-comment'></i> {$total_msg} pesan
                                </span>
                            </div>
                        </td>
                        <td>{$status_html}</td>
                        <td onclick='event.stopPropagation();'>
                            <form method='POST' class='reply-form' style='margin-bottom: 8px;'>
                                <input type='hidden' name='id_pesan' value='{$last_id}'>
                                <input type='hidden' name='user_id' value='{$u_id}'>
                                <input type='hidden' name='nama_user' value='{$nama}'>
                                <input type='text' name='isi_balasan' placeholder='Tulis balasan cepat...' required>
                                <button type='submit' name='kirim_balasan' title='Kirim balasan cepat'>
                                    <i class='fa fa-paper-plane'></i> Kirim
                                </button>
                            </form>
                            <div>
                                <a href='livechat_admin.php?user_id={$u_id}' class='btn-action btn-chat'>
                                    <i class='fa fa-comment-dots'></i> Buka Chat
                                </a>
                            </div>
                        </td>
                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='empty-state'>
                    <i class='fa fa-inbox'></i>
                    <p><strong>Belum ada pesan dari user</strong></p>
                    <p style='color: #666;'>Pesan akan muncul di sini setelah user mengirim pesan melalui Live Chat</p>
                </td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

            <?php elseif ($page == 'customer_service'): ?>
                <div class="section-header">
                    <h3><i class="fas fa-headset"></i> Manajemen Customer Service</h3>
                </div>

                <div class="filter-bar">
                    <select id="filterStatus" onchange="filterTiket()">
                        <option value="">Semua Status</option>
                        <option value="pending">Pending</option>
                        <option value="progress">Progress</option>
                        <option value="resolved">Resolved</option>
                        <option value="closed">Closed</option>
                    </select>

                    <select id="filterKategori" onchange="filterTiket()">
                        <option value="">Semua Kategori</option>
                        <option value="Pelacakan Pesanan">Pelacakan Pesanan</option>
                        <option value="Pengembalian Dana">Pengembalian Dana</option>
                        <option value="Komplain Barang">Komplain Barang</option>
                        <option value="Verifikasi Pembayaran">Verifikasi Pembayaran</option>
                        <option value="Dompet Digital & PayLater">Dompet Digital</option>
                        <option value="Pemulihan Akun">Pemulihan Akun</option>
                    </select>

                    <select id="filterPrioritas" onchange="filterTiket()">
                        <option value="">Semua Prioritas</option>
                        <option value="rendah">Rendah</option>
                        <option value="sedang">Sedang</option>
                        <option value="tinggi">Tinggi</option>
                    </select>

                    <button onclick="location.reload()">
                        <i class="fa fa-refresh"></i> Refresh
                    </button>
                </div>

                <table id="tiketTable">
                    <thead>
                        <tr>
                            <th>ID Tiket</th>
                            <th>User</th>
                            <th>Kategori</th>
                            <th>Subjek</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (tableExists($conn, 'tiket_cs')) {
                            $query = "SELECT * FROM tiket_cs ORDER BY 
                                CASE prioritas
                                    WHEN 'tinggi' THEN 1
                                    WHEN 'sedang' THEN 2
                                    WHEN 'rendah' THEN 3
                                END,
                                CASE status
                                    WHEN 'pending' THEN 1
                                    WHEN 'progress' THEN 2
                                    WHEN 'resolved' THEN 3
                                    WHEN 'closed' THEN 4
                                END,
                                created_at DESC";

                            $result = mysqli_query($conn, $query);

                            if (mysqli_num_rows($result) > 0) {
                                while ($tiket = mysqli_fetch_assoc($result)) {
                                    $status_class = "status-" . $tiket['status'];
                                    $prioritas_class = "prioritas-" . $tiket['prioritas'];

                                    $status_icons = [
                                        'pending' => '<i class="fas fa-hourglass-half"></i>',
                                        'progress' => '<i class="fas fa-spinner"></i>',
                                        'resolved' => '<i class="fas fa-check-circle"></i>',
                                        'closed' => '<i class="fas fa-lock"></i>'
                                    ];

                                    $prioritas_icons = [
                                        'rendah' => '<i class="fas fa-circle" style="color: #4caf50;"></i>',
                                        'sedang' => '<i class="fas fa-circle" style="color: #ff9800;"></i>',
                                        'tinggi' => '<i class="fas fa-circle" style="color: #f44336;"></i>'
                                    ];

                                    echo "<tr data-status='{$tiket['status']}' data-kategori='" . htmlspecialchars($tiket['kategori']) . "' data-prioritas='{$tiket['prioritas']}'>
                                        <td><strong>#{$tiket['id']}</strong></td>
                                        <td>
                                            <div class='user-info'>
                                                <span class='user-meta'>ID: {$tiket['user_id']}</span>
                                                <span class='user-meta'>" . htmlspecialchars($tiket['email']) . "</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class='kategori-badge'>
                                                <i class='fas fa-tag'></i>
                                                " . htmlspecialchars($tiket['kategori']) . "
                                            </span>
                                        </td>
                                        <td>
                                            <strong>" . htmlspecialchars($tiket['subjek']) . "</strong>
                                            <div class='preview-text'>"
                                        . htmlspecialchars(substr($tiket['pesan'], 0, 60)) .
                                        (strlen($tiket['pesan']) > 60 ? '...' : '') .
                                        "</div>
                                        </td>
                                        <td>
                                            <span class='prioritas-badge {$prioritas_class}'>
                                                {$prioritas_icons[$tiket['prioritas']]} " . ucfirst($tiket['prioritas']) . "
                                            </span>
                                        </td>
                                        <td>
                                            <span class='status-badge {$status_class}'>
                                                {$status_icons[$tiket['status']]} " . ucfirst($tiket['status']) . "
                                            </span>
                                        </td>
                                        <td>" . date('d M Y, H:i', strtotime($tiket['created_at'])) . "</td>
                                        <td>
                                            <button class='btn-action btn-view' onclick='viewTiketDetail(" . json_encode($tiket) . ")'>
                                                <i class='fa fa-eye'></i> Lihat
                                            </button>
                                            <button class='btn-action btn-reply' onclick='openReplyModal(" . json_encode($tiket) . ")'>
                                                <i class='fa fa-reply'></i> Balas
                                            </button>
                                            <button class='btn-action btn-edit' onclick='openEditStatusModal(" . json_encode($tiket) . ")'>
                                                <i class='fa fa-edit'></i> Status
                                            </button>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8' class='empty-state'>
                                    <i class='fas fa-inbox'></i>
                                    <p>Belum ada tiket customer service</p>
                                </td></tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>

            <?php elseif ($page == 'users'): ?>
                <div class="section-header">
                    <h3><i class="fas fa-users"></i> Kelola User Terdaftar</h3>
                    <div class="filter-bar">
                        <input type="text" id="userSearchInput" placeholder="Cari nama atau email..." oninput="filterUsers()">
                        <select id="userStatusFilter" onchange="filterUsers()">
                            <option value="">Semua Status</option>
                            <option value="verified">Terverifikasi</option>
                            <option value="unverified">Belum Terverifikasi</option>
                        </select>
                        <button onclick="location.reload()">
                            <i class="fa fa-refresh"></i> Refresh
                        </button>
                    </div>
                </div>

                <table id="usersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (tableExists($conn, 'users')) {
                            $res = mysqli_query($conn, "SELECT * FROM users ORDER BY user_id DESC");
                            if (mysqli_num_rows($res) > 0) {
                                while ($u = mysqli_fetch_assoc($res)) {
                                    $status_class = $u['status_verifikasi'] == 1 ? 'status-verified' : 'status-unverified';
                                    $status_text = $u['status_verifikasi'] == 1 ? '<i class="fas fa-check-circle"></i> Terverifikasi' : '<i class="fas fa-clock"></i> Belum Terverifikasi';
                                    $status_color = $u['status_verifikasi'] == 1 ? 'var(--green)' : 'var(--orange)';

                                    echo "<tr data-status='" . ($u['status_verifikasi'] == 1 ? 'verified' : 'unverified') . "' data-nama='" . htmlspecialchars($u['nama']) . "' data-email='" . htmlspecialchars($u['email']) . "' data-user='" . base64_encode(json_encode($u)) . "'>
                                        <td><strong>#{$u['user_id']}</strong></td>
                                        <td>
                                            <div class='user-info'>
                                                <span class='user-name'>" . htmlspecialchars($u['nama']) . "</span>
                                            </div>
                                        </td>
                                        <td>" . htmlspecialchars($u['email']) . "</td>
                                        <td>" . htmlspecialchars($u['no_hp'] ?? '-') . "</td>
                                        <td>
                                            <span class='status-badge {$status_class}' style='color: {$status_color};'>
                                                {$status_text}
                                            </span>
                                        </td>
                                        <td>" . date('d M Y', strtotime($u['created_at'] ?? 'now')) . "</td>
                                        <td>
                                            <button class='btn-action btn-view' onclick='view_user.php' title='Lihat Detail'>
                                                <i class='fa fa-eye'></i>
                                            </button>
                                            <button class='btn-action btn-edit' onclick='editUserFromRow(this)' title='Edit User'>
                                                <i class='fa fa-edit'></i>
                                            </button>
                                            <button class='btn-action btn-delete' onclick='deleteUser({$u['user_id']}, \"" . htmlspecialchars($u['nama']) . "\")' title='Hapus User'>
                                                <i class='fa fa-trash'></i>
                                            </button>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7' class='empty-state'>
                                    <i class='fas fa-users'></i>
                                    <p>Belum ada user terdaftar</p>
                                </td></tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>

            <?php elseif ($page == 'produk'): ?>
                <div class="section-header">
                    <h3><i class="fas fa-box"></i> Semua Produk</h3>
                    <div class="filter-bar">
                        <input type="text" id="productSearchInput" placeholder="Cari nama produk..." oninput="filterProducts()">
                        <select id="productStatusFilter" onchange="filterProducts()">
                            <option value="">Semua Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="terjual">Terjual</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                        <select id="productConditionFilter" onchange="filterProducts()">
                            <option value="">Semua Kondisi</option>
                            <option value="baru">Baru</option>
                            <option value="bekas">Bekas</option>
                        </select>
                        <button onclick="location.reload()">
                            <i class="fa fa-refresh"></i> Refresh
                        </button>
                    </div>
                </div>

                <table id="productsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Penjual</th>
                            <th>Tanggal Upload</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($tabel_produk != '') {
                            $query = "SELECT p.*, u.nama as nama_penjual, c.nama_kategori
                                     FROM $tabel_produk p
                                     LEFT JOIN users u ON p.user_id = u.user_id
                                     LEFT JOIN category c ON p.category_id = c.category_id
                                     ORDER BY p.product_id DESC";

                            $res = mysqli_query($conn, $query);
                            if (mysqli_num_rows($res) > 0) {
                                while ($row = mysqli_fetch_assoc($res)) {
                                    $status_class = "status-" . $row['status'];
                                    $status_text = ucfirst($row['status']);
                                    $status_color = [
                                        'aktif' => 'var(--green)',
                                        'terjual' => 'var(--blue)',
                                        'nonaktif' => 'var(--red)'
                                    ][$row['status']] ?? 'var(--gray)';

                                    $kondisi_color = $row['kondisi'] == 'baru' ? 'var(--green)' : 'var(--orange)';
                                    $image_path = $row['image'] ? $row['image'] : 'assets/no-image.png';

                                    echo "<tr data-status='{$row['status']}' data-kondisi='{$row['kondisi']}' data-nama='" . htmlspecialchars($row['nama_produk']) . "' data-product='" . base64_encode(json_encode($row)) . "'>
                                        <td><strong>#{$row['product_id']}</strong></td>
                                        <td>
                                            <img src='" . htmlspecialchars($image_path) . "' alt='Product Image' style='width: 50px; height: 50px; object-fit: cover; border-radius: 5px;'>
                                        </td>
                                        <td>
                                            <div class='product-info'>
                                                <span class='product-name'>" . htmlspecialchars($row['nama_produk']) . "</span>
                                                <span class='product-meta'>" . htmlspecialchars($row['nama_kategori'] ?? 'Uncategorized') . "</span>
                                            </div>
                                        </td>
                                        <td><strong>Rp " . number_format($row['harga'], 0, ',', '.') . "</strong></td>
                                        <td>
                                            <span style='color: {$kondisi_color}; font-weight: 600;'>
                                                <i class='fa fa-" . ($row['kondisi'] == 'baru' ? 'star' : 'recycle') . "'></i>
                                                " . ucfirst($row['kondisi']) . "
                                            </span>
                                        </td>
                                        <td>
                                            <span class='status-badge {$status_class}' style='color: {$status_color};'>
                                                {$status_text}
                                            </span>
                                        </td>
                                        <td>" . htmlspecialchars($row['nama_penjual'] ?? 'Unknown') . "</td>
                                        <td>" . date('d M Y', strtotime($row['tanggal_upload'])) . "</td>
                                        <td>
                                            <button class='btn-action btn-view' onclick='viewProductDetailFromRow(this)' title='Lihat Detail'>
                                                <i class='fa fa-eye'></i>
                                            </button>
                                            <button class='btn-action btn-edit' onclick='editProductFromRow(this)' title='Edit Produk'>
                                                <i class='fa fa-edit'></i>
                                            </button>
                                            <button class='btn-action btn-delete' onclick='deleteProduct({$row['product_id']}, \"" . htmlspecialchars($row['nama_produk']) . "\")' title='Hapus Produk'>
                                                <i class='fa fa-trash'></i>
                                            </button>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='9' class='empty-state'>
                                    <i class='fas fa-box-open'></i>
                                    <p>Belum ada produk yang diupload</p>
                                </td></tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>

            <?php elseif ($page == 'laporan'): ?>
                <div class="section-header">
                    <h3><i class="fas fa-flag"></i> Laporan dari Users</h3>
                    <div class="filter-bar">
                        <select id="filterStatusLaporan" onchange="filterLaporan()">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="diproses">Diproses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                        <button onclick="location.reload()">
                            <i class="fa fa-refresh"></i> Refresh
                        </button>
                    </div>
                </div>
                <table id="laporanTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Jenis</th>
                            <th>Preview</th>
                            <th>Status</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (tableExists($conn, 'laporan')) {
                            $res = mysqli_query($conn, "SELECT * FROM laporan ORDER BY 
                                CASE 
                                    WHEN status = 'pending' THEN 1
                                    WHEN status = 'diproses' THEN 2
                                    WHEN status = 'selesai' THEN 3
                                END, created_at DESC");
                            if (mysqli_num_rows($res) > 0) {
                                while ($lap = mysqli_fetch_assoc($res)) {
                                    $status_color = [
                                        'pending' => '#f57c00',
                                        'diproses' => '#2196F3',
                                        'selesai' => '#4CAF50'
                                    ];
                                    $status_text = [
                                        'pending' => '<i class="fas fa-hourglass-half"></i> Pending',
                                        'diproses' => '<i class="fas fa-spinner"></i> Diproses',
                                        'selesai' => '<i class="fas fa-check-circle"></i> Selesai'
                                    ];

                                    $jenis_icons = [
                                        'produk' => '<i class="fas fa-shopping-bag"></i>',
                                        'penjual' => '<i class="fas fa-user"></i>',
                                        'penipuan' => '<i class="fas fa-exclamation-triangle"></i>',
                                        'konten' => '<i class="fas fa-ban"></i>',
                                        'pembayaran' => '<i class="fas fa-credit-card"></i>',
                                        'pengiriman' => '<i class="fas fa-truck"></i>',
                                        'bug' => '<i class="fas fa-bug"></i>',
                                        'lainnya' => '<i class="fas fa-ellipsis-h"></i>'
                                    ];

                                    echo "<tr data-status='{$lap['status']}'>
                                        <td><strong>#{$lap['id']}</strong></td>
                                        <td>
                                            <div class='user-info'>
                                                <span class='user-name'>" . htmlspecialchars($lap['nama']) . "</span>
                                                <span class='user-meta'>ID: {$lap['user_id']}</span>
                                                <span class='user-meta'>" . htmlspecialchars($lap['email']) . "</span>
                                            </div>
                                        </td>
                                        <td>
                                            <strong>" . ($jenis_icons[$lap['jenis_laporan']] ?? '<i class="fas fa-folder"></i>') . " " . ucfirst($lap['jenis_laporan']) . "</strong>
                                        </td>
                                        <td>
                                            <div class='message-text'>" . htmlspecialchars(substr($lap['detail_laporan'], 0, 60)) . "...</div>
                                            <button onclick='viewFullReport(" . json_encode($lap) . ")' class='btn-small'>
                                                <i class='fa fa-eye'></i> Lihat Detail
                                            </button>
                                        </td>
                                        <td>
                                            <span class='status-badge' style='background: " . $status_color[$lap['status']] . "20; color: " . $status_color[$lap['status']] . ";'>
                                                " . $status_text[$lap['status']] . "
                                            </span>
                                        </td>
                                        <td>" . date('d M Y, H:i', strtotime($lap['created_at'])) . "</td>
                                        <td>
                                            <button class='btn-action btn-edit' onclick='openEditModal(" . json_encode($lap) . ")'>
                                                <i class='fa fa-edit'></i> Edit
                                            </button>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7' class='empty-state'>
                                    <i class='fa fa-inbox'></i>
                                    <p>Belum ada laporan dari user</p>
                                </td></tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>

            <?php elseif ($page == 'chat_monitor'): ?>
                <div class="section-header">
                    <h3><i class="fas fa-comments"></i> Monitor Chat Antar Users</h3>
                    <div class="filter-bar">
                        <button onclick="refreshChatList()">
                            <i class="fa fa-refresh"></i> Refresh
                        </button>
                        <input type="text" id="chatSearchInput" placeholder="Cari percakapan..." oninput="filterChatList()">
                    </div>
                </div>

                <div class="chat-monitor-layout">
                    <div class="chat-list-panel">
                        <div class="panel-header">
                            <i class="fa fa-comments"></i> Daftar Percakapan
                        </div>
                        <div id="chatConversationList" class="chat-list">
                            <div class="loading-state">
                                <i class="fa fa-spinner fa-spin"></i>
                                <p>Memuat daftar chat...</p>
                            </div>
                        </div>
                    </div>

                    <div class="chat-messages-panel">
                        <div id="chatMessagesHeader" class="messages-header">
                            <div class="header-label">PERCAKAPAN ANTARA</div>
                            <div id="chatParticipants" class="participants">Pilih percakapan untuk melihat detail</div>
                        </div>
                        <div id="chatMessagesContainer" class="messages-container">
                            <div class="empty-state">
                                <i class="fa fa-comments"></i>
                                <h3>Pilih Percakapan</h3>
                                <p>Klik salah satu percakapan di sebelah kiri untuk melihat chat</p>
                            </div>
                        </div>
                        <div id="chatActionsBar" class="actions-bar" style="display: none;">
                            <button onclick="exportChatHistory()" class="btn-action btn-export">
                                <i class="fa fa-download"></i> Export Chat
                            </button>
                            <button onclick="deleteChatHistory()" class="btn-action btn-delete">
                                <i class="fa fa-trash"></i> Hapus Chat
                            </button>
                            <div style="flex: 1;"></div>
                            <span id="chatMessageCount" class="message-count"></span>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'dashboard'): ?>
                <h2><i class="fas fa-hand-paper"></i> Halo, Admin!</h2>
                <p style='color: #666; margin-top: 15px; line-height: 1.6;'>
                    Selamat datang di panel kontrol Thrifty. Silakan pilih menu di samping untuk mulai mengelola data.
                </p>

            <?php endif; ?>
        </div>
    </div>

    <!-- Modal View Tiket Detail -->
    <div id="viewTiketModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-ticket-alt"></i> Detail Tiket Customer Service</h3>
                <span class="close" onclick="closeModal('viewTiket')">&times;</span>
            </div>
            <div class="modal-body" id="viewTiketContent"></div>
        </div>
    </div>

    <!-- Modal Reply Tiket -->
    <div id="replyTiketModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-reply"></i> Balas Tiket</h3>
                <span class="close" onclick="closeModal('replyTiket')">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="replyForm">
                    <input type="hidden" name="balas_tiket" value="1">
                    <input type="hidden" name="tiket_id" id="reply_tiket_id">
                    <input type="hidden" name="user_id" id="reply_user_id">

                    <div class="detail-grid">
                        <div class="detail-card">
                            <div class="detail-label">Tiket</div>
                            <div class="detail-value" id="reply_tiket_info"></div>
                        </div>
                        <div class="detail-card">
                            <div class="detail-label">User</div>
                            <div class="detail-value" id="reply_user_info"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reply_balasan">Balasan untuk User: <span class="required">*</span></label>
                        <textarea name="balasan" id="reply_balasan" placeholder="Tulis balasan untuk user..." required
                            style="min-height: 150px;"></textarea>
                        <small class="form-hint">
                            <i class="fa fa-info-circle"></i> Balasan akan dikirim ke user melalui notifikasi
                        </small>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fa fa-paper-plane"></i> Kirim Balasan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Status Tiket -->
    <div id="editStatusModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fa fa-edit"></i> Update Status Tiket</h3>
                <span class="close" onclick="closeModal('editStatus')">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="editStatusForm">
                    <input type="hidden" name="update_status_tiket" value="1">
                    <input type="hidden" name="tiket_id" id="edit_tiket_id">

                    <div class="detail-grid">
                        <div class="detail-card">
                            <div class="detail-label">Tiket</div>
                            <div class="detail-value" id="edit_tiket_info"></div>
                        </div>
                        <div class="detail-card">
                            <div class="detail-label">Kategori</div>
                            <div class="detail-value" id="edit_kategori"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_new_status">Status Baru: <span class="required">*</span></label>
                        <select name="new_status" id="edit_new_status" required>
                            <option value="pending"><i class="fas fa-hourglass-half"></i> Pending - Menunggu Penanganan
                            </option>
                            <option value="progress"><i class="fas fa-spinner"></i> Progress - Sedang Diproses</option>
                            <option value="resolved"><i class="fas fa-check-circle"></i> Resolved - Sudah Diselesaikan
                            </option>
                            <option value="closed"><i class="fas fa-lock"></i> Closed - Ditutup</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="edit_keterangan">Keterangan (Opsional):</label>
                        <textarea name="keterangan" id="edit_keterangan"
                            placeholder="Tambahkan keterangan untuk user (akan dikirim sebagai notifikasi)..."></textarea>
                        <small class="form-hint">
                            <i class="fa fa-info-circle"></i> Keterangan ini akan dikirim ke user melalui notifikasi
                        </small>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fa fa-check"></i> Update Status & Kirim Notifikasi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal View Full Report -->
    <div id="viewReportModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
                <h3><i class="fa fa-file-alt"></i> Detail Laporan</h3>
                <span class="close" onclick="closeModal('viewReport')">&times;</span>
            </div>
            <div class="modal-body" id="viewReportContent"></div>
        </div>
    </div>

    <!-- Modal Edit Status Laporan -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
                <h3><i class="fa fa-edit"></i> Edit Status Laporan</h3>
                <span class="close" onclick="closeModal('edit')">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="editForm">
                    <input type="hidden" name="update_status_laporan" value="1">
                    <input type="hidden" name="laporan_id" id="edit_laporan_id">

                    <div class="detail-grid">
                        <div class="detail-card">
                            <div class="detail-label">User</div>
                            <div class="detail-value" id="edit_user_info"></div>
                        </div>

                        <div class="detail-card">
                            <div class="detail-label">Jenis Laporan</div>
                            <div class="detail-value" id="edit_jenis_laporan"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_status">Status Baru: <span class="required">*</span></label>
                        <select name="new_status" id="edit_status" required>
                            <option value="pending"><i class="fas fa-hourglass-half"></i> Pending - Menunggu Peninjauan
                            </option>
                            <option value="diproses"><i class="fas fa-spinner"></i> Diproses - Sedang Ditinjau</option>
                            <option value="selesai"><i class="fas fa-check-circle"></i> Selesai - Sudah Ditangani
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="edit_keterangan_laporan">Keterangan (Opsional):</label>
                        <textarea name="keterangan" id="edit_keterangan_laporan"
                            placeholder="Tambahkan keterangan untuk user (akan dikirim sebagai notifikasi)..."></textarea>
                        <small class="form-hint">
                            <i class="fa fa-info-circle"></i> Keterangan ini akan dikirim ke user melalui notifikasi
                        </small>
                    </div>

                    <button type="submit" class="btn-submit"
                        style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
                        <i class="fa fa-paper-plane"></i> Update & Kirim Notifikasi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="dashboardAdmin.js"></script>
</body>

</html>