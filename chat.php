<?php
session_start();
include 'koneksi.php';

// --- CEK LOGIN ---
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$namaUser = $_SESSION['nama'] ?? "Pengguna";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - THRIFTY</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
        }

        /* Header */
        .chat-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .back-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .header-title {
            font-size: 20px;
            font-weight: 600;
        }

        /* Chat Container */
        .chat-container {
            max-width: 1400px;
            margin: 0 auto;
            height: calc(100vh - 70px);
            display: grid;
            grid-template-columns: 350px 1fr;
            background: white;
        }

        /* Sidebar - User List */
        .chat-sidebar {
            border-right: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
            background: #f8f9fa;
        }

        .sidebar-search {
            padding: 15px;
            background: white;
            border-bottom: 1px solid #e0e0e0;
        }

        .sidebar-search input {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 20px;
            font-size: 14px;
            transition: 0.3s;
        }

        .sidebar-search input:focus {
            outline: none;
            border-color: #667eea;
        }

        .user-list {
            flex: 1;
            overflow-y: auto;
        }

        .user-item {
            padding: 15px 20px;
            border-bottom: 1px solid #e0e0e0;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
        }

        .user-item:hover,
        .user-item.active {
            background: #f5f5f5;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 20px;
            flex-shrink: 0;
        }

        .user-info {
            flex: 1;
            min-width: 0;
        }

        .user-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }

        .user-last-msg {
            font-size: 13px;
            color: #666;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-last-msg.unread {
            font-weight: 600;
            color: #333;
        }

        .user-badge {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 5px;
        }

        .unread-count {
            background: #f44336;
            color: white;
            border-radius: 12px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: bold;
            min-width: 20px;
            text-align: center;
        }

        .msg-time {
            font-size: 11px;
            color: #999;
        }

        /* Chat Area */
        .chat-main {
            display: flex;
            flex-direction: column;
            background: white;
        }

        .chat-main-header {
            padding: 15px 20px;
            border-bottom: 2px solid #e0e0e0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chat-main-header .user-avatar {
            width: 45px;
            height: 45px;
            font-size: 18px;
        }

        .chat-main-header h3 {
            font-size: 18px;
            color: #333;
        }

        .messages-area {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .message {
            margin-bottom: 15px;
            display: flex;
            gap: 10px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.sent {
            flex-direction: row-reverse;
        }

        .message-bubble {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 16px;
            font-size: 14px;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .message.received .message-bubble {
            background: white;
            color: #333;
            border: 1px solid #e0e0e0;
            border-bottom-left-radius: 4px;
        }

        .message.sent .message-bubble {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message-meta {
            font-size: 11px;
            opacity: 0.7;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .message.sent .message-meta {
            justify-content: flex-end;
        }

        .input-area {
            padding: 15px 20px;
            border-top: 1px solid #e0e0e0;
            background: white;
        }

        .input-form {
            display: flex;
            gap: 10px;
        }

        .input-form input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            font-size: 14px;
            transition: 0.3s;
        }

        .input-form input:focus {
            outline: none;
            border-color: #667eea;
        }

        .input-form button {
            padding: 12px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .input-form button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .input-form button:disabled {
            opacity: 0.6;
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

        .empty-state h3 {
            margin: 0 0 10px 0;
            color: #666;
        }

        .empty-state p {
            margin: 0;
            font-size: 14px;
        }

        /* Scrollbar */
        .user-list::-webkit-scrollbar,
        .messages-area::-webkit-scrollbar {
            width: 6px;
        }

        .user-list::-webkit-scrollbar-track,
        .messages-area::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .user-list::-webkit-scrollbar-thumb,
        .messages-area::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .chat-container {
                grid-template-columns: 1fr;
            }

            .chat-sidebar {
                display: none;
            }

            .chat-sidebar.mobile-show {
                display: flex;
                position: fixed;
                left: 0;
                top: 70px;
                width: 100%;
                height: calc(100vh - 70px);
                z-index: 1000;
            }

            .chat-main {
                grid-column: 1;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="chat-header">
        <div class="header-left">
            <button class="back-btn" onclick="window.location.href='beranda.php'">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="header-title">
                <i class="fas fa-comments"></i> Chat
            </div>
        </div>
        <div style="color: white; font-size: 14px;">
            <?php echo htmlspecialchars($namaUser); ?>
        </div>
    </div>

    <!-- Chat Container -->
    <div class="chat-container">
        <!-- Sidebar -->
        <div class="chat-sidebar" id="chatSidebar">
            <div class="sidebar-search">
                <input type="text" id="searchUser" placeholder="Cari pengguna..." oninput="filterUsers()">
            </div>
            
            <div class="user-list" id="userList">
                <div style="text-align: center; padding: 40px 20px; color: #999;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 32px;"></i>
                    <p>Memuat...</p>
                </div>
            </div>
        </div>

        <!-- Chat Main -->
        <div class="chat-main" id="chatMain">
            <div class="chat-main-header" id="chatHeader" style="display: none;">
                <div class="user-avatar" id="chatAvatar">U</div>
                <h3 id="chatName">Pengguna</h3>
            </div>
            
            <div class="messages-area" id="messagesArea">
                <div class="empty-state">
                    <i class="fas fa-comments"></i>
                    <h3>Pilih Chat</h3>
                    <p>Pilih pengguna dari daftar untuk memulai percakapan</p>
                </div>
            </div>
            
            <div class="input-area">
                <form class="input-form" id="msgForm" onsubmit="sendMessage(event)">
                    <input type="text" id="msgInput" placeholder="Ketik pesan..." required disabled>
                    <button type="submit" disabled>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const userId = <?php echo $userId; ?>;
        let currentChatUserId = null;
        let refreshInterval = null;

        // Load User List
        function loadUserList() {
            fetch('get_user_chat_list.php')
                .then(r => r.json())
                .then(data => {
                    const list = document.getElementById('userList');
                    if (data.success) {
                        if (data.users.length === 0) {
                            list.innerHTML = `
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <h3>Belum Ada Chat</h3>
                                    <p>Mulai chat dengan pengguna lain</p>
                                </div>
                            `;
                        } else {
                            list.innerHTML = '';
                            data.users.forEach(user => {
                                const active = currentChatUserId == user.user_id ? 'active' : '';
                                const unread = user.unread_count > 0 ? `<span class="unread-count">${user.unread_count}</span>` : '';
                                const msgClass = user.unread_count > 0 ? 'unread' : '';
                                const avatar = user.nama.charAt(0).toUpperCase();
                                
                                list.innerHTML += `
                                    <div class="user-item ${active}" data-id="${user.user_id}" onclick="openChat(${user.user_id}, '${escHtml(user.nama)}')">
                                        <div class="user-avatar">${avatar}</div>
                                        <div class="user-info">
                                            <div class="user-name">${escHtml(user.nama)}</div>
                                            <div class="user-last-msg ${msgClass}">
                                                ${user.last_message ? escHtml(user.last_message) : 'Mulai percakapan...'}
                                            </div>
                                        </div>
                                        <div class="user-badge">
                                            ${unread}
                                            <span class="msg-time">${formatTime(user.last_message_time)}</span>
                                        </div>
                                    </div>
                                `;
                            });
                        }
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    document.getElementById('userList').innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-exclamation-circle"></i>
                            <h3>Gagal Memuat</h3>
                            <p>Terjadi kesalahan</p>
                        </div>
                    `;
                });
        }

        // Filter Users
        function filterUsers() {
            const search = document.getElementById('searchUser').value.toLowerCase();
            const items = document.querySelectorAll('.user-item');
            
            items.forEach(item => {
                const name = item.querySelector('.user-name').textContent.toLowerCase();
                item.style.display = name.includes(search) ? 'flex' : 'none';
            });
        }

        // Open Chat
        function openChat(otherId, otherName) {
            document.getElementById('chatHeader').style.display = 'flex';
            document.getElementById('chatName').textContent = otherName;
            document.getElementById('chatAvatar').textContent = otherName.charAt(0).toUpperCase();
            document.getElementById('msgInput').disabled = false;
            document.querySelector('#msgForm button').disabled = false;
            
            document.querySelectorAll('.user-item').forEach(el => el.classList.remove('active'));
            document.querySelector(`.user-item[data-id="${otherId}"]`)?.classList.add('active');
            
            currentChatUserId = otherId;
            loadMessages(otherId);
            
            if (refreshInterval) clearInterval(refreshInterval);
            refreshInterval = setInterval(() => loadMessages(otherId, false), 5000);
        }

        // Load Messages
        function loadMessages(otherId, showLoading = true) {
            if (showLoading) {
                document.getElementById('messagesArea').innerHTML = `
                    <div style="text-align: center; padding: 40px 20px; color: #999;">
                        <i class="fas fa-spinner fa-spin" style="font-size: 32px;"></i>
                        <p>Memuat pesan...</p>
                    </div>
                `;
            }
            
            fetch(`get_user_messages.php?other_user_id=${otherId}`)
                .then(r => r.json())
                .then(data => {
                    const area = document.getElementById('messagesArea');
                    if (data.success) {
                        if (data.messages.length === 0) {
                            area.innerHTML = `
                                <div class="empty-state">
                                    <i class="fas fa-comments"></i>
                                    <h3>Belum Ada Pesan</h3>
                                    <p>Kirim pesan pertama</p>
                                </div>
                            `;
                        } else {
                            const atBottom = area.scrollHeight - area.scrollTop === area.clientHeight;
                            area.innerHTML = '';
                            
                            data.messages.forEach(msg => {
                                const isSent = msg.sender_id == userId;
                                const msgClass = isSent ? 'sent' : 'received';
                                let status = '';
                                
                                if (isSent) {
                                    status = msg.is_read == 1 
                                        ? '<i class="fas fa-check-double" style="color: #4CAF50;"></i>' 
                                        : '<i class="fas fa-check"></i>';
                                }
                                
                                area.innerHTML += `
                                    <div class="message ${msgClass}">
                                        <div class="message-bubble">
                                            <div>${escHtml(msg.pesan)}</div>
                                            <div class="message-meta">${formatTime(msg.created_at)} ${status}</div>
                                        </div>
                                    </div>
                                `;
                            });
                            
                            if (showLoading || atBottom) {
                                area.scrollTop = area.scrollHeight;
                            }
                        }
                        
                        markAsRead(otherId);
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    if (showLoading) {
                        document.getElementById('messagesArea').innerHTML = `
                            <div class="empty-state">
                                <i class="fas fa-exclamation-circle"></i>
                                <h3>Gagal Memuat</h3>
                                <p>Terjadi kesalahan</p>
                            </div>
                        `;
                    }
                });
        }

        // Send Message
        function sendMessage(e) {
            e.preventDefault();
            const input = document.getElementById('msgInput');
            const msg = input.value.trim();
            const btn = e.target.querySelector('button');
            
            if (msg && currentChatUserId) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                
                const form = new FormData();
                form.append('receiver_id', currentChatUserId);
                form.append('pesan', msg);
                
                fetch('send_user_message.php', {
                    method: 'POST',
                    body: form
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        input.value = '';
                        loadMessages(currentChatUserId, false);
                        loadUserList();
                    }
                })
                .catch(err => console.error('Error:', err))
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane"></i>';
                });
            }
        }

        // Mark as Read
        function markAsRead(otherId) {
            const form = new FormData();
            form.append('other_user_id', otherId);
            
            fetch('mark_user_messages_read.php', {
                method: 'POST',
                body: form
            }).then(() => loadUserList())
            .catch(err => console.error('Error:', err));
        }

        // Format Time
        function formatTime(ts) {
            if (!ts) return '';
            const date = new Date(ts);
            const now = new Date();
            const diff = (now - date) / 1000;
            
            if (diff < 60) return 'Baru saja';
            if (diff < 3600) return Math.floor(diff / 60) + 'm';
            if (diff < 86400) return Math.floor(diff / 3600) + 'j';
            if (diff < 604800) return Math.floor(diff / 86400) + 'h';
            
            return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        }

        // Escape HTML
        function escHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Init
        document.addEventListener('DOMContentLoaded', function() {
            loadUserList();
            
            const params = new URLSearchParams(window.location.search);
            const openId = params.get('user_id');
            const openName = params.get('name');
            
            if (openId) {
                setTimeout(() => {
                    if (openName) {
                        openChat(openId, decodeURIComponent(openName));
                    } else {
                        fetch(`get_user_info.php?user_id=${openId}`)
                            .then(r => r.json())
                            .then(data => {
                                if (data.success) openChat(openId, data.nama);
                            });
                    }
                    window.history.replaceState({}, document.title, window.location.pathname);
                }, 500);
            }
            
            setInterval(loadUserList, 30000);
        });
    </script>
</body>
</html>