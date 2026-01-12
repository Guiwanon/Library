<?php
require "../database/config.php";

if (!isset($_GET['id'])) {
    echo json_encode(["status" => "error"]);
    exit;
}

$id = intval($_GET['id']);
$stmt = $con->prepare("DELETE FROM announcements WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
$stmt->close();
?>
