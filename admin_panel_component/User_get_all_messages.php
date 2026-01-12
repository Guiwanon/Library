<?php
session_start();
require "../database/config.php";
header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $con->prepare("
    SELECT m.message_id, m.message_text, m.created_at, a.fullname AS admin_name, a.admin_id
    FROM messages m
    JOIN admin_password a ON a.admin_id = m.sender_id
    WHERE m.receiver_id = ? AND m.admin = 'yes'
    ORDER BY m.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

echo json_encode($messages);
$stmt->close();
$con->close();
?>
