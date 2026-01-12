<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require "database/config.php";

    // ✅ Email check
    $email = trim($_POST["email"] ?? "");

    // Check for duplicate Email in both users and admin_password
    if (!empty($email)) {
        $checkUser = $con->prepare("SELECT user_id FROM users WHERE email = ?");
        $checkUser->bind_param("s", $email);
        $checkUser->execute();
        $checkUser->store_result();

        $checkAdmin = $con->prepare("SELECT admin_id FROM admin_password WHERE email = ?");
        $checkAdmin->bind_param("s", $email);
        $checkAdmin->execute();
        $checkAdmin->store_result();

        if ($checkUser->num_rows > 0 || $checkAdmin->num_rows > 0) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Duplicate Email',
                    text: 'This email already exists in the system (either as a User or Admin). Please use another.'
                });
            </script>";
            exit(); // 🚫 Stop script if duplicate found
        }

        $checkUser->close();
        $checkAdmin->close();
    }

    // Required fields
    $title = trim($_POST["title"] ?? "");
    $isbn = trim($_POST["isbn"] ?? "");
    $classification_number = trim($_POST["classification_number"] ?? "");
    $item_number = trim($_POST["item_number"] ?? "");
    $status = trim($_POST["status"] ?? "available");
    $date_added = trim($_POST["date_added"] ?? date("Y-m-d H:i:s"));

    // Optional fields
    $issn = trim($_POST["issn"] ?? "");
    $ddc_number = trim($_POST["ddc_number"] ?? "");
    $relator_term = trim($_POST["relator_term"] ?? "");
    $corporate_name = trim($_POST["corporate_name"] ?? "");
    $edition = trim($_POST["edition"] ?? "");
    $place_of_production = trim($_POST["place_of_production"] ?? "");
    $name_of_producer = trim($_POST["name_of_producer"] ?? "");
    $date_of_production = trim($_POST["date_of_production"] ?? "");
    $copyright_notice = trim($_POST["copyright_notice"] ?? "");
    $extent = trim($_POST["extent"] ?? "");
    $dimensions = trim($_POST["dimensions"] ?? "");
    $content_type_term = trim($_POST["content_type_term"] ?? "");
    $media_type_term = trim($_POST["media_type_term"] ?? "");
    $carrier_type_term = trim($_POST["carrier_type_term"] ?? "");
    $series_statement = trim($_POST["series_statement"] ?? "");
    $personal_term = trim($_POST["personal_term"] ?? "");
    $topical_term = trim($_POST["topical_term"] ?? "");
    $related_course = trim($_POST["related_course"] ?? ""); 
    $uniform_title = trim($_POST["uniform_title"] ?? "");
    

    $book_image = "";

    // ✅ File upload
    if (isset($_FILES['book_image']) && $_FILES['book_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "uploads/book_images/";
        $file_tmp = $_FILES['book_image']['tmp_name'];
        $file_name = basename($_FILES['book_image']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_file_name = uniqid("book_", true) . "." . $file_ext;
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_ext, $allowed)) {
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                $book_image = $new_file_name;
            }
        }
    }

    // ✅ Handle captured camera photo
    if (empty($book_image) && !empty($_POST['captured_book_photo'])) {
        $base64_image = $_POST['captured_book_photo'];
        $base64_image = str_replace('data:image/png;base64,', '', $base64_image);
        $base64_image = str_replace(' ', '+', $base64_image);
        $image_data = base64_decode($base64_image);

        $upload_dir = "uploads/book_images/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $book_image = uniqid("captured_book_", true) . ".png";
        file_put_contents($upload_dir . $book_image, $image_data);
    }

    // ✅ Check for duplicate ISBN
    $check_isbn = $con->prepare("SELECT book_id FROM books WHERE isbn = ?");
    $check_isbn->bind_param("s", $isbn);
    $check_isbn->execute();
    $result = $check_isbn->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Duplicate ISBN',
                text: 'A book with this ISBN already exists in the system.'
            });
        </script>";
    } else {
        // ✅ Insert new book
        $insert = $con->prepare("INSERT INTO books (
            title, isbn, issn, classification_number, item_number,
            ddc_number, relator_term, corporate_name, edition,
            place_of_production, name_of_producer, date_of_production,
            copyright_notice, extent, dimensions,
            content_type_term, media_type_term, carrier_type_term,
            series_statement, personal_term, topical_term, uniform_title,
            related_course, status, date_added, book_image
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $insert->bind_param(    
            "ssssssssssssssssssssssssss",
            $title, $isbn, $issn, $classification_number, $item_number,
            $ddc_number, $relator_term, $corporate_name, $edition,
            $place_of_production, $name_of_producer, $date_of_production,
            $copyright_notice, $extent, $dimensions,
            $content_type_term, $media_type_term, $carrier_type_term,
            $series_statement, $personal_term, $topical_term, $uniform_title,
            $related_course, $status, $date_added, $book_image
        );



        if ($insert->execute()) {
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Book Added',
                    text: 'The book has been successfully added to the library.'
                }).then(() => {
                    window.location.href = 'Admin_all_books_available.php';
                });
            </script>";
        } else {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to add book. Please try again.'
                });
            </script>";
        }

        $insert->close();
    }

    $check_isbn->close();
    $con->close();
}
?>
