<?php
session_start();
include 'koneksi.php';

$notif = "";
$isLoggedIn = isset($_SESSION['user_id']);

if (!$isLoggedIn) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$nama_user = $_SESSION['nama'] ?? 'User';
$email_user = $_SESSION['email'] ?? '';

// Cek apakah tabel sudah ada dan struktur kolomnya
$check_table = "SHOW TABLES LIKE 'tiket_cs'";
$table_exists = mysqli_query($conn, $check_table);

if (mysqli_num_rows($table_exists) > 0) {
    // Cek struktur kolom tabel
    $check_columns = "SHOW COLUMNS FROM tiket_cs";
    $columns_result = mysqli_query($conn, $check_columns);
    $columns = [];
    while ($col = mysqli_fetch_assoc($columns_result)) {
        $columns[] = $col['Field'];
    }

    // Jika ada kolom 'type' (struktur lama), hapus tabel dan buat ulang
    if (in_array('type', $columns)) {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
        mysqli_query($conn, "DROP TABLE IF EXISTS tiket_cs");
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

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

        if (!mysqli_query($conn, $create_table)) {
            die("Error membuat tabel: " . mysqli_error($conn));
        }
    }
} else {
    // Buat tabel baru jika belum ada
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

    if (!mysqli_query($conn, $create_table)) {
        die("Error membuat tabel: " . mysqli_error($conn));
    }
}

// Proses kirim pesan dengan Prepared Statement
if (isset($_POST['kirim_pesan'])) {
    $kategori = $_POST['kategori'] ?? '';
    $subjek = $_POST['subjek'] ?? '';
    $pesan = $_POST['pesan'] ?? '';
    $prioritas = $_POST['prioritas'] ?? 'rendah';

    if (empty($kategori) || empty($subjek) || empty($pesan) || empty($prioritas)) {
        $notif = "<div class='alert alert-error'>❌ Semua field harus diisi!</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO tiket_cs (user_id, nama, email, kategori, subjek, pesan, prioritas, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");

        if ($stmt === false) {
            $notif = "<div class='alert alert-error'>❌ Error prepare statement: " . htmlspecialchars($conn->error) . "</div>";
        } else {
            $stmt->bind_param("issssss", $user_id, $nama_user, $email_user, $kategori, $subjek, $pesan, $prioritas);

            if ($stmt->execute()) {
                $tiket_id = $stmt->insert_id;
                $pesan_notif = "Tiket #$tiket_id telah dibuat. Kategori: $kategori. Kami akan segera menangani permintaan Anda.";

                // Cek apakah tabel notifikasi ada
                $check_notif_table = "SHOW TABLES LIKE 'notifikasi'";
                $result_check = mysqli_query($conn, $check_notif_table);

                if (mysqli_num_rows($result_check) > 0) {
                    $stmt_notif = $conn->prepare("INSERT INTO notifikasi (user_id, pesan, status, created_at) VALUES (?, ?, 'unread', NOW())");
                    if ($stmt_notif) {
                        $stmt_notif->bind_param("is", $user_id, $pesan_notif);
                        $stmt_notif->execute();
                        $stmt_notif->close();
                    }
                }

                $notif = "<div class='alert alert-success'>✅ Tiket #$tiket_id berhasil dibuat! Tim CS kami akan segera menghubungi Anda.</div>";
            } else {
                $notif = "<div class='alert alert-error'>❌ Gagal membuat tiket: " . htmlspecialchars($stmt->error) . "</div>";
            }
            $stmt->close();
        }
    }
}

// Ambil riwayat tiket
$stmt = $conn->prepare("SELECT * FROM tiket_cs WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
if ($stmt === false) {
    die("Error prepare statement: " . htmlspecialchars($conn->error));
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$tiket_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Service - THRIFTY</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="customerservice.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <h1><i class="fas fa-headset"></i> Customer Service THRIFTY</h1>
                <a href="beranda.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>

        <?php if ($notif):
            echo $notif; endif; ?>

        <div class="main-grid">
            <div class="card">
                <h2><i class="fas fa-concierge-bell"></i> Layanan Customer Service</h2>
                <div class="info-box">
                    <p><i class="fas fa-info-circle"></i> <strong>Pilih Layanan</strong> - Klik salah satu layanan di
                        bawah untuk mendapatkan bantuan sesuai kebutuhan Anda.</p>
                </div>

                <div class="service-grid">
                    <div class="service-item" onclick="openModal('chatbot')">
                        <i class="fas fa-robot"></i>
                        <h3>Chatbot AI</h3>
                        <p>Jawaban cepat untuk pertanyaan umum</p>
                    </div>
                    <div class="service-item" onclick="openModal('livechat')">
                        <i class="fas fa-comments"></i>
                        <h3>Live Chat</h3>
                        <p>Bicara langsung dengan agen CS</p>
                    </div>
                    <div class="service-item" onclick="openModal('faq')">
                        <i class="fas fa-question-circle"></i>
                        <h3>FAQ / Bantuan</h3>
                        <p>Panduan solusi mandiri</p>
                    </div>
                    <div class="service-item" onclick="openTicketForm('tracking')">
                        <i class="fas fa-truck"></i>
                        <h3>Pelacakan Pesanan</h3>
                        <p>Cek status paket Anda</p>
                    </div>
                    <div class="service-item" onclick="openTicketForm('refund')">
                        <i class="fas fa-undo-alt"></i>
                        <h3>Pengembalian Dana</h3>
                        <p>Proses refund transaksi</p>
                    </div>
                    <div class="service-item" onclick="openTicketForm('komplain')">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Komplain Barang</h3>
                        <p>Laporan barang rusak/tidak sesuai</p>
                    </div>
                    <div class="service-item" onclick="openTicketForm('verifikasi')">
                        <i class="fas fa-credit-card"></i>
                        <h3>Verifikasi Pembayaran</h3>
                        <p>Masalah pembayaran tertunda</p>
                    </div>
                    <div class="service-item" onclick="openTicketForm('dompet')">
                        <i class="fas fa-wallet"></i>
                        <h3>Dompet Digital</h3>
                        <p>Bantuan PayLater & E-Wallet</p>
                    </div>
                    <div class="service-item" onclick="openTicketForm('akun')">
                        <i class="fas fa-user-shield"></i>
                        <h3>Pemulihan Akun</h3>
                        <p>Lupa password atau akun diretas</p>
                    </div>
                    <div class="service-item" onclick="openTicketForm('banding')">
                        <i class="fas fa-ban"></i>
                        <h3>Banding Blokir</h3>
                        <p>Pengajuan keberatan akun diblokir</p>
                    </div>
                    <div class="service-item" onclick="openTicketForm('mediasi')">
                        <i class="fas fa-balance-scale"></i>
                        <h3>Penengah Konflik</h3>
                        <p>Mediasi sengketa Penjual-Pembeli</p>
                    </div>
                    <div class="service-item" onclick="openTicketForm('bukti')">
                        <i class="fas fa-file-video"></i>
                        <h3>Pemeriksa Bukti</h3>
                        <p>Upload bukti untuk klaim</p>
                    </div>
                </div>

                <h2 style="margin-top: 30px;"><i class="fas fa-phone-alt"></i> Kontak Kami</h2>
                <div class="contact-methods">
                    <div class="contact-card">
                        <i class="fas fa-envelope"></i>
                        <h4>Email</h4>
                        <p>cs@thrifty.com</p>
                    </div>
                    <div class="contact-card">
                        <i class="fas fa-phone"></i>
                        <h4>Call Center</h4>
                        <p>0800-123-4567</p>
                    </div>
                    <div class="contact-card">
                        <i class="fab fa-whatsapp"></i>
                        <h4>WhatsApp</h4>
                        <p>+62 812-3456-7890</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2><i class="fas fa-ticket-alt"></i> Riwayat Tiket Saya</h2>
                <div class="tiket-list">
                    <?php if ($tiket_result && mysqli_num_rows($tiket_result) > 0): ?>
                        <?php while ($tiket = mysqli_fetch_assoc($tiket_result)): ?>
                            <div class="tiket-item">
                                <div class="tiket-header">
                                    <span
                                        class="tiket-id">#<?php echo htmlspecialchars($tiket['id'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span
                                        class="status-badge status-<?php echo htmlspecialchars($tiket['status'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo strtoupper(htmlspecialchars($tiket['status'], ENT_QUOTES, 'UTF-8')); ?>
                                    </span>
                                </div>
                                <div class="tiket-kategori">
                                    <i class="fas fa-tag"></i>
                                    <?php echo htmlspecialchars($tiket['kategori'], ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                                <div class="tiket-subjek">
                                    <?php echo htmlspecialchars($tiket['subjek'], ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                                <div class="tiket-pesan">
                                    <?php echo nl2br(htmlspecialchars(substr($tiket['pesan'], 0, 100), ENT_QUOTES, 'UTF-8')); ?>
                                    <?php if (strlen($tiket['pesan']) > 100)
                                        echo '...'; ?>
                                </div>
                                <div class="tiket-time">
                                    <i class="fas fa-clock"></i>
                                    <?php echo date('d M Y, H:i', strtotime($tiket['created_at'])); ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Belum ada tiket. Buat tiket pertama Anda dengan memilih layanan di sebelah kiri.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Chatbot -->
    <div id="chatbotModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-robot"></i> Chatbot AI</h3>
                <button class="close-modal" onclick="closeModal('chatbot')">&times;</button>
            </div>
            <div class="info-box">
                <p><strong>🤖 Fitur Chatbot AI sedang dalam pengembangan!</strong></p>
                <p>Chatbot AI akan dapat menjawab pertanyaan umum seperti:</p>
                <p>• Cara melacak pesanan</p>
                <p>• Proses pengembalian barang</p>
                <p>• Status pembayaran</p>
                <p>• Panduan penggunaan aplikasi</p>
            </div>
            <button class="btn-submit" onclick="closeModal('chatbot'); openTicketForm('general');">
                <i class="fas fa-ticket-alt"></i> Buat Tiket Manual
            </button>
        </div>
    </div>

    <!-- Modal Live Chat -->
    <div id="livechatModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-comments"></i> Live Chat dengan Customer Service</h3>
                <button class="close-modal" onclick="closeModal('livechat')">&times;</button>
            </div>
            <div class="info-box">
                <p><strong>Live Chat Customer Service THRIFTY</strong></p>
                <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> Chat real-time dengan tim CS kami</p>
                <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> Respons cepat untuk pertanyaan Anda</p>
                <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> Riwayat chat tersimpan otomatis</p>

                <div style="margin-top: 20px; padding: 15px; background: #fff3e0; border-radius: 8px;">
                    <p style="color: #f57c00; margin-bottom: 10px;"><strong>Jam Operasional:</strong></p>
                    <p style="color: #666;"><i class="fas fa-clock"></i> Senin - Jumat: 08:00 - 20:00 WIB</p>
                    <p style="color: #666;"><i class="fas fa-clock"></i> Sabtu - Minggu: 09:00 - 17:00 WIB</p>
                </div>
            </div>

            <button class="btn-submit" onclick="window.location.href='livechat.php'" style="margin-top: 15px;">
                <i class="fas fa-comment-dots"></i> Mulai Live Chat Sekarang
            </button>

            <p style="text-align: center; margin-top: 15px; color: #666; font-size: 13px;">
                Atau <a href="#" onclick="closeModal('livechat'); openTicketForm('livechat');"
                    style="color: var(--blue);">buat tiket</a> jika di luar jam operasional
            </p>
        </div>
    </div>
    <!-- Modal FAQ -->
    <div id="faqModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-question-circle"></i> FAQ - Pertanyaan Umum</h3>
                <button class="close-modal" onclick="closeModal('faq')">&times;</button>
            </div>
            <div class="faq-section">
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-question">
                        <span>Bagaimana cara melacak pesanan saya?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Anda dapat melacak pesanan melalui menu "Pesanan Saya" di beranda, atau pilih layanan "Pelacakan
                        Pesanan" di halaman Customer Service ini. Masukkan nomor pesanan Anda untuk melihat status
                        terkini.
                    </div>
                </div>
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-question">
                        <span>Berapa lama proses refund?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Proses refund biasanya memakan waktu 3-7 hari kerja setelah pengajuan disetujui oleh tim CS.
                        Dana akan dikembalikan ke metode pembayaran yang Anda gunakan saat transaksi.
                    </div>
                </div>
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-question">
                        <span>Bagaimana jika barang yang diterima rusak?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Segera laporkan melalui layanan "Komplain Barang". Sertakan foto/video bukti kerusakan. Tim CS
                        akan memproses klaim Anda dalam 1x24 jam.
                    </div>
                </div>
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-question">
                        <span>Bagaimana cara mengubah password?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Buka menu Profil > Pengaturan Akun > Ubah Password. Jika lupa password, gunakan fitur "Lupa
                        Password" di halaman login atau hubungi layanan "Pemulihan Akun".
                    </div>
                </div>
            </div>
            <button class="btn-submit" onclick="closeModal('faq'); openTicketForm('general');"
                style="margin-top: 20px;">
                <i class="fas fa-ticket-alt"></i> Masih Butuh Bantuan? Buat Tiket
            </button>
        </div>
    </div>

    <!-- Modal Form Tiket (Universal) -->
    <div id="tiketFormModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="formTitle"><i class="fas fa-ticket-alt"></i> Buat Tiket</h3>
                <button class="close-modal" onclick="closeModal('tiketForm')">&times;</button>
            </div>

            <form method="POST" action="" id="tiketForm" onsubmit="return validateForm()">
                <input type="hidden" name="kirim_pesan" value="1">

                <div class="form-group">
                    <label>Kategori Layanan <span class="required">*</span></label>
                    <input type="text" name="kategori" id="kategori" readonly style="background: #f8f9fa;">
                </div>

                <div class="form-group">
                    <label>Subjek / Judul Masalah <span class="required">*</span></label>
                    <input type="text" name="subjek" id="subjek" placeholder="Contoh: Paket belum sampai setelah 7 hari"
                        required>
                    <small>Deskripsikan masalah Anda dalam satu kalimat singkat</small>
                </div>

                <div class="form-group">
                    <label>Detail Permasalahan <span class="required">*</span></label>
                    <textarea name="pesan" id="pesan" placeholder="Jelaskan masalah Anda secara detail..."
                        required></textarea>
                    <small id="pesanHint">Sertakan nomor pesanan, tanggal transaksi, atau informasi relevan
                        lainnya</small>
                </div>

                <div class="form-group">
                    <label>Tingkat Prioritas <span class="required">*</span></label>
                    <div class="prioritas-radio">
                        <div class="radio-item">
                            <input type="radio" name="prioritas" id="p_rendah" value="rendah" checked>
                            <label for="p_rendah">🟢 Rendah</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" name="prioritas" id="p_sedang" value="sedang">
                            <label for="p_sedang">🟡 Sedang</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" name="prioritas" id="p_tinggi" value="tinggi">
                            <label for="p_tinggi">🔴 Tinggi</label>
                        </div>
                    </div>
                    <small>Pilih "Tinggi" hanya untuk masalah mendesak yang butuh respons cepat</small>
                </div>

                <div id="uploadSection" class="form-group" style="display:none;">
                    <label>Upload Bukti (Opsional)</label>
                    <div class="file-upload-area" onclick="document.getElementById('fileInput').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Klik untuk upload gambar/video</p>
                        <small>Maksimal 5MB - Format: JPG, PNG, MP4</small>
                    </div>
                    <input type="file" id="fileInput" accept="image/*,video/*" style="display:none"
                        onchange="handleFileSelect(event)">
                    <div id="filePreview"></div>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-paper-plane"></i> Kirim Tiket
                </button>
            </form>
        </div>
    </div>

    <script src="customerservice.js"></script>
</body>

</html>