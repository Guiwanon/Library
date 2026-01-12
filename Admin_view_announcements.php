<?php
require "database/config.php"; 
require "admin_panel_component/Top_nav_part.php";

// ✅ Check admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

// ✅ Handle toggle (activate/deactivate)
if (isset($_GET['toggle'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $toggle = $_GET['toggle'];

    $newStatus = ($toggle === 'deactivate') ? 'inactive' : 'active';
    $stmt = $con->prepare("UPDATE announcements SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: Admin_view_announcements.php?msg=" . $newStatus);
    exit();
}

// ✅ Handle deletion
if (isset($_GET['delete'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $con->prepare("DELETE FROM announcements WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: Admin_view_announcements.php?msg=deleted");
    exit();
}

// ✅ Fetch announcements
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
<title>View Announcements</title>
<link rel="stylesheet" href="css/admin_second.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
.main-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 30px;
    min-height: 80vh;
    box-sizing: border-box;
}

/* ✅ Scrollable area for announcements only */
.announcement-list {
    width: 100%;
    max-width: 820px;
    max-height: 70vh; /* adjust scroll height */
    overflow-y: auto;
    padding-right: 10px;
}

/* ✅ Optional scrollbar styling */
.announcement-list::-webkit-scrollbar {
    display: none;
}
.announcement-list::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 8px;
}
.announcement-list::-webkit-scrollbar-thumb:hover {
    background: #aaa;
}
.announcement-card {
    background:#fff;
    padding:25px;
    margin-bottom:20px;
    border-radius:12px;
    width:100%;
    max-width:750px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    position:relative;
    transition:transform 0.3s ease;
}
.announcement-card:hover { transform:translateY(-3px); }
.announcement-card h3 { color:#007bff; margin-bottom:10px; }
.announcement-card p { color:#333; line-height:1.5; margin-bottom:8px; }
.announcement-card small { color:#777; }
.status-badge {
    position:absolute;
    bottom: 15px;
    right:15px;
    background:#007bff;
    color:white;
    padding:4px 10px;
    border-radius:8px;
    font-size:0.9em;
    font-weight:bold;
}
.status-inactive { background:#dc3545 !important; }
.toggle-btn {
    padding:8px 12px;
    margin-top:20px; 
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
    background:#007bff;
    color:white;
    transition:0.2s;

}
.toggle-btn.inactive { background:#dc3545; }
.toggle-btn:hover { opacity:0.9; }

.delete-btn {
    position:absolute;
    top:15px;
    right:15px;
    background:#dc3545;
    color:#fff;
    border:none;
    padding:6px 10px;
    border-radius:6px;
    cursor:pointer;
    font-size:0.9em;
    transition:0.2s;
}
.delete-btn:hover { background:#b52a3a; }
</style>
</head>

<body>
<div class="right">
<div class="content">  
    <div class="top">
        <ul>
            <li><a href="Admin_announcement.php">Post Announcement</a></li>
            <li style="background-color: green;"><a href="#">View Announcements</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2 style="margin-bottom:20px;">📜 All Announcements</h2>

        <div class="announcement-list"><!-- scrollable area starts -->

            <?php if (empty($announcements)): ?>
                <p style="text-align: center;">No announcements found.</p>
            <?php else: ?>
                <?php foreach ($announcements as $row): ?>
                    <div class="announcement-card">

                        <button class="delete-btn" onclick="confirmDelete(<?= $row['id']; ?>)">🗑</button>

                        <h3><strong>📢 Title:</strong> <?= htmlspecialchars($row['title']); ?></h3>
                        <p><strong>📝 Content:</strong><br><?= nl2br(htmlspecialchars($row['content'])); ?></p>

                        <small>
                            🕒 Posted on 
                            <?= date('M. j, Y \a\t g:i A', strtotime($row['created_at'])); ?>
                        </small><br>

                        <?php
                            $isActive = ($row['status'] ?? 'active') === 'active';
                            $toggleAction = $isActive ? 'deactivate' : 'activate';
                            $buttonClass = $isActive ? 'inactive' : 'active';
                        ?>
                        <button class="toggle-btn <?= $buttonClass; ?>" 
                                onclick="confirmToggle('<?= $toggleAction; ?>', <?= $row['id']; ?>)" 
                                title="<?= $isActive ? 'Deactivate' : 'Reactivate'; ?>">
                            <?= $isActive ? '🔒' : '🔓'; ?>
                        </button>

                        <span class="status-badge <?= $isActive ? '' : 'status-inactive'; ?>">
                            <?= ucfirst($row['status'] ?? 'active'); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div><!-- scrollable area ends -->
    </div>
</div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>

<script>
// ✅ Confirm Activate/Deactivate
function confirmToggle(action, id) {
    const text = action === 'deactivate'
        ? "Are you sure you want to deactivate this announcement?"
        : "Do you want to reactivate this announcement?";
    const icon = action === 'deactivate' ? 'warning' : 'info';

    Swal.fire({
        title: 'Confirm Action',
        text: text,
        icon: icon,
        showCancelButton: true,
        confirmButtonColor: action === 'deactivate' ? '#d33' : '#3085d6',
        cancelButtonColor: '#aaa',
        confirmButtonText: action === 'deactivate' ? 'Yes, deactivate' : 'Yes, reactivate'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = `Admin_view_announcements.php?toggle=${action}&id=${id}`;
        }
    });
}

// ✅ Confirm Delete
function confirmDelete(id) {
    Swal.fire({
        title: 'Delete Announcement?',
        text: "This action cannot be undone!",
        icon: 'error',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#aaa',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = `Admin_view_announcements.php?delete=true&id=${id}`;
        }
    });
}

// ✅ Display feedback
<?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'active'): ?>
        Swal.fire({ icon: 'success', title: 'Announcement Reactivated', text: 'The announcement is now active again.' });
    <?php elseif ($_GET['msg'] === 'inactive'): ?>
        Swal.fire({ icon: 'success', title: 'Announcement Deactivated', text: 'The announcement is now inactive.' });
    <?php elseif ($_GET['msg'] === 'deleted'): ?>
        Swal.fire({ icon: 'success', title: 'Deleted!', text: 'The announcement has been permanently removed.' });
    <?php endif; ?>
<?php endif; ?>

// ✅ Remove ?msg=... from URL after showing the alert
if (window.history.replaceState && window.location.search.includes('msg=')) {
    const url = new URL(window.location);
    url.searchParams.delete('msg');
    window.history.replaceState({}, document.title, url.pathname);
}

</script>

</body>
</html>
