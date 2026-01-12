<?php
require "database/config.php"; 
require "admin_panel_component/Top_nav_part.php";

// Ensure admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

// Initialize message variable
$message = "";

// Fetch current settings
$currentBackground = "";
$currentLogo = "";
$settingsSql = "SELECT background_image, logo_image FROM settings WHERE settings_id = 1";
$result = mysqli_query($con, $settingsSql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $currentBackground = $row['background_image'];
    $currentLogo = $row['logo_image'];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ===== Background Upload =====
    if (isset($_FILES['background']) && $_FILES['background']['error'] === 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $fileType = mime_content_type($_FILES['background']['tmp_name']);

        if (!in_array($fileType, $allowedTypes)) {
            $message = "invalid_bg_file";
        } else {
            $targetDir = "img/";
            $fileName = "background_" . time() . "_" . basename($_FILES['background']['name']);
            $targetFile = $targetDir . $fileName;

            // Move uploaded file to img folder
            if (move_uploaded_file($_FILES['background']['tmp_name'], $targetFile)) {

                // Update only the filename in the DB
                $sql = "UPDATE settings SET background_image = ? WHERE settings_id = 1";
                $stmt = mysqli_prepare($con, $sql);
                mysqli_stmt_bind_param($stmt, "s", $fileName);
                $updated = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if ($updated) {
                    $message = "bg_success";
                    $currentBackground = $fileName;
                } else {
                    $message = "db_update_failed";
                }

            } else {
                $message = "bg_upload_failed";
            }
        }
    }

    // ===== Logo Upload =====
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $fileType = mime_content_type($_FILES['logo']['tmp_name']);

        if (!in_array($fileType, $allowedTypes)) {
            $message = "invalid_logo_file";
        } else {
            $targetDir = "img/";
            $fileName = "logo_" . time() . "_" . basename($_FILES['logo']['name']);
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetFile)) {

                $sql = "UPDATE settings SET logo_image = ? WHERE settings_id = 1";
                $stmt = mysqli_prepare($con, $sql);
                mysqli_stmt_bind_param($stmt, "s", $fileName);
                $updated = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if ($updated) {
                    $message = "logo_success";
                    $currentLogo = $fileName;
                } else {
                    $message = "db_update_failed";
                }

            } else {
                $message = "logo_upload_failed";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Background & Logo</title>
    <link rel="stylesheet" href="css/admin_second.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    .main-content {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 80vh;
        gap: 20px; /* space between forms */
        padding: 20px;
        box-sizing: border-box;
        flex-wrap: wrap;
    }
    .settings-card {
        background-color: #fff;
        padding: 20px; /* reduced from 30px */
        border-radius: 8px; /* slightly smaller radius */
        box-shadow: 0 3px 10px rgba(0,0,0,0.1); /* lighter shadow */
        width: 100%;
        max-width: 300px; /* smaller width */
        text-align: left;
        transition: transform 0.2s ease-in-out;
    }
    .settings-card:hover {
        transform: translateY(-3px); /* smaller hover effect */
    }
    .settings-card h2 {
        text-align: center;
        margin-bottom: 15px; /* reduced spacing */
        color: #333;
        font-size: 1.4em; /* smaller font */
    }
    .settings-card form {
        display: flex;
        flex-direction: column;
    }
    .settings-card label {
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
        font-size: 0.9em;
    }
    .settings-card input[type="file"] {
        padding: 5px; /* smaller padding */
        margin-bottom: 10px; /* reduced spacing */
        font-size: 0.9em;
    }
    .settings-card button {
        background-color: #007bff;
        color: white;
        padding: 8px 15px; /* smaller button */
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.9em; /* smaller font */
        font-weight: bold;
        margin-top: 5px;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }
    .settings-card button:hover {
        background-color: #0056b3;
        transform: translateY(-1px);
    }
    .current-image {
        margin-bottom: 10px; /* smaller spacing */
        text-align: center;
    }
    .current-image img {
        max-width: 100%;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
</style>

</head>
<body>

<div class="right">
    <div class="content">
        <div class="top">   
            <ul>
                <li><a href="Admin_settings.php">Change my Info</a></li>
                <li><a href="Admin_add_admin.php">Add Admin</a></li>
                <li><a href="Admin_change_borrowing_duration.php">Borrowing duration</a></li>
                <li><a href="Admin_settings_download_backup.php">Download backup</a></li>
                <li style="background-color: green;"><a href="#">Change theme</a></li>
            </ul>
        </div>

        <div class="main-content">
            <!-- Background Form -->
            <div class="settings-card">
                <h2>Change Background</h2>
                <?php if (!empty($currentBackground)): ?>
                <div class="current-image">
                    <label>Current Background:</label>
                    <img src="img/<?php echo htmlspecialchars($currentBackground); ?>" alt="Current Background">
                </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <label for="background">Choose New Background Image:</label>
                    <input type="file" id="background" name="background" accept="image/*">
                    <button type="submit">Save Background</button>
                </form>
            </div>

            <!-- Logo Form -->
            <div class="settings-card">
                <h2>Change Logo</h2>
                <?php if (!empty($currentLogo)): ?>
                <div class="current-image">
                    <label>Current Logo:</label>
                    <img src="img/<?php echo htmlspecialchars($currentLogo); ?>" alt="Current Logo">
                </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <label for="logo">Choose New Logo Image:</label>
                    <input type="file" id="logo" name="logo" accept="image/*">
                    <button type="submit">Save Logo</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>

<!-- SweetAlert Feedback -->
<?php if ($message === "bg_success"): ?>
<script>
Swal.fire({
    title: 'Success!',
    text: 'Background image updated successfully.',
    icon: 'success'
}).then(() => { window.location='Admin_change_background.php'; });
</script>
<?php elseif ($message === "invalid_bg_file"): ?>
<script>
Swal.fire({
    title: 'Invalid File!',
    text: 'Please upload a valid image for background (JPEG, PNG, GIF).',
    icon: 'warning'
});
</script>
<?php elseif ($message === "bg_upload_failed"): ?>
<script>
Swal.fire({
    title: 'Upload Failed!',
    text: 'Failed to upload the background image. Please try again.',
    icon: 'error'
});
</script>
<?php elseif ($message === "logo_success"): ?>
<script>
Swal.fire({
    title: 'Success!',
    text: 'Logo updated successfully.',
    icon: 'success'
}).then(() => { window.location='Admin_change_background.php'; });
</script>
<?php elseif ($message === "invalid_logo_file"): ?>
<script>
Swal.fire({
    title: 'Invalid File!',
    text: 'Please upload a valid image for logo (JPEG, PNG, GIF).',
    icon: 'warning'
});
</script>
<?php elseif ($message === "logo_upload_failed"): ?>
<script>
Swal.fire({
    title: 'Upload Failed!',
    text: 'Failed to upload the logo image. Please try again.',
    icon: 'error'
});
</script>
<?php endif; ?>

</body>
</html>
