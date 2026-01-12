<?php
require "../database/config.php";
header('Content-Type: application/json');

$result = $con->query("SELECT admin_id, fullname FROM admin_password ORDER BY fullname ASC");

$admins = [];
while ($row = $result->fetch_assoc()) {
    $admins[] = $row;
}

echo json_encode($admins);
?>
