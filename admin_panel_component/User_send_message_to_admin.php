<?php
session_start();
require "../database/config.php";

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['status'=>'error','message'=>'You must be logged in.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$admin_id = intval($_POST['admin_id'] ?? 0); // admin to send to
$message_text = trim($_POST['message_text'] ?? '');

// Validate inputs
if (!$admin_id) {
    echo json_encode(['status'=>'error','message'=>'Please select an admin.']);
    exit;
}

if (empty($message_text)) {
    echo json_encode(['status'=>'error','message'=>'Message cannot be empty.']);
    exit;
}

// Insert message: admin = 'no' because the user is sending
$stmt = $con->prepare("INSERT INTO messages (sender_id, receiver_id, message_text, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iis", $user_id, $admin_id, $message_text);

if ($stmt->execute()) {
    echo json_encode(['status'=>'success']);
} else {
    echo json_encode(['status'=>'error','message'=>'Failed to send message.']);
}

$stmt->close();
$con->close();
?>
