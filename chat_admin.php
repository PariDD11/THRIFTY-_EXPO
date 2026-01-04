<?php
session_start();
include 'koneksi.php';

// CEK LOGIN ADMIN (sesuaikan dengan sistem login admin Anda)
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: login_admin.php");
//     exit();
// }

// Ambil user_id dari URL
if (!isset($_GET['user_id'])) {
    header("Location: dasboardAdmin.php?page=pesan");
    exit();
}

$user_id = intval($_GET['user_id']);

// Ambil info user
$user_query = "SELECT * FROM pesan_cs WHERE user_id = $user_id LIMIT 1";
$user_result = mysqli_query($conn, $user_query);
$user_info = mysqli_fetch_assoc($user_result);

if (!$user_info) {
    echo "<script>alert('User tidak ditemukan!'); window.location='dasboardAdmin.php?page=pesan';</script>";
    exit();
}

$nama_user = $user_info['nama'];
$email_user = $user_info['email'];

// PROSES KIRIM BALASAN DARI ADMIN
if (isset($_POST['kirim_balasan_admin'])) {
    $balasan = trim($_POST['balasan'] ?? '');
    
    if (!empty($balasan)) {
        $balasan_escaped = mysqli_real_escape_string($conn, $balasan);
        
        // Insert balasan dari admin dengan status 'replied'
        $query = "INSERT INTO pesan_cs (user_id, nama, email, pesan, status, created_at) 
                  VALUES ($user_id, 'Admin', 'admin@thrifty.com', '$balasan_escaped', 'replied', NOW())";
        
        if (mysqli_query($conn, $query)) {
            // Update status pesan user terakhir menjadi 'read'
            mysqli_query($conn, "UPDATE pesan_cs 
                               SET status = 'read' 
                               WHERE user_id = $user_id 
                               AND nama != 'Admin' 
                               AND status = 'pending'");
            
            // Redirect untuk refresh
            header("Location: chat_admin.php?user_id=$user_id");
            exit();
        }
    }
}

// Ambil semua pesan
$messages_query = "SELECT * FROM pesan_cs WHERE user_id = $user_id ORDER BY created_at ASC";
$messages_result = mysqli_query($conn, $messages_query);
$total_messages = mysqli_num_rows($messages_result);

// Hitung pesan pending
$pending_query = "SELECT COUNT(*) as pending FROM pesan_cs WHERE user_id = $user_id AND status = 'pending' AND nama != 'Admin'";
$pending_result = mysqli_query($conn, $pending_query);
$pending_count = mysqli_fetch_assoc($pending_result)['pending'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat dengan <?php echo htmlspecialchars($nama_user); ?> - Admin CS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .chat-container {
            max-width: 1200px;
            width: 100%;
            margin: 20px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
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

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 600;
            color: #667eea;
        }

        .header-text h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .header-meta {
            display: flex;
            gap: 15px;
            font-size: 13px;
            opacity: 0.9;
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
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
            align-self: flex-start;
        }

        .message.admin-message {
            align-self: flex-end;
            flex-direction: row-reverse;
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
            background: white;
            color: #333;
            border: 1px solid #e0e0e0;
            border-bottom-left-radius: 4px;
        }

        .admin-message .message-bubble {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message-time {
            font-size: 10px;
            color: #999;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .admin-message .message-time {
            justify-content: flex-end;
        }

        .status-badge {
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 600;
        }

        .status-pending {
            background: #fff3e0;
            color: #f57c00;
        }

        .status-read {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-replied {
            background: #e8f5e9;
            color: #4caf50;
        }

        .date-divider {
            text-align: center;
            padding: 20px 0;
            color: #999;
            font-size: 12px;
            font-weight: 600;
        }

        .input-container {
            padding: 20px 25px;
            background: white;
            border-top: 1px solid #e0e0e0;
            border-radius: 0 0 16px 16px;
        }

        .pending-notice {
            background: #fff3e0;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #f57c00;
            font-size: 14px;
            font-weight: 600;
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
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            resize: none;
            min-height: 60px;
            max-height: 120px;
            transition: 0.3s;
        }

        .input-wrapper textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .send-btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .send-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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

        @media (max-width: 768px) {
            .chat-container {
                margin: 0;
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
    <div class="chat-container">
        <div class="chat-header">
            <div class="header-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($nama_user, 0, 1)); ?>
                </div>
                <div class="header-text">
                    <h2><?php echo htmlspecialchars($nama_user); ?></h2>
                    <div class="header-meta">
                        <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($email_user); ?></span>
                        <span><i class="fas fa-id-badge"></i> ID: <?php echo $user_id; ?></span>
                        <span><i class="fas fa-comments"></i> <?php echo $total_messages; ?> pesan</span>
                    </div>
                </div>
            </div>
            <a href="dasboardAdmin.php?page=pesan" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="messages-container" id="messagesContainer">
            <?php 
            if ($total_messages > 0):
                $last_date = '';
                mysqli_data_seek($messages_result, 0);
                while ($msg = mysqli_fetch_assoc($messages_result)):
                    $msg_date = date('Y-m-d', strtotime($msg['created_at']));
                    $today = date('Y-m-d');
                    $yesterday = date('Y-m-d', strtotime('-1 day'));
                    
                    if ($msg_date !== $last_date) {
                        if ($msg_date === $today) {
                            echo '<div class="date-divider">Hari Ini</div>';
                        } elseif ($msg_date === $yesterday) {
                            echo '<div class="date-divider">Kemarin</div>';
                        } else {
                            echo '<div class="date-divider">' . date('d F Y', strtotime($msg['created_at'])) . '</div>';
                        }
                        $last_date = $msg_date;
                    }
                    
                    $is_admin = ($msg['nama'] === 'Admin');
                    $message_class = $is_admin ? 'admin-message' : 'user-message';
                    $sender_initial = substr($msg['nama'], 0, 1);
                    $time_display = date('H:i', strtotime($msg['created_at']));
                    
                    $status_class = 'status-' . $msg['status'];
                    $status_text = [
                        'pending' => 'Belum dibaca',
                        'read' => 'Sudah dibaca',
                        'replied' => 'Dibalas'
                    ];
            ?>
            <div class="message <?php echo $message_class; ?>">
                <div class="message-avatar"><?php echo $sender_initial; ?></div>
                <div class="message-content">
                    <div class="message-sender"><?php echo htmlspecialchars($msg['nama']); ?></div>
                    <div class="message-bubble">
                        <?php echo nl2br(htmlspecialchars($msg['pesan'])); ?>
                    </div>
                    <div class="message-time">
                        <i class="fas fa-clock"></i>
                        <?php echo $time_display; ?>
                        <span class="status-badge <?php echo $status_class; ?>">
                            <?php echo $status_text[$msg['status']]; ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="empty-state">
                <i class="fas fa-comments"></i>
                <h3>Belum ada pesan</h3>
                <p>Kirim pesan pertama untuk memulai percakapan</p>
            </div>
            <?php endif; ?>
        </div>

        <div class="input-container">
            <?php if ($pending_count > 0): ?>
            <div class="pending-notice">
                <i class="fas fa-exclamation-circle"></i>
                Ada <?php echo $pending_count; ?> pesan yang belum dibalas
            </div>
            <?php endif; ?>
            
            <form method="POST" class="input-wrapper" id="chatForm">
                <textarea 
                    name="balasan" 
                    id="messageInput" 
                    placeholder="Ketik balasan untuk <?php echo htmlspecialchars($nama_user); ?>..." 
                    required
                    rows="3"
                ></textarea>
                <button type="submit" name="kirim_balasan_admin" class="send-btn" id="sendBtn">
                    <i class="fas fa-paper-plane"></i>
                    Kirim Balasan
                </button>
            </form>
        </div>
    </div>

    <script>
        // Auto-resize textarea
        const textarea = document.getElementById('messageInput');
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });

        // Auto-scroll to bottom
        const messagesContainer = document.getElementById('messagesContainer');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        // Handle form submit
        const chatForm = document.getElementById('chatForm');
        const sendBtn = document.getElementById('sendBtn');

        chatForm.addEventListener('submit', function(e) {
            const message = textarea.value.trim();
            if (!message) {
                e.preventDefault();
                alert('Balasan tidak boleh kosong!');
                return;
            }
            
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
        });

        // Ctrl+Enter to send
        textarea.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                e.preventDefault();
                chatForm.submit();
            }
        });

        // Auto-refresh every 10 seconds
        setInterval(function() {
            location.reload();
        }, 10000);

        // Focus on input
        textarea.focus();

        console.log('✅ Admin Chat loaded');
        console.log('User ID: <?php echo $user_id; ?>');
        console.log('Total Messages: <?php echo $total_messages; ?>');
        console.log('Pending: <?php echo $pending_count; ?>');
    </script>
</body>
</html>