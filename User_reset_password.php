<?php
session_start();
require "database/config.php";

// ✅ Check if reset token is passed
if (!isset($_GET['token'])) {
    die("Invalid request.");
}   
$token = $_GET['token'];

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

// ✅ Validate token against DB
$stmt = $con->prepare("SELECT user_id FROM users WHERE sec_code = ? LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $user_id = $row['user_id']; // ✅ Safe: matched by token
} else {
    die("Invalid or expired reset link.");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC Library - Reset Password</title>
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
                <h2 style="margin-top: 100px;">🔑 Reset Password</h2>
                <div class="form">
                    <input type="text" name="password" id="password" placeholder="Enter New Password" required>
                    <input type="text" name="confirm_password" id="confirm_password" placeholder="Confirm New Password" required>
                    <input type="submit" name="reset_password" value="Reset Password" class="admin_login">
                    <div class="options">
                        <a href="index.php">Back to Login</a>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <?php
        // ✅ Handle form submit
        if (isset($_POST['reset_password'])) {
            $new_password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            // ✅ Validation pattern (Uppercase, Lowercase, Number, Special Char, Min 8)
            $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[_<>@$!%*?&])[A-Za-z\d_<>@$!%*?&]{8,}$/";

            if ($new_password !== $confirm_password) {
                echo "
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Password Mismatch',
                        text: 'Your passwords do not match. Please try again.'
                    });
                </script>";
            } elseif (!preg_match($pattern, $new_password)) {
                echo "
                <script>
                    Swal.fire({
                        icon: 'warning',
                        title: 'Weak Password!',
                        text: 'Password must be at least 8 characters and include uppercase, lowercase, number, and special character ( _ < > @$!%*?& ).'
                    });
                </script>";
            } else {
                // ✅ Hash password
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);

                $stmt = $con->prepare("UPDATE users SET password = ?, sec_code = NULL, updated_at = NOW() WHERE user_id = ?");
                $stmt->bind_param("si", $hashed, $user_id);

                if ($stmt->execute()) {
                    echo "
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Password Reset Successful!',
                            text: 'You can now log in with your new password.'
                        }).then(() => {
                            window.location.href = 'index.php';
                        });
                    </script>";
                    exit();
                } else {
                    echo "
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong, please try again.'
                        });
                    </script>";
                }
                $stmt->close();
            }
        }

    ?>

    <script>
    // ✅ Client-side validation
    document.querySelector("form").addEventListener("submit", function(e) {
        const password = document.getElementById("password").value;
        const confirm = document.getElementById("confirm_password").value;
        const pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[_<>@$!%*?&])[A-Za-z\d_<>@$!%*?&]{8,}$/;

        if (password !== confirm) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Password Mismatch',
                text: 'Your passwords do not match.'
            });
        } else if (!pattern.test(password)) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Weak Password!',
                text: 'Password must be at least 8 characters and include uppercase, lowercase, number, and special character ( _ < > @$!%*?& ).'
            });
        }
    });
    </script>
<?php require "admin_panel_component/copyright_footer.php"; ?>
</body>
</html>
