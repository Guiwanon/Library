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

// PHPMailer setup
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC Library - Forgot Password</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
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
            <form action="" method="post">
                <h2 style="margin-top: 100px;">Forgot Password</h2>
                <div class="form">
                    <input type="email" name="email" placeholder="Enter your registered email" required>
                    <input type="submit" name="send_code" value="Send Verification Code" class="admin_login">
                    <div class="options">
                        <a href="index.php">Back to Login</a>
                    </div>
                </div>
            </form>

<?php
if (isset($_POST['send_code'])) {
    $email = trim($_POST['email']);

    // ✅ Check if email exists in users table
    $stmt = $con->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Email Not Found',
                text: 'No account is registered with this email.'
            });
        </script>";
    } else {
        $user = $result->fetch_assoc();
        $user_id = $user['user_id'];

        // Generate OTP
        $otp = rand(100000, 999999);

        // Save OTP in DB
        $update = $con->prepare("UPDATE users SET sec_code = ?, updated_at = NOW() WHERE user_id = ?");
        $update->bind_param("si", $otp, $user_id);

        if ($update->execute()) {
            $_SESSION['reset_email'] = $email; // store email for reset flow
            $_SESSION['reset_user_id'] = $user_id;

            // Send OTP via PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'testemailforlibrary@gmail.com';  // your Gmail
                $mail->Password   = 'dith fbrd ihaf cvxq';            // your App Password
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('testemailforlibrary@gmail.com', 'SCC Library');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'SCC Library - Password Reset Code';
                $mail->Body    = "
                    <h2>Password Reset Request</h2>
                    <p>Your password reset verification code is: <b>$otp</b></p>
                    <p>Please use this code to reset your password.</p>
                    <br><p>- SCC Library</p>
                ";

                $mail->send();

                echo "
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Verification Code Sent!',
                        text: 'We sent a code to your email. Please check and continue.',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = 'User_verify_reset_code.php';
                    });
                </script>";
            } catch (Exception $e) {
                echo "
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Email Failed!',
                        text: 'Could not send verification code. Error: {$mail->ErrorInfo}'
                    });
                </script>";
            }
        }
    }
}
?>
        </div>
    </div>

<?php require "admin_panel_component/copyright_footer.php"; ?>
</body>
</html>
