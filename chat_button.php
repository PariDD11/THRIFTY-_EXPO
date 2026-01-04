<?php
// File ini untuk menampilkan floating chat button yang bisa digunakan di halaman manapun
// Include file ini di beranda.php atau halaman lain yang membutuhkan floating chat button

if (!isset($_SESSION['user_id'])) {
    return; // Tidak tampilkan button jika belum login
}

$userId = $_SESSION['user_id'];
?>

<style>
/* Chat Button Widget Styles */
.chat-float-button {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 50%;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
    z-index: 999;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chat-float-button:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 25px rgba(102, 126, 234, 0.6);
}

.chat-float-button .new-message-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #f44336;
    color: white;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

@media (max-width: 768px) {
    .chat-float-button {
        right: 20px;
        bottom: 20px;
        width: 55px;
        height: 55px;
        font-size: 22px;
    }
}
</style>

<!-- Floating Chat Button -->
<button class="chat-float-button" onclick="openChatPage()" id="chatFloatBtn" title="Buka Chat">
    <i class="fas fa-comments"></i>
</button>

<script>
// Function to open chat page
function openChatPage() {
    window.location.href = 'chat.php';
}

// Function to start chat with specific user (called from product detail)
function startChatWith(userId, userName) {
    window.location.href = `chat.php?user_id=${userId}&name=${encodeURIComponent(userName)}`;
}

// Check for unread messages
function checkUnreadMessages() {
    fetch('check_unread_messages.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const chatBtn = document.getElementById('chatFloatBtn');
                const existingBadge = chatBtn.querySelector('.new-message-badge');
                
                if (data.unread_count > 0) {
                    if (!existingBadge) {
                        const badge = document.createElement('span');
                        badge.className = 'new-message-badge';
                        badge.textContent = data.unread_count;
                        chatBtn.appendChild(badge);
                    } else {
                        existingBadge.textContent = data.unread_count;
                    }
                } else {
                    if (existingBadge) {
                        existingBadge.remove();
                    }
                }
            }
        })
        .catch(error => console.error('Error checking unread messages:', error));
}

// Check for unread messages every 30 seconds
setInterval(checkUnreadMessages, 30000);
checkUnreadMessages();
</script>