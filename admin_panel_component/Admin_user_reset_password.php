<?php
    require "database/config.php"; // adjust path as needed

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['reset_password'])) {
        session_start();
        if (!isset($_GET['id'])) {
            echo "<script>alert('User ID is missing'); window.history.back();</script>";
            exit;
        }

        $userId = intval($_GET['id']);
        $newPassword = password_hash("libraryuser", PASSWORD_DEFAULT); // secure hashing

        $stmt = $con->prepare("UPDATE users SET password = ? WHERE user_id = ?");
        $stmt->bind_param("si", $newPassword, $userId);

        if ($stmt->execute()) {
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Password Reset!',
                    text: 'Password has been reset to \"libraryuser\".',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'Admin_user_preview.php?id={$userId}';
                });
            </script>";
        } else {
            echo "<script>
                Swal.fire('Error', 'Failed to reset password.', 'error');
            </script>";
        }

        $stmt->close();
        $con->close();
        exit;
    }
