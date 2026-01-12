<?php
session_start();
require "../database/config.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['status'=>'error','message'=>'You must be logged in.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$message_id = intval($_POST['message_id'] ?? 0);

if (!$message_id) {
    echo json_encode(['status'=>'error','message'=>'No message selected.']);
    exit;
}

// Delete message only if it belongs to this user
$stmt = $con->prepare("DELETE FROM messages WHERE message_id = ? AND receiver_id = ?");
$stmt->bind_param("ii", $message_id, $user_id);

if ($stmt->execute()) {
    echo json_encode(['status'=>'success']);
} else {
    echo json_encode(['status'=>'error','message'=>'Failed to delete message.']);
}

$stmt->close();
$con->close();
?>
