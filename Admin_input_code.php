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

    if (!isset($_SESSION['email'])) {
        // Redirect back to email verification page if email is not set
        header("Location: Admin_email.php");
        exit();
    }
    
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
            header("Location: Admin_panel.php");
            exit();
        }
        
    $_SESSION['email_verified'] = true;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scc library</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="js/prevent_back.js"></script>
</head>
<body>
    <div class="container">
    <div class="for_logo">
            <img src="<?php echo htmlspecialchars($logoImage); ?>" alt="Logo" id="logoImage">
        </div>
        <div class="for_bg">
            <img src="<?php echo htmlspecialchars($backgroundImage); ?>" alt="Background" id="bgImage">
        </div>
  <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
        <?php

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $input_code = $_POST['code'];
                
                if (isset($_SESSION['verification_code'])) {
                    if ($input_code == $_SESSION['verification_code']) {
                        echo "
                        <script src='js/sweet_alert.js'></script>
                        <script>
                            Swal.fire({
                            icon: 'success',
                            title: 'Code Verified',
                            text: 'Redirecting to admin panel...',
                            timer: 2000,
                            showConfirmButton: false
                                }).then(() => {
                                    window.location.href = 'Admin_login.php';
                                });
                        </script>";
                    } else {
                       echo "
                       <script src='js/sweet_alert.js'></script>
                        <script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Code',
                                text: 'Please try again.'
                            });
                        </script>";
                        
                    }
                } else {
                    echo"
                    <script src='js/sweet_alert.js'></script>
                    <script>
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Code Found',
                            text: 'Please request a new code.'
                        });
                    </script>";
                }
            }
        ?>
  <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
        <div class="verify-box">
            <h2>Enter Verification Code</h2>
            <form method="POST">
                <input type="number" name="code" autocomplete="new-password" placeholder="Enter code" required oninvalid="this.setCustomValidity('Please input the verification code !')" oninput="this.setCustomValidity('')">
                <input type="submit" value="Verify" class="verify">
                <div class="line"></div>
                <a href="Admin_email.php">back</a>
            </form>
        </div>


    </div>
<?php require "admin_panel_component/copyright_footer.php"; ?>
</body>
</html>