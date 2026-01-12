<?php
require "database/config.php"; 
require "admin_panel_component/Top_nav_part.php";

// Make sure the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

$message = ""; // SweetAlert feedback

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($fullname) || empty($email) || empty($username) || empty($password)) {
        $message = "empty_fields";
    } else {
       // ✅ Check for duplicate email only
        $checkSql = "SELECT admin_id FROM admin_password WHERE email = ?";
        $checkStmt = mysqli_prepare($con, $checkSql);
        mysqli_stmt_bind_param($checkStmt, "s", $email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $message = "duplicate";
        } else {
            // ✅ Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // ✅ Insert new admin
            $sql = "INSERT INTO admin_password (fullname, email, username, password) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $fullname, $email, $username, $hashedPassword);

            if ($stmt && mysqli_stmt_execute($stmt)) {
                $message = "success";
            } else {
                $message = "error";
            }

            if ($stmt) mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($checkStmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Admin</title>
    <link rel="stylesheet" href="css/admin_second.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .main-content {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh; 
            padding: 20px;
            box-sizing: border-box;
        }
        .settings-card {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: left;
            transition: transform 0.3s ease-in-out;
        }
        .settings-card:hover {
            transform: translateY(-5px);
        }
        .settings-card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            font-size: 1.8em;
        }
        .settings-card label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .settings-card input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            background-color: #f9f9f9;
            box-sizing: border-box;
        }
        .settings-card input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }
        .settings-card button {
            width: 100%; /* make it same width as inputs */
            padding: 12px; /* same padding as inputs */
            margin-bottom: 15px; /* align with inputs spacing */
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            font-weight: bold;
            margin-top: 10px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .settings-card button:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-wrapper input {
            padding-right: 40px;
        }
        .password-wrapper .material-symbols-outlined {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-80%);
            cursor: pointer;
            font-size: 22px;
            color: #555;
            user-select: none;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
</head>
<body>

<div class="right">
    <div class="content">
        <div class="top">   
            <ul>
                <li><a href="Admin_settings.php">Change my Info</a></li>
                <li style="background-color: green;"><a href="#">Add Admin</a></li>
                <li><a href="Admin_change_borrowing_duration.php">Borrowing duration</a></li>
                <li><a href="Admin_settings_download_backup.php">Download backup</a></li>
                <li><a href="Admin_change_background.php">Change theme</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="settings-card">
                <h2>Add New Admin</h2>
                <form method="POST">
                    <label for="fullname">Full Name:</label>
                    <input type="text" id="fullname" name="fullname" autocomplete="new-password" required>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" autocomplete="new-password" required>

                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" autocomplete="new-password" required>

                    <label for="password">Password:</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" autocomplete="new-password" required>
                        <span id="togglePassword" class="material-symbols-outlined">visibility</span>
                    </div>

                    <button type="submit">Add Admin</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>

<?php if ($message === "success"): ?>
<script>
Swal.fire({
    title: 'Success!',
    text: 'New admin has been added successfully.',
    icon: 'success'
}).then(() => {
    window.location='Admin_add_admin.php';
});
</script>
<?php elseif ($message === "error"): ?>
<script>
Swal.fire({
    title: 'Error!',
    text: 'Something went wrong. Please try again.',
    icon: 'error'
});
</script>
<?php elseif ($message === "duplicate"): ?>
<script>
Swal.fire({
    title: 'Duplicate!',
    text: 'This email or username is already in use.',
    icon: 'warning'
});
</script>
<?php elseif ($message === "empty_fields"): ?>
<script>
Swal.fire({
    title: 'Missing Fields',
    text: 'Please fill in all fields.',
    icon: 'info'
});
</script>
<?php endif; ?>

<script>
document.getElementById("togglePassword").addEventListener("click", function () {
    const passwordInput = document.getElementById("password");
    const isPassword = passwordInput.getAttribute("type") === "password";
    passwordInput.setAttribute("type", isPassword ? "text" : "password");
    this.textContent = isPassword ? "visibility_off" : "visibility";
});
</script>

</body>
</html>
