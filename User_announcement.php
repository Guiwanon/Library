<?php
session_start();
require "database/config.php";

// ✅ Redirect if not logged in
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

// ✅ Fetch logged-in user's info
$user_id = $_SESSION['user_id'];
$query = "SELECT fullname FROM users WHERE user_id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// ✅ Fetch active announcements
$announcements = [];
$result = $con->query("SELECT * FROM announcements WHERE status = 'active' ORDER BY created_at DESC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC Library - Announcements</title>
    <link rel="stylesheet" href="css/first.css">
    <style>
        body {
            position: relative;
            background: url('<?php echo htmlspecialchars($backgroundImage); ?>') no-repeat center center fixed;
            background-size: cover;
            color: black;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            z-index: 0;
        }

        /* ✅ Dark overlay */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: -1;
        }

        .for_logo {
            text-align: center;
            margin-top: 20px;
        }
        .for_logo img {
            max-width: 75px;
        }

        .announcement_container {
            max-width: 800px;
            margin: 30px auto;
            background: rgba(255,255,255,0.95);
            padding: 0;
            border-radius: 12px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
            color: black;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }

        .announcement_header {
            background: #2e7d32;
            color: #fff;
            padding: 20px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .announcement_list {
            max-height: 500px;
            overflow-y: auto;
            padding: 25px;
        }

        .announcement_card {
            background: #f9f9f9;
            border-left: 6px solid #2e7d32;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s ease;
        }

        .announcement_card:hover {
            transform: translateY(-2px);
        }

        .announcement_card h3 {
            color: #2e7d32;
            margin-bottom: 10px;
        }

        .announcement_card p {
            color: #333;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        small {
            color: #777;
            font-size: 0.9em;
        }

        .no-announcement {
            text-align: center;
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .back-link {
            display: block;
            text-align: center;
            margin: 20px 0;
            text-decoration: none;
            color: #2e7d32;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* Scrollbar styling */
        .announcement_list::-webkit-scrollbar {
            width: 10px;
        }
        .announcement_list::-webkit-scrollbar-thumb {
            background: #2e7d32;
            border-radius: 10px;
        }
        .announcement_list::-webkit-scrollbar-track {
            background: #e0e0e0;
        }

        @media (max-width: 768px) {
            .announcement_header {
                font-size: 1.2rem;
                padding: 15px;
            }
            .announcement_list {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="for_logo">
        <img src="<?php echo htmlspecialchars($logoImage); ?>" alt="Library Logo">
    </div>

    <div class="announcement_container">
        <div class="announcement_header">📢 Announcements from the Admin</div>

        <div class="announcement_list">
            <?php if (empty($announcements)): ?>
                <div class="no-announcement">
                    <p>No active announcements at the moment.</p>
                </div>
            <?php else: ?>
                <?php foreach ($announcements as $row): ?>
                    <div class="announcement_card">
                        <h3><?= htmlspecialchars($row['title']); ?></h3>
                        <p><?= nl2br(htmlspecialchars($row['content'])); ?></p>
                        <small>🕒 Posted on <?= date('M. j, Y \a\t g:i A', strtotime($row['created_at'])); ?></small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <a href="User_dashboard.php" class="back-link">⬅ Back to Dashboard</a>
    </div>
</body>
</html>




