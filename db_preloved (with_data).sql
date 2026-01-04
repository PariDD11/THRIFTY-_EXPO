/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.5-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: db_preloved
-- ------------------------------------------------------
-- Server version	11.8.5-MariaDB-ubu2404

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `address_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `label` varchar(100) DEFAULT '',
  `recipient` varchar(100) DEFAULT '',
  `phone` varchar(30) DEFAULT '',
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT '',
  `postal_code` varchar(10) DEFAULT '',
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`address_id`),
  KEY `addresses_ibfk_1` (`user_id`),
  CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_admin` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `jabatan` varchar(50) DEFAULT 'Admin',
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `admin` VALUES
(1,'Super Admin','admin@thriftid.com','admin123','Admin');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`cart_id`),
  UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  KEY `cart_ibfk_2` (`product_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart`
--

LOCK TABLES `cart` WRITE;
/*!40000 ALTER TABLE `cart` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `cart` VALUES
(46,12,18,1,'2026-01-02 09:25:55'),
(47,12,21,1,'2026-01-02 09:27:16');
/*!40000 ALTER TABLE `cart` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `category` (
  `category_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(50) NOT NULL,
  `deskripsi_kategori` text DEFAULT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category`
--

LOCK TABLES `category` WRITE;
/*!40000 ALTER TABLE `category` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `category` VALUES
(1,'Elektronik',NULL),
(2,'Fashion',NULL),
(3,'Hobi',NULL),
(4,'Perabotan',NULL);
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `chat`
--

DROP TABLE IF EXISTS `chat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat` (
  `chat_id` int(11) NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `isi_pesan` text NOT NULL,
  `tanggal_pesan` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`chat_id`),
  KEY `chat_ibfk_1` (`sender_id`),
  KEY `chat_ibfk_2` (`receiver_id`),
  CONSTRAINT `chat_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `chat_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat`
--

LOCK TABLES `chat` WRITE;
/*!40000 ALTER TABLE `chat` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `chat` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `chatbot_responses`
--

DROP TABLE IF EXISTS `chatbot_responses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `chatbot_responses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `keyword` varchar(255) NOT NULL,
  `response` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `confidence_score` decimal(3,2) DEFAULT 0.00,
  `usage_count` int(11) DEFAULT 0,
  `helpful_count` int(11) DEFAULT 0,
  `not_helpful_count` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chatbot_responses`
--

LOCK TABLES `chatbot_responses` WRITE;
/*!40000 ALTER TABLE `chatbot_responses` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `chatbot_responses` VALUES
(1,'halo|hai|hello|hi','Halo! Selamat datang di Customer Service THRIFTY. Ada yang bisa saya bantu? 😊','greeting',0.95,0,0,0,'active','2025-12-28 02:02:11',NULL),
(2,'terima kasih|thank you|thanks','Sama-sama! Senang bisa membantu. Jika ada pertanyaan lain, jangan ragu untuk bertanya ya! 😊','closing',0.95,0,0,0,'active','2025-12-28 02:02:11',NULL),
(3,'pelacakan|tracking|lacak pesanan|cek resi','Untuk melacak pesanan, Anda bisa:\n1. Buka menu \"Pesanan Saya\"\n2. Klik pesanan yang ingin dilacak\n3. Lihat nomor resi dan status pengiriman\n\nAtau klik layanan \"Pelacakan Pesanan\" untuk bantuan lebih lanjut.','tracking',0.90,0,0,0,'active','2025-12-28 02:02:11',NULL),
(4,'refund|pengembalian dana|kembalikan uang','Proses refund membutuhkan 3-7 hari kerja setelah disetujui. Untuk mengajukan refund:\n1. Pilih layanan \"Pengembalian Dana\"\n2. Isi form dengan lengkap\n3. Upload bukti jika diperlukan\n\nTim kami akan segera memproses permintaan Anda.','refund',0.90,0,0,0,'active','2025-12-28 02:02:11',NULL),
(5,'barang rusak|produk cacat|tidak sesuai','Mohon maaf atas ketidaknyamanannya. Untuk komplain barang:\n1. Pilih layanan \"Komplain Barang\"\n2. Upload foto/video bukti kerusakan\n3. Jelaskan detail masalahnya\n\nTim kami akan merespons dalam 1x24 jam.','komplain',0.88,0,0,0,'active','2025-12-28 02:02:11',NULL),
(6,'lupa password|reset password|ganti password','Untuk reset password:\n1. Klik \"Lupa Password\" di halaman login\n2. Masukkan email terdaftar\n3. Cek inbox untuk link reset\n\nJika tidak menerima email, pilih layanan \"Pemulihan Akun\".','akun',0.92,0,0,0,'active','2025-12-28 02:02:11',NULL),
(7,'paylater|cicilan|kredit','PayLater memungkinkan Anda belanja dengan cicilan 0%:\n1. Aktifkan di menu \"Dompet Digital\"\n2. Verifikasi identitas (KTP)\n3. Tunggu persetujuan (1-3 hari)\n\nLimit PayLater berdasarkan credit scoring Anda.','paylater',0.85,0,0,0,'active','2025-12-28 02:02:11',NULL);
/*!40000 ALTER TABLE `chatbot_responses` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `cs_agents`
--

DROP TABLE IF EXISTS `cs_agents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cs_agents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','break') DEFAULT 'active',
  `rating_avg` decimal(3,2) DEFAULT 0.00,
  `total_handled` int(11) DEFAULT 0,
  `specialization` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cs_agents`
--

LOCK TABLES `cs_agents` WRITE;
/*!40000 ALTER TABLE `cs_agents` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `cs_agents` VALUES
(1,'Andi Pratama','andi.cs@thrifty.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','081234567890',NULL,'active',0.00,0,'Pembayaran & Refund','2025-12-28 02:02:11',NULL),
(2,'Siti Nurhaliza','siti.cs@thrifty.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','081234567891',NULL,'active',0.00,0,'Pelacakan & Pengiriman','2025-12-28 02:02:11',NULL),
(3,'Budi Santoso','budi.cs@thrifty.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','081234567892',NULL,'active',0.00,0,'Keamanan Akun','2025-12-28 02:02:11',NULL),
(4,'Dewi Lestari','dewi.cs@thrifty.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','081234567893',NULL,'active',0.00,0,'Mediasi & Sengketa','2025-12-28 02:02:11',NULL),
(5,'Rudi Hartono','rudi.cs@thrifty.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','081234567894',NULL,'active',0.00,0,'Komplain Produk','2025-12-28 02:02:11',NULL);
/*!40000 ALTER TABLE `cs_agents` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `cs_categories`
--

DROP TABLE IF EXISTS `cs_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cs_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `priority_default` enum('rendah','sedang','tinggi') DEFAULT 'rendah',
  `require_upload` tinyint(1) DEFAULT 0,
  `response_time_hours` int(11) DEFAULT 24,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cs_categories`
--

LOCK TABLES `cs_categories` WRITE;
/*!40000 ALTER TABLE `cs_categories` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `cs_categories` VALUES
(1,'tracking','Pelacakan Pesanan','Membantu cek posisi paket yang kendala atau berhenti','fa-truck','rendah',0,24,'active','2025-12-28 02:02:11'),
(2,'refund','Pengembalian Dana','Mengurus proses balik uang jika transaksi batal','fa-undo-alt','rendah',1,48,'active','2025-12-28 02:02:11'),
(3,'komplain','Komplain Barang','Menangani laporan barang rusak, kurang, atau tidak sesuai','fa-exclamation-triangle','tinggi',1,24,'active','2025-12-28 02:02:11'),
(4,'verifikasi','Verifikasi Pembayaran','Membantu jika saldo sudah terpotong tapi status pesanan belum berubah','fa-credit-card','rendah',1,12,'active','2025-12-28 02:02:11'),
(5,'dompet','Dompet Digital & PayLater','Penanganan masalah pada fitur pembayaran internal','fa-wallet','rendah',0,24,'active','2025-12-28 02:02:11'),
(6,'akun','Pemulihan Akun','Membantu login kembali jika lupa sandi atau akun diretas','fa-user-shield','sedang',0,12,'active','2025-12-28 02:02:11'),
(7,'banding','Banding Blokir','Melayani pengajuan keberatan jika akun dibatasi atau dibekukan','fa-ban','sedang',1,72,'active','2025-12-28 02:02:11'),
(8,'mediasi','Penengah Konflik','Menjadi pihak ketiga yang adil jika terjadi perselisihan antara Penjual dan Pembeli','fa-balance-scale','sedang',1,48,'active','2025-12-28 02:02:11'),
(9,'bukti','Pemeriksa Bukti','Meninjau bukti (seperti video unboxing) untuk menentukan siapa yang berhak memenangkan klaim','fa-file-video','tinggi',1,24,'active','2025-12-28 02:02:11'),
(10,'livechat','Live Chat Support','Komunikasi langsung dengan agen CS untuk bantuan real-time','fa-comments','rendah',0,1,'active','2025-12-28 02:02:11'),
(11,'general','Pertanyaan Umum','Pertanyaan umum yang tidak masuk kategori spesifik','fa-question-circle','rendah',0,24,'active','2025-12-28 02:02:11');
/*!40000 ALTER TABLE `cs_categories` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `cs_performance`
--

DROP TABLE IF EXISTS `cs_performance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cs_performance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `agent_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `tickets_handled` int(11) DEFAULT 0,
  `tickets_resolved` int(11) DEFAULT 0,
  `avg_response_time` int(11) DEFAULT 0,
  `avg_resolution_time` int(11) DEFAULT 0,
  `customer_satisfaction` decimal(3,2) DEFAULT 0.00,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_agent_date` (`agent_id`,`date`),
  CONSTRAINT `fk_performance_agent` FOREIGN KEY (`agent_id`) REFERENCES `cs_agents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cs_performance`
--

LOCK TABLES `cs_performance` WRITE;
/*!40000 ALTER TABLE `cs_performance` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `cs_performance` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `escrow_history`
--

DROP TABLE IF EXISTS `escrow_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `escrow_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `status_from` enum('pending','held','released','refunded') DEFAULT NULL,
  `status_to` enum('pending','held','released','refunded') DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `escrow_history_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `escrow_history`
--

LOCK TABLES `escrow_history` WRITE;
/*!40000 ALTER TABLE `escrow_history` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `escrow_history` VALUES
(1,2,'pending','held',4500000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-01 09:24:45'),
(2,3,'pending','held',250000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-01 09:35:19'),
(3,4,'pending','held',1500000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-01 09:46:25'),
(4,4,'held','released',1500000.00,'Buyer konfirmasi terima barang, dana dilepas ke seller','2026-01-01 10:08:13'),
(5,5,'pending','held',250000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-01 13:44:10'),
(6,6,'pending','held',75000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-01 22:25:36'),
(7,7,'pending','held',250000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-01 22:32:58'),
(8,7,'held','released',250000.00,'Buyer konfirmasi terima barang, dana dilepas ke seller','2026-01-01 22:37:11'),
(9,8,'pending','held',175000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 02:38:56'),
(10,9,'pending','held',79000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 04:29:47'),
(11,10,'pending','held',6675000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 04:48:46'),
(12,11,'pending','held',70000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 07:34:40'),
(13,11,'held','released',70000.00,'Buyer konfirmasi terima barang, dana dilepas ke seller','2026-01-02 07:35:48'),
(14,12,'pending','held',350000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 09:00:38'),
(15,12,'held','released',350000.00,'Buyer konfirmasi terima barang, dana dilepas ke seller','2026-01-02 09:08:09'),
(16,13,'pending','held',1500000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 09:09:27'),
(17,14,'pending','held',16000000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 09:13:27'),
(18,15,'pending','held',6500000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 09:15:35'),
(19,16,'pending','held',190000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 09:17:20'),
(20,17,'pending','held',650000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 09:19:27'),
(21,17,'held','released',650000.00,'Buyer konfirmasi terima barang, dana dilepas ke seller','2026-01-02 09:24:07'),
(22,16,'held','released',190000.00,'Buyer konfirmasi terima barang, dana dilepas ke seller','2026-01-02 09:25:09'),
(23,14,'held','released',16000000.00,'Buyer konfirmasi terima barang, dana dilepas ke seller','2026-01-02 09:25:13'),
(24,13,'held','released',1500000.00,'Buyer konfirmasi terima barang, dana dilepas ke seller','2026-01-02 09:25:18'),
(25,18,'pending','held',175000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 09:26:45'),
(26,18,'pending','held',79000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 09:26:45'),
(27,19,'pending','held',4500000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 09:28:19'),
(28,20,'pending','held',450000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-02 12:15:25'),
(29,21,'pending','held',75000.00,'Pembayaran diterima, dana ditahan di escrow','2026-01-03 10:37:57');
/*!40000 ALTER TABLE `escrow_history` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `escrow_log`
--

DROP TABLE IF EXISTS `escrow_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `escrow_log` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`log_id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `escrow_log`
--

LOCK TABLES `escrow_log` WRITE;
/*!40000 ALTER TABLE `escrow_log` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `escrow_log` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `faq_articles`
--

DROP TABLE IF EXISTS `faq_articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `faq_articles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kategori` varchar(100) NOT NULL,
  `pertanyaan` varchar(255) NOT NULL,
  `jawaban` text NOT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `helpful_count` int(11) DEFAULT 0,
  `not_helpful_count` int(11) DEFAULT 0,
  `status` enum('published','draft','archived') DEFAULT 'published',
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faq_articles`
--

LOCK TABLES `faq_articles` WRITE;
/*!40000 ALTER TABLE `faq_articles` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `faq_articles` VALUES
(1,'Pelacakan','Bagaimana cara melacak pesanan saya?','Anda dapat melacak pesanan melalui menu \"Pesanan Saya\" di beranda, atau pilih layanan \"Pelacakan Pesanan\" di halaman Customer Service. Masukkan nomor pesanan Anda untuk melihat status terkini.','tracking,pesanan,pengiriman',0,0,0,'published',NULL,'2025-12-28 02:02:11',NULL),
(2,'Pembayaran','Berapa lama proses refund?','Proses refund biasanya memakan waktu 3-7 hari kerja setelah pengajuan disetujui oleh tim CS. Dana akan dikembalikan ke metode pembayaran yang Anda gunakan saat transaksi.','refund,pembayaran,pengembalian',0,0,0,'published',NULL,'2025-12-28 02:02:11',NULL),
(3,'Komplain','Bagaimana jika barang yang diterima rusak?','Segera laporkan melalui layanan \"Komplain Barang\". Sertakan foto/video bukti kerusakan. Tim CS akan memproses klaim Anda dalam 1x24 jam.','komplain,rusak,klaim',0,0,0,'published',NULL,'2025-12-28 02:02:11',NULL),
(4,'Akun','Bagaimana cara mengubah password?','Buka menu Profil > Pengaturan Akun > Ubah Password. Jika lupa password, gunakan fitur \"Lupa Password\" di halaman login atau hubungi layanan \"Pemulihan Akun\".','password,akun,keamanan',0,0,0,'published',NULL,'2025-12-28 02:02:11',NULL),
(5,'PayLater','Bagaimana cara menggunakan PayLater?','Aktifkan fitur PayLater di menu Dompet Digital. Verifikasi identitas Anda dan tunggu persetujuan. Setelah disetujui, Anda dapat berbelanja dengan pembayaran di kemudian hari.','paylater,dompet,cicilan',0,0,0,'published',NULL,'2025-12-28 02:02:11',NULL),
(6,'Pengiriman','Kenapa paket saya belum sampai?','Paket mungkin tertunda karena cuaca, volume tinggi, atau kendala logistik. Cek tracking terlebih dahulu. Jika sudah lewat estimasi 3 hari, hubungi CS melalui layanan Pelacakan Pesanan.','paket,pengiriman,terlambat',0,0,0,'published',NULL,'2025-12-28 02:02:11',NULL),
(7,'Pembayaran','Apa saja metode pembayaran yang tersedia?','Kami menerima: Transfer Bank (BCA, Mandiri, BNI, BRI), E-Wallet (GoPay, OVO, DANA, ShopeePay), Kartu Kredit/Debit, dan PayLater (cicilan 0%).','pembayaran,metode,bank',0,0,0,'published',NULL,'2025-12-28 02:02:11',NULL),
(8,'Akun','Bagaimana cara mengganti nomor HP?','Masuk ke Profil > Pengaturan Akun > Ubah Nomor HP. Anda perlu verifikasi OTP di nomor lama dan nomor baru untuk keamanan.','nomor,hp,telepon,ganti',0,0,0,'published',NULL,'2025-12-28 02:02:11',NULL);
/*!40000 ALTER TABLE `faq_articles` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `laporan`
--

DROP TABLE IF EXISTS `laporan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `laporan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `jenis_laporan` varchar(50) NOT NULL,
  `detail_laporan` text NOT NULL,
  `status` enum('pending','diproses','selesai') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `laporan`
--

LOCK TABLES `laporan` WRITE;
/*!40000 ALTER TABLE `laporan` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `laporan` VALUES
(1,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:24'),
(2,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:25'),
(3,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:25'),
(4,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:25'),
(5,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:26'),
(6,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:27'),
(7,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:28'),
(8,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:28'),
(9,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:28'),
(10,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:28'),
(11,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:28'),
(12,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:57'),
(13,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:57'),
(14,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:57'),
(15,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:54:57'),
(16,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:55:08'),
(17,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:55:08'),
(18,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:55:08'),
(19,4,'Farid FH','faizalparid8@gmail.com','produk','[p]]p[','selesai','2025-12-24 08:55:08'),
(20,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:57:06'),
(21,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:57:07'),
(22,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:57:07'),
(23,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:57:08'),
(24,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:57:56'),
(25,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:57:56'),
(26,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:57:56'),
(27,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:57:58'),
(28,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:57:59'),
(29,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:58:00'),
(30,4,'Farid FH','faizalparid8@gmail.com','penjual','p\'o/.','selesai','2025-12-24 08:58:00'),
(31,7,'donn3','use@gmail.com','penjual','gggg','selesai','2025-12-24 09:03:16'),
(32,7,'donn3','use@gmail.com','penjual','gggg','selesai','2025-12-24 09:03:19'),
(33,7,'donn3','use@gmail.com','produk',']][[]','selesai','2025-12-24 09:11:47'),
(34,3,'farid','faizalparid8@gmail.com','penjual',' h hgv','selesai','2025-12-27 09:39:27'),
(35,3,'farid','faizalparid8@gmail.com','penipuan','sftgserf','selesai','2025-12-27 10:09:06'),
(36,3,'farid','faizalparid8@gmail.com','penipuan','fcurd6tgdru6t','selesai','2025-12-27 10:15:45'),
(37,3,'farid','faizalparid8@gmail.com','penjual','waerqaR','selesai','2025-12-27 10:46:30'),
(38,3,'farid','faizalparid8@gmail.com','penipuan',' hjnmcjhfgd ','selesai','2025-12-27 11:52:01'),
(39,3,'farid','faizalparid8@gmail.com','konten','trdfcg djt','selesai','2025-12-27 12:54:11'),
(40,4,'PRD','prd@gmail.com','penjual','waef','selesai','2025-12-27 16:06:31'),
(41,3,'farid','faizalparid8@gmail.com','penipuan',']=','selesai','2025-12-27 17:17:05'),
(42,3,'farid','faizalparid8@gmail.com','penipuan','rsrfg','selesai','2025-12-27 17:18:24'),
(43,3,'farid','faizalparid8@gmail.com','penipuan','erwqawwf','selesai','2025-12-27 17:54:35'),
(44,3,'farid','faizalparid8@gmail.com','penipuan','erwqawwf','selesai','2025-12-27 17:54:45'),
(45,3,'farid','faizalparid8@gmail.com','penipuan','erwqawwf','selesai','2025-12-27 17:54:46'),
(46,3,'farid','faizalparid8@gmail.com','penipuan','erwqawwf','selesai','2025-12-27 17:54:46'),
(47,3,'farid','faizalparid8@gmail.com','penipuan','erwqawwf','selesai','2025-12-27 17:54:47'),
(48,3,'farid','faizalparid8@gmail.com','penjual','tgfx j','selesai','2025-12-27 17:57:30'),
(49,3,'farid','faizalparid8@gmail.com','penjual','sedzge','selesai','2025-12-27 18:00:50'),
(50,4,'PRD','prd@gmail.com','produk',' vbn dfghxchf','selesai','2025-12-27 18:25:40'),
(51,6,'doni','doni@gmail.com','konten','adwpka','pending','2025-12-28 10:34:42'),
(52,6,'doni','doni@gmail.com','penjual','mmnn','pending','2025-12-28 10:55:04'),
(53,8,'test','test@gmail.com','bug','test','pending','2025-12-30 10:50:44'),
(54,11,'blunt','blunt@thriftid.com','bug','order id keliatan oleh user saat melakukan checkout','diproses','2026-01-02 08:01:22');
/*!40000 ALTER TABLE `laporan` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `live_chat_messages`
--

DROP TABLE IF EXISTS `live_chat_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `live_chat_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `sender_name` varchar(100) NOT NULL,
  `sender_type` enum('user','admin') DEFAULT 'user',
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `live_chat_messages`
--

LOCK TABLES `live_chat_messages` WRITE;
/*!40000 ALTER TABLE `live_chat_messages` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `live_chat_messages` VALUES
(1,11,'blunt','user','wo',0,'2026-01-02 08:33:15');
/*!40000 ALTER TABLE `live_chat_messages` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `notifikasi`
--

DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `tipe` enum('cs_reply','order','system','laporan') DEFAULT 'system',
  `status` enum('unread','read') DEFAULT 'unread',
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=203 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasi`
--

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `notifikasi` VALUES
(25,6,'Halo aufa, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 03:23:38',NULL),
(26,6,'Balasan CS: kami akan berusaha memperbnaiki nya agar terlihat lebih menarik','system','read',NULL,'2025-12-24 03:34:18',NULL),
(27,0,'Balasan CS: kami akan berusaha memperbnaiki nya agar terlihat lebih menarik','system','unread',NULL,'2025-12-24 03:37:02',NULL),
(28,0,'Balasan CS: kami akan berusaha memperbnaiki nya agar terlihat lebih menarik','system','unread',NULL,'2025-12-24 03:42:40',NULL),
(29,6,'Halo aufa, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 03:43:59',NULL),
(30,0,'Admin: kami akan berusaha memperbnaiki nya agar terlihat lebih menarik','system','unread',NULL,'2025-12-24 03:54:00',NULL),
(31,6,'Halo aufa, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 04:01:38',NULL),
(32,0,'Balasan CS: OKE','system','unread',NULL,'2025-12-24 04:01:49',NULL),
(33,0,'Balasan CS: OKE','system','unread',NULL,'2025-12-24 04:04:19',NULL),
(34,0,'Admin: OKE','system','unread',NULL,'2025-12-24 04:10:55',NULL),
(35,0,'Admin: OKE','system','unread',NULL,'2025-12-24 04:11:47',NULL),
(36,0,'Anda mendapat balasan dari Admin','system','unread',NULL,'2025-12-24 04:13:50',NULL),
(37,0,'Anda mendapat balasan dari Admin','system','unread',NULL,'2025-12-24 08:01:49',NULL),
(38,6,'Halo aufa, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:07:11',NULL),
(39,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:10:18',NULL),
(40,1,'Admin: Selamat datang di THRIFTY! Terima kasih telah bergabung.','system','unread',NULL,'2025-12-24 08:16:05',NULL),
(41,1,'Admin: Jangan lupa untuk melengkapi profil Anda agar pengalaman berbelanja lebih baik.','system','unread',NULL,'2025-12-24 08:16:05',NULL),
(42,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:19:14',NULL),
(43,0,'Pesan baru dari Admin: l[p;\\]','system','unread',NULL,'2025-12-24 08:31:09',NULL),
(44,0,'Pesan baru dari Admin: [p\\p[','system','unread',NULL,'2025-12-24 08:31:25',NULL),
(45,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:31:57',NULL),
(46,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:03',NULL),
(47,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:09',NULL),
(48,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:15',NULL),
(49,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:21',NULL),
(50,4,'Pesan baru dari Admin: ya','system','read',NULL,'2025-12-24 08:32:26',NULL),
(51,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:27',NULL),
(52,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:32',NULL),
(53,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:37',NULL),
(54,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:42',NULL),
(55,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:48',NULL),
(56,4,'Pesan baru dari Admin: l[p;\\]','system','read',NULL,'2025-12-24 08:32:50',NULL),
(57,4,'Pesan baru dari Admin: yayaya','system','read',NULL,'2025-12-24 08:32:52',NULL),
(58,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:54',NULL),
(59,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:32:59',NULL),
(60,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:33:05',NULL),
(61,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:33:11',NULL),
(62,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:33:17',NULL),
(63,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:33:23',NULL),
(64,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:33:28',NULL),
(65,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:33:33',NULL),
(66,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:33:38',NULL),
(67,4,'Pesan baru dari Admin: yoiii','system','read',NULL,'2025-12-24 08:33:42',NULL),
(68,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:33:44',NULL),
(69,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:33:56',NULL),
(70,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:34:01',NULL),
(71,4,'Pesan baru dari Admin: yayaya','system','read',NULL,'2025-12-24 08:34:21',NULL),
(72,4,'Pesan baru dari Admin: OKE','system','read',NULL,'2025-12-24 08:34:32',NULL),
(73,4,'Pesan baru dari Admin: OKE','system','read',NULL,'2025-12-24 08:37:00',NULL),
(74,4,'Pesan baru dari Admin: kami akan berusaha memperbnaiki nya agar terlihat ...','system','read',NULL,'2025-12-24 08:42:45',NULL),
(75,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:43:16',NULL),
(76,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:43:19',NULL),
(77,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:43:22',NULL),
(78,4,'Pesan baru dari Admin: yayaya','system','read',NULL,'2025-12-24 08:43:34',NULL),
(79,4,'Halo Farid FH, pesan Anda telah kami terima. Kami akan segera menghubungi Anda melalui email.','system','read',NULL,'2025-12-24 08:43:58',NULL),
(80,4,'Pesan baru dari Admin: OKE','system','read',NULL,'2025-12-24 08:44:05',NULL),
(81,4,'Pesan baru dari Admin: OKE','system','read',NULL,'2025-12-24 08:55:21',NULL),
(82,4,'Pesan baru dari Admin: OKE','system','read',NULL,'2025-12-24 08:58:57',NULL),
(83,4,'Pesan baru dari Admin: yayaya','system','read',NULL,'2025-12-24 09:19:17',NULL),
(84,4,'Pesan baru dari Admin: OKE','system','read',NULL,'2025-12-26 12:49:36',NULL),
(85,3,'Laporan Anda mengenai \'penipuan\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:12:41',NULL),
(86,3,'Laporan Anda mengenai \'penjual\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:12:46',NULL),
(87,4,'Laporan Anda mengenai \'penjual\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:13:15',NULL),
(88,4,'Laporan Anda mengenai \'penjual\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:13:19',NULL),
(89,4,'Laporan Anda mengenai \'penjual\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:13:24',NULL),
(90,4,'Laporan Anda mengenai \'penjual\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:13:27',NULL),
(91,4,'Laporan Anda mengenai \'penjual\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:13:32',NULL),
(92,3,'Laporan Anda mengenai \'penipuan\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:16:03',NULL),
(93,4,'📩 Balasan baru dari Customer Service: rastgeast','system','read',NULL,'2025-12-27 10:45:32',NULL),
(94,4,'📩 Balasan baru dari Customer Service: qwerwqa','system','read',NULL,'2025-12-27 10:45:38',NULL),
(95,3,'Laporan Anda mengenai \'penjual\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:46:40',NULL),
(96,4,'Laporan Anda mengenai \'penjual\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:54:15',NULL),
(97,4,'Laporan Anda mengenai \'produk\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:54:20',NULL),
(98,4,'Laporan Anda mengenai \'produk\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:54:24',NULL),
(99,4,'Laporan Anda mengenai \'produk\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 10:54:27',NULL),
(100,3,'Laporan Anda mengenai \'penipuan\' telah ditanggapi dan diselesaikan. Terima kasih atas laporan Anda!','system','read',NULL,'2025-12-27 11:52:46',NULL),
(101,4,'🚨 Laporan Anda (ID: #12) telah selesai ditangani. Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 12:37:12',NULL),
(102,4,'🚨 Laporan Anda (ID: #19) telah selesai ditangani. Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 12:37:17',NULL),
(103,3,'🚨 Laporan Anda (ID: #39) telah selesai ditangani. Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 12:54:31',NULL),
(104,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: esrdzgd Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 16:05:06',NULL),
(105,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: terimakasih atas laporannya,akan kami tindak lanjuti lebih lanjut Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 16:05:52',NULL),
(106,4,'✅ Laporan Anda tentang \'penjual\' telah selesai ditangani. Keterangan: sdfe Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 16:06:49',NULL),
(107,3,'✅ Laporan Anda tentang \'penipuan\' telah selesai ditangani. Keterangan: ewasfg Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:17:20',NULL),
(108,3,'✅ Laporan Anda tentang \'penipuan\' telah selesai ditangani. Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:32:08',NULL),
(109,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: p[;\r\n Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:32:28',NULL),
(110,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: klp[ Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:32:37',NULL),
(111,4,'⏳ Laporan Anda tentang \'produk\' sedang menunggu peninjauan. Keterangan: kjp[','system','read',NULL,'2025-12-27 17:32:47',NULL),
(112,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: p[ Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:32:52',NULL),
(113,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: iuhgoh Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:33:06',NULL),
(114,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: gho Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:33:12',NULL),
(115,4,'⏳ Laporan Anda tentang \'produk\' sedang menunggu peninjauan. Keterangan: weqf','system','read',NULL,'2025-12-27 17:52:57',NULL),
(116,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: 9yui Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:53:03',NULL),
(117,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: ghkj Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:53:11',NULL),
(118,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: jblk Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:53:17',NULL),
(119,3,'✅ Laporan Anda tentang \'penipuan\' telah selesai ditangani. Keterangan: fgjf Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:55:28',NULL),
(120,3,'✅ Laporan Anda tentang \'penipuan\' telah selesai ditangani. Keterangan: b Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:55:34',NULL),
(121,3,'✅ Laporan Anda tentang \'penipuan\' telah selesai ditangani. Keterangan: hgvj Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:55:39',NULL),
(122,3,'✅ Laporan Anda tentang \'penipuan\' telah selesai ditangani. Keterangan: cfgjfc Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:55:46',NULL),
(123,3,'✅ Laporan Anda tentang \'penipuan\' telah selesai ditangani. Keterangan: ghv k gk Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:55:56',NULL),
(124,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: cvhjkjc kvf Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:56:02',NULL),
(125,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: gvkk Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:56:07',NULL),
(126,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: ckgfyuj Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:56:13',NULL),
(127,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: cgjhc Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 17:56:20',NULL),
(128,3,'Laporan Anda tentang \\\'penjual\\\' telah kami terima dan sedang ditinjau oleh tim kami.','system','read',NULL,'2025-12-27 18:00:50',NULL),
(129,4,'Laporan Anda tentang \\\'produk\\\' telah kami terima dan sedang ditinjau oleh tim kami.','system','read',NULL,'2025-12-27 18:25:40',NULL),
(130,4,'✅ Laporan Anda tentang \'produk\' telah selesai ditangani. Keterangan: bhjol Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 18:25:54',NULL),
(131,3,'✅ Laporan Anda tentang \'penjual\' telah selesai ditangani. Keterangan: jbno Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 18:26:03',NULL),
(132,3,'✅ Laporan Anda tentang \'penjual\' telah selesai ditangani. Keterangan: hjl Terima kasih atas laporannya!','system','read',NULL,'2025-12-27 18:26:08',NULL),
(133,3,'Tiket #1 telah dibuat. Kategori: Live Chat Support. Kami akan segera menangani permintaan Anda.','system','unread',NULL,'2025-12-27 19:31:43',NULL),
(134,4,'Tiket #2 telah dibuat. Kategori: Pertanyaan Umum. Kami akan segera menangani permintaan Anda.','system','read',NULL,'2025-12-28 03:14:51',NULL),
(135,4,'✅ Tiket #2 Anda tentang \'Pertanyaan Umum\' telah diselesaikan. Keterangan: wawfa Terima kasih telah menghubungi Customer Service THRIFTY!','system','read',NULL,'2025-12-28 03:38:29',NULL),
(136,3,'✅ Tiket #1 Anda tentang \'Live Chat Support\' telah diselesaikan. Keterangan: aSFas Terima kasih telah menghubungi Customer Service THRIFTY!','system','unread',NULL,'2025-12-28 03:38:38',NULL),
(137,4,'💬 Balasan dari Admin untuk Tiket #2: drhf','system','read',NULL,'2025-12-28 03:38:44',NULL),
(138,4,'Tiket #3 telah dibuat. Kategori: Live Chat Support. Kami akan segera menangani permintaan Anda.','system','read',NULL,'2025-12-28 03:43:21',NULL),
(139,4,'🔄 Tiket #2 Anda tentang \'Pertanyaan Umum\' sedang dalam proses penanganan.','system','read',NULL,'2025-12-28 03:47:03',NULL),
(140,4,'✅ Tiket #2 Anda tentang \'Pertanyaan Umum\' telah diselesaikan. Terima kasih telah menghubungi Customer Service THRIFTY!','system','read',NULL,'2025-12-28 03:47:21',NULL),
(141,4,'💬 Balasan dari Admin untuk Tiket #2: easfsdeztdzsx','system','read',NULL,'2025-12-28 03:47:34',NULL),
(142,4,'Tiket #4 telah dibuat. Kategori: Live Chat Support. Kami akan segera menangani permintaan Anda.','system','read',NULL,'2025-12-28 03:47:43',NULL),
(143,4,'Tiket #5 telah dibuat. Kategori: Live Chat Support. Kami akan segera menangani permintaan Anda.','system','read',NULL,'2025-12-28 03:47:55',NULL),
(144,4,'Tiket #6 telah dibuat. Kategori: Pertanyaan Umum. Kami akan segera menangani permintaan Anda.','system','read',NULL,'2025-12-28 04:38:53',NULL),
(145,4,'Balasan dari Admin untuk Tiket #6: hfgchjgfcjchjdfhfgjn','system','read',NULL,'2025-12-28 04:39:08',NULL),
(146,4,'Tiket #6 Anda tentang \"Pertanyaan Umum\" telah diselesaikan. Keterangan: vdxcfhdhdfhdf Terima kasih telah menghubungi Customer Service THRIFTY!','system','read',NULL,'2025-12-28 04:39:27',NULL),
(147,4,'Tiket #7 telah dibuat. Kategori: Pertanyaan Umum. Kami akan segera menangani permintaan Anda.','system','read',NULL,'2025-12-28 04:39:33',NULL),
(148,4,'Tiket #7 Anda tentang \"Pertanyaan Umum\" telah diselesaikan. Keterangan: sadasd Terima kasih telah menghubungi Customer Service THRIFTY!','system','read',NULL,'2025-12-28 04:39:51',NULL),
(149,4,'Tiket #8 telah dibuat. Kategori: Live Chat Support. Kami akan segera menangani permintaan Anda.','system','read',NULL,'2025-12-28 04:46:48',NULL),
(150,4,'Balasan dari Admin untuk Tiket #7: xzfzs','system','read',NULL,'2025-12-28 04:46:56',NULL),
(151,4,'Tiket #8 Anda tentang \"Live Chat Support\" telah diselesaikan. Terima kasih telah menghubungi Customer Service THRIFTY!','system','read',NULL,'2025-12-28 04:47:22',NULL),
(152,4,'Pesan baru dari Admin: iioy','system','read',NULL,'2025-12-28 07:16:19',NULL),
(153,4,'Pesan baru dari Admin: fgg','system','read',NULL,'2025-12-28 07:17:49',NULL),
(154,4,'Pesan baru dari Admin: ya','system','read',NULL,'2025-12-28 07:19:32',NULL),
(155,6,'Laporan Anda tentang \\\'penjual\\\' telah kami terima dan sedang ditinjau oleh tim kami.','system','read',NULL,'2025-12-28 10:55:04',NULL),
(156,8,'Laporan Anda tentang \\\'bug\\\' telah kami terima dan sedang ditinjau oleh tim kami.','system','read',NULL,'2025-12-30 10:50:44',NULL),
(157,8,'Tiket #9 telah dibuat. Kategori: Verifikasi Pembayaran. Kami akan segera menangani permintaan Anda.','system','read',NULL,'2025-12-30 14:31:09',NULL),
(158,6,'🎉 Produk Anda (Vlone T-Shirt) telah dibeli! Order #4 menunggu pengiriman. Dana Rp 1.500.000 telah ditahan di Escrow.','system','read',NULL,'2026-01-01 09:46:25',NULL),
(159,9,'Pesanan #4 telah dikirim! Nomor resi: poipoi98. Konfirmasi penerimaan setelah barang tiba.','system','read',NULL,'2026-01-01 10:06:34',NULL),
(160,6,'✅ Dana dari pesanan #4 telah dilepas! Pembeli telah konfirmasi terima barang.','system','read',NULL,'2026-01-01 10:08:13',NULL),
(161,9,'🎉 Produk Anda (kursi) telah dibeli! Order #5 menunggu pengiriman. Dana Rp 250.000 telah ditahan di Escrow.','system','read',NULL,'2026-01-01 13:44:10',NULL),
(162,6,'Produk Anda (helm) telah dibeli! Order #6 menunggu pengiriman. Dana Rp 75.000 telah ditahan di Escrow.','system','unread',NULL,'2026-01-01 22:25:36',NULL),
(163,9,'Produk Anda (kursi gaming) telah dibeli! Order #7 menunggu pengiriman. Dana Rp 250.000 telah ditahan di Escrow.','system','read',NULL,'2026-01-01 22:32:58',NULL),
(164,10,'Pesanan #7 telah dikirim! Nomor resi: opsional. Konfirmasi penerimaan setelah barang tiba.','system','read',NULL,'2026-01-01 22:36:48',NULL),
(165,9,'✅ Dana dari pesanan #7 telah dilepas! Pembeli telah konfirmasi terima barang.','system','read',NULL,'2026-01-01 22:37:11',NULL),
(166,9,'Produk Anda (Anita maxwynn pink hat) telah dibeli! Order #8 menunggu pengiriman. Dana Rp 175.000 telah ditahan di Escrow.','system','read',NULL,'2026-01-02 02:38:56',NULL),
(167,9,'Produk Anda (kompor) telah dibeli! Order #9 menunggu pengiriman. Dana Rp 79.000 telah ditahan di Escrow.','system','read',NULL,'2026-01-02 04:29:47',NULL),
(168,9,'ℹ️ Pembeli telah membatalkan pesanan. Produk Anda telah dikembalikan ke status aktif dan dapat dijual kembali.','system','read',NULL,'2026-01-02 04:46:33',NULL),
(169,10,'✅ Pesanan berhasil dibatalkan. Produk telah dikembalikan ke toko penjual.','system','read',NULL,'2026-01-02 04:46:33',NULL),
(170,9,'ℹ️ Pembeli telah membatalkan pesanan. Produk Anda telah dikembalikan ke status aktif dan dapat dijual kembali.','system','read',NULL,'2026-01-02 04:46:55',NULL),
(171,10,'✅ Pesanan berhasil dibatalkan. Produk telah dikembalikan ke toko penjual.','system','read',NULL,'2026-01-02 04:46:55',NULL),
(172,9,'Produk Anda (Anita maxwynn pink hat, asus vbook) telah dibeli! Order #10 menunggu pengiriman. Dana Rp 6.675.000 telah ditahan di Escrow.','system','read',NULL,'2026-01-02 04:48:46',NULL),
(173,9,'ℹ️ Pembeli telah membatalkan pesanan. Produk Anda telah dikembalikan ke status aktif dan dapat dijual kembali.','system','read',NULL,'2026-01-02 04:49:00',NULL),
(174,10,'✅ Pesanan berhasil dibatalkan. Produk telah dikembalikan ke toko penjual.','system','read',NULL,'2026-01-02 04:49:00',NULL),
(175,11,'Produk Anda (dispenser) telah dibeli! Order #11 menunggu pengiriman. Dana Rp 70.000 telah ditahan di Escrow.','system','read',NULL,'2026-01-02 07:34:40',NULL),
(176,10,'Pesanan #11 telah dikirim! Nomor resi: diantar seller. Konfirmasi penerimaan setelah barang tiba.','system','read',NULL,'2026-01-02 07:35:26',NULL),
(177,11,'✅ Dana dari pesanan #11 telah dilepas! Pembeli telah konfirmasi terima barang.','system','read',NULL,'2026-01-02 07:35:48',NULL),
(178,11,'Laporan Anda tentang \\\'bug\\\' telah kami terima dan sedang ditinjau oleh tim kami.','system','read',NULL,'2026-01-02 08:01:22',NULL),
(179,11,'Laporan Anda tentang \"bug\" sedang ditinjau oleh tim kami. Keterangan: segera ditangani\r\n','system','read',NULL,'2026-01-02 08:01:59',NULL),
(180,11,'Tiket #10 telah dibuat. Kategori: Live Chat Support. Kami akan segera menangani permintaan Anda.','system','read',NULL,'2026-01-02 08:28:45',NULL),
(181,11,'🎉 Produk Anda (samsung j2 prime) telah dibeli! Order #12 menunggu pengiriman. Dana Rp 350.000 telah ditahan di Escrow.','order','read',NULL,'2026-01-02 09:00:38',NULL),
(182,12,'Pesanan #12 telah dikirim! Nomor resi: dianter kurir sendiri. Konfirmasi penerimaan setelah barang tiba.','system','read',NULL,'2026-01-02 09:07:55',NULL),
(183,11,'✅ Dana dari pesanan #12 telah dilepas! Pembeli telah konfirmasi terima barang.','system','read',NULL,'2026-01-02 09:08:09',NULL),
(184,11,'🎉 Produk Anda (Kulkas modern) telah dibeli! Order #13 menunggu pengiriman. Dana Rp 1.500.000 telah ditahan di Escrow.','order','read',NULL,'2026-01-02 09:09:27',NULL),
(185,11,'🎉 Produk Anda (Laptop Legion) telah dibeli! Order #14 menunggu pengiriman. Dana Rp 16.000.000 telah ditahan di Escrow.','order','read',NULL,'2026-01-02 09:13:27',NULL),
(186,9,'🎉 Produk Anda (asus vbook) telah dibeli! Order #15 menunggu pengiriman. Dana Rp 6.500.000 telah ditahan di Escrow.','order','read',NULL,'2026-01-02 09:15:35',NULL),
(187,11,'🎉 Produk Anda (controller rexus) telah dibeli! Order #16 menunggu pengiriman. Dana Rp 190.000 telah ditahan di Escrow.','order','read',NULL,'2026-01-02 09:17:20',NULL),
(188,11,'Produk Anda (raf simon backpack) telah dibeli! Order #17 menunggu pengiriman. Dana Rp 650.000 telah ditahan di Escrow.','order','read',NULL,'2026-01-02 09:19:28',NULL),
(189,12,'Pesanan #16 telah dikirim! Nomor resi: asd. Konfirmasi penerimaan setelah barang tiba.','system','read',NULL,'2026-01-02 09:19:57',NULL),
(190,12,'Pesanan #17 telah dikirim! Nomor resi: sadw. Konfirmasi penerimaan setelah barang tiba.','system','read',NULL,'2026-01-02 09:22:12',NULL),
(191,12,'Pesanan #17 telah dikirim! Nomor resi: sadw. Konfirmasi penerimaan setelah barang tiba.','system','read',NULL,'2026-01-02 09:22:41',NULL),
(192,12,'Pesanan #14 telah dikirim! Nomor resi: hj. Konfirmasi penerimaan setelah barang tiba.','system','read',NULL,'2026-01-02 09:23:28',NULL),
(193,12,'Pesanan #13 telah dikirim! Nomor resi: kjj. Konfirmasi penerimaan setelah barang tiba.','system','read',NULL,'2026-01-02 09:23:44',NULL),
(194,11,'✅ Dana dari pesanan #17 telah dilepas! Pembeli telah konfirmasi terima barang.','system','unread',NULL,'2026-01-02 09:24:07',NULL),
(195,11,'Dana dari pesanan #16 telah dilepas! Pembeli telah konfirmasi terima barang.','system','unread',NULL,'2026-01-02 09:25:09',NULL),
(196,11,'Dana dari pesanan #14 telah dilepas! Pembeli telah konfirmasi terima barang.','system','unread',NULL,'2026-01-02 09:25:13',NULL),
(197,11,'Dana dari pesanan #13 telah dilepas! Pembeli telah konfirmasi terima barang.','system','unread',NULL,'2026-01-02 09:25:18',NULL),
(198,9,'Produk Anda (Anita maxwynn pink hat, kompor) telah dibeli! Order #18 menunggu pengiriman. Dana Rp 254.000 telah ditahan di Escrow.','order','read',NULL,'2026-01-02 09:26:45',NULL),
(199,9,'Produk Anda (Anita maxwynn pink hat, kompor) telah dibeli! Order #18 menunggu pengiriman. Dana Rp 254.000 telah ditahan di Escrow.','order','read',NULL,'2026-01-02 09:26:45',NULL),
(200,11,'Produk Anda (xbox series s black) telah dibeli! Order #19 menunggu pengiriman. Dana Rp 4.500.000 telah ditahan di Escrow.','order','unread',NULL,'2026-01-02 09:28:19',NULL),
(201,11,'Produk Anda (Bape Shorts) telah dibeli! Order #20 menunggu pengiriman. Dana Rp 450.000 telah ditahan di Escrow.','order','unread',NULL,'2026-01-02 12:15:25',NULL),
(202,9,'Produk Anda (tas) telah dibeli! Order, menunggu pengiriman. Dana Rp 75.000 telah ditahan di Escrow.','order','read',NULL,'2026-01-03 10:37:57',NULL);
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `qty` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`order_item_id`),
  KEY `order_items_ibfk_1` (`order_id`),
  KEY `order_items_ibfk_2` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `order_items` VALUES
(2,3,7,250000.00,1,'2026-01-01 09:35:19'),
(4,5,7,250000.00,1,'2026-01-01 13:44:10'),
(6,7,7,250000.00,1,'2026-01-01 22:32:58'),
(7,8,9,175000.00,1,'2026-01-02 02:38:56'),
(8,9,11,79000.00,1,'2026-01-02 04:29:47'),
(9,10,9,175000.00,1,'2026-01-02 04:48:46'),
(10,10,10,6500000.00,1,'2026-01-02 04:48:46'),
(11,11,19,70000.00,1,'2026-01-02 07:34:40'),
(12,12,20,350000.00,1,'2026-01-02 09:00:38'),
(13,13,14,1500000.00,1,'2026-01-02 09:09:27'),
(14,14,12,16000000.00,1,'2026-01-02 09:13:27'),
(15,15,10,6500000.00,1,'2026-01-02 09:15:35'),
(16,16,17,190000.00,1,'2026-01-02 09:17:20'),
(17,17,15,650000.00,1,'2026-01-02 09:19:27'),
(18,18,9,175000.00,1,'2026-01-02 09:26:45'),
(19,18,11,79000.00,1,'2026-01-02 09:26:45'),
(20,19,18,4500000.00,1,'2026-01-02 09:28:19'),
(21,20,13,450000.00,1,'2026-01-02 12:15:25'),
(22,21,24,75000.00,1,'2026-01-03 10:37:57');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `buyer_name` varchar(100) DEFAULT NULL,
  `buyer_phone` varchar(30) DEFAULT NULL,
  `buyer_address` text DEFAULT NULL,
  `address_id` int(11) DEFAULT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `address_snapshot` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`address_snapshot`)),
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `escrow_status` varchar(50) DEFAULT NULL,
  `escrow_amount` decimal(10,2) DEFAULT 0.00,
  `shipping_status` varchar(50) DEFAULT NULL,
  `buyer_confirm` tinyint(1) DEFAULT 0,
  `confirm_deadline` datetime DEFAULT NULL,
  `tracking_number` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`order_id`),
  KEY `orders_ibfk_1` (`user_id`),
  KEY `orders_ibfk_2` (`address_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`address_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `orders` VALUES
(2,6,NULL,NULL,NULL,NULL,4500000.00,'pending',NULL,NULL,'2026-01-01 09:24:45','held',4500000.00,'pending',0,'2026-01-08 09:24:45',NULL),
(3,6,NULL,NULL,NULL,NULL,250000.00,'pending',NULL,NULL,'2026-01-01 09:35:19','held',250000.00,'pending',0,'2026-01-08 09:35:19',NULL),
(4,9,NULL,NULL,NULL,NULL,1500000.00,'pending',NULL,NULL,'2026-01-01 09:46:25','released',1500000.00,'delivered',1,'2026-01-08 09:46:25','poipoi98'),
(5,10,NULL,NULL,NULL,NULL,250000.00,'pending',NULL,NULL,'2026-01-01 13:44:10','held',250000.00,'pending',0,'2026-01-08 13:44:10',NULL),
(6,10,NULL,NULL,NULL,NULL,75000.00,'pending',NULL,NULL,'2026-01-01 22:25:36','held',75000.00,'pending',0,'2026-01-08 22:25:36',NULL),
(7,10,NULL,NULL,NULL,NULL,250000.00,'pending',NULL,NULL,'2026-01-01 22:32:58','released',250000.00,'delivered',1,'2026-01-08 22:32:58','opsional'),
(8,10,NULL,NULL,NULL,NULL,175000.00,'pending',NULL,NULL,'2026-01-02 02:38:56','cancelled',175000.00,'cancelled',0,'2026-01-09 02:38:56',NULL),
(9,10,NULL,NULL,NULL,NULL,79000.00,'pending',NULL,NULL,'2026-01-02 04:29:47','cancelled',79000.00,'cancelled',0,'2026-01-09 04:29:47',NULL),
(10,10,NULL,NULL,NULL,NULL,6675000.00,'pending',NULL,NULL,'2026-01-02 04:48:46','cancelled',6675000.00,'cancelled',0,'2026-01-09 04:48:46',NULL),
(11,10,NULL,NULL,NULL,NULL,70000.00,'pending',NULL,NULL,'2026-01-02 07:34:40','released',70000.00,'delivered',1,'2026-01-09 07:34:40','diantar seller'),
(12,12,'eivor','62845236547841','kost gnarira',NULL,350000.00,'pending',NULL,NULL,'2026-01-02 09:00:38','released',350000.00,'delivered',1,'2026-01-09 09:00:38','dianter kurir sendiri'),
(13,12,'eivor','62845236547841','kost gnarira',NULL,1500000.00,'pending',NULL,NULL,'2026-01-02 09:09:27','released',1500000.00,'delivered',1,'2026-01-09 09:09:27','kjj'),
(14,12,'eivor','62845236547841','kost gnarira',NULL,16000000.00,'pending',NULL,NULL,'2026-01-02 09:13:27','released',16000000.00,'delivered',1,'2026-01-09 09:13:27','hj'),
(15,12,'eivor','62845236547841','kost gnarira',NULL,6500000.00,'pending',NULL,NULL,'2026-01-02 09:15:35','held',6500000.00,NULL,0,'2026-01-09 09:15:35',NULL),
(16,12,'eivor','62845236547841','kost gnarira',NULL,190000.00,'pending',NULL,NULL,'2026-01-02 09:17:20','released',190000.00,'delivered',1,'2026-01-09 09:17:20','asd'),
(17,12,'eivor','62845236547841','kost gnarira',NULL,650000.00,'pending',NULL,NULL,'2026-01-02 09:19:27','released',650000.00,'delivered',1,'2026-01-09 09:19:27','sadw'),
(18,12,'eivor','62845236547841','kost gnarira',NULL,254000.00,'pending',NULL,NULL,'2026-01-02 09:26:45','held',254000.00,NULL,0,'2026-01-09 09:26:45',NULL),
(19,12,'eivor','62845236547841','kost gnarira',NULL,4500000.00,'pending',NULL,NULL,'2026-01-02 09:28:19','held',4500000.00,NULL,0,'2026-01-09 09:28:19',NULL),
(20,13,'thrifty','6254524845214','thrifty 1996',NULL,450000.00,'pending',NULL,NULL,'2026-01-02 12:15:25','held',450000.00,NULL,0,'2026-01-09 12:15:25',NULL),
(21,13,'thrifty','6254524845214','thrifty 1996',NULL,75000.00,'pending',NULL,NULL,'2026-01-03 10:37:57','held',75000.00,NULL,0,'2026-01-10 10:37:57',NULL);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `payment`
--

DROP TABLE IF EXISTS `payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `metode_pembayaran` varchar(50) NOT NULL,
  `tanggal_pembayaran` datetime DEFAULT current_timestamp(),
  `jumlah` decimal(12,2) NOT NULL,
  `status_pembayaran` enum('pending','sukses','gagal') DEFAULT 'pending',
  PRIMARY KEY (`payment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment`
--

LOCK TABLES `payment` WRITE;
/*!40000 ALTER TABLE `payment` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `payment` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `pesan_cs`
--

DROP TABLE IF EXISTS `pesan_cs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesan_cs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','read','replied') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesan_cs`
--

LOCK TABLES `pesan_cs` WRITE;
/*!40000 ALTER TABLE `pesan_cs` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `pesan_cs` VALUES
(56,'PRD','prd@gmail.com','l;\'','2025-12-28 07:14:57','pending','2025-12-28 07:14:57',4),
(57,'PRD','prd@gmail.com','aku keren','2025-12-28 07:15:17','replied','2025-12-28 07:15:17',4),
(58,'Admin','admin@thrifty.com','iioy','2025-12-28 07:16:19','read','2025-12-28 07:16:19',4),
(59,'Admin','admin@thrifty.com','fgg','2025-12-28 07:17:49','read','2025-12-28 07:17:49',4),
(60,'PRD','prd@gmail.com','pemai','2025-12-28 07:19:06','replied','2025-12-28 07:19:06',4),
(61,'Admin','admin@thrifty.com','ya','2025-12-28 07:19:32','read','2025-12-28 07:19:32',4);
/*!40000 ALTER TABLE `pesan_cs` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `product` (
  `product_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `kondisi` enum('baru','bekas') NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `tanggal_upload` datetime DEFAULT current_timestamp(),
  `status` enum('aktif','terjual','nonaktif') DEFAULT 'aktif',
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  PRIMARY KEY (`product_id`),
  KEY `product_ibfk_1` (`user_id`),
  KEY `product_ibfk_2` (`category_id`),
  CONSTRAINT `product_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `product_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product`
--

LOCK TABLES `product` WRITE;
/*!40000 ALTER TABLE `product` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `product` VALUES
(2,'legion','baru',18000000.00,'bekas','uploads/1767249327_0_laptop legion.jpg','2026-01-01 06:35:27','terjual',9,1),
(7,'kursi gaming','ada sobeknya',250000.00,'bekas','uploads/1767260072_kursi gaming.jpg','2026-01-01 09:34:32','terjual',9,4),
(9,'Anita maxwynn pink hat','newww',175000.00,'baru','uploads/1767320865_anita_maxwynn_hat.jpg','2026-01-02 02:27:45','terjual',9,2),
(10,'asus vbook','no lecet, pemaakaian 8 bulan',6500000.00,'bekas','uploads/1767320965_asus_vbook.jpg','2026-01-02 02:29:25','terjual',9,1),
(11,'kompor','baru seminggu dipake',79000.00,'bekas','uploads/1767325238_kmpor.jpg','2026-01-02 03:40:38','terjual',9,4),
(12,'Laptop Legion','no minus',16000000.00,'bekas','uploads/1767337968_laptop legion.jpg','2026-01-02 07:12:48','terjual',11,1),
(13,'Bape Shorts','baru',450000.00,'baru','uploads/1767338044_bape_shorts.jpg','2026-01-02 07:14:04','terjual',11,2),
(14,'Kulkas modern','bekas kost 4 tahun',1500000.00,'bekas','uploads/1767338097_kulkas.jpg','2026-01-02 07:14:57','terjual',11,4),
(15,'raf simon backpack','pemakaian sebulan',650000.00,'baru','uploads/1767338171_rafSimons-bp.webp','2026-01-02 07:16:11','terjual',11,2),
(16,'Raf Simons × Eastpak Aw08 Grey Wool Patched  Backpack','baru, no mines',375000.00,'baru','uploads/1767338270_rafsimon08aw.jpg','2026-01-02 07:17:50','aktif',11,2),
(17,'controller rexus','used - 5 minggu',190000.00,'bekas','uploads/1767338359_rexus_controller.webp','2026-01-02 07:19:19','terjual',11,3),
(18,'xbox series s black','open box',4500000.00,'baru','uploads/1767338550_xboxseriesSblack.jpg','2026-01-02 07:22:30','terjual',11,1),
(19,'dispenser','masih bagus',70000.00,'bekas','uploads/1767338716_dispenser1.jpg','2026-01-02 07:25:16','terjual',11,4),
(20,'samsung j2 prime','........',350000.00,'bekas','uploads/1767338839_samsungJ2prime.jpg','2026-01-02 07:27:19','terjual',11,1),
(21,'NIKE Air Jordan 4 Retro SE Black Canvas','C',1900000.00,'bekas','uploads/1767339137_aj4retro.webp','2026-01-02 07:32:17','aktif',11,2),
(22,'Yves Saint Laurent Y For Men Eau de Parfum','sisa 90%',1200000.00,'bekas','uploads/1767340579_ysl ori.jpg','2026-01-02 07:56:19','aktif',11,3),
(23,'Rick Owen Shoe','baru buka, size tidak cocok',10000.00,'baru','uploads/1767434924_rick_owen_shoe.jpg','2026-01-03 10:08:44','aktif',13,2),
(24,'tas','baru',75000.00,'baru','uploads/1767436576_tassss.jpg','2026-01-03 10:36:16','terjual',9,2);
/*!40000 ALTER TABLE `product` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `image_id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`image_id`),
  KEY `idx_product_id` (`product_id`),
  CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `product_images` VALUES
(2,2,'uploads/1767249327_0_laptop legion.jpg',1,0,'2026-01-01 06:35:27');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `report`
--

DROP TABLE IF EXISTS `report`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `report` (
  `report_id` int(11) NOT NULL AUTO_INCREMENT,
  `reporter_id` int(11) NOT NULL,
  `reported_user_id` int(11) NOT NULL,
  `alasan` text NOT NULL,
  `tanggal_lapor` datetime DEFAULT current_timestamp(),
  `status_laporan` enum('pending','diproses','selesai') DEFAULT 'pending',
  PRIMARY KEY (`report_id`),
  KEY `report_ibfk_1` (`reporter_id`),
  KEY `report_ibfk_2` (`reported_user_id`),
  CONSTRAINT `report_ibfk_1` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `report_ibfk_2` FOREIGN KEY (`reported_user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report`
--

LOCK TABLES `report` WRITE;
/*!40000 ALTER TABLE `report` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `report` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `review`
--

DROP TABLE IF EXISTS `review`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `review` (
  `review_id` int(11) NOT NULL AUTO_INCREMENT,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 5),
  `komentar` text DEFAULT NULL,
  `tanggal_review` datetime DEFAULT current_timestamp(),
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`review_id`),
  KEY `review_ibfk_1` (`product_id`),
  KEY `review_ibfk_2` (`user_id`),
  CONSTRAINT `review_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`),
  CONSTRAINT `review_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `review`
--

LOCK TABLES `review` WRITE;
/*!40000 ALTER TABLE `review` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `review` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `tiket_cs`
--

DROP TABLE IF EXISTS `tiket_cs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tiket_cs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `subjek` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `prioritas` enum('rendah','sedang','tinggi') DEFAULT 'rendah',
  `status` enum('pending','progress','resolved','closed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tiket_cs`
--

LOCK TABLES `tiket_cs` WRITE;
/*!40000 ALTER TABLE `tiket_cs` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `tiket_cs` VALUES
(1,3,'farid','faizalparid8@gmail.com','Live Chat Support','paket belum sampai hingga lebih dari 8 hari','kebnapa paketku belum sampai hingga saat ini?','sedang','resolved','2025-12-27 19:31:43','2025-12-28 03:38:38'),
(2,4,'PRD','prd@gmail.com','Pertanyaan Umum','Paket belum sampai setelah 7 hari','fghc zfdgx hnrdrhgfcjf','sedang','resolved','2025-12-28 03:14:51','2025-12-28 03:47:21'),
(6,4,'PRD','prd@gmail.com','Pertanyaan Umum','kenapa barang-barangnya mahakl banget','wssafc sewrdtgsedgrdesesyg','tinggi','resolved','2025-12-28 04:38:53','2025-12-28 04:39:27'),
(7,4,'PRD','prd@gmail.com','Pertanyaan Umum','kenapa barang-barangnya mahakl banget','wssafc sewrdtgsedgrdesesyg','tinggi','resolved','2025-12-28 04:39:33','2025-12-28 04:39:51'),
(8,4,'PRD','prd@gmail.com','Live Chat Support','kenapa barang-barangnya mahakl banget','asfaasfsafsaadwesagfsdfdf','rendah','resolved','2025-12-28 04:46:48','2025-12-28 04:47:22'),
(9,8,'test','test@gmail.com','Verifikasi Pembayaran','testdwaawdad','testwdaaaaaaaaaaaaawaddadadaaw','sedang','pending','2025-12-30 14:31:09','2025-12-30 14:31:09'),
(10,11,'blunt','blunt@thriftid.com','Live Chat Support','paket ga nyampe','paket udh 7 hari ga sampe','tinggi','pending','2026-01-02 08:28:45','2026-01-02 08:28:45');
/*!40000 ALTER TABLE `tiket_cs` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `tiket_cs_balasan`
--

DROP TABLE IF EXISTS `tiket_cs_balasan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tiket_cs_balasan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tiket_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `pengirim` enum('admin','user') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tiket_cs_balasan`
--

LOCK TABLES `tiket_cs_balasan` WRITE;
/*!40000 ALTER TABLE `tiket_cs_balasan` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `tiket_cs_balasan` VALUES
(1,2,4,'drhf','admin','2025-12-28 03:38:44'),
(2,2,4,'easfsdeztdzsx','admin','2025-12-28 03:47:34'),
(3,6,4,'hfgchjgfcjchjdfhfgjn','admin','2025-12-28 04:39:08'),
(4,7,4,'xzfzs','admin','2025-12-28 04:46:56');
/*!40000 ALTER TABLE `tiket_cs_balasan` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `tiket_reply`
--

DROP TABLE IF EXISTS `tiket_reply`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tiket_reply` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tiket_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_type` enum('customer','agent','admin') NOT NULL,
  `pesan` text NOT NULL,
  `file_attachment` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `tiket_reply_ibfk_1` (`tiket_id`),
  CONSTRAINT `tiket_reply_ibfk_1` FOREIGN KEY (`tiket_id`) REFERENCES `tiket_cs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tiket_reply`
--

LOCK TABLES `tiket_reply` WRITE;
/*!40000 ALTER TABLE `tiket_reply` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `tiket_reply` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `transaction`
--

DROP TABLE IF EXISTS `transaction`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaction` (
  `transaction_id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal_transaksi` datetime DEFAULT current_timestamp(),
  `total_harga` decimal(12,2) NOT NULL,
  `status_transaksi` enum('pending','selesai','dibatalkan') DEFAULT 'pending',
  `buyer_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  PRIMARY KEY (`transaction_id`),
  KEY `transaction_ibfk_1` (`buyer_id`),
  KEY `transaction_ibfk_2` (`seller_id`),
  KEY `transaction_ibfk_4` (`product_id`),
  CONSTRAINT `transaction_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `transaction_ibfk_2` FOREIGN KEY (`seller_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `transaction_ibfk_4` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaction`
--

LOCK TABLES `transaction` WRITE;
/*!40000 ALTER TABLE `transaction` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `transaction` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `user_follows`
--

DROP TABLE IF EXISTS `user_follows`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_follows` (
  `follow_id` int(11) NOT NULL AUTO_INCREMENT,
  `follower_id` int(11) NOT NULL COMMENT 'User yang mengikuti',
  `following_id` int(11) NOT NULL COMMENT 'User yang diikuti',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`follow_id`),
  UNIQUE KEY `unique_follow` (`follower_id`,`following_id`),
  KEY `fk_following` (`following_id`),
  CONSTRAINT `fk_follower` FOREIGN KEY (`follower_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_following` FOREIGN KEY (`following_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_follows`
--

LOCK TABLES `user_follows` WRITE;
/*!40000 ALTER TABLE `user_follows` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `user_follows` VALUES
(3,4,3,'2025-12-27 23:55:57'),
(5,3,4,'2025-12-28 00:16:17'),
(11,6,9,'2026-01-01 06:35:57'),
(13,10,11,'2026-01-02 07:59:03');
/*!40000 ALTER TABLE `user_follows` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `user_messages`
--

DROP TABLE IF EXISTS `user_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_messages` (
  `message_id` int(11) NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`message_id`),
  KEY `user_messages_receiver_fk` (`receiver_id`),
  KEY `user_messages_sender_fk` (`sender_id`),
  CONSTRAINT `user_messages_receiver_fk` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `user_messages_sender_fk` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_messages`
--

LOCK TABLES `user_messages` WRITE;
/*!40000 ALTER TABLE `user_messages` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `user_messages` VALUES
(1,4,3,'sedrwf',1,'2025-12-28 00:02:52'),
(2,3,4,'p',1,'2025-12-28 00:04:36'),
(3,3,4,'f',1,'2025-12-28 01:19:48'),
(4,3,4,'dty',1,'2025-12-28 01:26:50'),
(5,4,3,'werwa',1,'2025-12-28 01:27:06'),
(6,4,3,'fsf',0,'2025-12-28 12:25:04');
/*!40000 ALTER TABLE `user_messages` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `foto_profile` varchar(255) DEFAULT NULL,
  `status_verifikasi` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `users` VALUES
(1,'Budi Santoso','user@gmail.com','user123','08123456789','Jl. Malioboro No. 1, Jogja',NULL,0),
(2,'Siti Aminah','siti@gmail.com','user123','08987654321','Jl. Kaliurang KM 5, Jogja',NULL,0),
(3,'farid','faizalparid8@gmail.com','$2y$10$yrZy9Fem5qS0qpckE3JzSOlKvnWecWSofLQSSmuRLINACbfy2kNWu',NULL,NULL,NULL,0),
(4,'PRD','prd@gmail.com','$2y$10$AmvlAVSQsLfDqPMZU5NOMeUNqP1fYY0tTRZph1RWAgjyvZ75Vzru.',NULL,NULL,NULL,0),
(5,'doni','doni@thriftid.com','$2y$10$s/U.t3wScaXNJfYZJ47j7.xTYCkysCWPfmiNPKquibz8sIUvyiqMi',NULL,NULL,NULL,0),
(6,'doni','doni@gmail.com','$2y$10$Nrmfps5Z6u7.UwN1IpSd5Ox5PtD1WmLUl8mL.0j/6ec5TcRVJNcQK','0828451225487','kost ar','uploads/profile/profile_6_1767252079.jpeg',0),
(7,'farid13','farid@gmail.com','$2y$10$oml5Fh9AKoVPDnfOECIb/uX0RLCmgKdVYu0lV5W6B26CGAV6NEmg.','085834582121','kos mesir',NULL,0),
(8,'test','test@gmail.com','$2y$10$VEA98A27AMaEElgXnFDYnuBjmzOM4UEkNfp1TiakSUtu2VlfdoDaO',NULL,NULL,NULL,0),
(9,'test','test@thriftid.com','$2y$10$/lwm1PFgR8mGQNv2..1LCeTltn23J0beSa03KqEsSxdi2Mn7S9RO6','62815272692892','','uploads/profile/profile_9_1767321286.png',0),
(10,'mdoni','mdoni@thriftid.com','$2y$10$5SmKhS8jNt0DmmmimrLBQO/k5XyhRDcU0EGrl5kpr28dmisDJtmm6','','','uploads/profile/profile_10_1767308667.jpg',0),
(11,'blunt','blunt@thriftid.com','$2y$10$GFkuS9tp8ruPCBa4Ub4ExOj1Klb9Ig26Du0JsDpzCrjcZLtj4zboS','6284575421579',NULL,NULL,0),
(12,'thrifty','eivor@gmail.com','$2y$10$1Nht4pMV6OHpJy6Ze/s3yuLTPj1HgTTWVoCmrKX2DNgDjXoA/f87K','62845236547841','kost gnarira','uploads/profile/profile_12_1767346579.jpeg',0),
(13,'thrifty','thrifty@gmail.com','$2y$10$Q.UfzZ50CaA4ifQk/m2mOu2k4v/H2CGmNzTqaJuhvvUG.RUG/BRKC','6254524845214','thrifty 1996',NULL,0),
(14,'donni','muhdoni@gmail.com','$2y$10$QnHJ2q2jeUYUeb.FT7tua.CSyPOkFuPINUG0Pd2sXxq54hLh.0nfW','6284619235491',NULL,NULL,0),
(15,'Alif Zuhair','alifzuhair@gmail.com','$2y$10$nR7Vfynz4XROUW4iktQOwOnPkouA2AP2nMc0vy/F3/LDd3wOF1pfq','6289512345678',NULL,NULL,0);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
commit;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-01-04 12:21:41
