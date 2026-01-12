<?php
session_start(); // Required to access $_SESSION['swal']
require "database/config.php";

if (!isset($_GET['id'])) {
    echo "<script>alert('No user selected.'); window.location.href = 'Admin_manage_user_all_user.php';</script>";
    exit;
}

$user_id = $_GET['id'];

$stmt = $con->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('User not found.'); window.location.href = 'Admin_manage_user_all_user.php';</script>";
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();
$con->close();

$firstName = explode(' ', $user['fullname'])[0]; // Get the first word of the fullname
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scc library</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="js/prevent_back.js"></script>
    <script src="js/jQuery v3.7.1.js"></script>
    <link rel="stylesheet" href="css/admin.css">
    <script src="js/sweet_alert.js"></script>
    <link rel="stylesheet" href="css/admin_second.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>

<body>
    <div class="container">
        <div class="for_bg">
            <img src="img/background.jpg" alt="">
        </div>

        <div class="add_user_modal" id="user_preview">

            <?php
            // Example: This should be based on the current user's status
            $status = $user['status']; // This assumes you're looping or fetching a user
            $link = '';

            switch ($status) {
                case 'active':
                    $link = 'Admin_manage_user_all_user.php';
                    break;
                case 'pending':
                    $link = 'Admin_manage_user_pending_user.php';
                    break;
                case 'deactivated':
                    $link = 'Admin_manage_users_deactivate_users.php';
                    break;
                case 'rejected':
                    $link = 'Admin_manage_rejected_user.php';
                    break;
                case 'delinquent':
                    $link = 'Admin_manage_user_delinquent_user.php';
                    break;
                default:
                    $link = 'Admin_manage_user_all_user.php'; // fallback
                    break;
            }
            ?>

            <a href="<?= htmlspecialchars($link) ?>" style="text-decoration: none;">
                <button style="background-color:transparent; border:none; cursor:pointer;">
                    <span style="font-size:35px;" class="material-symbols-outlined">reply</span>
                </button>
            </a>


            <h1 style="margin-bottom: 15px;">User Preview</h1>
            <div style="display: flex; flex-wrap: wrap; gap: 30px; ">

            <div class="print_section" id="print_section">
                 <?php
                    $profilePath = 'uploads/user_profile/' . $user['profile_picture'];
                    $profileSrc = (!empty($user['profile_picture']) && file_exists($profilePath))
                        ? $profilePath
                        : 'uploads/user_profile/default_user.png';
                 ?>

               <img 
                    class="user_image" 
                    id="previewImage" 
                    src="<?= $profileSrc ?>" 
                    ondblclick="openImageModal(this.src)"
                    oncontextmenu="openImageMenu(event)"
                    style="display: block; margin: auto; margin-bottom:50px;"
                >

                <!-- Hidden file input for upload -->
                <input type="file" id="uploadInput" accept="image/*" style="display:none" onchange="handleImageUpload(event)">

                <!-- Context Menu -->
                <div id="imageContextMenu" style="
                    position: absolute;
                    display: none;
                    background: white;
                    border: 1px solid #ccc;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                    z-index: 9999;
                    font-family: sans-serif;
                    font-size: 14px;
                    color: black;
                ">
                    <ul style="list-style: none; padding: 10px; margin: 0;">
                        <li style="cursor: pointer; padding: 5px;" onclick="document.getElementById('uploadInput').click(); closeContextMenu();">Upload Image</li>
                        <li style="cursor: pointer; padding: 5px;" onclick="openCameraModal(); closeContextMenu();">Take Picture</li>
                    </ul>
                </div>



                <div style="color: black;" class="user_information">

                <?php
                    require "database/config.php";

                    // Ensure $user_id is set
                    if (!isset($user_id)) {
                        $user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                    }

                    //  Get user type (faculty, staff, or student)
                    $userTypeQuery = $con->prepare("SELECT user_type FROM users WHERE user_id = ?");
                    $userTypeQuery->bind_param("i", $user_id);
                    $userTypeQuery->execute();
                    $userTypeResult = $userTypeQuery->get_result();
                    $userType = 'student'; // default

                    if ($userRow = $userTypeResult->fetch_assoc()) {
                        $userType = strtolower($userRow['user_type']);
                    }
                    $userTypeQuery->close();

                    //  Get borrow records
                    $borrowerQuery = $con->prepare("
                        SELECT * 
                        FROM borrower
                        WHERE user_id = ? 
                        AND status IN ('Borrowed', 'Partial');
                    ");
                    $borrowerQuery->bind_param("i", $user_id);
                    $borrowerQuery->execute();
                    $borrowerResult = $borrowerQuery->get_result();

                    $borrowedBooks = [];
                    $overdueBooks = [];
                    $currentDate = date('Y-m-d');

                    while ($borrowRow = $borrowerResult->fetch_assoc()) {
                        // Fetch book title using book_id
                        $bookId = $borrowRow['book_id'];
                        $bookQuery = $con->prepare("SELECT title, isbn, book_image FROM books WHERE book_id = ?");
                        $bookQuery->bind_param("i", $bookId);
                        $bookQuery->execute();
                        $bookResult = $bookQuery->get_result();

                        if ($bookData = $bookResult->fetch_assoc()) {
                            $borrowRow['title'] = $bookData['title'];
                            $borrowRow['isbn'] = $bookData['isbn'];
                            $borrowRow['book_image'] = $bookData['book_image'];
                        } else {
                            $borrowRow['title'] = 'Unknown Book';
                        }

                        $bookQuery->close();

                        // ✅ Only check overdue if NOT faculty or staff and status is not returned
                        if ($borrowRow['status'] !== 'returned') {
                            // Check if return_date is valid (not empty and not a placeholder)
                            $isValidReturnDate = !empty($borrowRow['return_date']) &&
                                                trim($borrowRow['return_date']) !== '0000-00-00' &&
                                                trim($borrowRow['return_date']) !== '0000-00-00 00:00:00';

                            // Determine if the book is overdue
                            $isOverdue = !in_array($userType, ['faculty', 'staff']) &&
                                        $isValidReturnDate &&
                                        $borrowRow['return_date'] < $currentDate;

                            // Categorize the book accordingly
                            if ($isOverdue) {
                                $overdueBooks[] = $borrowRow;
                            } else {
                                $borrowedBooks[] = $borrowRow;
                            }
                        }


                    }

                    $borrowerQuery->close();

                    // ✅ If there are overdue books, update user's status to 'delinquent'
                    if (!in_array($userType, ['faculty', 'staff']) && count($overdueBooks) > 0) {
                        $updateStatusQuery = $con->prepare("UPDATE users SET status = 'delinquent' WHERE user_id = ?");
                        $updateStatusQuery->bind_param("i", $user_id);
                        $updateStatusQuery->execute();
                        $updateStatusQuery->close();
                    }       

                    // ✅ If user previously delinquent but now has no overdue books, restore to active
                    elseif (!in_array($userType, ['faculty', 'staff']) && count($overdueBooks) === 0) {
                        // Optional: Check if status is actually 'delinquent' before updating to reduce unnecessary writes
                        $checkStatusQuery = $con->prepare("SELECT status FROM users WHERE user_id = ?");
                        $checkStatusQuery->bind_param("i", $user_id);
                        $checkStatusQuery->execute();
                        $statusResult = $checkStatusQuery->get_result();
                        $currentStatus = $statusResult->fetch_assoc()['status'] ?? '';

                        $checkStatusQuery->close();

                        if ($currentStatus === 'delinquent') {
                            $updateStatusQuery = $con->prepare("UPDATE users SET status = 'active' WHERE user_id = ?");
                            $updateStatusQuery->bind_param("i", $user_id);
                            $updateStatusQuery->execute();
                            $updateStatusQuery->close();
                        }
                    }

                ?>

                    <p class="section-title">All Borrowed Books:</p>
                    <div class="book-horizontal-container">
                    <?php if (count($borrowedBooks) > 0): ?>
                        <?php foreach ($borrowedBooks as $book): ?>
                            <?php
                                $bookImage = !empty($book['book_image']) ? $book['book_image'] : 'default_book.png';
                                $bookImagePath = 'uploads/book_images/' . $bookImage;
                                if (!file_exists($bookImagePath) || !is_file($bookImagePath)) {
                                    $bookImagePath = 'uploads/book_images/default_book.png';
                                }
                            ?>
                            <div class="book-entry">
                                <img class="book-image" src="<?= htmlspecialchars($bookImagePath) ?>" alt="Book Image">
                                <div class="book-details">
                                    <div><strong>Title:</strong> <?= htmlspecialchars($book['title']) ?></div>
                                    <div><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn']) ?></div>
                                    <div><strong>Borrowed On:</strong> 
                                        <?= date('F j, Y  \a\t g:i A', strtotime($book['borrow_date'])) ?>
                                    </div>
                                    <div><strong>Quantity:</strong> <?= htmlspecialchars($book['quantity']) ?></div>
                                    <div><strong>Return Date:</strong> 
                                        <?= (!empty($book['return_date']) && $book['return_date'] !== '0000-00-00' && $book['return_date'] !== '0000-00-00 00:00:00') 
                                            ? date('F j, Y', strtotime($book['return_date'])) 
                                            : 'No Return Date' ?>
                                    </div>

                                    <!-- Return Button -->
                                    <form method="POST" action="admin_panel_component/Admin_return_book.php" class="return-form">
                                        <input type="hidden" name="borrow_id" value="<?= $book['borrow_id'] ?>">
                                        <input type="hidden" name="return_datetime" id="returnDatetime_<?= $book['borrow_id'] ?>">
                                        <label for="return_quantity"><strong>Return Quantity:</strong></label>
                                        <input 
                                            type="number" 
                                            name="return_quantity" 
                                            min="1" 
                                            max="<?= $book['quantity'] ?>" 
                                            value="<?= $book['quantity'] ?>" 
                                            required 
                                            style="width: 60px; margin-left: 5px;"
                                        >
                                        <button type="button" class="return-button" onclick="confirmReturn(this, <?= $book['borrow_id'] ?>)">Return</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        No borrow records found for this user.
                    <?php endif; ?>
                    </div>


                    <p class="section-title">Overdue Books:</p>
                    <div class="book-horizontal-container">
                    <?php if (count($overdueBooks) > 0): ?>
                        <?php foreach ($overdueBooks as $book): ?>
                            <?php
                                $bookImage = !empty($book['book_image']) ? $book['book_image'] : 'default_book.png';
                                $bookImagePath = 'uploads/book_images/' . $bookImage;
                                if (!file_exists($bookImagePath) || !is_file($bookImagePath)) {
                                    $bookImagePath = 'uploads/book_images/default_book.png';
                                }
                            ?>
                            <div class="book-entry overdue">
                                <img class="book-image" src="<?= htmlspecialchars($bookImagePath) ?>" alt="Book Image">
                                <div class="book-details">
                                    <div><strong>Title:</strong> <?= htmlspecialchars($book['title']) ?></div>
                                    <div><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn']) ?></div>
                                    <div><strong>Borrowed On:</strong> 
                                        <?= date('F j, Y  \a\t g:i A', strtotime($book['borrow_date'])) ?>
                                    </div>
                                    <div><strong>Quantity:</strong> <?= htmlspecialchars($book['quantity']) ?></div>
                                    <div><strong>Return Date:</strong> 
                                        <?= (!empty($book['return_date']) && $book['return_date'] !== '0000-00-00' && $book['return_date'] !== '0000-00-00 00:00:00') 
                                            ? date('F j, Y', strtotime($book['return_date'])) 
                                            : 'No Return Date' ?>
                                    </div>

                                    <!-- Return Button -->
                                    <form method="POST" action="admin_panel_component/Admin_return_book.php" class="return-form">
                                        <input type="hidden" name="borrow_id" value="<?= $book['borrow_id'] ?>">
                                        <input type="hidden" name="return_datetime" id="returnDatetime_<?= $book['borrow_id'] ?>">
                                        <label for="return_quantity"><strong>Return Quantity:</strong></label>
                                        <input 
                                            type="number" 
                                            name="return_quantity" 
                                            min="1" 
                                            max="<?= $book['quantity'] ?>" 
                                            value="<?= $book['quantity'] ?>" 
                                            required 
                                            style="width: 60px; margin-left: 5px;"
                                        >
                                        <button type="button" class="return-button" onclick="confirmReturn(this, <?= $book['borrow_id'] ?>)">Return</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        No overdue books.
                    <?php endif; ?>
                    </div>

                    <script src="js/sweet_alert.js"></script>
                    <script>
                    function confirmReturn(button, borrowId) {
                    // Get current PH time
                    const now = new Date();
                    const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
                    const phTime = new Date(utc + (8 * 60 * 60000)); // UTC+8 for PH

                    // Format: YYYY-MM-DD HH:mm:ss
                    const formattedDateTime = phTime.toISOString().replace('T', ' ').substring(0, 19);

                    // Set the value in the hidden input
                    document.getElementById(`returnDatetime_${borrowId}`).value = formattedDateTime;

                    Swal.fire({
                        title: 'Confirm Return',
                        text: 'Are you sure you want to return this book?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, return it',
                        cancelButtonText: 'Cancel',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            button.closest('form').submit();
                        }
                    });
                }
                    </script>   

                    <p><strong>Full Name:</strong> <br> 
                    <span>
                        <?php echo htmlspecialchars($user['fullname']); ?>
                    </span>
                    </p>

                    <p><strong>Email:</strong> <br>
                    <span>
                        <?php echo htmlspecialchars($user['email']); ?>
                    </span>
                    </p>

                    <p><strong>Contact Number:</strong> <br>
                    <span>
                        <?php echo htmlspecialchars($user['contact_number']); ?>
                    </span>
                    </p>

                    <p><strong>User Type:</strong> <br>
                    <span>
                        <?php echo htmlspecialchars($user['user_type']); ?>
                    </span>
                    </p>

                    <p><strong>Department:</strong> <br>
                    <span>
                        <?php echo htmlspecialchars($user['department']); ?>
                    </span>
                    </p>

                    <p><strong>Year:</strong> <br>
                    <span>
                        <?php echo htmlspecialchars($user['year']); ?>
                    </span>
                    </p>

                    <p><strong>School or Faculty ID:</strong> <br>
                    <span>
                        <?php echo htmlspecialchars($user['sf_id']); ?>
                    </span>
                    </p>

                    <p><strong>Status:</strong> <br>
                    <span>
                        <?php echo htmlspecialchars($user['status']); ?>
                    </span>
                    </p>

                    <p><strong>Date Registered:</strong> <br>
                        <span>
                            <?php
                                $formattedDate = date("M. d Y \\a\\t h:i A", strtotime($user['created_at']));
                                echo htmlspecialchars($formattedDate);
                            ?>
                        </span>
                    </p>

                </div>


                <form id="sendEmailForm">
                    <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                    <p style="color:rgb(44, 44, 44);"><strong>Send Email to <?= htmlspecialchars($user['fullname']); ?>:</strong></p>
                    <textarea name="message" placeholder="Enter your email here..." required></textarea>
                    <button type="submit"><span class="material-symbols-outlined" style="vertical-align: middle;">send</span> Send Email</button>
                </form>
                
                <script src="../js/sweet_alert.js"></script>
                <script>
                    document.getElementById("sendEmailForm").addEventListener("submit", function(e) {
                        e.preventDefault();

                        const form = this;
                        const formData = new FormData(form);

                        Swal.fire({
                            title: 'Sending...',
                            text: 'Please wait while we send your message.',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        fetch('admin_panel_component/Admin_user_send_email.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(res => res.json())
                        .then(response => {
                            Swal.fire({
                                icon: response.status,
                                title: response.title,
                                text: response.text
                            });

                            // Clear the textarea only if sent successfully
                            if (response.status === 'success') {
                                form.querySelector('textarea[name="message"]').value = '';
                            }
                        })
                        .catch(() => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong while sending the email.'
                            });
                        });
                    });
                </script>

            </div>

                    <div class="preview_btn">

                        <ul>
                            <li>
                                <button title="Edit" style="background-color:transparent; color:black; border:none;" onclick="openEditModal()">
                                    <span class="material-symbols-outlined">checkbook</span>
                                </button>
                            </li>


                           <li>
                                <button 
                                    title="User borrow history"
                                    style="background-color: transparent; color: black; border:none;"
                                    onclick="showFullUserHistory(<?= htmlspecialchars($user['user_id']) ?>)">
                                    <span class="material-symbols-outlined">history</span>
                                </button>
                            </li>

                            <?php if ($user['status'] === 'active'): ?>
                                <!-- Show borrow button and reset password if user is active -->
                                <li>
                                    <a href="admin_panel_component/Admin_user_borrow_a_book.php?id=<?= urlencode($user['user_id']) ?>"
                                        title="Borrow a book"
                                        style="background-color: transparent; color: black; border:none; text-decoration: none;">
                                        <span class="material-symbols-outlined">book_ribbon</span>
                                    </a>
                                </li>

                                <?php require "admin_panel_component/Admin_user_reset_password.php"; ?>

                                <li>
                                    <form id="resetPasswordForm" method="POST">
                                        <input type="hidden" name="reset_password" value="1">
                                        <button title="Reset the password" type="button" onclick="confirmReset()" style="background-color: transparent; color: black; border:none;">
                                            <span class="material-symbols-outlined">lock_clock</span>
                                        </button>
                                    </form>
                                </li>

                            <?php elseif ($user['status'] === 'delinquent'): ?>
                                <!-- Only show reset password if user is delinquent -->
                                <?php require "admin_panel_component/Admin_user_reset_password.php"; ?>

                                <li>
                                    <form id="resetPasswordForm" method="POST">
                                        <input type="hidden" name="reset_password" value="1">
                                        <button title="Reset the password" type="button" onclick="confirmReset()" style="background-color: transparent; color: black; border:none;">
                                            <span class="material-symbols-outlined">lock_clock</span>
                                        </button>
                                    </form>
                                </li>
                            <?php endif; ?>


                            <script src="js/sweet_alert.js"></script>
                            <script>
                            function confirmReset() {
                                Swal.fire({
                                    title: 'Reset Password?',
                                    text: 'This will reset the user\'s password to "libraryuser". Continue?',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonText: 'Yes, reset it!',
                                    cancelButtonText: 'Cancel'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById('resetPasswordForm').submit();
                                    }
                                });
                            }
                            </script>

                            <?php
                                // Check if user has 'borrowed' or 'partial' book status
                                $hasPendingBorrows = false;
                                $checkStmt = $con->prepare("SELECT COUNT(*) FROM borrower WHERE user_id = ? AND status IN ('borrowed', 'partial')");
                                $checkStmt->bind_param("i", $user['user_id']);
                                $checkStmt->execute();
                                $checkStmt->bind_result($count);
                                $checkStmt->fetch();
                                $checkStmt->close();

                                $hasPendingBorrows = $count > 0;
                            ?>


                            <?php if ($user['status'] === 'active' || $user['status'] === 'deactivated'): ?>
                            <li>
                                <form id="statusForm" action="admin_panel_component/Admin_toggle_user_status.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($user['user_id']) ?>">
                                    <input type="hidden" name="action" value="<?= $user['status'] === 'active' ? 'deactivate' : 'activate' ?>">
                                    <button type="button"
                                        title="<?= $user['status'] === 'active' ? 'Deactivate the user' : 'Activate the user' ?>"
                                        onclick="handleToggleStatus('<?= $user['status'] ?>', <?= $hasPendingBorrows ? 'true' : 'false' ?>)"
                                        style="background-color: transparent; color: black; border: none;">
                                        <span class="material-symbols-outlined">
                                            <?= $user['status'] === 'active' ? 'approval_delegation_off' : 'approval_delegation' ?>
                                        </span>
                                    </button>
                                </form>
                            </li>
                            <?php endif; ?>

                            <script>
                                function toggleUserStatus(action) {
                                    const label = action === 'activate' ? 'Activate' : 'Deactivate';
                                    const message = `Are you sure you want to ${label.toLowerCase()} this user?`;

                                    Swal.fire({
                                        title: `Confirm ${label}`,
                                        text: message,
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonText: `Yes, ${label}`,
                                        cancelButtonText: 'Cancel'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            document.getElementById('statusForm').submit();
                                        }
                                    });
                                }
                            </script>
                            

                            <li>
                                <button title="Delete user" onclick="confirmDelete(<?= $user['user_id'] ?>)" style="background-color: transparent; color: black; border:none;"><span class="material-symbols-outlined">delete</span></button>
                                <script>
                                    function confirmDelete(userId) {
                                        Swal.fire({
                                            title: 'Are you sure?',
                                            text: "This user will be permanently deleted.",
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: '#d33',
                                            cancelButtonColor: '#3085d6',
                                            confirmButtonText: 'Yes, delete it!'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = 'admin_panel_component/Admin_delete_user.php?id=' + userId;
                                            }
                                        });
                                    }
                                </script>
                            </li>

                        </ul>
                    </div>
                </div>   
            </div>
        </div>
    </div>

    <!-- Modal for image preview -->
    <div id="imageModal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:1000;">
        <span onclick="closeImageModal()" style="position:absolute; top:20px; right:30px; font-size:30px; color:white; cursor:pointer;">&times;</span>
        <img id="zoomImage" style="max-width:90%; max-height:90%; transform: scale(1); transition: transform 0.3s ease;">
    </div>


    <!-- Edit Modal -->

    <div id="editUserModal" class="modal" style="display: none;">
        <div class="edit-modal-content">
            <span style="color:black; font-size:25px; cursor:pointer;" class="close-modal-btn" onclick="closeEditModal()">&times;</span>

            <h2>Edit User</h2>

            <form method="POST" action="admin_panel_component/Admin_edit_user.php">
                <input type="hidden" name="user_id" value="<?= htmlspecialchars($user['user_id']) ?>">

                <label for="fullname">Full Name</label>
                <input type="text" name="fullname" id="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>

                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" required>

                <label for="contact_number">Contact Number</label>
                <input type="text" name="contact_number" id="contact_number" value="<?= htmlspecialchars($user['contact_number']) ?>" required>

                <label for="user_type">User Type</label>
                <select name="user_type" id="user_type" required>
                    <option value="" disabled <?= $user['user_type'] == '' ? 'selected' : '' ?>>Select user type</option>
                    <option value="student" <?= $user['user_type'] == 'student' ? 'selected' : '' ?>>Student</option>
                    <option value="faculty" <?= $user['user_type'] == 'faculty' ? 'selected' : '' ?>>Faculty</option>
                    <option value="staff" <?= $user['user_type'] == 'staff' ? 'selected' : '' ?>>Staff</option>
                </select>


                <label for="sf_id">School or Faculty ID</label>
                <input type="text" name="sf_id" id="sf_id" value="<?= htmlspecialchars($user['sf_id']) ?>" required>

                <label for="department">Department</label>
                <input type="text" name="department" id="department" value="<?= htmlspecialchars($user['department']) ?>" required>

                <label for="year">Year</label>
                <input type="text" name="year" id="year" value="<?= htmlspecialchars($user['year']) ?>" required>

                <input type="hidden" name="updated_at" id="updated_at" value="<?= (new DateTime('now', new DateTimeZone('Asia/Manila')))->format('Y-m-d H:i:s') ?>" required>


z`
                        <div class="button-group">
                            <button type="submit">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

    <?php if (isset($_GET['edit']) && $_GET['edit'] === 'true'): ?>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            openEditModal(); // This should match your modal opening function
        });
    </script>
    <?php endif; ?>


    <script>
        const userFullName = <?= json_encode($user['fullname']) ?>;
    </script>

    <script src="js/admin_user_preview.js"></script>

    <script>
        function openEditModal() {
            document.getElementById('editUserModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editUserModal').style.display = 'none';
        }
    </script>

    <script>
        let cameraStream = null;

        // Open right-click menu
        function openImageMenu(event) {
            event.preventDefault();
            const menu = document.getElementById('imageContextMenu');
            menu.style.left = event.pageX + 'px';
            menu.style.top = event.pageY + 'px';
            menu.style.display = 'block';
            document.addEventListener('click', closeContextMenu);
        }

        function closeContextMenu() {
            const menu = document.getElementById('imageContextMenu');
            menu.style.display = 'none';
            document.removeEventListener('click', closeContextMenu);
        }

        // Upload image handler
        function handleImageUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const imgData = e.target.result;
                document.getElementById('previewImage').src = imgData;
                saveCapturedImage(imgData);
            };
            reader.readAsDataURL(file);
        }

        // Webcam modal setup
        function openCameraModal() {
            const modal = document.createElement('div');
            modal.id = 'cameraModal';
            modal.style.cssText = `
                position:fixed; top:0; left:0; width:100vw; height:100vh;
                background:rgba(0,0,0,0.8); display:flex; flex-direction:column;
                justify-content:center; align-items:center; z-index:10000;
            `;

            modal.innerHTML = `
                <video id="cameraPreview" autoplay style="max-width:90%; border: 5px solid white; border-radius: 10px;"></video>
                <div style="margin-top:20px;">
                    <button onclick="takeSnapshot()" style="background-color:transparent; border:none; color:green;"><span class="material-symbols-outlined" style="font-size: 30px;">photo_camera</span></button>
                    <button onclick="closeCameraModal()" style="background-color:transparent; border:none; color:gray;"><span class="material-symbols-outlined" style="font-size: 30px;">hide_source</span></button>
                </div>
            `;

            document.body.appendChild(modal);

            const video = document.getElementById('cameraPreview');
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(stream => {
                    cameraStream = stream;
                    video.srcObject = stream;
                })
                .catch(err => {
                    alert('Camera error: ' + err);
                    closeCameraModal();
                });
        }

        function closeCameraModal() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }
            const modal = document.getElementById('cameraModal');
            if (modal) modal.remove();
        }

        function takeSnapshot() {
            const video = document.getElementById('cameraPreview');
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0);

            const imgData = canvas.toDataURL('image/png');
            document.getElementById('previewImage').src = imgData;  
            closeCameraModal();

            saveCapturedImage(imgData);
        }

        // AJAX to save image to server
        function saveCapturedImage(base64Image) {
            const userId = <?= json_encode($user['user_id']) ?>;

            fetch('admin_panel_component/Admin_update_user_image.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId, image_data: base64Image })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire("Saved!", "User image updated successfully.", "success");
                } else {
                    Swal.fire("Error", "Failed to update image.", "error");
                }
            })
            .catch(() => {
                Swal.fire("Error", "Could not connect to server.", "error");
            });
        }
    </script>

    <?php if (isset($_SESSION['swal'])): ?>
        <script src="js/sweet_alert.js"></script>
        <script>
            Swal.fire({
                icon: '<?= $_SESSION['swal']['type'] ?>',
                title: '<?= $_SESSION['swal']['title'] ?>',
                text: '<?= $_SESSION['swal']['text'] ?>',
                confirmButtonColor: '#3085d6'
            });
        </script>
        <?php unset($_SESSION['swal']); ?>
    <?php endif; ?>

    <!-- For the history of the user -->

    <script>
        function showFullUserHistory(userId) {
            fetch(`admin_panel_component/Admin_get_user_info_history.php?id=${userId}`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.error) {
                        Swal.fire('Error', data.error, 'error');
                        return;
                    }

                    let html = `
                        <div style="text-align: left; max-height: 450px; overflow-y:auto;">
                            <div style="display: flex; align-items: center; justify-content: space-evenly; margin-bottom: 15px;">
                                <img src="uploads/user_profile/${data.user.profile_picture || 'default_user.png'}" 
                                    alt="User Image" 
                                    style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%; border: 2px solid #ccc;"
                                    onerror="this.onerror=null; this.src='uploads/user_profile/default_user.png';"
                                >
                                <div style="font-size:15px;">
                                    <strong>User:</strong> ${data.user.fullname}<br>
                                    <strong>Registered At:</strong> ${formatDate(data.user.created_at)}<br>
                                    <strong>Last Profile Update:</strong> ${formatDate(data.user.updated_at)}
                                </div>
                            </div>
                            <hr style="margin: 10px 0;">
                            <div style="font-size:16px;"><strong>Borrowing History:</strong></div>
                    `;

                    if (data.history.length === 0) {
                        html += `<div style="margin-top:10px;">No borrowing records found.</div>`;
                    } else {
                        data.history.forEach(b => {
                            html += `
                                <div style="margin: 15px 0; padding-bottom:10px; border-bottom:1px solid #ccc; display:flex; justify-content:space-between; align-items:center; font-size:14px;">
                                    <img src="uploads/book_images/${b.book_image || 'default_book.png'}" 
                                        alt="Book Image" 
                                        style="width: 70px; height: 100px; object-fit: cover; border: 1px solid #ccc;"
                                        onerror="this.onerror=null; this.src='uploads/book_images/default_book.png';"
                                    >
                                    <div style="flex: 1; margin-left: 15px;">
                                        <strong>Title:</strong> ${b.book_title}<br>
                                        <strong>Borrowed Quantity:</strong> ${b.quantity}<br>
                                        ${b.returned_quantity > 0 ? `<strong>Returned Quantity:</strong> ${b.returned_quantity}<br>` : ''}
                                        <strong>Borrowed:</strong> ${formatDate(b.borrow_date)}<br>
                                        <strong>Return Date:</strong> ${!b.return_date || b.return_date === '0000-00-00 00:00:00' ? 'No Return Date' : formatDate(b.return_date)}<br>
                                        <strong>Status:</strong> ${b.status_label}
                                    </div>
                                </div>
                            `;
                        });
                    }

                    html += `</div>`;

                    Swal.fire({
                        icon: 'info',
                        title: 'User History',
                        html: html,
                        width: 600,
                        confirmButtonText: 'Close',
                        scrollbarPadding: false
                    });
                })
                .catch(error => {
                    console.error('Fetch Error:', error);
                    Swal.fire({
                        title: 'Error',
                        text: `Could not fetch history. Details: ${error.message}`,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
        }

        function formatDate(dateStr) {
            if (!dateStr || dateStr === '0000-00-00') return 'N/A';
            const date = new Date(dateStr.replace(' ', 'T'));
            return date.toLocaleString('en-PH', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
        }
    </script>

    <script>
        function handleToggleStatus(currentStatus, hasBorrowedBooks) {
            if (currentStatus === 'active' && hasBorrowedBooks) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cannot Deactivate User',
                    text: 'This user still has borrowed or partially returned books.',
                    confirmButtonText: 'OK'
                });
                return;
            }

            const action = currentStatus === 'active' ? 'Deactivate' : 'Activate';

            Swal.fire({
                title: `Confirm ${action}`,
                text: `Are you sure you want to ${action.toLowerCase()} this user?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: `Yes, ${action}`,
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('statusForm').submit();
                }
            });
        }
    </script>


</body>

</html>


