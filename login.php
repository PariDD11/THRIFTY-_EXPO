<?php
session_start();
include 'koneksi.php';

// Jika sudah login, redirect
if (isset($_SESSION['user_id'])) {
    header("Location: beranda.php");
    exit();
}

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboardAdmin.php");
    exit();
}

$message = "";

// --- DAFTAR ---
if (isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $no_hp = trim($_POST['no_hp']);
    
    if (strlen($password) < 6) {
        $message = "<div class='alert alert-error'><i class='fas fa-exclamation-circle'></i> Password minimal 6 karakter!</div>";
    } 
    elseif (empty($no_hp)) {
        $message = "<div class='alert alert-error'><i class='fas fa-exclamation-circle'></i> Nomor WhatsApp harus diisi!</div>";
    } 
    elseif (!preg_match('/^[0-9]{10,15}$/', preg_replace('/[^0-9]/', '', $no_hp))) {
        $message = "<div class='alert alert-error'><i class='fas fa-exclamation-circle'></i> Nomor WhatsApp tidak valid!</div>";
    } 
    else {
        $no_hp = preg_replace('/[^0-9]/', '', $no_hp);
        
        if (substr($no_hp, 0, 1) === '0') {
            $no_hp = '62' . substr($no_hp, 1);
        }
        
        if (substr($no_hp, 0, 2) !== '62') {
            $no_hp = '62' . $no_hp;
        }
        
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $check = $conn->prepare("SELECT email FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        
        if ($check->get_result()->num_rows > 0) {
            $message = "<div class='alert alert-error'><i class='fas fa-exclamation-circle'></i> Email sudah terdaftar!</div>";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (nama, email, password, no_hp) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama, $email, $password_hash, $no_hp);
            
            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Daftar berhasil! Silakan Login.</div>";
            } else {
                $message = "<div class='alert alert-error'><i class='fas fa-times-circle'></i> Gagal mendaftar: " . $stmt->error . "</div>";
            }
        }
    }
}

// --- LOGIKA LOGIN ---
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt_admin = $conn->prepare("SELECT admin_id, nama_admin, email, password FROM admin WHERE email = ?");
    $stmt_admin->bind_param("s", $email);
    $stmt_admin->execute();
    $result_admin = $stmt_admin->get_result();

    if ($result_admin->num_rows > 0) {
        $admin = $result_admin->fetch_assoc();
        
        if ($password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['nama_admin'];
            $_SESSION['is_admin'] = true;
            
            header("Location: dashboardAdmin.php");
            exit();
        } else {
            $message = "<div class='alert alert-error'><i class='fas fa-exclamation-circle'></i> Password admin salah!</div>";
        }
    } else {
        $stmt = $conn->prepare("SELECT user_id, nama, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['nama'] = $row['nama'];
                $_SESSION['email'] = $row['email'];
                
                header("Location: beranda.php");
                exit();
            } else {
                $message = "<div class='alert alert-error'><i class='fas fa-exclamation-circle'></i> Password salah!</div>";
            }
        } else {
            $message = "<div class='alert alert-error'><i class='fas fa-exclamation-circle'></i> Email tidak ditemukan!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - THRIFTID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            overflow: hidden;
        }

        /* ✅ Background Image with Overlay */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('assets/page.jpg') center/cover no-repeat;
            /* Ganti path di atas dengan path gambar Anda */
            z-index: -2;
        }

        /* ✅ Dark Overlay untuk Kontras */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(3px);
            z-index: -1;
        }

        /* ✅ GLASSMORPHISM CONTAINER - Bright & Clean */
        .container {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            padding: 45px 40px;
            border-radius: 28px;
            box-shadow: 
                0 12px 40px rgba(0, 0, 0, 0.25),
                inset 0 1px 0 rgba(255, 255, 255, 0.5),
                0 0 80px rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 440px;
            animation: slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            z-index: 10;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.94);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Logo Styling - Bright Theme */
        .logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo h1 {
            font-size: 48px;
            font-weight: 900;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
            filter: drop-shadow(0 4px 12px rgba(128, 32, 32, 0.3));
        }

        .logo p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.95);
            font-weight: 600;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        h2 {
            text-align: center;
            color: #ffffff;
            margin-bottom: 28px;
            font-size: 26px;
            font-weight: 800;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        /* ✅ Alert with Bright Colors */
        .alert {
            padding: 15px 20px;
            border-radius: 14px;
            margin-bottom: 22px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: fadeIn 0.4s;
            backdrop-filter: blur(10px);
            font-weight: 600;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success {
            background: rgba(76, 175, 80, 0.3);
            color: #e8f5e9;
            border: 1.5px solid rgba(76, 175, 80, 0.6);
        }

        .alert-error {
            background: rgba(244, 67, 54, 0.3);
            color: #ffebee;
            border: 1.5px solid rgba(244, 67, 54, 0.6);
        }

        .form-group {
            margin-bottom: 22px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.95);
            font-size: 14px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .form-group i.input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.8);
            font-size: 17px;
            pointer-events: none;
        }

        .form-group.has-label i.input-icon {
            top: calc(50% + 12px);
        }

        /* ✅ GLASS INPUT - Bright Clean */
        input {
            width: 100%;
            padding: 15px 18px 15px 50px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-radius: 14px;
            font-size: 15px;
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: #ffffff;
            font-weight: 600;
            font-family: inherit;
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.65);
            font-weight: 500;
        }

        input:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.15);
        }

        /* Toggle Password Button */
        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.8);
            cursor: pointer;
            font-size: 19px;
            padding: 0;
            transition: color 0.2s;
        }

        .form-group.has-label .password-toggle {
            top: calc(50% + 12px);
        }

        .password-toggle:hover {
            color: rgba(255, 255, 255, 1);
        }

        .password-toggle:focus {
            outline: none;
        }


        button[type="submit"] {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, rgba(128, 32, 32, 0.7), rgba(82, 20, 20, 0.7));
            backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            border-radius: 14px;
            cursor: pointer;
            font-weight: 800;
            font-size: 16px;
            margin-top: 12px;
            transition: all 0.3s;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            font-family: inherit;
        }

        button[type="submit"]:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, rgba(128, 32, 32, 0.9), rgba(82, 20, 20, 0.9));
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
            border-color: rgba(255, 255, 255, 0.5);
        }

        button[type="submit"]:active {
            transform: translateY(-1px);
        }

        .toggle-text {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.95);
            font-weight: 600;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .toggle-text a {
            color: #ffffff;
            cursor: pointer;
            text-decoration: none;
            font-weight: 800;
            transition: all 0.2s;
        }

        .toggle-text a:hover {
            text-decoration: underline;
            opacity: 0.9;
        }

        .hidden {
            display: none;
        }

        /* Small Text Styling */
        small {
            display: block;
            margin-top: 6px;
            color: rgba(255, 255, 255, 0.85);
            font-size: 12px;
            font-weight: 500;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Responsive */
        @media (max-width: 480px) {
            .container {
                padding: 35px 25px;
                border-radius: 24px;
            }

            .logo h1 {
                font-size: 38px;
            }

            h2 {
                font-size: 22px;
            }

            input {
                padding: 13px 16px 13px 45px;
                font-size: 14px;
            }

            button[type="submit"] {
                padding: 14px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>THRIFTID</h1>
            <p>Platform Jual Beli Barang Preloved Terpercaya</p>
        </div>

        <?php echo $message; ?>

        <!-- Form LOGIN -->
        <div id="loginSection">
            <h2>Masuk</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" id="loginPassword" placeholder="Password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('loginPassword', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <button type="submit" name="login">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>
            <p class="toggle-text">
                Belum punya akun? <a href="#" onclick="showRegister()">Daftar di sini</a>
            </p>
        </div>

        <!-- Form REGISTER -->
        <div id="registerSection" class="hidden">
            <h2>Daftar</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                
                <div class="form-group">
                    <i class="fab fa-whatsapp input-icon"></i>
                    <input type="tel" name="no_hp" id="no_hp" placeholder="Nomor WhatsApp (08xxxxxxxxxx)" 
                           pattern="[0-9]{10,15}" 
                           title="Masukkan nomor WhatsApp yang valid (10-15 digit)" 
                           required>
                    <small>Contoh: 081234567890 atau 628123456789</small>
                </div>
                
                <div class="form-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" id="registerPassword" placeholder="Password (min. 6 karakter)" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('registerPassword', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <button type="submit" name="register">
                    <i class="fas fa-user-plus"></i> Daftar
                </button>
            </form>
            <p class="toggle-text">
                Sudah punya akun? <a href="#" onclick="showLogin()">Masuk di sini</a>
            </p>
        </div>
    </div>

    <script>
        function showRegister() {
            document.getElementById('loginSection').classList.add('hidden');
            document.getElementById('registerSection').classList.remove('hidden');
        }

        function showLogin() {
            document.getElementById('registerSection').classList.add('hidden');
            document.getElementById('loginSection').classList.remove('hidden');
        }

        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        document.getElementById('no_hp')?.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            
            if (this.value.length > 15) {
                this.value = this.value.substring(0, 15);
            }
        });

        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.animation = 'fadeOut 0.5s';
                setTimeout(() => alert.remove(), 500);
            }
        }, 5000);
    </script>
</body>
</html>