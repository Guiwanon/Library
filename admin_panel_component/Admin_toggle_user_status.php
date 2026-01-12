<?php
require "../database/config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['id']);
    $action = $_POST['action'];

    // Determine new status
    $new_status = $action === 'deactivate' ? 'deactivated' : 'active';

    $stmt = $con->prepare("UPDATE users SET status = ? WHERE user_id = ?");
    $stmt->bind_param("si", $new_status, $user_id);
    $stmt->execute();
    $stmt->close();

    // Redirect to correct page
   if ($new_status === 'active') {
        header("Location: ../Admin_manage_user_all_user.php?status=activated");
    } else {
        header("Location: ../Admin_manage_users_deactivate_users.php?status=deactivated");
    }
    exit;

}
?>
