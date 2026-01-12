<?php
session_start();
require "../database/config.php"; // adjust path if needed

// Make sure the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../Admin_login.php");
    exit();
}

// Check if we have admin_id in session
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Session expired. Please log in again.'); window.location='../Admin_login.php';</script>";
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Sanitize input
$fullname = mysqli_real_escape_string($con, $_POST['fullname']);
$email    = mysqli_real_escape_string($con, $_POST['email']);
$username = mysqli_real_escape_string($con, $_POST['username']);
$password = isset($_POST['password']) ? trim($_POST['password']) : "";

// Build update query
if (!empty($password)) {
    $sql = "UPDATE admin_password 
            SET fullname='$fullname', email='$email', username='$username', password='$password' 
            WHERE admin_id='$admin_id'";
} else {
    $sql = "UPDATE admin_password 
            SET fullname='$fullname', email='$email', username='$username' 
            WHERE admin_id='$admin_id'";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Admin Info</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php
if (mysqli_query($con, $sql)) {
    // Update session info too
    $_SESSION['fullname'] = $fullname;
    $_SESSION['email'] = $email;
    $_SESSION['username'] = $username;

    echo "<script>
        Swal.fire({
            title: 'Success!',
            text: 'Your information has been updated successfully.',
            icon: 'success'
        }).then(() => {
            window.location='../Admin_panel.php';
        });
    </script>";
} else {
    echo "<script>
        Swal.fire({
            title: 'Error!',
            text: 'Something went wrong. Please try again.',
            icon: 'error'
        }).then(() => {
            window.history.back();
        });
    </script>";
}
?>
</body>
</html>
