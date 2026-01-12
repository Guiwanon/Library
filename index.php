<?php
session_start();
require "database/config.php";

// 🚫 Prevent back button caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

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


// ✅ Redirect to dashboard if already logged in
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header("Location: User_dashboard.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC Library - Login</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        <div class="admin">
            <a href="Admin_email.php" class="icon"><span class="material-symbols-outlined">admin_panel_settings</span></a>
            <a href="Admin_email.php" class="text">Admin</a>
        </div>

        <div class="admin_login_form">
            <form action="" method="post">
                <h2>User Login</h2>
                <div class="form">
                    <input type="email" name="email" autocomplete="new-password" placeholder="Email Address" 
                        required oninvalid="this.setCustomValidity('Please input email !')" 
                        oninput="this.setCustomValidity('')">
                    
                    <div class="the_password">
                        <input type="password" name="password" id="password" autocomplete="new-password" placeholder="Password" 
                            required oninvalid="this.setCustomValidity('Please input password !')" 
                            oninput="this.setCustomValidity('')">
                        <span class="material-symbols-outlined" id="toggleeye">visibility</span>
                    </div>  
                    <input type="submit" name="submit" value="Login" class="admin_login">
                    <div class="options">
                        <a href="User_register.php">Register</a>
                        <a href="User_forgot_password.php">Forgot Password?</a>
                    </div>
                </div>
            </form>

            <?php
            if (isset($_POST['submit'])) {
                $email = trim($_POST['email']);
                $password = trim($_POST['password']);

                // ✅ Allow all users to log in except those with 'deactivated' status
                $stmt = $con->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();



                if ($user) {
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_logged_in'] = true;
                        $_SESSION['user_id']   = $user['user_id'];
                        $_SESSION['email']     = $user['email'];

                        // ✅ Check if profiling is done (fullname not empty)
                        if (!empty($user['fullname'])) {
                            $_SESSION['fullname'] = $user['fullname'];
                            echo "
                            <script>
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Login Successful!',
                                    text: 'Welcome back, " . htmlspecialchars($user['fullname']) . "!',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.href = 'User_dashboard.php'; // redirect to dashboard
                                });
                            </script>";
                        } else {
                            echo "
                            <script>
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Login Successful!',
                                    text: 'Welcome! Please complete your profile.',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.href = 'User_profiling.php'; // redirect to profiling
                                });
                            </script>";
                        }
                        exit();
                    } else {
                        echo "
                        <script>
                            Swal.fire({
                                icon: 'warning',
                                title: 'Invalid Password!',
                                text: 'Please try again.'
                            });
                        </script>";
                    }
                } else {
                    echo "
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Login Failed!',
                            text: 'Email not found or account inactive.'
                        });
                    </script>";
                }
            }
            ?>
        </div>
    </div>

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
