<?php
session_start();
require "database/config.php";

// 🚫 Prevent back button caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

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

// ✅ Redirect to login if not logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}


// ✅ Fetch logged-in user's info
$user_id = $_SESSION['user_id']; // ensure this is set during login
$query = "SELECT user_id, fullname, email, contact_number, user_type, department, year, sf_id, profile_picture, status 
          FROM users 
          WHERE user_id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// ✅ Handle profile picture (check if file exists, else use default)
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
    <title>SCC Library - Dashboard</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/prevent_back.js"></script>
    <style>
        .dashboard_content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
            padding: 20px;
            color: black;
            align-items: start; /* ✅ Prevent profile card from stretching vertically */
        }


        .profile_card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            text-align: start; /* restore normal alignment for text */
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        .profile_card p{
            margin-bottom: 5px;
        }
        .profile_img_container {
            position: relative;
            display: flex;
            justify-content: center;   /* center horizontally */
            align-items: center;       /* center vertically if needed */
            margin-bottom: 15px;
        }

        .profile_img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #2e7d32;
            display: block;
        }

        .status_check {
            position: absolute;
            bottom: 5px;
            right: calc(50% - 55px);  /* ✅ position relative to centered image */
            background: #2e7d32;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            border-radius: 50%; 
            padding: 5px;
            line-height: 1;
            border: 2px solid #fff;
        }


        /* Borrowed books */
        .borrowed_books {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .borrowed_books table {
            width: 100%;
            border-collapse: collapse;
        }
        .borrowed_books th, .borrowed_books td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        /* Quick actions */
        .quick_actions {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .quick_actions button {
            background: #2e7d32;
            color: #fff;
            border: none;
            padding: 10px 15px;
            margin: 5px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .quick_actions a{
            color: white;
            text-decoration: none;
        }
        .quick_actions button:hover {
            background: #1b5e20;
        }

        /* ✅ Responsive adjustments */
        @media (max-width: 992px) {
            .dashboard_content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .profile_card {
                padding: 15px;
            }
            .profile_img {
                width: 100px;
                height: 100px;
            }
            .borrowed_books table,
            .borrowed_books th,
            .borrowed_books td {
                font-size: 14px;
            }
            .quick_actions button {
                width: 70%;
                margin: 8px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
    <div class="for_logo">
            <img src="<?php echo htmlspecialchars($logoImage); ?>" alt="Logo" id="logoImage">
        </div>
        <div class="for_bg">
            <img src="<?php echo htmlspecialchars($backgroundImage); ?>" alt="Background" id="bgImage">
        </div>
        

        <div class="dashboard_content">

            <!-- Profile Card -->
            <div class="profile_card">
                <div class="profile_img_container">
                    <img src="<?php echo htmlspecialchars($profile_picture); ?>" 
                        alt="Profile Picture" class="profile_img">

                    <?php if (strtolower($user['status']) === 'active'): ?>
                        <span class="status_check">✔</span>
                    <?php endif; ?>
                </div>

                <h2 style="margin-bottom: 30px; text-align:center"><?php echo htmlspecialchars($user['fullname']); ?></h2>
                <p><b>Email:</b> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><b>Contact:</b> <?php echo htmlspecialchars($user['contact_number']); ?></p>
                <p><b>Department:</b> <?php echo htmlspecialchars($user['department']); ?></p>
                <p><b>Year:</b> <?php echo htmlspecialchars($user['year']); ?></p>


                <?php 
                $type = strtolower($user['user_type']); 
                $formatted_id = chunk_split($user['sf_id'], 4, '-'); 
                $formatted_id = rtrim($formatted_id, '-'); 

                if ($type === 'student'): ?> 
                    <p><b>Student ID:</b> <?php echo htmlspecialchars($formatted_id); ?></p>
                <?php elseif ($type === 'faculty'): ?>
                    <p><b>Faculty ID:</b> <?php echo htmlspecialchars($formatted_id); ?></p>
                <?php elseif ($type === 'staff'): ?>
                    <p><b>Staff ID:</b> <?php echo htmlspecialchars($formatted_id); ?></p>
                <?php endif; ?>
            </div>




            <!-- Right Content -->
            <div>
                <!-- Borrowed Books Section -->
             <div class="borrowed_books">
                    <h3>📚 My Borrowed Books</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Quantity</th>
                                <th>Borrow Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // ✅ Query borrowed books for this user (exclude Returned)
                            $borrow_query = "
                                SELECT b.borrow_id, bk.title AS book_title, b.quantity, b.borrow_date, b.return_date, b.status
                                FROM borrower b
                                JOIN books bk ON b.book_id = bk.book_id
                                WHERE b.user_id = ? AND b.status != 'Returned'
                                ORDER BY b.borrow_date DESC
                            ";

                            $stmt = $con->prepare($borrow_query);
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $borrow_result = $stmt->get_result();

                            if ($borrow_result->num_rows > 0):
                                while ($row = $borrow_result->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                                    <td><?php echo (int)$row['quantity']; ?></td>

                                    <!-- Borrow Date: Sep. 15, 2025 at 9:00pm -->
                                    <td>
                                        <?php 
                                            $borrowDate = new DateTime($row['borrow_date']);
                                            echo $borrowDate->format('M. j, Y \a\t g:ia');
                                        ?>
                                    </td>

                                    <!-- Return Date: Sep. 15, 2025 -->
                                    <td 
                                        <?php 
                                            if (!empty($row['return_date']) && $row['return_date'] !== "0000-00-00 00:00:00") {
                                                $returnDate = new DateTime($row['return_date']);
                                                $today = new DateTime();

                                                // ✅ Check if due (returnDate <= today)
                                                if ($returnDate <= $today) {
                                                    echo 'style="background-color: #dc3545; color: white; font-weight: bold; padding: 4px; border-radius: 6px;"';
                                                }
                                            }
                                        ?>
                                    >
                                        <?php 
                                            if (!empty($row['return_date']) && $row['return_date'] !== "0000-00-00 00:00:00") {
                                                echo $returnDate->format('M. j, Y');
                                            } else {
                                                echo "No return date"; // ✅ clearer message
                                            }
                                        ?>
                                    </td>


                                    <td>
                                        <?php 
                                            $status = strtolower($row['status']); // normalize for matching
                                            $statusLabel = htmlspecialchars($row['status']);

                                            // Assign background colors
                                            switch ($status) {
                                                case 'borrowed':
                                                    $bgColor = "#28a745"; // green
                                                    break;
                                                case 'pending':
                                                    $bgColor = "#fd7e14"; // orange
                                                    break; 
                                                case 'partial':
                                                    $bgColor = "#6f42c1"; // purple
                                                    break;
                                                default: 
                                                    $bgColor = "#6c757d"; // gray
                                            }
                                        ?>
                                        <span style="
                                            background-color: <?php echo $bgColor; ?>;
                                            color: white;
                                            font-weight: bold;
                                            padding: 4px 8px;
                                            border-radius: 12px;
                                            font-size: 0.9em;
                                            display: inline-block;
                                            text-transform: capitalize;
                                        ">
                                            <?php echo $statusLabel; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else: ?>
                                <tr>
                                    <td colspan="5" style="text-align:center;">No borrowed books found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>


                </div>

                <?php
                    // ✅ Count how many unique borrowed books the user currently has
                    $borrow_limit_query = "
                    SELECT COUNT(DISTINCT b.book_id) AS borrowed_count
                    FROM borrower b
                    WHERE b.user_id = ?
                    AND LOWER(b.status) IN ('borrowed', 'pending')
                    AND b.returned_quantity < b.quantity
                    ";  

                    $borrow_limit_stmt = $con->prepare($borrow_limit_query);
                    $borrow_limit_stmt->bind_param("i", $user_id);
                    $borrow_limit_stmt->execute();
                    $borrow_limit_result = $borrow_limit_stmt->get_result();
                    $borrow_limit_row = $borrow_limit_result->fetch_assoc();
                    $currentBorrowedCount = (int)($borrow_limit_row['borrowed_count'] ?? 0);

                ?>


                <?php 
                // ✅ Check if user has due/overdue books
                $due_query = "
                    SELECT COUNT(*) AS due_count 
                    FROM borrower 
                    WHERE user_id = ? 
                    AND LOWER(status) IN ('borrowed', 'pending', 'partial')
                    AND return_date IS NOT NULL 
                    AND return_date != '0000-00-00 00:00:00'
                    AND DATE(return_date) <= CURDATE()
                ";
                $due_stmt = $con->prepare($due_query);
                $due_stmt->bind_param("i", $user_id);
                $due_stmt->execute();
                $due_result = $due_stmt->get_result();
                $due_row = $due_result->fetch_assoc();
                $has_due_books = ($due_row['due_count'] > 0);

                // ✅ Check if user has damaged or lost books
                $condition_query = "
                SELECT COUNT(*) AS bad_condition_count 
                FROM book_condition 
                WHERE user_id = ? 
                AND LOWER(book_condition) IN ('damaged', 'lost')
                ";
                $condition_stmt = $con->prepare($condition_query);
                $condition_stmt->bind_param("i", $user_id);
                $condition_stmt->execute();
                $condition_result = $condition_stmt->get_result();
                $condition_row = $condition_result->fetch_assoc();
                $has_bad_condition_books = ($condition_row['bad_condition_count'] > 0);


                ?>

                <?php
                    // ✅ Check if student has 5 or more borrowed/pending of the same book title
                    $hasFiveSameBooks = false;

                    if (strtolower($user['user_type']) === 'student') {
                        $same_book_query = "
                            SELECT bk.title, COUNT(*) AS borrow_count
                            FROM borrower b
                            JOIN books bk ON b.book_id = bk.book_id
                            WHERE b.user_id = ?
                            AND LOWER(b.status) IN ('borrowed', 'Pending')
                            GROUP BY bk.title
                            HAVING borrow_count >= 5
                            LIMIT 1
                        ";
                        $stmt_same = $con->prepare($same_book_query);
                        $stmt_same->bind_param('i', $user_id);
                        $stmt_same->execute();
                        $result_same = $stmt_same->get_result();
                        $hasFiveSameBooks = ($result_same->num_rows > 0);
                    }
                ?>

                <?php if (strtolower($user['status']) === 'pending'): ?>
                    <p style="color: #d9534f; font-weight: bold; font-size: 16px; margin-bottom: 20px;">
                        ⏳ Please wait until the admin activates your account.
                    </p>
                <?php elseif (strtolower($user['status']) === 'deactivated'): ?>
                    <p style="color: #f0ad4e; font-weight: bold; font-size: 16px; margin-bottom: 20px;">
                        ⚠️ Your account has been deactivated. Please contact the administrator for assistance.
                    </p>
                <?php elseif (strtolower($user['status']) === 'rejected'): ?>
                    <p style="color: #c9302c; font-weight: bold; font-size: 16px; margin-bottom: 20px;">
                        ❌ Your account registration has been rejected by the administrator. <br>
                        Please contact the librarian for further assistance or clarification.
                    </p>
                <?php endif; ?>

                <?php if ($has_due_books): ?>
                    <p style="color:#dc3545; font-weight:bold; margin-top:10px;">
                        ⚠️ You have books that are due or overdue. Please return them first.
                    </p>
                <?php endif; ?>

                <?php if ($has_bad_condition_books): ?>
                    <p style="color:#dc3545; font-weight:bold; margin-top:10px;">
                        ⚠️ You have damaged or lost book records. Please resolve this issue with the librarian before borrowing again.
                    </p>
                <?php endif; ?>

                <?php if ($currentBorrowedCount >= 5): ?>
                    <p style="color:#dc3545; font-weight:bold; margin-top:10px;">
                        ⚠️ You have reached the maximum of 5 borrowed titles. Please return a book before borrowing again.
                    </p>
                <?php endif; ?>


                <br>


                <div class="quick_actions">
                    <h3>⚡ Quick Actions</h3>

                    <?php if (strtolower($user['status']) === 'active'): ?>
                        <?php if (!$has_bad_condition_books && !$has_due_books && $currentBorrowedCount < 5): ?>
                            <button><a href="User_show_books.php">📚 Show Books</a></button>
                        <?php endif; ?>
                        <button><a href="User_borrowing_history.php">📖 Borrowing History</a></button>
                        <button><a href="User_announcement.php">📢 Announcements</a></button>
                    <?php endif; ?>

                    <button><a href="User_settings.php">👤 User Profile</a></button>
                    <button id="messageBtn" style="position: relative;">
                        💬 Message
                        <span id="messageNotif" style="
                            display:none;
                            position: absolute;
                            top: -5px;
                            right: -5px;
                            background: red;
                            color: white;
                            font-size: 12px;
                            font-weight: bold;
                            padding: 2px 6px;
                            border-radius: 50%;
                        ">0</span>
                    </button>
                    <button><a href="User_logout.php">🚪 Logout</a></button>
                </div>


                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                    const notif = document.getElementById('messageNotif');

                    async function updateMessageNotif() {
                        try {
                            const res = await fetch('admin_panel_component/User_get_message_count.php', {
                                cache: 'no-store' // Ensure fresh fetch every time
                            });

                            if (!res.ok) throw new Error('Network response was not ok');

                            const data = await res.json();

                            if (!notif) return;

                            if (data.count && data.count > 0) {
                                notif.style.display = 'inline';
                                notif.textContent = data.count;
                            } else {
                                notif.style.display = 'none';
                            }
                        } catch (err) {
                            console.error('Failed to fetch message count', err);
                        }
                    }

                    // Initial fetch
                    updateMessageNotif();

                    // Refresh every 15 seconds
                    setInterval(updateMessageNotif, 1000);
                });


                </script>

                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                document.getElementById('messageBtn').addEventListener('click', async function() {
                    Swal.fire({
                        title: 'Messages',
                        text: 'Do you want to send a message or view replies?',
                        showCancelButton: true,
                        confirmButtonText: 'Send Message',
                        cancelButtonText: 'View Replies'
                    }).then(async (choice) => {
                        if (choice.isConfirmed) {
                            // Send new message to admin
                            const adminsResponse = await fetch('admin_panel_component/User_get_admin_list.php');
                            const admins = await adminsResponse.json();
                            if (!admins.length) return Swal.fire('Error','No admins found.','error');

                            const adminOptions = {};
                            admins.forEach(a => adminOptions[a.admin_id] = a.fullname);

                            Swal.fire({
                                title: 'Select Admin',
                                input: 'select',
                                inputOptions: adminOptions,
                                inputPlaceholder: 'Select an admin',
                                showCancelButton: true,
                                confirmButtonText: 'Next'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    const selectedAdminId = result.value;
                                    Swal.fire({
                                        title: 'Type your message',
                                        input: 'textarea',
                                        inputLabel: 'Your message',
                                        inputPlaceholder: 'Type your message here...',
                                        showCancelButton: true,
                                        confirmButtonText: 'Send',
                                        preConfirm: (messageText) => {
                                            if (!messageText) Swal.showValidationMessage('Please type a message');
                                            return messageText;
                                        }
                                    }).then((msgResult) => {
                                        if (msgResult.isConfirmed) {
                                            const messageText = encodeURIComponent(msgResult.value);
                                            fetch('admin_panel_component/User_send_message_to_admin.php', {
                                                method: 'POST',
                                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                                body: 'admin_id=' + selectedAdminId + '&message_text=' + messageText
                                            })
                                            .then(res => res.json())
                                            .then(data => {
                                                if (data.status === 'success') {
                                                    Swal.fire('Sent!', 'Your message has been sent to the admin.', 'success');
                                                } else {
                                                    Swal.fire('Error', data.message, 'error');
                                                }
                                            })
                                            .catch(err => Swal.fire('Error', 'Something went wrong.', 'error'));
                                        }
                                    });
                                }
                            });

                        } else {
                            // View replies with delete buttons
                            try {
                                const res = await fetch('admin_panel_component/User_get_all_messages.php');
                                const messages = await res.json();
                                if (!messages.length) return Swal.fire('No Messages','You have no messages from admins.','info');

                                let html = '<div style="text-align:left; max-height:400px; overflow-y:auto;">';
                                messages.forEach((msg, index) => {
                                    html += `<div style="position: relative; padding-right: 25px; margin-bottom:10px; border:1px solid #ddd; border-radius:8px; padding:10px; background:#f9f9f9;">
                                                <span style="position:absolute; top:5px; right:5px; cursor:pointer; color:red; font-weight:bold;" class="deleteMsgBtn" data-msg-id="${msg.message_id}">&times;</span>
                                                <p style="margin:0 0 5px 0;">
                                                    <b>${msg.admin_name}:</b> ${msg.message_text}<br>
                                                    <small style="color:#555;">${msg.created_at}</small>
                                                </p>
                                                <button class="replyBtn" data-admin-id="${msg.admin_id}" data-msg-id="${msg.message_id}" 
                                                    style="padding:5px 12px; background:#4CAF50; color:white; border:none; border-radius:5px; cursor:pointer; font-size:13px;">
                                                    Reply
                                                </button>
                                            </div>`;
                                });
                                html += '</div>';

                                Swal.fire({
                                    title: 'Replies from Admins',
                                    html: html,
                                    showCloseButton: true,
                                    focusConfirm: false,
                                    confirmButtonText: 'Close',
                                    didOpen: () => {
                                        // Reply button
                                        document.querySelectorAll('.replyBtn').forEach(btn => {
                                            btn.addEventListener('click', () => {
                                                const adminId = btn.getAttribute('data-admin-id');
                                                if (!adminId) return Swal.fire('Error','No admin selected','error');

                                                Swal.fire({
                                                    title: 'Reply to Admin',
                                                    input: 'textarea',
                                                    inputLabel: 'Your reply',
                                                    inputPlaceholder: 'Type your reply here...',
                                                    showCancelButton: true,
                                                    confirmButtonText: 'Send',
                                                    preConfirm: (replyText) => {
                                                        if (!replyText) Swal.showValidationMessage('Please type a message');
                                                        return replyText;
                                                    }
                                                }).then((replyResult) => {
                                                    if (replyResult.isConfirmed) {
                                                        const messageText = encodeURIComponent(replyResult.value);
                                                        fetch('admin_panel_component/User_send_message_to_admin.php', {
                                                            method: 'POST',
                                                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                                            body: 'admin_id=' + adminId + '&message_text=' + messageText
                                                        })
                                                        .then(res => res.json())
                                                        .then(data => {
                                                            if (data.status === 'success') {
                                                                Swal.fire('Sent!', 'Your reply has been sent.', 'success');
                                                            } else {
                                                                Swal.fire('Error', data.message, 'error');
                                                            }
                                                        })
                                                        .catch(err => Swal.fire('Error', 'Something went wrong.', 'error'));
                                                    }
                                                });
                                            });
                                        });

                                        // Delete button (immediate delete)
                                        document.querySelectorAll('.deleteMsgBtn').forEach(btn => {
                                            btn.addEventListener('click', () => {
                                                const msgId = btn.getAttribute('data-msg-id');
                                                if (!msgId) return;

                                                fetch('admin_panel_component/User_delete_message.php', {
                                                    method: 'POST',
                                                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                                    body: 'message_id=' + msgId
                                                })
                                                .then(res => res.json())
                                                .then(data => {
                                                    if (data.status === 'success') {
                                                        // Remove the message div from DOM
                                                        btn.closest('div').remove();
                                                    } else {
                                                        Swal.fire('Error', data.message, 'error');
                                                    }
                                                })
                                                .catch(err => Swal.fire('Error', 'Something went wrong.', 'error'));
                                            });
                                        });
                                    }
                                });

                            } catch (err) {
                                Swal.fire('Error','Failed to load messages.','error');
                            }

                        }
                    });
                });
                </script>



            </div>

        </div>
    </div>
</body>
</html>
