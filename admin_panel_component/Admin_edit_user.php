<?php
require_once "../database/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_POST['user_id'];
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $contact_number = trim($_POST['contact_number']);
    $sf_id = trim($_POST['sf_id']);
    $department = trim($_POST['department']);
    $user_type = trim($_POST['user_type']);
    $year = trim($_POST['year']);
    $updated_at = $_POST['updated_at'];

    // Fetch original values (exclude sec_code since it's not editable)
    $stmt = $con->prepare("SELECT fullname, email, contact_number, sf_id, department, year, user_type FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($orig_fullname, $orig_email, $orig_contact, $orig_sf_id, $orig_dept, $orig_year, $orig_user_type);
    $stmt->fetch();
    $stmt->close();

    // Compare input and DB values
    $is_same = (
        $fullname === $orig_fullname &&
        $email === $orig_email &&
        $contact_number === $orig_contact &&
        $sf_id === $orig_sf_id &&
        $department === $orig_dept &&
        $year === $orig_year &&
        $user_type === $orig_user_type
    );

    if ($is_same) {
        $no_changes = true;
    } else {
        // Check duplicate email (if changed)
        $duplicate_email = false;
        if (strtolower($email) !== strtolower($orig_email)) {
            $stmt = $con->prepare("SELECT user_id FROM users WHERE LOWER(email) = LOWER(?) AND user_id != ?");
            $stmt->bind_param("si", $email, $user_id);
            $stmt->execute();
            $stmt->store_result();
            $duplicate_email = $stmt->num_rows > 0;
            $stmt->close();
        }

        // Check duplicate sf_id (if changed)
        $duplicate_sf_id = false;
        if (strtolower($sf_id) !== strtolower($orig_sf_id)) {
            $stmt = $con->prepare("SELECT user_id FROM users WHERE LOWER(sf_id) = LOWER(?) AND user_id != ?");
            $stmt->bind_param("si", $sf_id, $user_id);
            $stmt->execute();
            $stmt->store_result();
            $duplicate_sf_id = $stmt->num_rows > 0;
            $stmt->close();
        }

        // Check duplicate Contact Number (if changed)
        $duplicate_contact = false;
        if ($contact_number !== $orig_contact) {
            $stmt = $con->prepare("SELECT user_id FROM users WHERE contact_number = ? AND user_id != ?");
            $stmt->bind_param("si", $contact_number, $user_id);
            $stmt->execute();
            $stmt->store_result();
            $duplicate_contact = $stmt->num_rows > 0;
            $stmt->close();
        }

        // Handle duplicate detection
        if ($duplicate_email || $duplicate_sf_id || $duplicate_contact) {
            if ($duplicate_email) {
                $error_message = 'Email address already exists.';
            } elseif ($duplicate_sf_id) {
                $error_message = 'School or Faculty ID already exists.';
            } else {
                $error_message = 'Contact number already exists.';
            }
        } else {
            // Perform update (exclude sec_code)
            $stmt = $con->prepare("UPDATE users 
                SET fullname = ?, email = ?, contact_number = ?, sf_id = ?, department = ?, year = ?, user_type = ?, updated_at = ? 
                WHERE user_id = ?");
            $stmt->bind_param("ssssssssi", $fullname, $email, $contact_number, $sf_id, $department, $year, $user_type, $updated_at, $user_id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $success = true;
            } else {
                $success = true;
                $no_changes = true;
            }
        }
    }

    $con->close();
} else {
    header("Location: ../Admin_user_preview.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Result</title>
    <script src="../js/sweet_alert.js"></script>
</head>
<body style="background-color: black;">
<script>
<?php if (!empty($error_message)): ?>
    Swal.fire({
        title: 'Duplicate Entry',
        text: '<?= $error_message ?>',
        icon: 'warning',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = '../Admin_user_preview.php?id=<?= $user_id ?>&edit=true';
    });
<?php elseif (!empty($no_changes)): ?>
    Swal.fire({
        title: 'No Changes',
        text: 'No changes were made to the user information.',
        icon: 'info',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = '../Admin_user_preview.php?id=<?= $user_id ?>&edit=true';
    });
<?php else: ?>
    Swal.fire({
        title: '<?= $success ? 'Success!' : 'Error!' ?>',
        text: '<?= $success ? 'User information updated successfully.' : 'Something went wrong while updating the user.' ?>',
        icon: '<?= $success ? 'success' : 'error' ?>',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = '../Admin_user_preview.php?id=<?= $user_id ?>';
    });
<?php endif; ?>
</script>
</body>
</html>
