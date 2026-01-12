<?php
require "database/config.php";

// Default values
$show_modal = false;
$error_script = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname       = trim($_POST["fname"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $number      = trim($_POST["number"] ?? "");
    $department  = trim($_POST["department"] ?? "");
    $year        = trim($_POST["year"] ?? "");
    $user_type   = trim($_POST["user"] ?? "");
    $sf_id       = trim($_POST["sf_id"] ?? "");
    $status = "active"; // ✅ Automatically set to Active
    $sec_code    = trim($_POST["sec_code"] ?? "");
    $password    = trim($_POST["password"] ?? "");
    $date        = trim($_POST["date"] ?? ""); // created_at
    $updated_at  = date("Y-m-d H:i:s"); // auto-generate updated_at

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $profile_filename = "";
    // File upload
    if (isset($_FILES['profile']) && $_FILES['profile']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $file_type = $_FILES['profile']['type'];
        $file_tmp = $_FILES['profile']['tmp_name'];
        $file_name = basename($_FILES['profile']['name']);
        $upload_dir = "uploads/user_profile/";

        if (in_array($file_type, $allowed_types)) {
            $profile_filename = uniqid() . "_" . $file_name;
            $destination = $upload_dir . $profile_filename;

            if (!move_uploaded_file($file_tmp, $destination)) {
                $show_modal = true;
                $error_script = "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Upload Error',
                        text: 'Failed to upload profile image.'
                    });
                </script>";
            }
        } else {
            $show_modal = true;
            $error_script = "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid File Type',
                    text: 'Only JPG, PNG, and GIF images are allowed.'
                });
            </script>";
        }
    }

    // Camera-captured image (base64)
    if (empty($profile_filename) && !empty($_POST['captured_photo'])) {
        $base64_image = str_replace('data:image/png;base64,', '', $_POST['captured_photo']);
        $base64_image = str_replace(' ', '+', $base64_image);
        $image_data   = base64_decode($base64_image);

        $profile_filename = uniqid('captured_') . '.png';
        $upload_dir = "uploads/user_profile/";
        $destination = $upload_dir . $profile_filename;

        if (!file_put_contents($destination, $image_data)) {
            $show_modal = true;
            $error_script = "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Capture Error',
                    text: 'Failed to save captured image.'
                });
            </script>";
        }
    }

    // Duplicate email
    $check_email = $con->prepare("SELECT user_id FROM users WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $email_result = $check_email->get_result();
    if ($email_result->num_rows > 0) {
        $show_modal = true;
        $error_script = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Duplicate Email',
                text: 'The email address is already registered.'
            });
        </script>";
    }

    // Duplicate contact number
    $check_number = $con->prepare("SELECT user_id FROM users WHERE contact_number = ?");
    $check_number->bind_param("s", $number);
    $check_number->execute();
    $number_result = $check_number->get_result();
    if ($number_result->num_rows > 0) {
        $show_modal = true;
        $error_script = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Duplicate Contact Number',
                text: 'The contact number is already in use.'
            });
        </script>";
    }

    // Duplicate SF ID
    $check_id = $con->prepare("SELECT user_id FROM users WHERE sf_id = ?");
    $check_id->bind_param("s", $sf_id);
    $check_id->execute();
    $id_result = $check_id->get_result();
    if ($id_result->num_rows > 0) {
        $show_modal = true;
        $error_script = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Duplicate ID',
                text: 'The Student or Faculty ID is already registered.'
            });
        </script>";
    }

    // Insert user if no errors
    if (!$show_modal) {
        $insert = $con->prepare("INSERT INTO users 
            (fullname, email, contact_number, user_type, department, year, sf_id, status, sec_code, created_at, updated_at, password, profile_picture) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param(
            "sssssssssssss",
            $fname, $email, $number, $user_type, $department, $year, $sf_id, $status,
            $sec_code, $date, $updated_at, $hashed_password, $profile_filename
        );

        if ($insert->execute()) {
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'User Added',
                    text: 'The user has been added successfully.'
                }).then(() => {
                    window.location.href = 'Admin_manage_user_all_user.php';
                });
            </script>";
        } else {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to add user. Please try again.'
                });
            </script>";
        }

        $insert->close();
    }

    // Close checks
    $check_email->close();
    $check_number->close();
    $check_id->close();
    $con->close();
}

// Show error modal if triggered
if ($show_modal && !empty($error_script)) {
    echo $error_script;
    echo "<script>
        $(document).ready(function() {
            $('#add_user_modal').fadeIn();
        });
    </script>";
}
?>
