<?php
require "../database/config.php"; // adjust path relative to this file

header('Content-Type: application/json');
$response = [];

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $search = "%$q%";
    $stmt = $con->prepare("
        SELECT user_id, fullname, email, sf_id, user_type
        FROM users
        WHERE fullname LIKE ? OR email LIKE ? OR sf_id LIKE ?
        ORDER BY fullname ASC
        LIMIT 20
    ");
    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $response[] = $row;
    }
    $stmt->close();
}

echo json_encode($response);
?>
