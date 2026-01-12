<?php 
session_start(); 

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: Admin_panel.php");
    exit();
}

// 🔒 Require verified email session
if (
    !isset($_SESSION['email']) || 
    !isset($_SESSION['email_verified']) || 
    $_SESSION['email_verified'] !== true
) {
    header("Location: Admin_email.php");
    exit();
}

$lockDuration = 20; // Lock duration in seconds  15 * 60
if (!isset($_SESSION['login_attempt'])) {
    $_SESSION['login_attempt'] = 0;
}
if (isset($_SESSION['locked'])) {
    $remaining = $lockDuration - (time() - $_SESSION['locked']);
    if ($remaining <= 0) {
        unset($_SESSION['locked']);
        unset($_SESSION['login_attempt']);
        echo "<script>window.location.href = window.location.href + '?t=' + Date.now();</script>";
        exit;
    }
} else {
    $remaining = 0;
}
require "database/config.php";
?>

  <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scc library</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="js/sweet_alert.js"></script>
    <script src="js/prevent_back.js"></script>
</head>
<body>
    <div class="container">
        <div class="for_logo">
            <img src="img/logo.png" alt="">
        </div>
        <div class="for_bg">
            <img src="img/background.jpg" alt="">
        </div>
        
        <div class="admin_login_form">
            <form action="" method="post">
                <h2>Login as Admin</h2>
                <div class="form">
                    <input type="text" name="uname" autocomplete="new-password" placeholder="Username" required oninvalid="this.setCustomValidity('Please input username !')" oninput="this.setCustomValidity('')">
                    <div class="the_password">
                        <input type="password" name="password" id="password" autocomplete="new-password" placeholder="Password" required oninvalid="this.setCustomValidity('Please input password !')" oninput="this.setCustomValidity('')">
                        <span class="material-symbols-outlined" id="toggleeye">visibility</span>
                    </div>
  <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
                    <?php if (isset($_SESSION['locked'])): ?>
                        <script>
                            let remaining = <?= $remaining ?>;
                            Swal.fire({
                                title: "Too Many Attempts!",
                                html: "Please wait <b><span id='countdown'></span></b> before trying again.",
                                icon: "warning",
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    const countdownEl = document.getElementById("countdown");
                                    function updateCountdown() {
                                        const mins = Math.floor(remaining / 60);
                                        const secs = remaining % 60;
                                        countdownEl.textContent = `${mins}m ${secs < 10 ? '0' : ''}${secs}s`;
                                        remaining--;
                                        if (remaining >= 0) {
                                            setTimeout(updateCountdown, 1000);
                                        } else {
                                            const url = new URL(window.location.href);
                                            url.searchParams.set('t', Date.now());
                                            window.location.href = url.toString();
                                        }
                                    }
                                    updateCountdown();
                                }
                            });
                        </script>
                    <?php else: ?>
                        <input type="submit" name="submit" value="Login" class="admin_login">
                    <?php endif; ?>
 <!-- ------------------------------------------------------------------------------------------------------------------------------ -->                   
                </div>
            </form>
<!-- ------------------------------------------------------------------------------------------------------------------------------ -->
            <?php 
            if (isset($_POST['submit']) && !isset($_SESSION['locked'])) {
                $username = $_POST['uname'];
                $password = $_POST['password'];

                $sql = "SELECT * FROM admin_password WHERE username = '$username'";
                $result = $con->query($sql);
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    if ($password === $row['password']) {
                        // Successful login
                        $_SESSION['login_attempt'] = 0;
                        unset($_SESSION['locked']);
                        $_SESSION['admin_logged_in'] = true;

                        // ✅ Store admin info for later use
                        $_SESSION['admin_id']  = $row['admin_id'];
                        $_SESSION['fullname'] = $row['fullname'];
                        $_SESSION['email']    = $row['email'];
                        $_SESSION['username'] = $row['username'];

                        $_SESSION['login_success'] = true;

                        header("Location: Admin_panel.php");
                        exit();
                    }
                     else {
                        $_SESSION['login_attempt']++;
                        echo "<script>Swal.fire({title: 'Warning!', text: 'Password is incorrect!', icon: 'warning'});</script>";
                    }
                } else {
                    $_SESSION['login_attempt']++;
                    echo "<script>Swal.fire({title: 'Warning!', text: 'Username is incorrect!', icon: 'warning'});</script>";
                }

                if ($_SESSION['login_attempt'] > 4) {
                    $_SESSION['locked'] = time();
                    echo "<script>window.location.href = window.location.href + '?t=' + Date.now();</script>";
                    exit;
                }
            }
            ?>
 <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
        </div>
    </div>
<!-- ------------------------------------------------------------------------------------------------------------------------------ -->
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
