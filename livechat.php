<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo "<script>
        alert('⚠️ Anda harus login terlebih dahulu!');
        window.location='login.php';
    </script>";
    exit();
}

$user_id = intval($_SESSION['user_id']);
$nama_user = $_SESSION['nama'] ?? 'User';
$email_user = $_SESSION['email'] ?? '';

if (!$conn) {
    die("<div style='padding: 20px; background: #f44336; color: white;'>ERROR: Koneksi Database Gagal!</div>");
}

// ✅ BUAT TABEL live_chat_messages JIKA BELUM ADA
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'live_chat_messages'");
if (mysqli_num_rows($check_table) == 0) {
    $create_table = "CREATE TABLE IF NOT EXISTS live_chat_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        sender_name VARCHAR(100) NOT NULL,
        sender_type ENUM('user', 'admin') DEFAULT 'user',
        message TEXT NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user_id (user_id),
        INDEX idx_sender_type (sender_type)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if (!mysqli_query($conn, $create_table)) {
        die("ERROR: Gagal membuat tabel - " . mysqli_error($conn));
    }
}

$notification = "";
$success = false;

// ✅ PROSES KIRIM PESAN - GUNAKAN live_chat_messages
if (isset($_POST['kirim_pesan_user'])) {
    $pesan = trim($_POST['pesan'] ?? '');
    
    if (empty($pesan)) {
        $notification = "<div class='notification error'>
            <i class='fas fa-exclamation-circle'></i> Pesan tidak boleh kosong!
        </div>";
    } else {
        $pesan_escaped = mysqli_real_escape_string($conn, $pesan);
        $nama_escaped = mysqli_real_escape_string($conn, $nama_user);
        
        // ✅ INSERT KE live_chat_messages
        $query = "INSERT INTO live_chat_messages (user_id, sender_name, sender_type, message, is_read, created_at) 
                  VALUES ('$user_id', '$nama_escaped', 'user', '$pesan_escaped', 0, NOW())";
        
        if (mysqli_query($conn, $query)) {
            $insert_id = mysqli_insert_id($conn);
            $success = true;
            
            $notification = "<div class='notification success'>
                <i class='fas fa-check-circle'></i> Pesan berhasil dikirim!
            </div>";
            
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'livechat.php?sent=1';
                }, 1000);
            </script>";
        } else {
            $notification = "<div class='notification error'>
                <i class='fas fa-times-circle'></i> Gagal mengirim pesan!<br>
                <small>" . htmlspecialchars(mysqli_error($conn)) . "</small>
            </div>";
        }
    }
}

// ✅ UPDATE STATUS PESAN ADMIN MENJADI READ
$update_query = "UPDATE live_chat_messages 
                 SET is_read = 1 
                 WHERE user_id = $user_id 
                 AND sender_type = 'admin' 
                 AND is_read = 0";
mysqli_query($conn, $update_query);

// ✅ AMBIL SEMUA PESAN - DARI live_chat_messages
$messages_query = "SELECT * FROM live_chat_messages 
                   WHERE user_id = $user_id 
                   ORDER BY created_at ASC";
$messages_result = mysqli_query($conn, $messages_query);

if (!$messages_result) {
    die("ERROR: " . mysqli_error($conn));
}

$total_messages = mysqli_num_rows($messages_result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Chat - THRIFTY</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 12px;
            font-weight: 600;
            z-index: 9999;
            animation: slideInRight 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            max-width: 400px;
        }

        .notification.success {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
        }

        .notification.error {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
            color: white;
        }

        .notification i {
            margin-right: 8px;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .chat-container {
            max-width: 900px;
            width: 100%;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            height: calc(100vh - 40px);
            overflow: hidden;
        }

        .chat-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 16px 16px 0 0;
        }

        .header-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .cs-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #667eea;
        }

        .header-text h2 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .status-online {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            opacity: 0.9;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #4CAF50;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .close-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            transition: 0.3s;
            text-decoration: none;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .messages-container {
            flex: 1;
            padding: 25px;
            overflow-y: auto;
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .messages-container::-webkit-scrollbar {
            width: 8px;
        }

        .messages-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .messages-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .message {
            display: flex;
            gap: 12px;
            max-width: 70%;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.user-message {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .message.admin-message {
            align-self: flex-start;
        }

        .message-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            flex-shrink: 0;
        }

        .user-message .message-avatar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .admin-message .message-avatar {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .message-content {
            flex: 1;
        }

        .message-sender {
            font-size: 11px;
            font-weight: 600;
            color: #666;
            margin-bottom: 5px;
        }

        .message-bubble {
            padding: 12px 16px;
            border-radius: 16px;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .user-message .message-bubble {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .admin-message .message-bubble {
            background: white;
            color: #333;
            border: 1px solid #e0e0e0;
            border-bottom-left-radius: 4px;
        }

        .message-time {
            font-size: 10px;
            color: #999;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .user-message .message-time {
            justify-content: flex-end;
        }

        .date-divider {
            text-align: center;
            padding: 20px 0;
            color: #999;
            font-size: 12px;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            color: #666;
        }

        .input-container {
            padding: 20px 25px;
            background: white;
            border-top: 1px solid #e0e0e0;
            border-radius: 0 0 16px 16px;
        }

        .input-wrapper {
            display: flex;
            gap: 12px;
            align-items: flex-end;
        }

        .input-wrapper textarea {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e1e8ed;
            border-radius: 24px;
            font-size: 14px;
            font-family: inherit;
            resize: none;
            min-height: 48px;
            max-height: 120px;
            transition: 0.3s;
        }

        .input-wrapper textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .send-btn {
            width: 48px;
            height: 48px;
            border: none;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: 0.3s;
            flex-shrink: 0;
        }

        .send-btn:hover:not(:disabled) {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .new-message-alert {
            position: fixed;
            top: 80px;
            right: 20px;
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            z-index: 9998;
            animation: slideInRight 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            display: none;
        }

        .new-message-alert:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.4);
        }

        @media (max-width: 768px) {
            body {
                padding: 0;
            }

            .chat-container {
                border-radius: 0;
                height: 100vh;
            }

            .chat-header {
                border-radius: 0;
            }

            .input-container {
                border-radius: 0;
            }

            .message {
                max-width: 85%;
            }
        }
    </style>
</head>
<body>
    <?php if (!empty($notification)) echo $notification; ?>

    <div class="new-message-alert" id="newMessageAlert">
        <i class="fas fa-bell"></i> Pesan baru dari Admin! <i class="fas fa-arrow-down"></i>
    </div>

    <div class="chat-container">
        <div class="chat-header">
            <div class="header-info">
                <div class="cs-avatar">
                    <i class="fas fa-headset"></i>
                </div>
                <div class="header-text">
                    <h2>Customer Service THRIFTY</h2>
                    <div class="status-online">
                        <span class="status-dot"></span>
                        <span>Online - Siap Membantu Anda</span>
                    </div>
                </div>
            </div>
            <a href="customerservice.php" class="close-btn">
                <i class="fas fa-times"></i>
            </a>
        </div>

        <div class="messages-container" id="messagesContainer">
            <?php 
            if ($total_messages > 0):
                $last_date = '';
                while ($msg = mysqli_fetch_assoc($messages_result)):
                    $msg_date = date('Y-m-d', strtotime($msg['created_at']));
                    $today = date('Y-m-d');
                    
                    if ($msg_date !== $last_date) {
                        if ($msg_date === $today) {
                            echo '<div class="date-divider">Hari Ini</div>';
                        } else {
                            echo '<div class="date-divider">' . date('d F Y', strtotime($msg['created_at'])) . '</div>';
                        }
                        $last_date = $msg_date;
                    }
                    
                    $is_admin = ($msg['sender_type'] === 'admin');
                    $message_class = $is_admin ? 'admin-message' : 'user-message';
                    $sender_initial = substr($msg['sender_name'], 0, 1);
                    $time_display = date('H:i', strtotime($msg['created_at']));
            ?>
            <div class="message <?php echo $message_class; ?>">
                <div class="message-avatar"><?php echo $sender_initial; ?></div>
                <div class="message-content">
                    <div class="message-sender"><?php echo htmlspecialchars($msg['sender_name']); ?></div>
                    <div class="message-bubble">
                        <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                    </div>
                    <div class="message-time">
                        <i class="fas fa-clock"></i> <?php echo $time_display; ?>
                        <?php if (!$is_admin): ?>
                            <i class="fas fa-<?php echo $msg['is_read'] ? 'check-double' : 'check'; ?>" 
                               style="color: <?php echo $msg['is_read'] ? '#4CAF50' : '#999'; ?>"></i>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="empty-state">
                <i class="fas fa-comments"></i>
                <h3>Mulai Percakapan</h3>
                <p>Kirim pesan pertama Anda</p>
            </div>
            <?php endif; ?>
        </div>

        <div class="input-container">
            <form method="POST" class="input-wrapper" id="chatForm">
                <textarea name="pesan" id="messageInput" placeholder="Ketik pesan..." required></textarea>
                <button type="submit" name="kirim_pesan_user" class="send-btn">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        const messagesContainer = document.getElementById('messagesContainer');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        document.getElementById('messageInput').focus();

        // Auto-resize textarea
        const textarea = document.getElementById('messageInput');
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });

        // Check for new messages
        setInterval(() => {
            fetch('check_new_messages.php?user_id=<?php echo $user_id; ?>')
                .then(r => r.json())
                .then(data => {
                    if (data.has_new) {
                        document.getElementById('newMessageAlert').style.display = 'block';
                        setTimeout(() => location.reload(), 2000);
                    }
                });
        }, 5000);
    </script>
</body>
</html>