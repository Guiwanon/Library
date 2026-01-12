<?php
session_start();
require "../database/config.php"; // adjust path if needed

header("Content-Type: application/json");

// ✅ Always use Philippine timezone
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(["status" => "error", "message" => "Not logged in"]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $book_id = intval($_POST['book_id']);
    $quantity = intval($_POST['quantity']);
    $user_id = $_SESSION['user_id'];

    if ($quantity <= 0) {
        echo json_encode(["status" => "error", "message" => "Invalid quantity"]);
        exit();
    }

    // ✅ Check stock
    $query = $con->prepare("SELECT carrier_type_term FROM books WHERE book_id = ? AND status = 'Available'");
    $query->bind_param("i", $book_id);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "Book not available"]);
        exit();
    }

    $book = $result->fetch_assoc();
    $copies = (int)$book['carrier_type_term'];

    if ($copies < $quantity) {
        echo json_encode(["status" => "error", "message" => "Only $copies copy/copies available"]);
        exit();
    }

    // ✅ Insert borrow request
    $borrow_date = date("Y-m-d H:i:s");
    $insert = $con->prepare("INSERT INTO borrower (book_id, user_id, quantity, borrow_date, returned_quantity, status) 
                             VALUES (?, ?, ?, ?, 0, 'Pending')");
    $insert->bind_param("iiis", $book_id, $user_id, $quantity, $borrow_date);

    if ($insert->execute()) {
        // ✅ Deduct stock
        $update = $con->prepare("UPDATE books SET carrier_type_term = carrier_type_term - ? WHERE book_id = ?");
        $update->bind_param("ii", $quantity, $book_id);
        $update->execute();

        // ✅ Mark unavailable if no stock
        $checkStock = $con->prepare("UPDATE books SET status = 'Unavailable' WHERE book_id = ? AND carrier_type_term <= 0");
        $checkStock->bind_param("i", $book_id);
        $checkStock->execute();

        echo json_encode(["status" => "success", "message" => "Borrow request for $quantity copy/copies submitted"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to submit borrow request"]);
    }
}
?>
