<?php
require "database/config.php"; 
require "admin_panel_component/Top_nav_part.php";

// Check admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

// Admin ID from session
$admin_id = $_SESSION['admin_id'] ?? 0;

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['receiver_id'], $_POST['message_text'])) {
    $receiver_id = intval($_POST['receiver_id']);
    $message_text = trim($_POST['message_text']);

    if ($admin_id > 0 && $receiver_id > 0 && !empty($message_text)) {
        $stmt = $con->prepare("
            INSERT INTO messages (sender_id, receiver_id, message_text, created_at, admin)
            VALUES (?, ?, ?, NOW(), 'yes')
        ");
        $stmt->bind_param("iis", $admin_id, $receiver_id, $message_text);
        if ($stmt->execute()) {
            $message = "success";
        } else {
            $message = "error";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Messages</title>
<link rel="stylesheet" href="css/admin_second.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
.main-content { display:flex; justify-content:center; align-items:center; min-height:80vh; padding:20px; box-sizing:border-box; }
.settings-card { background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); width:100%; max-width:500px; text-align:left; transition: transform 0.3s ease-in-out; }
.settings-card:hover { transform: translateY(-3px); }
.settings-card h2 { text-align:center; margin-bottom:20px; color:#333; font-size:1.6em; }
.settings-card label { margin-bottom:6px; font-weight:bold; color:#444; display:block; }
.settings-card input, .settings-card textarea { width:100%; padding:12px; margin-bottom:15px; border:1px solid #ddd; border-radius:8px; font-size:1em; background:#f9f9f9; }
.settings-card input:focus, .settings-card textarea:focus { outline:none; border-color:#007bff; box-shadow:0 0 6px rgba(0,123,255,0.4); }
.settings-card button { width:100%; padding:12px; background:#007bff; color:#fff; border:none; border-radius:8px; font-size:1em; font-weight:bold; cursor:pointer; transition: background 0.3s ease, transform 0.2s ease; }
.settings-card button:hover { background:#0056b3; transform: translateY(-2px); }

#search_results { border:1px solid #ddd; border-radius:5px; max-height:150px; overflow-y:auto; display:none; margin-top:-10px; background:#fff; position:absolute; width:100%; z-index:1000; }
#search_results div { padding:8px; cursor:pointer; }
#search_results div:hover { background:#f0f0f0; }
.search-wrapper { position:relative; }
#search_results div { color:#000; }
#search_results div:hover { color:#000; }
</style>
</head>
<body>
<div class="right">
<div class="content">  
    <div class="top">
        <ul>
            <li style="background-color: green;"><a href="#">Send message to user</a></li>
            <li><a href="Admin_messages_user_messages.php">User messages</a></li>
        </ul>
    </div>
    <div class="main-content">
        <div class="settings-card">
            <h2>Send Message to User</h2>
            <form method="post">
                <label for="user_search">Search User (Name, Email, SF ID):</label>
                <div class="search-wrapper">
                    <input type="text" id="user_search" placeholder="Type name, email, or SF ID..." autocomplete="off" required>
                    <input type="hidden" id="receiver_id" name="receiver_id">
                    <div id="search_results"></div>
                </div>

                <label for="message_text">Message:</label>
                <textarea name="message_text" id="message_text" rows="4" required></textarea>

                <button type="submit">Send Message</button>
            </form>
        </div>
    </div>
</div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>

<script>
const userSearch = document.getElementById('user_search');
const receiverIdInput = document.getElementById('receiver_id');
const resultsDiv = document.getElementById('search_results');

userSearch.addEventListener('input', function() {
    const query = this.value.trim();
    if (query.length < 2) { 
        resultsDiv.style.display = 'none'; 
        return; 
    }

    fetch('admin_panel_component/admin_user_search.php?q=' + encodeURIComponent(query), { cache: 'no-store' })
    .then(response => response.json())
    .then(data => {
        resultsDiv.innerHTML = '';
        if (data.length === 0) { 
            resultsDiv.style.display = 'none'; 
            return; 
        }
        data.forEach(user => {
            const div = document.createElement('div');
            div.textContent = `${user.fullname} | ${user.email} | ${user.sf_id} - ${user.user_type}`;
            div.addEventListener('click', function() {
                userSearch.value = `${user.fullname} (${user.sf_id}) - ${user.user_type}`;
                receiverIdInput.value = user.user_id;
                resultsDiv.style.display = 'none';
            });
            resultsDiv.appendChild(div);
        });
        resultsDiv.style.display = 'block';
    })
    .catch(err => console.log(err));
});
    
document.addEventListener('click', function(e) {
    if (!resultsDiv.contains(e.target) && e.target !== userSearch) resultsDiv.style.display='none';
});
</script>

<?php if ($message === "success"): ?>
<script>
Swal.fire({ icon: 'success', title: 'Message Sent!', text: 'Your message has been delivered to the user.' })
.then(() => window.location='Admin_messages.php');
</script>
<?php elseif ($message === "error"): ?>
<script>
Swal.fire({ icon: 'error', title: 'Error!', text: 'Something went wrong while sending the message.' });
</script>   
<?php endif; ?>

</body>
</html>
