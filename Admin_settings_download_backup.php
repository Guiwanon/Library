<?php 
require "admin_panel_component/Top_nav_part.php";

// Make sure the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

// Initialize message variable to prevent undefined warnings
$message = "";
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Download Backup</title>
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
            text-align: center;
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
        .settings-card button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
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
            background-color: #0056b3;
            transform: translateY(-2px);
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
                <li style="background-color: green;"><a href="#">Download backup</a></li>
                <li><a href="Admin_change_background.php">Change theme</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="settings-card">
                <h2>Download Database Backup</h2>
                <form id="downloadBackupForm" action="backup/download_backup.php" method="POST">
                    <p>Click the button below to download the latest database backup.</p>
                    <button type="submit">Download Backup</button>
                </form>

            </div>
        </div>
    </div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>

<script>
document.getElementById('downloadBackupForm').addEventListener('submit', function(e) {
    e.preventDefault(); // prevent immediate form submission

    Swal.fire({
        title: 'Download Backup?',
        text: "Are you sure you want to download the latest database backup?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Download',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit the form if confirmed
            this.submit();
        }
    });
});
</script>


</body>
</html>
