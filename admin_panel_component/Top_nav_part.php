<?php
session_start();
ob_start();
require "database/config.php"; 

// Check if the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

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

// Show SweetAlert only once after successful login
if (isset($_SESSION['login_success']) && $_SESSION['login_success'] === true) {
    echo '
    <script src="js/sweet_alert.js"></script>
    <script>
        window.addEventListener("load", function () {
            Swal.fire({
                icon: "success",
                title: "Login Successful",
                text: "You have accessed the admin panel successfully..."
            });
        });
    </script>';
    
    unset($_SESSION['login_success']);
}

require_once 'admin_panel_component/Admin_auto_overdue_sent.php'; 
sendOverdueEmailsToAllUsers($con);



// Auto-remove pending requests older than 2 days
$two_days_ago = date('Y-m-d H:i:s', strtotime('-2 days'));

// Select expired pending requests
$stmt = $con->prepare("
    SELECT br.borrow_id, br.book_id, br.quantity
    FROM borrower br
    WHERE br.status = 'pending' AND br.borrow_date <= ?
");
$stmt->bind_param("s", $two_days_ago);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $borrow_id = $row['borrow_id'];
    $book_id   = $row['book_id'];
    $quantity  = (int)$row['quantity'];

    // Return quantity to book's carrier_type_term
    $updateBook = $con->prepare("
        UPDATE books 
        SET carrier_type_term = carrier_type_term + ? 
        WHERE book_id = ?
    ");
    $updateBook->bind_param("ii", $quantity, $book_id);
    $updateBook->execute();
    $updateBook->close();

    // Delete the expired pending request
    $deleteBorrow = $con->prepare("DELETE FROM borrower WHERE borrow_id = ?");
    $deleteBorrow->bind_param("i", $borrow_id);
    $deleteBorrow->execute();
    $deleteBorrow->close();
}

// 🔔 Count unread messages for admin 
$msgCount = 0;
$stmtMsg = $con->prepare("
    SELECT COUNT(*) 
    FROM messages 
    WHERE (admin = '' OR admin != 'yes') 
      AND is_read = 0
");
$stmtMsg->execute();
$stmtMsg->bind_result($msgCount);
$stmtMsg->fetch();
$stmtMsg->close();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="<?php echo htmlspecialchars($logoImage); ?>" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC Library</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="js/prevent_back.js"></script>
    <script src="js/jQuery v3.7.1.js"></script>
    <link rel="stylesheet" href="css/admin.css">

    <style>
        /* Fullscreen overlay (covers entire page) */
        #pageOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: black; /* or black depending on your design */
            z-index: 9999;
            opacity: 1;
            transition: opacity 0.1s ease-in-out;
        }
        #pageOverlay.fade-out {
            opacity: 0;
            pointer-events: none;
        }
    </style>

</head>
<body>
    <!-- 🔥 Page overlay -->
    <div id="pageOverlay"></div>

    <div class="container">
        <div class="for_logo">
            <img src="<?php echo htmlspecialchars($logoImage); ?>" alt="Logo" id="logoImage">
        </div>
        <div class="for_bg">
            <img src="<?php echo htmlspecialchars($backgroundImage); ?>" alt="Background" id="bgImage">
        </div>


        <div class="admin_panel">
            <div class="left">
                <ul>
                    <li><span class="material-symbols-outlined">dashboard</span><a href="Admin_panel.php">Dashboard</a></li>
                    <li><span class="material-symbols-outlined">groups</span><a href="Admin_manage_user_all_user.php">Manage Users</a></li>
                    <li><span class="material-symbols-outlined">library_books</span><a href="Admin_all_books_available.php">Manage Books</a></li>
                    <li>
                        <span class="material-symbols-outlined">backup</span>
                        <a href="#" id="backupButton">Backup</a>
                    </li>
                    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                    document.getElementById('backupButton').addEventListener('click', async function(e) {
                        e.preventDefault();
                        Swal.fire({
                            title: 'Backup Now?',
                            text: "All files and database will be backed up!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, Backup',
                            cancelButtonText: 'Cancel'
                        }).then(async (result) => {
                            if (!result.isConfirmed) return;
                            Swal.fire({
                                title: 'Processing...',
                                text: 'Please wait while the backup is being created and the email is sent.',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                didOpen: () => { Swal.showLoading(); }
                            });
                            try {
                                const response = await fetch('backup/backup.php');
                                const data = await response.json();
                                Swal.close();
                                switch(data.title) {
                                    case 'Backup Completed':
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Backup Completed!',
                                            html: `Backup File: ${data.file}<br>Sent to: testemailforlibrary@gmail.com`
                                        });
                                        break;
                                    case 'No Changes':
                                        Swal.fire({
                                            icon: 'info',
                                            title: 'No Changes Detected',
                                            text: data.message
                                        });
                                        break;
                                    default:
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Backup Failed!',
                                            text: data.message || 'Something went wrong!'
                                        });
                                        break;
                                }
                            } catch(err) {
                                Swal.close();
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Could not perform backup!'
                                });
                            }
                        });
                    });
                    </script>
                    <li><span class="material-symbols-outlined">settings</span><a href="Admin_settings.php">Settings</a></li>
                    <li style="position: relative;">
                        <span class="material-symbols-outlined">business_messages</span>
                        <a href="Admin_messages.php" style="position: relative;">
                            Messages
                            <?php if ($msgCount > 0): ?>
                                <span style="
                                    position: absolute;
                                    top: -8px;
                                    right: -15px;
                                    background: red;
                                    color: white;
                                    font-size: 12px;
                                    font-weight: bold;
                                    padding: 2px 6px;
                                    border-radius: 50%;
                                ">
                                    <?= $msgCount ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <li><span class="material-symbols-outlined">campaign</span><a href="Admin_announcement.php">Announcements</a></li>

                    <li>
                        <span class="material-symbols-outlined">logout</span>
                        <form style="margin-left: -8px;" id="logoutForm" action="Admin_logout.php" method="post">
                            <input type="submit" name="logout" value="Log out" id="logoutButton">
                        </form>
                    </li>
                </ul>
            </div>


<script>
    window.addEventListener("load", () => {
        const overlay = document.getElementById("pageOverlay");

        // Add fade-out effect
        setTimeout(() => {
            overlay.classList.add("fade-out");
        }, 0); // small delay for smoother effect
    });
</script>

