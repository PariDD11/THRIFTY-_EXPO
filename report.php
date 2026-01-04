<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$namaUser = isset($_SESSION['nama']) ? $_SESSION['nama'] : "User";
$emailUser = isset($_SESSION['email']) ? $_SESSION['email'] : "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporkan Masalah - THRIFTY</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .report-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }

        .report-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .report-header {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .report-header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .report-header p {
            margin: 0;
            opacity: 0.9;
            font-size: 14px;
        }

        .report-form {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-group label .required {
            color: #e74c3c;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: 0.3s;
        }

        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e74c3c;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .info-box {
            background: #fff3e0;
            border-left: 4px solid #ff9800;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .info-box i {
            color: #ff9800;
            margin-right: 8px;
        }

        .info-box p {
            margin: 0;
            font-size: 14px;
            color: #666;
            line-height: 1.6;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #f5f5f5;
            color: #333;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.3s;
            margin-bottom: 20px;
        }

        .btn-back:hover {
            background: #e0e0e0;
        }

        .success-message {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }

        .error-message {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }

        .report-categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .category-card {
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            text-align: center;
        }

        .category-card:hover {
            border-color: #e74c3c;
            background: #fff5f5;
        }

        .category-card.selected {
            border-color: #e74c3c;
            background: #fff5f5;
        }

        .category-card i {
            font-size: 32px;
            margin-bottom: 10px;
            display: block;
            color: #e74c3c;
        }

        .category-card h4 {
            margin: 0;
            font-size: 14px;
            color: #333;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="header-main">
                <a class="logo" href="beranda.php">THRIFTY</a>
                <div style="flex:1;"></div>
                <div class="header-icons">
                    <button class="icon-btn" onclick="location.href='beranda.php'">
                        <i class="fa-solid fa-angle-left fa-lg" style="color: #ffffffff;"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="report-container">
        <a href="beranda.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="report-card">
            <div class="report-header">
                <h1>
                    <i class="fa-solid fa-flag"></i>
                    Laporkan Masalah
                </h1>
                <p>Bantu kami meningkatkan layanan dengan melaporkan masalah yang Anda temui</p>
            </div>

            <div class="report-form">
                <div id="successMessage" class="success-message">
                    <i class="fa-solid fa-check-circle"></i> Laporan berhasil dikirim! Tim kami akan meninjau laporan Anda.
                </div>

                <div id="errorMessage" class="error-message">
                    <i class="fa-solid fa-exclamation-circle"></i> Gagal mengirim laporan. Silakan coba lagi.
                </div>

                <div class="info-box">
                    <i class="fa-solid fa-info-circle"></i>
                    <p>
                        <strong>Informasi Pelapor:</strong><br>
                        Nama: <?php echo htmlspecialchars($namaUser); ?><br>
                        Email: <?php echo htmlspecialchars($emailUser); ?><br>
                        User ID: <?php echo $user_id; ?>
                    </p>
                </div>

                <form id="reportForm" method="POST">
                    <div class="form-group">
                        <label for="jenis_laporan">
                            Jenis Laporan <span class="required">*</span>
                        </label>
                        <select name="jenis_laporan" id="jenis_laporan" required>
                            <option value="">-- Pilih Jenis Laporan --</option>
                            <option value="produk">🛍️ Produk Bermasalah</option>
                            <option value="penjual">👤 Penjual Tidak Responsif</option>
                            <option value="penipuan">⚠️ Dugaan Penipuan</option>
                            <option value="konten">🚫 Konten Tidak Pantas</option>
                            <option value="pembayaran">💳 Masalah Pembayaran</option>
                            <option value="pengiriman">📦 Masalah Pengiriman</option>
                            <option value="bug">🐛 Bug/Error Sistem</option>
                            <option value="lainnya">📝 Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="detail_laporan">
                            Detail Laporan <span class="required">*</span>
                        </label>
                        <textarea 
                            name="detail_laporan" 
                            id="detail_laporan" 
                            required 
                            placeholder="Jelaskan masalah yang Anda alami secara detail...

Contoh:
- Apa yang terjadi?
- Kapan masalah terjadi?
- Siapa yang terlibat (jika ada)?
- Bukti pendukung (jika ada)?

Semakin detail informasi yang Anda berikan, semakin cepat kami dapat membantu menyelesaikan masalah."
                        ></textarea>
                    </div>

                    <div class="info-box">
                        <i class="fa-solid fa-shield-alt"></i>
                        <p>
                            Laporan Anda akan ditangani dengan serius dan kerahasiaan Anda dijaga. 
                            Tim kami akan meninjau laporan dalam 1-3 hari kerja.
                        </p>
                    </div>

                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fa-solid fa-paper-plane"></i>
                        Kirim Laporan
                    </button>
                </form>
            </div>
        </div>

        <!-- Riwayat Laporan -->
        <div class="report-card" style="margin-top: 30px;">
            <div style="padding: 25px; border-bottom: 1px solid #e0e0e0;">
                <h2 style="margin: 0; font-size: 20px; color: #333;">
                    <i class="fa-solid fa-history"></i> Riwayat Laporan Anda
                </h2>
            </div>
            <div style="padding: 25px;">
                <div id="reportHistory">
                    <div style="text-align: center; padding: 40px 20px; color: #999;">
                        <i class="fa-solid fa-spinner fa-spin" style="font-size: 32px;"></i>
                        <p>Memuat riwayat laporan...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle Form Submission
        document.getElementById('reportForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const successMsg = document.getElementById('successMessage');
            const errorMsg = document.getElementById('errorMessage');
            
            // Disable button
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';
            
            // Hide messages
            successMsg.style.display = 'none';
            errorMsg.style.display = 'none';
            
            const formData = new FormData(this);
            
            fetch('submit_report.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    successMsg.style.display = 'block';
                    this.reset();
                    
                    // Scroll to success message
                    successMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    
                    // Reload history
                    loadReportHistory();
                } else {
                    errorMsg.textContent = data.message || 'Gagal mengirim laporan. Silakan coba lagi.';
                    errorMsg.style.display = 'block';
                    errorMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                errorMsg.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
                errorMsg.style.display = 'block';
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Kirim Laporan';
            });
        });

        // Load Report History
        function loadReportHistory() {
            fetch('get_user_reports.php')
                .then(response => response.json())
                .then(data => {
                    const historyContainer = document.getElementById('reportHistory');
                    
                    if (data.success && data.reports.length > 0) {
                        historyContainer.innerHTML = '';
                        
                        data.reports.forEach(report => {
                            const statusColors = {
                                'pending': '#ff9800',
                                'diproses': '#2196F3',
                                'selesai': '#4CAF50'
                            };
                            
                            const statusIcons = {
                                'pending': 'fa-clock',
                                'diproses': 'fa-spinner',
                                'selesai': 'fa-check-circle'
                            };
                            
                            const statusTexts = {
                                'pending': 'Menunggu',
                                'diproses': 'Diproses',
                                'selesai': 'Selesai'
                            };
                            
                            const reportHTML = `
                                <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; margin-bottom: 15px;">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                                        <div>
                                            <h4 style="margin: 0 0 5px 0; color: #333;">
                                                ${getJenisLaporanIcon(report.jenis_laporan)} ${report.jenis_laporan}
                                            </h4>
                                            <p style="margin: 0; font-size: 12px; color: #999;">
                                                <i class="fa-solid fa-calendar"></i> ${formatDate(report.created_at)}
                                            </p>
                                        </div>
                                        <span style="padding: 5px 12px; background: ${statusColors[report.status]}20; color: ${statusColors[report.status]}; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                            <i class="fa-solid ${statusIcons[report.status]}"></i> ${statusTexts[report.status]}
                                        </span>
                                    </div>
                                    <p style="margin: 10px 0 0 0; color: #666; font-size: 14px; line-height: 1.6;">
                                        ${report.detail_laporan.length > 150 ? report.detail_laporan.substring(0, 150) + '...' : report.detail_laporan}
                                    </p>
                                </div>
                            `;
                            
                            historyContainer.innerHTML += reportHTML;
                        });
                    } else {
                        historyContainer.innerHTML = `
                            <div style="text-align: center; padding: 40px 20px; color: #999;">
                                <i class="fa-solid fa-inbox" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3; display: block;"></i>
                                <h3 style="margin: 0 0 10px 0; color: #666;">Belum Ada Laporan</h3>
                                <p style="margin: 0; font-size: 14px;">Anda belum pernah mengirim laporan</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('reportHistory').innerHTML = `
                        <div style="text-align: center; padding: 40px 20px; color: #999;">
                            <i class="fa-solid fa-exclamation-circle" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3; display: block;"></i>
                            <p>Gagal memuat riwayat laporan</p>
                        </div>
                    `;
                });
        }

        // Helper Functions
        function getJenisLaporanIcon(jenis) {
            const icons = {
                'produk': '🛍️',
                'penjual': '👤',
                'penipuan': '⚠️',
                'konten': '🚫',
                'pembayaran': '💳',
                'pengiriman': '📦',
                'bug': '🐛',
                'lainnya': '📝'
            };
            return icons[jenis] || '📝';
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            const options = { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            return date.toLocaleDateString('id-ID', options);
        }

        // Load history on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadReportHistory();
        });
    </script>
</body>
</html>