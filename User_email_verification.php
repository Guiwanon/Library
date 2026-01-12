<?php
session_start();
require "database/config.php";

// Get the current background and logo from settings table
$backgroundImage = "img/background.jpg"; // default fallback
$logoImage = "img/logo.png"; // default fallback

$sql = "SELECT background_image, logo_image FROM settings LIMIT 1";
$result = mysqli_query($con, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    if (!empty($row['background_image']) && file_exists("img/" . $row['background_image'])) {
        $backgroundImage = "img/" . $row['background_image'];
    }
    if (!empty($row['logo_image']) && file_exists("img/" . $row['logo_image'])) {
        $logoImage = "img/" . $row['logo_image'];
    }
}

if (!isset($_SESSION['verify_email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['verify_email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - SCC Library</title>
    <link rel="stylesheet" href="css/first.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
    <div class="for_logo">
            <img src="<?php echo htmlspecialchars($logoImage); ?>" alt="Logo" id="logoImage">
        </div>
        <div class="for_bg">
            <img src="<?php echo htmlspecialchars($backgroundImage); ?>" alt="Background" id="bgImage">
        </div>

        <div class="admin_login_form">
            <form method="post">
                <h2>Email Verification</h2>
                <p>We sent a 6-digit verification code to your<br>email: <b><?php echo htmlspecialchars($email); ?></b></p>
                <div class="form">
                    <input type="text" name="otp" placeholder="Enter Verification Code" maxlength="6" required>
                    <input type="submit" name="verify" value="Verify" class="admin_login">
                </div>
            </form>

            <?php
            if (isset($_POST['verify'])) {
                $otp = trim($_POST['otp']);

                // Check if OTP matches
                $stmt = $con->prepare("SELECT user_id FROM users WHERE email = ? AND sec_code = ? AND status = 'unverified'");
                $stmt->bind_param("ss", $email, $otp);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    // Update status to active and clear OTP
                    $update = $con->prepare("UPDATE users SET status = 'pending', sec_code = '' WHERE email = ?");
                    $update->bind_param("s", $email);
                    if ($update->execute()) {
                        unset($_SESSION['verify_email']);
                        echo "
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Email Verified!',
                                text: 'Your account is now active. You can log in.',
                                confirmButtonText: 'Login'
                            }).then(() => {
                                window.location.href = 'index.php';
                            });
                        </script>";
                    }
                } else {
                    echo "
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid Code!',
                            text: 'The verification code is incorrect. Please try again.'
                        });
                    </script>";
                }
            }
            ?>
        </div>
    </div>
<?php require "admin_panel_component/copyright_footer.php"; ?>
</body>
</html>
