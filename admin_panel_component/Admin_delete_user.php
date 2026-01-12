<?php
session_start();
require "../database/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <title>Deleting User</title>
    <!-- ✅ Load SweetAlert2 once -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background-color: black; color: white;">
<?php
// ✅ Validate `id`
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Invalid Request',
            text: 'No valid user ID was provided.'
        }).then(() => {
            window.location.href = '../Admin_manage_user_all_user.php';
        });
    </script>";
    exit;
}

$user_id = intval($_GET['id']);

// ✅ Delete user
$delete = $con->prepare("DELETE FROM users WHERE user_id = ?");
$delete->bind_param("i", $user_id);

if ($delete->execute()) {
    if ($delete->affected_rows > 0) {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'The user has been permanently deleted.',
                timer: 1000,
                showConfirmButton: false
            }).then(() => {
                window.location.href = '../Admin_manage_user_all_user.php';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                icon: 'info',
                title: 'Not Found',
                text: 'No user was found with this ID.',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                window.location.href = '../Admin_manage_user_all_user.php';
            });
        </script>";
    }
} else {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to delete user. Please try again.',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location.href = '../Admin_manage_user_all_user.php';
        });
    </script>";
}

$delete->close();
$con->close();
?>
</body>
</html>
