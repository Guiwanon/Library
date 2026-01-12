<?php 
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
                use PHPMailer\PHPMailer\PHPMailer;
                use PHPMailer\PHPMailer\Exception;

                require 'PHPMailer/src/PHPMailer.php';
                require 'PHPMailer/src/SMTP.php';
                require 'PHPMailer/src/Exception.php';

                session_start();
                if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
                    header("Location: Admin_panel.php");
                    exit();
                }

                if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["email"])) {
                    $email = $_POST["email"];

                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo "
                        <script src='js/sweet_alert.js'></script>
                        <script>
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Invalid Email',
                                    text: 'Please enter a valid email address.'
                                });
                        </script>";
                    }
                     // 2. Check if email exists in DB
                    $stmt = $con->prepare("SELECT * FROM admin_password WHERE email = ?");
                    $stmt->bind_param("s", $email);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows == 0) {
                        echo "
                        <script src='js/sweet_alert.js'></script>
                        <script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Email Not Found',
                                text: 'Admin is not associated with this email.'
                                }).then(() => {
                                    window.location.href = 'index.php';
                                });
                        </script>";
                        exit;
                    }

                    $verificationCode = rand(100000, 999999);

                    $_SESSION['email'] = $email;
                    $_SESSION['verification_code'] = $verificationCode;

                    $mail = new PHPMailer(true);

                    try {
                        // Server settings
                        $mail->isSMTP();
                        $mail->Host       = 'smtp.gmail.com';
                        $mail->SMTPAuth   = true;
                        $mail->Username   = 'testemailforlibrary@gmail.com';          // Your Gmail address  
                        $mail->Password   = 'dith fbrd ihaf cvxq';       // Gmail App Password   //link:  https://myaccount.google.com/apppasswords
                        $mail->SMTPSecure = 'tls';
                        $mail->Port       = 587;

                        // Recipients
                        $mail->setFrom('yourgmail@gmail.com', 'Library System');
                        $mail->addAddress($email);

                        // Content
                        $mail->isHTML(false);
                        $mail->Subject = 'Your Admin Verification Code';
                        $mail->Body    = "Hello Admin,\n\nYour verification code is: $verificationCode";

                        $mail->send();

                        echo "
                            <script src='js/sweet_alert.js'></script>
                            <script>
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Verification Sent',
                                    text: 'Check your email Admin for the verification code.',
                                    confirmButtonText: 'Continue'
                                }).then(() => {
                                    window.location.href = 'Admin_input_code.php';
                                });
                            </script>";
                        exit;
                      
                    } catch (Exception $e) {
                        
                    }
                }
            ?>
<!-- ------------------------------------------------------------------------------------------------------------------------------ -->
        <div class="for_admin_email">
            <form action="" method="post">
                <h1>Trying to access the admin side...</h1>
                <div class="form">
                    <input type="text" name="email" placeholder="Email" autocomplete="new-password" required oninvalid="this.setCustomValidity('Please input the email admin!')" oninput="this.setCustomValidity('')">
                    <button type="submit" name="code" class="code">Send code</button>
                    <div class="line"></div>
                    <a href="index.php">Back</a>
                </div>
            </form>
        </div>

    </div>
<?php require "admin_panel_component/copyright_footer.php"; ?>
</body>
</html>