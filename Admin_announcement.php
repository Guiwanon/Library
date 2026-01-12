<?php
require "database/config.php"; 
require "admin_panel_component/Top_nav_part.php";

// Check admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'] ?? 0;
$message = "";

// ✅ Handle announcement submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'], $_POST['content'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {
        $stmt = $con->prepare("INSERT INTO announcements (admin_id, title, content, status, created_at) VALUES (?, ?, ?, 'active', NOW())");
        $stmt->bind_param("iss", $admin_id, $title, $content);
        if ($stmt->execute()) {
            $message = "success";
        } else {
            $message = "error";
        }
        $stmt->close();
    } else {
        $message = "empty";
    }
}

// ✅ Fetch existing announcements
$announcements = [];
$result = $con->query("SELECT * FROM announcements ORDER BY created_at DESC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Announcements</title>
<link rel="stylesheet" href="css/admin_second.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
.main-content { display:flex; flex-direction:column; align-items:center; padding:30px; min-height:80vh; box-sizing:border-box; }
.settings-card { background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); width:100%; max-width:700px; text-align:left; transition:transform 0.3s ease-in-out; }
.settings-card:hover { transform:translateY(-3px); }
.settings-card h2 { text-align:center; margin-bottom:20px; color:#333; font-size:1.6em; }
.settings-card label { margin-bottom:6px; font-weight:bold; color:#444; display:block; }
.settings-card input, .settings-card textarea { width:100%; padding:12px; margin-bottom:15px; border:1px solid #ddd; border-radius:8px; font-size:1em; background:#f9f9f9; }
.settings-card input:focus, .settings-card textarea:focus { outline:none; border-color:#007bff; box-shadow:0 0 6px rgba(0,123,255,0.4); }
.settings-card button { width:100%; padding:12px; background:#007bff; color:#fff; border:none; border-radius:8px; font-size:1em; font-weight:bold; cursor:pointer; transition:background 0.3s ease, transform 0.2s ease; }
.settings-card button:hover { background:#0056b3; transform:translateY(-2px); }

.announcement-list { margin-top:40px; width:100%; max-width:700px; }
.announcement-item { background:#fff; padding:20px; margin-bottom:15px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); position:relative; }
.announcement-item h3 { margin-bottom:8px; color:#007bff; }
.announcement-item p { color:#333; margin-bottom:10px; }
.announcement-item small { color:#777; font-size:0.9em; }
.delete-btn { position:absolute; top:15px; right:15px; background:#dc3545; color:#fff; border:none; padding:5px 10px; border-radius:6px; cursor:pointer; font-size:0.9em; }
.delete-btn:hover { background:#b52a3a; }
</style>
</head>

<body>
<div class="right">
<div class="content">  
    <div class="top">
        <ul>
            <li style="background-color: green;"><a href="#">Post Announcement</a></li>
            <li><a href="Admin_view_announcements.php">View Announcements</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="settings-card">
            <h2>📢 Post New Announcement</h2>
            <form method="post">
                <label for="title">Announcement Title:</label>
                <input type="text" id="title" name="title" placeholder="Enter title..." required>

                <label for="content">Announcement Content:</label>
                <textarea id="content" name="content" rows="4" placeholder="Write your announcement here..." required></textarea>

                <button type="submit">Post Announcement</button>
            </form>
        </div>
    </div>
</div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>

<?php if ($message === "success"): ?>
<script>
Swal.fire({ icon: 'success', title: 'Announcement Posted!', text: 'Your announcement has been published.' })
.then(() => window.location='Admin_announcement.php');
</script>
<?php elseif ($message === "error"): ?>
<script>
Swal.fire({ icon: 'error', title: 'Error!', text: 'Something went wrong while posting your announcement.' });
</script>
<?php elseif ($message === "empty"): ?>
<script>
Swal.fire({ icon: 'warning', title: 'Incomplete!', text: 'Please fill in all fields before submitting.' });
</script>
<?php endif; ?>

</body>
</html>
