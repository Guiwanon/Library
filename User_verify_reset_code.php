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

if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_user_id'])) {
    header("Location: User_forgot_password.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC Library - Verify Code</title>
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
                <h2 style="margin-top: 100px;">Verify Code</h2>
                <div class="form">
                    <input type="text" name="otp" placeholder="Enter verification code" maxlength="6" required>
                    <input type="submit" name="verify_code" value="Verify Code" class="admin_login">
                    <div class="options">
                        <a href="User_forgot_password.php">Resend Code</a>
                    </div>
                </div>
            </form>

<?php
if (isset($_POST['verify_code'])) {
    $otp = trim($_POST['otp']);
    $user_id = $_SESSION['reset_user_id'];

    $stmt = $con->prepare("SELECT sec_code FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if ($row['sec_code'] == $otp) {
            // ✅ Code is correct
            $_SESSION['verified_reset'] = true;
        
            // 🔑 Generate a temporary reset token
            $token = bin2hex(random_bytes(16));
            $_SESSION['reset_token'] = $token;
        
            // Save the token in DB for verification later
            $stmt = $con->prepare("UPDATE users SET sec_code = ? WHERE user_id = ?");
            $stmt->bind_param("si", $token, $user_id);
            $stmt->execute();
        
            echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Code Verified!',
                    text: 'You can now reset your password.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'User_reset_password.php?token=$token';
                });
            </script>";
        }
         else {
            // ❌ Wrong code
            echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Code',
                    text: 'The code you entered is incorrect. Please try again.'
                });
            </script>";
        }
    }
}
?>
        </div>
    </div>
<?php require "admin_panel_component/copyright_footer.php"; ?>
</body>
</html>
