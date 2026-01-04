<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Debug mode - set false untuk production
$debug = true;

// Log function
function logError($message, $data = []) {
    global $debug;
    if ($debug) {
        error_log("CHAT ERROR: " . $message . " | " . json_encode($data));
    }
}

// Validasi session
if (!isset($_SESSION['user_id'])) {
    logError("User not logged in", ['session' => $_SESSION]);
    echo json_encode(['success' => false, 'message' => 'User tidak login']);
    exit;
}

// Validasi input
if (!isset($_POST['receiver_id'])) {
    logError("Receiver ID missing", ['post' => $_POST]);
    echo json_encode(['success' => false, 'message' => 'Receiver ID tidak ditemukan']);
    exit;
}

if (!isset($_POST['pesan'])) {
    logError("Message missing", ['post' => $_POST]);
    echo json_encode(['success' => false, 'message' => 'Pesan tidak ditemukan']);
    exit;
}

$sender_id = $_SESSION['user_id'];
$receiver_id = intval($_POST['receiver_id']);
$pesan = trim($_POST['pesan']);

// Validasi pesan tidak kosong
if (empty($pesan)) {
    logError("Empty message", ['sender' => $sender_id, 'receiver' => $receiver_id]);
    echo json_encode(['success' => false, 'message' => 'Pesan tidak boleh kosong']);
    exit;
}

// Validasi tidak mengirim ke diri sendiri
if ($sender_id == $receiver_id) {
    logError("Self message attempt", ['user_id' => $sender_id]);
    echo json_encode(['success' => false, 'message' => 'Tidak bisa mengirim pesan ke diri sendiri']);
    exit;
}

// Cek apakah receiver exists
$check_user = $conn->prepare("SELECT user_id FROM users WHERE user_id = ?");
$check_user->bind_param("i", $receiver_id);
$check_user->execute();
$result = $check_user->get_result();

if ($result->num_rows === 0) {
    logError("Receiver not found", ['receiver_id' => $receiver_id]);
    echo json_encode(['success' => false, 'message' => 'Penerima tidak ditemukan']);
    exit;
}

// Insert pesan baru
try {
    $query = "INSERT INTO user_messages (sender_id, receiver_id, pesan, is_read, created_at) VALUES (?, ?, ?, 0, NOW())";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        logError("Prepare failed", ['error' => $conn->error]);
        echo json_encode(['success' => false, 'message' => 'Error database: ' . $conn->error]);
        exit;
    }
    
    $stmt->bind_param("iis", $sender_id, $receiver_id, $pesan);
    
    if ($stmt->execute()) {
        $message_id = $stmt->insert_id;
        logError("Message sent successfully", [
            'message_id' => $message_id,
            'sender' => $sender_id,
            'receiver' => $receiver_id
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Pesan berhasil dikirim',
            'message_id' => $message_id,
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'pesan' => $pesan,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    } else {
        logError("Execute failed", ['error' => $stmt->error]);
        echo json_encode(['success' => false, 'message' => 'Gagal mengirim pesan: ' . $stmt->error]);
    }
    
} catch (Exception $e) {
    logError("Exception occurred", ['exception' => $e->getMessage()]);
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>