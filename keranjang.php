<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$namaUser = $_SESSION['nama'];
$userId = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - THRIFTID</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f5f6fa;
            margin: 0;
            padding: 0;
        }

        .cart-container {
            max-width: 1200px;
            margin: 80px auto 40px;
            padding: 32px 16px;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #181818;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-header p {
            color: #666;
            font-size: 16px;
        }

        #cartItemsContainer {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Seller Group Card */
        .cart-seller-group {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 24px rgba(80,80,120,0.09);
            border: 1.5px solid #f0f0f0;
            transition: all 0.2s;
        }

        .cart-seller-group:hover {
            box-shadow: 0 8px 32px rgba(80,80,120,0.12);
        }

        /* Seller Header */
        .seller-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #f0f0f0;
        }

        .seller-header img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            border: 2px solid #fff;
        }

        .seller-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .seller-info {
            flex: 1;
        }

        .seller-name {
            font-weight: 700;
            font-size: 18px;
            color: #181818;
            margin-bottom: 4px;
        }

        .seller-badge {
            display: inline-block;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Product Item */
        .cart-product-item {
            display: flex;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #f5f5f5;
            transition: all 0.2s;
        }

        .cart-product-item:last-of-type {
            border-bottom: none;
        }

        .cart-product-item:hover {
            background: #fafbff;
            border-radius: 8px;
            padding: 16px;
            margin: 0 -16px;
        }

        .product-image-cart {
            width: 120px;
            height: 120px;
            border-radius: 12px;
            object-fit: cover;
            background: #f5f5f5;
            border: 2px solid #f0f0f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            flex-shrink: 0;
        }

        .product-details-cart {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
        }

        .product-name-cart {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #181818;
            line-height: 1.4;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-price-cart {
            font-size: 22px;
            font-weight: 700;
            color: #4caf50;
            margin-bottom: 12px;
        }

        .product-actions-cart {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-remove-cart {
            background: #ffebee;
            border: none;
            color: #d32f2f;
            cursor: pointer;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }

        .btn-remove-cart:hover {
            background: #f44336;
            color: #fff;
            transform: translateY(-2px);
        }

        /* Seller Footer */
        .seller-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
            gap: 20px;
        }

        .seller-total {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .seller-total-label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }

        .seller-total-price {
            font-size: 26px;
            font-weight: 700;
            color: #181818;
        }

        .btn-checkout-seller {
            padding: 14px 36px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        .btn-checkout-seller:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
        }

        /* Empty State */
        .empty-cart {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 16px;
            color: #888;
            box-shadow: 0 4px 24px rgba(80,80,120,0.09);
            border: 1.5px solid #f0f0f0;
        }

        .empty-cart-icon {
            font-size: 80px;
            margin-bottom: 24px;
            opacity: 0.5;
        }

        .empty-cart h3 {
            font-size: 24px;
            color: #181818;
            margin-bottom: 12px;
        }

        .empty-cart p {
            font-size: 16px;
            color: #666;
            margin-bottom: 24px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
        }

        .loading {
            text-align: center;
            padding: 60px 20px;
            color: #999;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(80,80,120,0.09);
        }

        .loading i {
            font-size: 48px;
            margin-bottom: 16px;
            color: #667eea;
        }

        /* ✅ IMPROVED MOBILE RESPONSIVE */
        @media (max-width: 768px) {
            .cart-container {
                margin-top: 70px;
                padding: 12px 8px;
                margin-bottom: 20px;
            }

            .page-header {
                margin-bottom: 20px;
                padding: 0 8px;
            }

            .page-header h1 {
                font-size: 22px;
                gap: 8px;
            }

            .page-header h1 i {
                font-size: 20px;
            }

            .page-header p {
                font-size: 14px;
            }

            /* Seller Group - Mobile */
            .cart-seller-group {
                padding: 16px 14px;
                border-radius: 12px;
            }

            /* Seller Header - Mobile */
            .seller-header {
                padding-bottom: 14px;
                margin-bottom: 16px;
                gap: 10px;
            }

            .seller-header img,
            .seller-avatar {
                width: 40px;
                height: 40px;
                font-size: 18px;
                flex-shrink: 0;
            }

            .seller-name {
                font-size: 16px;
                line-height: 1.3;
            }

            .seller-badge {
                font-size: 11px;
                padding: 3px 10px;
            }

            /* Product Item - Mobile Optimized */
            .cart-product-item {
                gap: 12px;
                padding: 14px 0;
            }

            .cart-product-item:hover {
                margin: 0;
                padding: 14px 10px;
            }

            .product-image-cart {
                width: 90px;
                height: 90px;
                border-radius: 10px;
            }

            .product-name-cart {
                font-size: 15px;
                margin-bottom: 6px;
                -webkit-line-clamp: 2;
            }

            .product-price-cart {
                font-size: 18px;
                font-weight: 700;
                margin-bottom: 10px;
            }

            .product-actions-cart {
                gap: 0;
            }

            .btn-remove-cart {
                font-size: 13px;
                padding: 7px 14px;
                gap: 5px;
            }

            .btn-remove-cart i {
                font-size: 12px;
            }

            /* Seller Footer - Mobile Stacked */
            .seller-footer {
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
                margin-top: 16px;
                padding-top: 16px;
            }

            .seller-total {
                align-items: center;
                text-align: center;
                padding: 12px;
                background: #fafbff;
                border-radius: 10px;
            }

            .seller-total-label {
                font-size: 13px;
            }

            .seller-total-price {
                font-size: 22px;
            }

            .btn-checkout-seller {
                width: 100%;
                justify-content: center;
                padding: 14px 20px;
                font-size: 15px;
                border-radius: 10px;
            }

            /* Empty State - Mobile */
            .empty-cart {
                padding: 50px 16px;
                border-radius: 12px;
            }

            .empty-cart-icon {
                font-size: 60px;
                margin-bottom: 16px;
            }

            .empty-cart h3 {
                font-size: 20px;
                margin-bottom: 10px;
            }

            .empty-cart p {
                font-size: 14px;
                margin-bottom: 20px;
            }

            .btn-primary {
                padding: 12px 24px;
                font-size: 15px;
                border-radius: 10px;
            }

            /* Loading - Mobile */
            .loading {
                padding: 40px 16px;
                border-radius: 12px;
            }

            .loading i {
                font-size: 40px;
            }

            .loading p {
                font-size: 14px !important;
            }
        }

        /* ✅ EXTRA SMALL MOBILE (≤ 375px) */
        @media (max-width: 375px) {
            .cart-container {
                padding: 10px 6px;
            }

            .page-header h1 {
                font-size: 20px;
            }

            .cart-seller-group {
                padding: 14px 12px;
            }

            .product-image-cart {
                width: 80px;
                height: 80px;
            }

            .product-name-cart {
                font-size: 14px;
            }

            .product-price-cart {
                font-size: 16px;
            }

            .btn-remove-cart {
                font-size: 12px;
                padding: 6px 12px;
            }

            .seller-total-price {
                font-size: 20px;
            }

            .btn-checkout-seller {
                font-size: 14px;
                padding: 12px 16px;
            }
        }
    </style>
</head>
<body>
    <!-- Header selaras dengan beranda.php -->
    <header>
        <div class="header-content">
            <div class="header-main">
                <a class="logo" href="beranda.php">THRIFTID</a>
                <div style="flex: 1;"></div>
                <div class="header-icons">
                    <button class="icon-btn" onclick="location.href='beranda.php'">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="cart-container">
        <div class="page-header">
            <h1>
                <i class="fa fa-shopping-cart"></i>
                Keranjang Belanja
            </h1>
            <p>Kelola produk yang ingin Anda beli</p>
        </div>

        <div id="cartItemsContainer">
            <div class="loading">
                <i class="fas fa-spinner fa-spin"></i>
                <p style="margin: 0; font-size: 16px; color: #666;">Memuat keranjang...</p>
            </div>
        </div>
    </div>

    <script src="keranjang.js"></script>
</body>
</html>