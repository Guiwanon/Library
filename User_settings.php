<?php
session_start();
require "database/config.php";

// Redirect if not logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// ✅ Default background and logo
$backgroundImage = "img/background.jpg";
$logoImage = "img/logo.png";

// ✅ Fetch background and logo from settings table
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

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch current user info
$query = "SELECT * FROM users WHERE user_id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Profile picture
if (!empty($user['profile_picture']) && file_exists("uploads/user_profile/" . $user['profile_picture'])) {
    $profile_picture = "uploads/user_profile/" . $user['profile_picture'];
} else {
    $profile_picture = "uploads/user_profile/default_user.png";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC Library - User Settings</title>
    <link rel="stylesheet" href="css/first.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>

    <style>
        /* ✅ Background with overlay */
        body {
            position: relative;
            background: url('<?php echo htmlspecialchars($backgroundImage); ?>') no-repeat center center fixed;
            background-size: cover;
            color: black;
            z-index: 0;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8); /* Dark overlay */
            z-index: -1;
        }

        /* ✅ Logo at top */
        .for_logo {
            text-align: center;
            margin-top: 20px;
        }
        .for_logo img {
            max-width: 75px;
        }

        /* ✅ Settings container */
        .settings_container {
            max-width: 700px;
            margin: 30px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
            color: black;
            position: relative;
        }

        .settings_container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .settings_container form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .settings_container label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        .settings_container input, .settings_container select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .settings_container button {
            grid-column: span 2;
            margin-top: 10px;
            background: #2e7d32;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
        }

        .settings_container button:hover {
            background: #1b5e20;
        }

        .profile_preview {
            text-align: center;
            margin-bottom: 15px;
            grid-column: span 2;
        }

        .profile_preview img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #2e7d32;
            object-fit: cover;
        }

        .back_link {
            text-align: center;
            margin-top: 15px;
            grid-column: span 2;
        }

        .back_link a {
            color: #2e7d32;
            text-decoration: none;
        }

        .back_link a:hover {
            text-decoration: underline;
        }

        /* Status check */
        .status_check {
            position: relative;
            bottom: 10px;
            right: 40px;
            background: #4caf50;
            color: white;
            padding: 4px 6px;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            border-radius: 50%;
        }

        /* Modal styling (for zooming image) */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            padding-top: 60px;
            left: 0;
            top: 0;
            width: 100%;    
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.9);
        }
        .modal-content {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 80%;
            transition: transform 0.3s ease;
            cursor: grab;
        }
        .close {
            position: absolute;
            top: 20px;
            right: 35px;
            color: #fff;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover { color: #bbb; }
    </style>
</head>

<body>
    <div class="for_logo">
        <img src="<?php echo htmlspecialchars($logoImage); ?>" alt="Library Logo">
    </div>

    <div class="settings_container">
    <h2>👤 User Profile</h2>

        <?php
        // ✅ Determine profile picture path
        if (!empty($user['profile_picture']) && file_exists("uploads/user_profile/" . $user['profile_picture'])) {
            $profile_picture = "uploads/user_profile/" . $user['profile_picture'];
        } else {
            $profile_picture = "uploads/user_profile/default_user.png";
        }

        // ✅ Determine active status
        $isActive = (isset($user['status']) && strtolower($user['status']) === 'active');
        ?>

        <div class="profile_preview">
            <div class="profile_image_wrapper">
                <img src="<?php echo htmlspecialchars($profile_picture); ?>" 
                    alt="Profile Picture" 
                    id="profileImage"
                    style="cursor: zoom-in;">
                <?php if ($isActive): ?>
                    <span class="status_check">✔</span>
                <?php endif; ?>
            </div>
            <br>
        </div>

        <!-- ✅ Modal for zoomed image -->
        <div id="imageModal" class="modal">
            <span class="close">&times;</span>
            <img class="modal-content" id="modalImg">
        </div>

        <script>
            const profileImage = document.getElementById("profileImage");
            const modal = document.getElementById("imageModal");
            const modalImg = document.getElementById("modalImg");
            const closeBtn = document.querySelector(".close");

            let scale = 1;

            // Open modal on click
            profileImage.addEventListener("click", () => {
                modal.style.display = "block";
                modalImg.src = profileImage.src;
                scale = 1; // reset zoom
                modalImg.style.transform = `scale(${scale})`;
            });

            // Close modal
            closeBtn.addEventListener("click", () => {
                modal.style.display = "none";
            });

            // Zoom with mouse wheel
            modalImg.addEventListener("wheel", (e) => {
                e.preventDefault();
                if (e.deltaY < 0) {
                    scale += 0.1; // zoom in
                } else {
                    scale = Math.max(0.5, scale - 0.1); // zoom out but not smaller than 50%
                }
                modalImg.style.transform = `scale(${scale})`;
            });
        </script>





        <form method="POST" enctype="multipart/form-data">

            <div style="grid-column: span 2;">
                <label for="fullname">Full Name</label>
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
            </div>

            <label for="email">Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label for="contact_number">Contact Number</label>
            <input type="text" name="contact_number" value="<?php echo htmlspecialchars($user['contact_number']); ?>" required>

            <label for="user_type">User Type</label>
            <select name="user_type" required>
                <option value="student" <?php if($user['user_type']=='student') echo 'selected'; ?>>Student</option>
                <option value="faculty" <?php if($user['user_type']=='faculty') echo 'selected'; ?>>Faculty</option>
                <option value="staff" <?php if($user['user_type']=='staff') echo 'selected'; ?>>Staff</option>
            </select>

            <label for="department">Department</label>
            <input type="text" name="department" value="<?php echo htmlspecialchars($user['department']); ?>">

            <label for="year">Year</label>
            <input type="text" name="year" value="<?php echo htmlspecialchars($user['year']); ?>">

            <label for="sf_id">SF ID</label>
            <input type="text" name="sf_id" value="<?php echo htmlspecialchars($user['sf_id']); ?>" required>

            <?php if (!$isActive): ?> 
            <div class="the_password" style="grid-column: span 2; display: flex; flex-direction: column; position: relative;">
                <label for="passwordInput" style="margin-bottom: 5px; font-weight: 500; color: #333;">
                    New Password <small style="color: gray;">(leave blank if not changing)</small>
                </label>

                <div style="position: relative; width: 100%; max-width: 400px;">
                    <input type="password" 
                        name="password" 
                        id="passwordInput" 
                        autocomplete="new-password" 
                        placeholder="Enter new password" 
                        style="padding: 10px 45px 10px 10px; 
                            border: 1px solid #ccc; 
                            border-radius: 6px; 
                            font-size: 14px; 
                            width: 100%; 
                            box-sizing: border-box;">

                    <!-- 👁 Toggle Eye Icon -->
                    <span class="material-symbols-outlined" id="toggleeye" 
                        style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); 
                            cursor: pointer; color: orange; font-size: 20px; user-select: none;">
                        visibility
                    </span>
                </div>
            </div>
            <script>
                const toggleEye = document.getElementById("toggleeye");
                const passwordInput = document.getElementById("passwordInput");

                if (toggleEye) {
                    toggleEye.addEventListener("click", () => {
                        const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
                        passwordInput.setAttribute("type", type);
                        toggleEye.textContent = type === "password" ? "visibility" : "visibility_off";
                    });
                }
            </script>
            <?php endif; ?>
            <?php if ($isActive): ?>
                    <div style="grid-column: span 2; text-align:center; background:#fff3cd; color:#856404; border:1px solid #ffeeba; padding:10px; border-radius:8px; margin-top:10px;">
                        ⚠️ Your account is active. Profile editing is disabled.
                    </div>
                <?php else: ?>
                    <button type="submit">💾 Save Changes</button>
            <?php endif; ?>

            <div class="back_link">
                <a href="User_dashboard.php">Back to Dashboard</a>
            </div>
        </form>
    </div>

    <?php
        if ($_SERVER['REQUEST_METHOD'] === "POST" && strtolower($user['status']) !== 'active') {

            $fullname       = trim($_POST['fullname']);
            $email          = trim($_POST['email']);
            $contact        = trim($_POST['contact_number']);
            $type           = trim($_POST['user_type']);
            $department     = trim($_POST['department']);
            $year           = trim($_POST['year']);
            $sf_id          = trim($_POST['sf_id']);
            $newPassword    = trim($_POST['password']);

            // Check duplicate email
            $checkEmail = $con->prepare("SELECT user_id FROM users WHERE email=? AND user_id!=?");
            $checkEmail->bind_param("si", $email, $user_id);
            $checkEmail->execute();
            if ($checkEmail->get_result()->num_rows > 0) $message = "duplicate_email";

            // Check duplicate SF ID
            $checkSF = $con->prepare("SELECT user_id FROM users WHERE sf_id=? AND user_id!=?");
            $checkSF->bind_param("si", $sf_id, $user_id);
            $checkSF->execute();
            if ($checkSF->get_result()->num_rows > 0) $message = "duplicate_sf_id";

            // Check if no changes
            if (
                $fullname === $user['fullname'] &&
                $email === $user['email'] &&
                $contact === $user['contact_number'] &&
                $type === $user['user_type'] &&
                $department === $user['department'] &&
                $year === $user['year'] &&
                $sf_id === $user['sf_id'] &&
                empty($newPassword)
            ) {
                $message = "no_change";
            }

            // If everything is valid → Update DB
            if (empty($message)) {

                if (!empty($newPassword)) {
                    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
                    $query = $con->prepare("UPDATE users SET fullname=?, email=?, contact_number=?, user_type=?, department=?, year=?, sf_id=?, password=?, updated_at=NOW() WHERE user_id=?");
                    $query->bind_param("ssssssssi", $fullname, $email, $contact, $type, $department, $year, $sf_id, $hashed, $user_id);
                } else {
                    $query = $con->prepare("UPDATE users SET fullname=?, email=?, contact_number=?, user_type=?, department=?, year=?, sf_id=?, updated_at=NOW() WHERE user_id=?");
                    $query->bind_param("sssssssi", $fullname, $email, $contact, $type, $department, $year, $sf_id, $user_id);
                }

                $message = ($query->execute()) ? "success" : "error";
            }
        }
    ?>



    <?php if ($message === "success"): ?>
        <script>
            Swal.fire({ icon: 'success', title: 'Profile Updated', text: 'Your profile has been updated successfully.' })
            .then(() => { window.location='User_settings.php'; });
        </script>
    <?php elseif ($message === "error"): ?>
        <script>
            Swal.fire({ icon: 'error', title: 'Update Failed', text: 'Something went wrong. Please try again.' });
        </script>
    <?php elseif ($message === "duplicate_email"): ?>
        <script>
            Swal.fire({ icon: 'warning', title: 'Duplicate Email', text: 'This email is already registered.' })
            .then(() => { window.location='User_settings.php'; });
        </script>
    <?php elseif ($message === "duplicate_sf_id"): ?>
        <script>
            Swal.fire({ icon: 'warning', title: 'Duplicate SF ID', text: 'This SF ID is already registered.' })
            .then(() => { window.location='User_settings.php'; });
        </script>
    <?php elseif ($message === "no_change"): ?>
        <script>
            Swal.fire({ icon: 'info', title: 'No Changes', text: 'No changes were made to your profile.' });
        </script>
    <?php endif; ?>

<script>
document.querySelector("form").addEventListener("submit", function (e) {
    const password = document.getElementById("passwordInput").value.trim();

    if (password.length > 0) { // only check if user entered a new password
        const strongPasswordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_\-+=<>?{}[\]~]).{8,}$/;

        if (!strongPasswordPattern.test(password)) {
            e.preventDefault();
            Swal.fire({
                icon: "warning",
                title: "Weak Password",
                text: "Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character."
            });
        }
    }
});
</script>

</body>
</html>
