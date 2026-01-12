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
    <title>SCC Library - Register</title>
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

        <div class="admin">
            <a href="Admin_email.php" class="icon"><span class="material-symbols-outlined">admin_panel_settings</span></a>
            <a href="Admin_email.php" class="text">Admin</a>
        </div>

        <div class="admin_login_form">
            <form action="" method="post">
                <h2>User Registration</h2>
                <div class="form">
                    <input type="email" name="email" placeholder="Email Address" required>
                    <div class="the_password">
                        <input type="password" name="password" id="password" autocomplete="new-password" placeholder="Password" 
                            required oninvalid="this.setCustomValidity('Please input password !')" 
                            oninput="this.setCustomValidity('')">
                        <span class="material-symbols-outlined" id="toggleeye">visibility</span>
                    </div>  
                    <input type="submit" name="register" value="Register" class="admin_login">
                    <div class="options">
                        <a href="index.php">Already have an account?</a>
                    </div>
                </div>
            </form>

<?php
if (isset($_POST['register'])) {
    $email    = trim($_POST['email']);
    $password_raw = trim($_POST['password']);

    // ✅ Set timezone to Philippine Time
    date_default_timezone_set('Asia/Manila');

    // ✅ Strong password regex
    $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[_<>@$!%*?&])[A-Za-z\d_<>@$!%*?&]{8,}$/";

    if (!preg_match($pattern, $password_raw)) {
        echo "
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Weak Password!',
                text: 'Password must be at least 8 characters long and include an uppercase, lowercase, number, and special character.'
            });
        </script>";
        exit();
    }

    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    // Check if email exists in users table
    $checkUser = $con->prepare("SELECT user_id FROM users WHERE email = ?");
    $checkUser->bind_param("s", $email);
    $checkUser->execute();
    $checkUser->store_result();

    // Check if email exists in admin_password table
    $checkAdmin = $con->prepare("SELECT admin_id FROM admin_password WHERE email = ?");
    $checkAdmin->bind_param("s", $email);
    $checkAdmin->execute();
    $checkAdmin->store_result();

    if ($checkUser->num_rows > 0 || $checkAdmin->num_rows > 0) {
        echo "
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Email Already Exists!',
                text: 'Please use another email.'
            });
        </script>";
    } else {
        // Generate OTP
        $otp = rand(100000, 999999);

        $status          = "unverified";
        $created_at      = date("Y-m-d H:i:s"); // ✅ Now uses Asia/Manila time
        $updated_at      = date("Y-m-d H:i:s"); // ✅ Same timezone
        $profile_picture = "default.png";

        $stmt = $con->prepare("INSERT INTO users 
            (email, password, status, created_at, updated_at, profile_picture, sec_code) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("sssssss", 
            $email, $password, $status, $created_at, $updated_at, $profile_picture, $otp
        );

        if ($stmt->execute()) {
            $_SESSION['verify_email'] = $email;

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
                $mail->Subject = 'SCC Library - Email Verification Code';
                $mail->Body    = "
                    <h2>Hello,</h2>
                    <p>Your verification code is: <b>$otp</b></p>
                    <p>Please enter this code to verify your account.</p>
                    <br><p>- SCC Library</p>
                ";

                $mail->send();

                echo "
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Registration Successful!',
                        text: 'We sent a verification code to your email. Please verify your account.',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = 'User_email_verification.php';
                    });
                </script>";
            } catch (Exception $e) {
                echo "
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Email Failed!',
                        text: 'Could not send OTP. Error: {$mail->ErrorInfo}'
                    });
                </script>";
            }
        } else {
            echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Registration Failed!',
                    text: 'Something went wrong. Please try again.'
                });
            </script>";
        }
    }
}
?>
        </div>
    </div>  

    <script>
        document.querySelector("form").addEventListener("submit", function(e) {
            const password = document.getElementById("password").value;
            const pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[_<>@$!%*?&])[A-Za-z\d_<>@$!%*?&]{8,}$/;

            if (!pattern.test(password)) {
                e.preventDefault(); // stop form submit
                Swal.fire({
                    icon: 'warning',
                    title: 'Weak Password!',
                    text: 'Password must be at least 8 characters and include: uppercase, lowercase, number, and special character.'
                });
            }
        });
    </script>
    <script>
        const toggleEye = document.getElementById("toggleeye");
        const passwordInput = document.getElementById("password");

        toggleEye.addEventListener("click", () => {
            const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
            passwordInput.setAttribute("type", type);
            toggleEye.textContent = type === "password" ? "visibility" : "visibility_off";
        });
    </script>

<?php require "admin_panel_component/copyright_footer.php"; ?>
</body>
</html>
