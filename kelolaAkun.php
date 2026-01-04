<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// Ambil data user
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);
    $password_baru = trim($_POST['password_baru']);
    $konfirmasi_password = trim($_POST['konfirmasi_password']);
    
    $foto_profile = $user['foto_profile'];

    if (empty($nama) || empty($email)) {
        $message = "Nama dan Email tidak boleh kosong!";
        $message_type = "error";
    } else {
        // VALIDASI FORMAT NOMOR HP
        if (!empty($no_hp)) {
            $no_hp = preg_replace('/[^0-9]/', '', $no_hp);
            
            if (substr($no_hp, 0, 1) === '0') {
                $no_hp = '62' . substr($no_hp, 1);
            }
            
            if (substr($no_hp, 0, 2) !== '62') {
                $no_hp = '62' . $no_hp;
            }
            
            if (strlen($no_hp) < 12 || strlen($no_hp) > 15) {
                $message = "❌ Nomor HP tidak valid! Harus 10-13 digit (contoh: 081234567890)";
                $message_type = "error";
            }
        }
        
        if ($message_type !== "error") {
            // Cek email duplikat
            $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
            $stmt->bind_param("si", $email, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $message = "Email sudah digunakan user lain!";
                $message_type = "error";
            } else {
                // UPLOAD FOTO PROFIL
                if (isset($_FILES['foto_profile']) && $_FILES['foto_profile']['tmp_name']) {
                    $upload_dir = 'uploads/profile/';
                    
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $file_ext = strtolower(pathinfo($_FILES['foto_profile']['name'], PATHINFO_EXTENSION));
                    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    if (!in_array($file_ext, $allowed_ext)) {
                        $message = "Format foto tidak valid! Gunakan JPG, PNG, atau GIF.";
                        $message_type = "error";
                    } 
                    elseif ($_FILES['foto_profile']['size'] > 2 * 1024 * 1024) {
                        $message = "Ukuran foto maksimal 2MB!";
                        $message_type = "error";
                    } 
                    else {
                        if (!empty($foto_profile) && file_exists($foto_profile)) {
                            unlink($foto_profile);
                        }
                        
                        $new_filename = 'profile_' . $user_id . '_' . time() . '.' . $file_ext;
                        $foto_profile = $upload_dir . $new_filename;
                        
                        if (!move_uploaded_file($_FILES['foto_profile']['tmp_name'], $foto_profile)) {
                            $message = "Gagal upload foto profil!";
                            $message_type = "error";
                            $foto_profile = $user['foto_profile'];
                        }
                    }
                }
                
                if ($message_type !== "error") {
                    if (!empty($password_baru)) {
                        if ($password_baru !== $konfirmasi_password) {
                            $message = "Password baru dan konfirmasi tidak cocok!";
                            $message_type = "error";
                        } elseif (strlen($password_baru) < 6) {
                            $message = "Password minimal 6 karakter!";
                            $message_type = "error";
                        } else {
                            $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
                            $stmt = $conn->prepare("UPDATE users SET nama = ?, email = ?, no_hp = ?, alamat = ?, password = ?, foto_profile = ? WHERE user_id = ?");
                            $stmt->bind_param("ssssssi", $nama, $email, $no_hp, $alamat, $hashed_password, $foto_profile, $user_id);
                        }
                    } else {
                        $stmt = $conn->prepare("UPDATE users SET nama = ?, email = ?, no_hp = ?, alamat = ?, foto_profile = ? WHERE user_id = ?");
                        $stmt->bind_param("sssssi", $nama, $email, $no_hp, $alamat, $foto_profile, $user_id);
                    }

                    if (isset($stmt) && $stmt->execute()) {
                        $_SESSION['nama'] = $nama;
                        $_SESSION['email'] = $email;
                        
                        $message = "Profil berhasil diperbarui!";
                        $message_type = "success";

                        $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
                        $stmt->bind_param("i", $user_id);
                        $stmt->execute();
                        $user = $stmt->get_result()->fetch_assoc();
                    } else {
                        $message = "Gagal memperbarui data!";
                        $message_type = "error";
                    }
                }
            }
        }
    }
}

// FORMAT NOMOR HP UNTUK DITAMPILKAN
$display_no_hp = $user['no_hp'] ?? '';
if (!empty($display_no_hp) && substr($display_no_hp, 0, 2) === '62') {
    $display_no_hp = '0' . substr($display_no_hp, 2);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun - THRIFTY</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            color: #1a1a1a;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 1px 0 rgba(0,0,0,0.05);
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: white;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            color: #374151;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }

        /* Container */
        .container { 
            max-width: 1200px; 
            margin: 100px auto 60px; 
            padding: 0 24px;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .page-header h1 {
            font-size: 36px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .page-header p {
            font-size: 16px;
            color: #6b7280;
            font-weight: 400;
        }

        /* Alert Notification */
        .alert-container {
            max-width: 600px;
            margin: 0 auto 32px;
        }

        .alert {
            background: white;
            border-radius: 16px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border-left: 4px solid;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            border-left-color: #10b981;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        }

        .alert-success i {
            color: #059669;
            font-size: 20px;
        }

        .alert-success span {
            color: #065f46;
            font-weight: 600;
        }

        .alert-error {
            border-left-color: #ef4444;
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        }

        .alert-error i {
            color: #dc2626;
            font-size: 20px;
        }

        .alert-error span {
            color: #991b1b;
            font-weight: 600;
        }

        /* Main Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 32px;
            align-items: start;
        }

        /* Left Sidebar - Profile Card */
        .profile-sidebar {
            background: white;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            position: sticky;
            top: 120px;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .avatar-wrapper {
            text-align: center;
            margin-bottom: 28px;
        }

        .profile-avatar {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            margin: 0 auto 20px;
            border: 4px solid #f3f4f6;
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            object-fit: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 56px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            transition: all 0.3s;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 40px rgba(128, 32, 32, 0.25);
        }

        .avatar-upload-label {
            display: block;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            box-shadow: 0 4px 16px rgba(128, 32, 32, 0.25);
        }

        .avatar-upload-label:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(128, 32, 32, 0.35);
        }

        .avatar-upload-label input {
            display: none;
        }

        .avatar-info {
            margin-top: 12px;
            font-size: 13px;
            color: #6b7280;
            line-height: 1.6;
        }

        .profile-meta {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #f3f4f6;
        }

        .profile-name {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
        }

        .profile-email {
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
        }

        /* Right Content - Form Sections */
        .form-container {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .form-section {
            margin-bottom: 36px;
            padding-bottom: 36px;
            border-bottom: 1px solid #f3f4f6;
        }

        .form-section:last-of-type {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 24px;
            letter-spacing: -0.3px;
        }

        .section-title i {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-radius: 10px;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            color: #374151;
            margin-bottom: 8px;
            letter-spacing: -0.1px;
        }

        .required {
            color: #ef4444;
            margin-left: 2px;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            font-family: inherit;
            color: #111827;
            background: #fafafa;
            transition: all 0.2s;
        }

        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #802020;
            background: white;
            box-shadow: 0 0 0 4px rgba(128, 32, 32, 0.05);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .input-hint {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #6b7280;
            margin-top: 6px;
        }

        .input-hint i {
            font-size: 12px;
            color: #9ca3af;
        }

        .password-note {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-left: 3px solid #f59e0b;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #92400e;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .password-note i {
            font-size: 16px;
            color: #d97706;
        }

        /* Action Buttons */
        .form-actions {
            display: flex;
            gap: 16px;
            margin-top: 32px;
            padding-top: 32px;
            border-top: 1px solid #f3f4f6;
        }

        .btn {
            flex: 1;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: -0.2px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            box-shadow: 0 4px 16px rgba(128, 32, 32, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(128, 32, 32, 0.35);
        }

        .btn-secondary {
            background: white;
            color: #374151;
            border: 2px solid #e5e7eb;
        }

        .btn-secondary:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .profile-sidebar {
                position: relative;
                top: 0;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 16px;
                margin-top: 80px;
            }

            .nav-container {
                padding: 16px 20px;
            }

            .page-header h1 {
                font-size: 28px;
            }

            .page-header p {
                font-size: 14px;
            }

            .form-container {
                padding: 28px 20px;
            }

            .profile-sidebar {
                padding: 24px;
            }

            .profile-avatar {
                width: 120px;
                height: 120px;
                font-size: 48px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a class="logo" href="beranda.php">THRIFTY</a>
            <a href="profile.php" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Profil
            </a>
        </div>
    </nav>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Kelola Akun Anda</h1>
            <p>Perbarui informasi pribadi dan keamanan akun Anda</p>
        </div>

        <!-- Alert Notification -->
        <?php if (!empty($message)): ?>
        <div class="alert-container">
            <div class="alert alert-<?php echo $message_type; ?>">
                <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                <span><?php echo $message; ?></span>
            </div>
        </div>
        <?php endif; ?>

        <!-- Main Content Grid -->
        <form method="POST" enctype="multipart/form-data">
            <div class="content-grid">
                <!-- Left: Profile Card -->
                <div class="profile-sidebar">
                    <div class="avatar-wrapper">
                        <?php if (!empty($user['foto_profile']) && file_exists($user['foto_profile'])): ?>
                            <img src="<?= htmlspecialchars($user['foto_profile']) ?>" alt="Profile" class="profile-avatar">
                        <?php else: ?>
                            <div class="profile-avatar">
                                <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        
                        <label class="avatar-upload-label">
                            <i class="fas fa-camera"></i> Ubah Foto Profil
                            <input type="file" name="foto_profile" accept="image/jpeg,image/png,image/jpg,image/gif">
                        </label>
                        <div class="avatar-info">
                            JPG, PNG, atau GIF<br>
                            Maksimal 2MB
                        </div>
                    </div>

                    <div class="profile-meta">
                        <div class="profile-name"><?= htmlspecialchars($user['nama']) ?></div>
                        <div class="profile-email"><?= htmlspecialchars($user['email']) ?></div>
                    </div>
                </div>

                <!-- Right: Form Sections -->
                <div class="form-container">
                    <!-- Personal Information -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-user"></i>
                            Informasi Pribadi
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                Nama Lengkap <span class="required">*</span>
                            </label>
                            <input type="text" name="nama" class="form-input" 
                                   value="<?= htmlspecialchars($user['nama']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Email <span class="required">*</span>
                            </label>
                            <input type="email" name="email" class="form-input" 
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-input" 
                                   value="<?= htmlspecialchars($display_no_hp) ?>" 
                                   placeholder="08xxxxxxxxxx" maxlength="15">
                            <div class="input-hint">
                                <i class="fas fa-info-circle"></i>
                                Contoh: 628xxx
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-map-marker-alt"></i>
                            Alamat Lengkap
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Alamat Pengiriman</label>
                            <textarea name="alamat" class="form-textarea" 
                                      placeholder="Jl. Contoh No. 123, RT/RW, Kelurahan, Kecamatan, Kota, Provinsi, Kode Pos"><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
                            <div class="input-hint">
                                <i class="fas fa-info-circle"></i>
                                Alamat lengkap untuk pengiriman barang
                            </div>
                        </div>
                    </div>

                    <!-- Change Password -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-lock"></i>
                            Keamanan Akun
                        </div>
                        
                        <div class="password-note">
                            <i class="fas fa-shield-alt"></i>
                            Kosongkan jika tidak ingin mengubah password
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password_baru" class="form-input" 
                                   placeholder="Minimal 6 karakter">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="konfirmasi_password" class="form-input" 
                                   placeholder="Ketik ulang password baru">
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Simpan Perubahan
                        </button>
                        <a href="profile.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i>
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Auto hide alert
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.transition = 'opacity 0.3s, transform 0.3s';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 300);
            }
        }, 5000);

        // Phone number validation
        const phoneInput = document.querySelector('input[name="no_hp"]');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/[^0-9]/g, '');
                if (value.length > 13) value = value.substring(0, 13);
                e.target.value = value;
            });
        }

        // Preview image before upload
        const fileInput = document.querySelector('input[type="file"]');
        const avatar = document.querySelector('.profile-avatar');
        
        if (fileInput && avatar) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file && file.type.match('image.*')) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        if (avatar.tagName === 'IMG') {
                            avatar.src = event.target.result;
                        } else {
                            const img = document.createElement('img');
                            img.src = event.target.result;
                            img.className = 'profile-avatar';
                            avatar.parentNode.replaceChild(img, avatar);
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    </script>
</body>
</html>