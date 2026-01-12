    <?php
    require "database/config.php"; 
    require "admin_panel_component/Top_nav_part.php";

    // Make sure the admin is logged in
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: Admin_login.php");
        exit();
    }

    // Check if we have admin_id in session
    if (!isset($_SESSION['admin_id'])) {
        echo "<script>alert('Session expired. Please log in again.'); window.location='Admin_login.php';</script>";
        exit();
    }

    $admin_id = $_SESSION['admin_id'];
    $message = ""; // feedback message for SweetAlert

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $fullname = trim($_POST['fullname']);
        $email    = trim($_POST['email']);
        $username = trim($_POST['username']);
        $password = isset($_POST['password']) ? trim($_POST['password']) : "";

        // ✅ Step 1: Check for duplicate email
        $checkSql = "SELECT admin_id FROM admin_password WHERE email = ? AND admin_id != ?";
        $checkStmt = mysqli_prepare($con, $checkSql);
        mysqli_stmt_bind_param($checkStmt, "si", $email, $admin_id);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            // Email already exists for another admin
            $message = "duplicate_email";
        } else {
            // ✅ Step 2: Build update query
            if (!empty($password)) {
                // Hash the new password securely
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $sql = "UPDATE admin_password 
                        SET fullname = ?, email = ?, username = ?, password = ?
                        WHERE admin_id = ?";
                $stmt = mysqli_prepare($con, $sql);
                mysqli_stmt_bind_param($stmt, "ssssi", $fullname, $email, $username, $hashedPassword, $admin_id);
            } else {
                $sql = "UPDATE admin_password 
                        SET fullname = ?, email = ?, username = ?
                        WHERE admin_id = ?";
                $stmt = mysqli_prepare($con, $sql);
                mysqli_stmt_bind_param($stmt, "sssi", $fullname, $email, $username, $admin_id);
            }

            if ($stmt && mysqli_stmt_execute($stmt)) {
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    // ✅ Updated successfully
                    $_SESSION['fullname'] = $fullname;
                    $_SESSION['email'] = $email;
                    $_SESSION['username'] = $username;
                    $message = "success";
                } else {
                    // ⚠️ No changes were made
                    $message = "no_change";
                }
            } else {
                $message = "error";
            }

            if ($stmt) {
                mysqli_stmt_close($stmt);
            }
        }

        mysqli_stmt_close($checkStmt);
    }
    ?>



    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Admin Settings</title>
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
            .settings-card form {
                display: flex;
                flex-direction: column;
            }
            .settings-card label {
                margin-bottom: 5px;
                font-weight: bold;
                color: #555;
            }
            .settings-card input {
                padding: 12px;
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 8px;
                font-size: 1em;
                background-color: #f9f9f9;
            }
            .settings-card input:focus {
                outline: none;
                border-color: #007bff;
                box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
            }
            .settings-card button {
                background-color: #007bff;
                color: white;
                padding: 12px 20px;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-size: 1em;
                font-weight: bold;
                margin-top: 10px;
                transition: background-color 0.3s ease, transform 0.2s ease;
            }
            .settings-card button:hover {
                background-color: #0056b3;
                transform: translateY(-2px);
            }
            .password-wrapper {
                position: relative;
                display: flex;
                align-items: center;
            }

            .password-wrapper input {
                width: 100%;
                padding: 12px;
                padding-right: 40px; /* space for the icon */
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 8px;
                font-size: 1em;
                background-color: #f9f9f9;
                box-sizing: border-box;
            }

            .password-wrapper .material-symbols-outlined {
                position: absolute;
                right: 12px;
                top: 50%;
                transform: translateY(-80%); /* ✅ keeps it perfectly centered */
                cursor: pointer;
                font-size: 22px;
                color: #555;
                user-select: none;
            }


        </style>
    </head>
    <body>

    <div class="right">
        <div class="content">
            <div class="top">   
                <ul>
                    <li style="background-color: green;"><a href="#">Change my Info</a></li>
                    <li><a href="Admin_add_admin.php">Add Admin</a></li>
                    <li><a href="Admin_change_borrowing_duration.php">Borrowing duration</a></li>
                    <li><a href="Admin_settings_download_backup.php">Download backup</a></li>
                    <li><a href="Admin_change_background.php">Change theme</a></li>
                </ul>
            </div>

            <div class="main-content">
                <div class="settings-card">
                    <h2>Change My Info</h2>
                    <form id="changeInfoForm" method="POST">
                        <label for="fullname">Full Name:</label>
                        <input type="text" id="fullname" name="fullname" 
                            value="<?php echo htmlspecialchars($_SESSION['fullname'] ?? ''); ?>" 
                            autocomplete="new-password" required>

                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" 
                            value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" 
                            autocomplete="new-password" required>

                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" 
                            value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>" 
                            autocomplete="new-password" required>

                        <label for="password">New Password (leave blank to keep current)  :</label>   
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" autocomplete="new-password">
                            <span id="togglePassword" class="material-symbols-outlined">visibility</span>
                        </div>

                        <button type="submit">Save Changes</button>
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
            text: 'Your information has been updated successfully.',
            icon: 'success'
        }).then(() => {
            window.location='Admin_settings.php';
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
        <?php elseif ($message === "duplicate_email"): ?>
        <script>
        Swal.fire({
            title: 'Duplicate Email!',
            text: 'This email is already in use by another admin.',
            icon: 'warning'
        });
        </script>
        <?php elseif ($message === "no_change"): ?>
        <script>
        Swal.fire({
            title: 'No Changes',
            text: 'No changes were made to your information.',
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
