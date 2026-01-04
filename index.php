<?php
session_start();
include 'koneksi.php';

// Ambil statistik
$stmt = $conn->query("SELECT COUNT(*) as total FROM product WHERE status = 'aktif'");
$totalProducts = $stmt->fetch_assoc()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $stmt->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THRIFTID - Platform Jual Beli Barang Bekas Terpercaya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            color: #333;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            z-index: 1000;
            transition: all 0.3s;
        }

        .navbar.scrolled {
            box-shadow: 0 4px 30px rgba(0,0,0,0.12);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 32px;
            font-weight: 900;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .nav-links a {
            color: #333;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #802020;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-nav {
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-login {
            background: transparent;
            color: #802020;
            border: 2px solid #802020;
        }

        .btn-login:hover {
            background: #802020;
            color: white;
        }

        .btn-signup {
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(128, 32, 32, 0.3);
        }

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(128, 32, 32, 0.4);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            position: relative;
            overflow: hidden;
            padding-top: 80px;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            top: -200px;
            right: -200px;
            animation: pulse 15s infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -150px;
            left: -150px;
            animation: pulse 12s infinite reverse;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        .hero-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            position: relative;
            z-index: 10;
        }

        .hero-content h1 {
            font-size: 64px;
            font-weight: 900;
            color: white;
            line-height: 1.2;
            margin-bottom: 24px;
            animation: slideInLeft 1s ease-out;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-content p {
            font-size: 20px;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.8;
            margin-bottom: 40px;
            animation: slideInLeft 1s 0.2s ease-out backwards;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            animation: slideInLeft 1s 0.4s ease-out backwards;
        }

        .btn-hero {
            padding: 16px 36px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: white;
            color: #802020;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .btn-secondary {
            background: rgba(255,255,255,0.15);
            color: white;
            border: 2px solid rgba(255,255,255,0.5);
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.25);
            border-color: white;
        }

        .hero-image {
            position: relative;
            animation: slideInRight 1s ease-out;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-mockup {
            width: 100%;
            max-width: 600px;
            height: auto;
            filter: drop-shadow(0 20px 60px rgba(0,0,0,0.3));
        }

        /* Features Section */
        .features {
            padding: 120px 40px;
            background: #f8f9fa;
        }

        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 80px;
        }

        .section-title {
            font-size: 48px;
            font-weight: 900;
            color: #181818;
            margin-bottom: 16px;
        }

        .section-subtitle {
            font-size: 18px;
            color: #666;
            line-height: 1.8;
        }

        .features-grid {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .feature-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.06);
            transition: all 0.3s;
            border: 1px solid #f0f0f0;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(128, 32, 32, 0.15);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            box-shadow: 0 8px 24px rgba(128, 32, 32, 0.25);
        }

        .feature-icon i {
            font-size: 32px;
            color: white;
        }

        .feature-card h3 {
            font-size: 22px;
            font-weight: 700;
            color: #181818;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.8;
            font-size: 15px;
        }

        /* How It Works */
        .how-it-works {
            padding: 120px 40px;
            background: white;
        }

        .steps-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            position: relative;
        }

        .steps-container::before {
            content: '';
            position: absolute;
            top: 60px;
            left: 10%;
            right: 10%;
            height: 3px;
            background: linear-gradient(90deg, #802020 0%, #521414 50%, #802020 100%);
            z-index: 0;
        }

        .step-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            position: relative;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.3s;
            border: 2px solid #f0f0f0;
        }

        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(128, 32, 32, 0.12);
            border-color: #802020;
        }

        .step-number {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 900;
            margin: 0 auto 24px;
            box-shadow: 0 8px 24px rgba(128, 32, 32, 0.3);
            position: relative;
            z-index: 10;
        }

        .step-card h3 {
            font-size: 20px;
            font-weight: 700;
            color: #181818;
            margin-bottom: 12px;
        }

        .step-card p {
            color: #666;
            line-height: 1.7;
            font-size: 15px;
        }

        /* Stats Section */
        .stats {
            padding: 80px 40px;
            background: linear-gradient(135deg, #802020 0%, #521414 100%);
            position: relative;
            overflow: hidden;
        }

        .stats::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            top: -200px;
            left: -200px;
        }

        .stats-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 60px;
            position: relative;
            z-index: 10;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 64px;
            font-weight: 900;
            color: white;
            margin-bottom: 12px;
            display: block;
        }

        .stat-label {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
        }

        /* CTA Section */
        .cta {
            padding: 120px 40px;
            background: #f8f9fa;
            text-align: center;
        }

        .cta-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 80px 60px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
        }

        .cta h2 {
            font-size: 48px;
            font-weight: 900;
            color: #181818;
            margin-bottom: 20px;
        }

        .cta p {
            font-size: 20px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 40px;
        }

        /* Footer */
        footer {
            background: #1a1a1a;
            color: white;
            padding: 80px 40px 40px;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-brand h3 {
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .footer-brand p {
            color: #999;
            line-height: 1.8;
            font-size: 15px;
        }

        .footer-section h4 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 12px;
        }

        .footer-section ul li a {
            color: #999;
            text-decoration: none;
            font-size: 15px;
            transition: color 0.3s;
        }

        .footer-section ul li a:hover {
            color: #ff6b6b;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            border-top: 1px solid #333;
            color: #666;
            font-size: 14px;
        }

        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #333;
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-image {
                display: none;
            }

            .hero-content h1 {
                font-size: 52px;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps-container::before {
                display: none;
            }
        }

        @media only screen and (max-width: 768px) {
            /* =========================
               Navbar (tetap dropdown + JS)
               ========================= */
            .nav-container {
                padding: 12px 14px;
                position: relative;
            }

            .logo { font-size: 22px; }

            .mobile-menu-btn { display: block; }

            .nav-links {
                display: none;
                position: absolute;
                top: calc(100% + 10px);
                left: 14px;
                right: 14px;

                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(0,0,0,0.08);
                border-radius: 14px;
                box-shadow: 0 18px 45px rgba(0,0,0,0.12);

                padding: 12px;
                flex-direction: column;
                gap: 10px;
                z-index: 2000;
            }

            .navbar.open .nav-links { display: flex; }

            .nav-links a {
                display: block;
                padding: 12px 12px;
                border-radius: 10px;
                background: rgba(0,0,0,0.03);
                font-size: 14px;
            }

            .nav-buttons { gap: 10px; }
            .btn-nav { padding: 9px 14px; font-size: 13px; }

            /* =========================
               Global section spacing
               ========================= */
            .features,
            .how-it-works,
            .cta {
                padding: 64px 16px;
            }

            .stats {
                padding: 56px 16px;
            }

            .section-header {
                margin: 0 auto 36px;
                max-width: 680px;
            }

            .section-title {
                font-size: 30px;
                line-height: 1.15;
                margin-bottom: 10px;
            }

            .section-subtitle {
                font-size: 15px;
                line-height: 1.7;
            }

            /* =========================
               Hero
               ========================= */
            .hero {
                min-height: auto;
                padding-top: 92px;     /* aman untuk navbar fixed */
                padding-bottom: 44px;
            }

            .hero-container {
                padding: 0 16px;
                grid-template-columns: 1fr;
                gap: 22px;
                text-align: left;
            }

            .hero-image { display: none; }

            .hero-content h1 {
                font-size: 34px;
                line-height: 1.15;
                margin-bottom: 14px;
            }

            .hero-content p {
                font-size: 16px;
                line-height: 1.7;
                margin-bottom: 22px;
            }

            .hero-buttons {
                width: 100%;
                flex-direction: column;
                gap: 12px;
            }

            .btn-hero {
                width: 100%;
                justify-content: center;
                padding: 14px 16px;
                border-radius: 12px;
                font-size: 15px;
            }

            /* =========================
               Features
               ========================= */
            .features-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .feature-card {
                padding: 22px;
                border-radius: 18px;
            }

            .feature-icon {
                width: 56px;
                height: 56px;
                border-radius: 14px;
                margin-bottom: 14px;
            }

            .feature-icon i { font-size: 26px; }

            .feature-card h3 {
                font-size: 18px;
                margin-bottom: 8px;
            }

            .feature-card p {
                font-size: 14px;
                line-height: 1.7;
            }

            /* =========================
               How it works / Steps
               ========================= */
            .steps-container {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .steps-container::before { display: none; }

            .step-card {
                padding: 22px 18px;
                border-radius: 18px;
                text-align: left;
            }

            .step-number {
                margin: 0 0 14px 0;  /* pindah ke kiri biar natural di mobile */
                width: 56px;
                height: 56px;
                font-size: 24px;
            }

            .step-card h3 {
                font-size: 18px;
                margin-bottom: 8px;
            }

            .step-card p {
                font-size: 14px;
                line-height: 1.7;
            }

            /* =========================
               Stats
               ========================= */
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 18px;
            }

            .stat-number {
                font-size: 36px;
                margin-bottom: 6px;
            }

            .stat-label {
                font-size: 14px;
            }

            /* kecilkan icon bintang yang inline-style */
            .stat-number i {
                font-size: 22px !important;
                margin-left: 6px !important;
            }

            /* =========================
               CTA
               ========================= */
            .cta-container {
                padding: 34px 18px;
                border-radius: 22px;
            }

            .cta h2 {
                font-size: 30px;
                line-height: 1.15;
                margin-bottom: 12px;
            }

            .cta p {
                font-size: 16px;
                line-height: 1.7;
                margin-bottom: 22px;
            }

            /* tombol CTA (punya class hero-buttons) */
            .cta .hero-buttons {
                flex-direction: column;
                gap: 12px;
                align-items: stretch;
            }

            /* =========================
               Footer
               ========================= */
            footer {
                padding: 56px 16px 28px;
            }

            .footer-container {
                grid-template-columns: 1fr;
                gap: 28px;
                margin-bottom: 28px;
            }

            .footer-brand h3 { font-size: 26px; }

            .footer-brand p {
                font-size: 14px;
                line-height: 1.7;
            }

            .footer-section h4 {
                font-size: 16px;
                margin-bottom: 14px;
            }

            .footer-section ul li a {
                font-size: 14px;
                line-height: 1.7;
            }

            .footer-bottom {
                padding-top: 18px;
                font-size: 12px;
            }
        }

        /* ...existing code... */
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="logo">THRIFTID</div>
            <div class="nav-links" id="mobileNav">
                <a href="#features">Fitur</a>
                <a href="#how-it-works">Cara Kerja</a>
                <a href="#stats">Statistik</a>
            </div>
            <div class="nav-buttons">
                <a href="login.php" class="btn-nav btn-login">Masuk</a>
            </div>
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka menu" aria-expanded="false" aria-controls="mobileNav">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1>Platform Jual Beli Barang Bekas</h1>
                <p>Temukan barang yang kamu cari atau jual barangmu dengan mudah.</p>
                <div class="hero-buttons">
                    <a href="beranda.php" class="btn-hero btn-primary">
                        <i class="fas fa-shopping-bag"></i>
                        Mulai Belanja
                    </a>
                    <a href="jualProduk.php" class="btn-hero btn-secondary">
                        <i class="fas fa-plus-circle"></i>
                        Jual Barang
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <svg class="hero-mockup" viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                    <!-- Phone Mockup -->
                    <rect x="150" y="20" width="200" height="360" rx="20" fill="white" stroke="#ddd" stroke-width="3"/>
                    <rect x="160" y="40" width="180" height="320" rx="10" fill="#f5f5f5"/>
                    
                    <!-- Screen Content -->
                    <rect x="170" y="60" width="80" height="80" rx="10" fill="#fff"/>
                    <rect x="260" y="60" width="80" height="80" rx="10" fill="#fff"/>
                    <rect x="170" y="150" width="80" height="80" rx="10" fill="#fff"/>
                    <rect x="260" y="150" width="80" height="80" rx="10" fill="#fff"/>
                    <rect x="170" y="240" width="80" height="80" rx="10" fill="#fff"/>
                    <rect x="260" y="240" width="80" height="80" rx="10" fill="#fff"/>
                    
                    <!-- Icons -->
                    <circle cx="210" cy="100" r="15" fill="#802020"/>
                    <circle cx="300" cy="100" r="15" fill="#802020"/>
                    <circle cx="210" cy="190" r="15" fill="#802020"/>
                    <circle cx="300" cy="190" r="15" fill="#802020"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="section-header">
            <h2 class="section-title">Kenapa Pilih THRIFTID?</h2>
            <p class="section-subtitle">Platform marketplace yang dirancang untuk memberikan pengalaman jual beli terbaik dengan fitur lengkap dan keamanan terjamin</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Aman & Terpercaya</h3>
                <p>Sistem keamanan escrow payment untuk melindungi setiap transaksi online</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3>Proses Cepat</h3>
                <p>Upload produk dalam hitungan menit, checkout mudah</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Customer Support 24/7</h3>
                <p>Tim support profesional siap membantu Anda kapan saja melalui live chat dan email</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h3>Harga Terbaik</h3>
                <p>Dapatkan produk berkualitas dengan harga yang lebih terjangkau dibanding barang baru</p>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works" id="how-it-works">
        <div class="section-header">
            <h2 class="section-title">Cara Kerja</h2>
            <p class="section-subtitle">Mulai jual beli dalam 4 langkah mudah</p>
        </div>
        <div class="steps-container">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Daftar Akun</h3>
                <p>Buat akun gratis dengan email dan nomor HP dalam waktu kurang dari 1 menit</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Upload Produk</h3>
                <p>Foto barang, tulis deskripsi detail, tentukan harga</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Terima Pesanan</h3>
                <p>Pembeli akan menghubungi dan melakukan transaksi sesuai keinginan</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h3>Kirim & Dapatkan Uang</h3>
                <p>Kirim barang dan terima pembayaran langsung ke rekening Anda</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats" id="stats">
        <div class="stats-container">
            <div class="stat-item">
                <span class="stat-number" id="statUsers"><?php echo number_format($totalUsers); ?>+</span>
                <span class="stat-label">Pengguna Aktif</span>
            </div>
            <div class="stat-item">
                <span class="stat-number" id="statProducts"><?php echo number_format($totalProducts); ?>+</span>
                <span class="stat-label">Produk Tersedia</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">1,000+</span>
                <span class="stat-label">Transaksi Sukses</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">4.8<i class="fas fa-star" style="font-size: 40px; margin-left: 10px;"></i></span>
                <span class="stat-label">Rating Kepuasan</span>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-container">
            <h2>Siap Memulai Perjalanan Thrifting?</h2>
            <p>Bergabunglah dengan ribuan seller dan buyer yang sudah merasakan kemudahan dan keamanan bertransaksi di THRIFTID</p>
            <div class="hero-buttons" style="justify-content: center;">
                <a href="login.php" class="btn-hero btn-primary">
                    <i class="fas fa-rocket"></i>
                    Daftar Sekarang
                </a>
                <a href="beranda.php" class="btn-hero" style="background: #802020; color: white;">
                    <i class="fas fa-eye"></i>
                    Lihat Produk
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-brand">
                <h3>THRIFTID</h3>
                <p>Platform marketplace barang bekas. Jual beli mudah, aman, dan terpercaya.</p>
            </div>
            <div class="footer-section">
                <h4>Layanan</h4>
                <ul>
                    <li><a href="#">Cara Jual</a></li>
                    <li><a href="#">Cara Beli</a></li>
                    <li><a href="#">Pusat Bantuan</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Ikuti Kami</h4>
                <ul>
                    <li><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
                    <li><a href="#"><i class="fab fa-instagram"></i> Instagram</a></li>
                    <li><a href="#"><i class="fab fa-twitter"></i> Twitter</a></li>
                    <li><a href="#"><i class="fab fa-linkedin"></i> LinkedIn</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            © 2025 THRIFTID. Platform Jual Beli Barang Bekas. All rights reserved.
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Counter animation
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target.toLocaleString() + '+';
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current).toLocaleString() + '+';
                }
            }, 20);
        }

        // Trigger animation on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statUsers = document.getElementById('statUsers');
                    const statProducts = document.getElementById('statProducts');
                    animateCounter(statUsers, <?php echo $totalUsers; ?>);
                    animateCounter(statProducts, <?php echo $totalProducts; ?>);
                    observer.disconnect();
                }
            });
        }, { threshold: 0.5 });

        observer.observe(document.querySelector('.stats'));

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Mobile menu toggle
        const navbar = document.getElementById('navbar');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileNav = document.getElementById('mobileNav');

        mobileMenuBtn?.addEventListener('click', () => {
            const isOpen = navbar.classList.toggle('open');
            mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
        });

        // Tutup menu saat klik link
        mobileNav?.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                navbar.classList.remove('open');
                mobileMenuBtn?.setAttribute('aria-expanded', 'false');
            });
        });

        // Tutup menu kalau klik di luar navbar
        document.addEventListener('click', (e) => {
            if (!navbar.contains(e.target)) {
                navbar.classList.remove('open');
                mobileMenuBtn?.setAttribute('aria-expanded', 'false');
            }
        });
    </script>
</body>
</html>