<?php
require "database/config.php"; 
require "admin_panel_component/Top_nav_part.php";

// Check admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'] ?? 0;

// Handle reply submission or delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Reply
    if (isset($_POST['reply_to_id'], $_POST['reply_message'])) {
        $reply_to_id = intval($_POST['reply_to_id']);
        $reply_message = trim($_POST['reply_message']);
        if ($admin_id > 0 && $reply_to_id > 0 && !empty($reply_message)) {
            $stmt = $con->prepare("
                INSERT INTO messages (sender_id, receiver_id, message_text, created_at, admin)
                VALUES (?, ?, ?, NOW(), 'yes')
            ");
            $stmt->bind_param("iis", $admin_id, $reply_to_id, $reply_message);
            $stmt->execute();
            $stmt->close();
            $reply_success = true;
        }
    }

    // Delete
    if (isset($_POST['delete_message_id'])) {
        $delete_id = intval($_POST['delete_message_id']);
        $stmt = $con->prepare("DELETE FROM messages WHERE message_id = ?");
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
        // Redirect to refresh the page
        header("Location: Admin_messages_user_messages.php");
        exit();
    }
}

// Fetch messages sent by users only (admin = 'no' or NULL)
$messages = [];
$stmt = $con->prepare("
    SELECT m.message_id, m.sender_id, m.receiver_id, m.message_text, m.created_at,
           u.fullname, u.email, u.sf_id, u.user_type
    FROM messages m
    INNER JOIN users u ON m.sender_id = u.user_id
    WHERE m.receiver_id = ? AND (m.admin IS NULL OR m.admin != 'yes')
    ORDER BY m.created_at DESC
");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Messages</title>
<link rel="stylesheet" href="css/admin_second.css">
<style>
.main-content { padding:20px; }
.messages-container {
    max-height: 580px;
    overflow-y: auto;
    scrollbar-width: none;
}
.messages-container::-webkit-scrollbar { width: 0; background: transparent; }

.message-card { 
    background:#fff; 
    padding:15px; 
    border-radius:10px; 
    margin-bottom:15px; 
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    opacity: 0.9;
    position: relative;
}
.delete-message {
    position: absolute;
    top: 5px;
    right: 5px; /* upper-right corner */
    background: transparent; /* no background */
    color: black; /* black color */
    border: none;
    font-size: 16px;
    cursor: pointer;
    line-height: 1;
    padding: 0;
}
.delete-message:hover {
    color: #555; /* slightly darker on hover */
}

.message-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; }
.message-header span { font-weight:bold; color:#333; font-size:0.95em; }
.message-text { color:#000; margin-bottom:8px; font-size:0.95em; }
.message-time { font-size:0.8em; color:#666; }
.reply-form { margin-top:5px; }
.reply-form textarea { width:40%; padding:6px; border-radius:5px; border:1px solid #ccc; margin-bottom:5px; font-size:0.9em; resize:none; height:40px; }
.reply-form button { padding:5px 10px; border:none; background:#007bff; color:#fff; border-radius:5px; cursor:pointer; font-size:0.85em; }
.reply-form button:hover { background:#0056b3; }
</style>
</head>
<body>
<div class="right">
<div class="content">  
    <div class="top">
        <ul>
            <li><a href="Admin_messages.php">Send message to user</a></li>
            <li style="background-color: green;"><a href="#">User messages</a></li>
        </ul>
    </div>

    <div class="main-content">
    <h2>User Messages</h2>
    <div class="messages-container">
        <?php if (empty($messages)): ?>
            <p>No messages from users yet.</p>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
            <div class="message-card">
                <form method="post" style="display:inline;">
                    <input type="hidden" name="delete_message_id" value="<?= $msg['message_id'] ?>">
                    <button type="submit" class="delete-message">×</button>
                </form>

                <div class="message-header">
                    <span>
                        <?= htmlspecialchars($msg['fullname']) ?> 
                        (<?= htmlspecialchars($msg['sf_id']) ?>) 
                        - <?= htmlspecialchars(ucfirst($msg['user_type'])) ?>
                    </span>
                    <span class="message-time"><?= date("M d, Y h:ia", strtotime($msg['created_at'])) ?></span> 
                </div>

                <div class="message-text"><?= nl2br(htmlspecialchars($msg['message_text'])) ?></div>

                <form class="reply-form" method="post">
                    <input type="hidden" name="reply_to_id" value="<?= $msg['sender_id'] ?>">
                    <textarea name="reply_message" rows="1" placeholder="Type your reply..." required></textarea>
                    <br>
                    <button type="submit">Reply</button>
                </form>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

</div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>

<?php if (!empty($reply_success)): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({ icon:'success', title:'Reply Sent!', text:'Your reply has been delivered to the user.' })
.then(()=>window.location='Admin_messages_user_messages.php');
</script>
<?php endif; ?>

</body>
</html>
