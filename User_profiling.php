<?php
session_start();
require "database/config.php";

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC Library - Profiling</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
    <div class="for_logo">
            <img src="<?php echo htmlspecialchars($logoImage); ?>" alt="Logo" id="logoImage">
        </div>
        <div class="for_bg">
            <img src="<?php echo htmlspecialchars($backgroundImage); ?>" alt="Background" id="bgImage">
        </div>

        <div class="admin_login_form">
            <form action="" method="post">
                <h2 style="margin-top: 100px;">User Profiling</h2>
                <div class="form">
                    <input type="text" name="fullname" placeholder="Full Name" 
                        value="<?php echo htmlspecialchars($user['fullname'] ?? ''); ?>" required>

                    <input type="number" name="contact_number" placeholder="Contact Number" 
                        value="<?php echo htmlspecialchars($user['contact_number'] ?? ''); ?>" required>

                    <select name="user_type" required>
                        <option value="">-- Select User Type --</option>
                        <option value="student" <?php if(($user['user_type'] ?? '') === 'Student') echo 'selected'; ?>>Student</option>
                        <option value="faculty" <?php if(($user['user_type'] ?? '') === 'Faculty') echo 'selected'; ?>>Faculty</option>
                        <option value="staff" <?php if(($user['user_type'] ?? '') === 'Staff') echo 'selected'; ?>>Staff</option>
                    </select>

                    <select name="department" required>
                        <option value="">-- Select Department --</option>
                        <option value="BSIT" <?php if(($user['department'] ?? '') === 'BSIT') echo 'selected'; ?>>BSIT</option>
                        <option value="BSED" <?php if(($user['department'] ?? '') === 'BSED') echo 'selected'; ?>>BSED</option>
                        <option value="BEED" <?php if(($user['department'] ?? '') === 'BEED') echo 'selected'; ?>>BEED</option>
                        <option value="BSBA" <?php if(($user['department'] ?? '') === 'BSBA') echo 'selected'; ?>>BSBA</option>
                        <option value="SP" <?php if(($user['department'] ?? '') === 'SP') echo 'selected'; ?>>SP</option>
                        <option value="Others" <?php if(($user['department'] ?? '') === 'Others') echo 'selected'; ?>>Others</option>
                    </select>

                    <select name="year" id="yearSelect">
                            <option value="">-- Select Year Level (Students only) --</option>
                            <option value="1st Year" <?php if(($user['year'] ?? '') === '1st Year') echo 'selected'; ?>>1st Year</option>
                            <option value="2nd Year" <?php if(($user['year'] ?? '') === '2nd Year') echo 'selected'; ?>>2nd Year</option>
                            <option value="3rd Year" <?php if(($user['year'] ?? '') === '3rd Year') echo 'selected'; ?>>3rd Year</option>
                            <option value="4th Year" <?php if(($user['year'] ?? '') === '4th Year') echo 'selected'; ?>>4th Year</option>
                            <option value="Irregular" <?php if(($user['year'] ?? '') === 'Irregular') echo 'selected'; ?>>Irregular</option>
                        </select>

                        <input type="number" name="sf_id" placeholder="School ID (optional to faculty/staff)" 
                        value="<?php echo htmlspecialchars($user['sf_id'] ?? ''); ?>">


                    <input type="submit" name="save_profile" value="Save Profile" class="admin_login">
                </div>
            </form>

            <?php 
                // ✅ Redirect if not logged in
                if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
                    header("Location: index.php");
                    exit();
                }

                $user_id = $_SESSION['user_id'];
                $message = "";

                if (isset($_POST['save_profile'])) {
                    $fullname       = trim($_POST['fullname']);
                    $contact_number = trim($_POST['contact_number']);
                    $user_type      = trim($_POST['user_type']);
                    $department     = trim($_POST['department']);
                    $year           = trim($_POST['year']);
                    $sf_id          = trim($_POST['sf_id']);
                
                    // Determine user type
                    $isStudent = ($user_type === "student");
                
                    // Validate common required fields
                    if (empty($fullname) || empty($contact_number) || empty($user_type) || empty($department)) {
                        $message = "All required fields must be filled.";
                    }
                
                    // Student must have sf_id
                    if ($isStudent && empty($sf_id)) {
                        $message = "School ID is required for students.";
                    }
                
                    // Non-student: sf_id can be empty → set to NULL
                    if (!$isStudent && empty($sf_id)) {
                        $sf_id = null;
                    }
                
                    // If NO errors → proceed
                    if (empty($message)) {
                
                        // Only check duplicate if sf_id exists
                        if (!empty($sf_id)) {
                            $check = $con->prepare("SELECT user_id FROM users WHERE sf_id = ? AND user_id != ?");
                            $check->bind_param("si", $sf_id, $user_id);
                            $check->execute();
                            $check_result = $check->get_result();
                
                            if ($check_result->num_rows > 0) {
                                echo "
                                <script>
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Duplicate ID',
                                        text: 'This School/Faculty/Staff ID is already registered. Please use another one.'
                                    });
                                </script>";
                                exit();
                            }
                        }
                
                        // No duplicate → update user record
                        $updated_at = date("Y-m-d H:i:s");
                
                        $stmt = $con->prepare("UPDATE users 
                            SET fullname = ?, contact_number = ?, user_type = ?, department = ?, year = ?, sf_id = ?, updated_at = ?
                            WHERE user_id = ?");
                        $stmt->bind_param("sssssssi", $fullname, $contact_number, $user_type, $department, $year, $sf_id, $updated_at, $user_id);
                
                        if ($stmt->execute()) {
                            $_SESSION['fullname'] = $fullname;
                            echo "
                            <script>
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Profile Saved!',
                                    text: 'Welcome, " . htmlspecialchars($fullname) . "!',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.href = 'User_dashboard.php';
                                });
                            </script>";
                            exit();
                        } else {
                            $message = "Failed to save profile. Please try again.";
                        }
                    }
                }
                
                

                // ✅ Get existing profile data
                $stmt = $con->prepare("SELECT fullname, contact_number, user_type, department, year, sf_id FROM users WHERE user_id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
            ?>

            <?php if (!empty($message)) { ?>
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: '<?php echo $message; ?>'
                    });
                </script>
            <?php } ?>
        </div>
    </div>
<?php require "admin_panel_component/copyright_footer.php"; ?>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const userType = document.querySelector('select[name="user_type"]');
    const sfIdInput = document.querySelector('input[name="sf_id"]');

    function updateRequirement() {
        if (userType.value === "student") {
            sfIdInput.setAttribute("required", "required");
        } else {
            sfIdInput.removeAttribute("required");
        }
    }

    // Run on load (important when editing existing users)
    updateRequirement();

    // Run when user changes selection
    userType.addEventListener("change", updateRequirement);
});
</script>




</body>
</html>
