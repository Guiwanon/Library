<?php
require "database/config.php"; 
require "admin_panel_component/Top_nav_part.php";

// Make sure the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

$message = ""; 

// ✅ Get current durations (default fallback)
$currentStudent = 3;
$currentFaculty = 7;
$result = mysqli_query($con, "SELECT student_barrowing_duration, faculty_barrowing_duration FROM settings LIMIT 1");
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $currentStudent = intval($row['student_barrowing_duration']);
    $currentFaculty = intval($row['faculty_barrowing_duration']);
}

// ✅ Handle form submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentDuration = intval($_POST['student_duration']);
    $facultyDuration = intval($_POST['faculty_duration']);

    if ($studentDuration <= 0 || $facultyDuration <= 0) {
        $message = "invalid";
    } else {
        // If row exists → update, else insert
        $check = mysqli_query($con, "SELECT settings_id FROM settings LIMIT 1");
        if ($check && mysqli_num_rows($check) > 0) {
            $sql = "UPDATE settings SET student_barrowing_duration=?, faculty_barrowing_duration=? LIMIT 1";
        } else {
            $sql = "INSERT INTO settings (student_barrowing_duration, faculty_barrowing_duration) VALUES (?, ?)";
        }

        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $studentDuration, $facultyDuration);

        if ($stmt && mysqli_stmt_execute($stmt)) {
            $message = "success";
            $currentStudent = $studentDuration;
            $currentFaculty = $facultyDuration;
        } else {
            $message = "error";
        }
        if ($stmt) mysqli_stmt_close($stmt);
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Borrowing Duration</title>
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
            text-align: left;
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
        .settings-card label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .settings-card input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            background-color: #f9f9f9;
            box-sizing: border-box;
        }
        .settings-card input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }
        .settings-card button {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            background-color: #28a745;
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
            background-color: #218838;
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
                <li style="background-color: green;"><a href="#">Borrowing duration</a></li>
                <li><a href="Admin_settings_download_backup.php">Download backup</a></li>
                <li><a href="Admin_change_background.php">Change theme</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="settings-card">
                <h2>Set Borrowing Durations</h2>
                <form method="POST">
                    <label for="student_duration">Student Borrowing Duration (days):</label>
                    <input type="number" id="student_duration" name="student_duration" 
                        value="<?php echo htmlspecialchars($currentStudent); ?>" min="1" required>

                    <label for="faculty_duration">Faculty Borrowing Duration (days):</label>
                    <input type="number" id="faculty_duration" name="faculty_duration" 
                        value="<?php echo htmlspecialchars($currentFaculty); ?>" min="1" required>

                    <button type="submit">Update Durations</button>
                </form>
            </div>
        </div>

    </div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>

<?php if ($message === "success"): ?>
<script>
Swal.fire({
    title: 'Updated!',
    text: 'Borrowing durations have been updated successfully.',
    icon: 'success'
}).then(() => {
    window.location='Admin_change_borrowing_duration.php';
});
</script>
<?php elseif ($message === "error"): ?>
<script>
Swal.fire({
    title: 'Error!',
    text: 'Something went wrong. Please try again.',
    icon: 'error'
});
</script>
<?php elseif ($message === "invalid"): ?>
<script>
Swal.fire({
    title: 'Invalid!',
    text: 'Please enter valid numbers greater than 0.',
    icon: 'warning'
});
</script>
<?php endif; ?>

</body>
</html>
