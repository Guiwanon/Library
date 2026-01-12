<?php
session_start();
require "../database/config.php";

header('Content-Type: application/json');

if (!isset($_POST['borrow_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$borrow_id = intval($_POST['borrow_id']);

// Step 1: Fetch the book_id and quantity of the pending request
$getInfo = $con->prepare("SELECT book_id, quantity FROM borrower WHERE borrow_id = ? AND status = 'pending'");
$getInfo->bind_param("i", $borrow_id);
$getInfo->execute();
$result = $getInfo->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'No pending request found.']);
    exit;
}

$row = $result->fetch_assoc();
$book_id = $row['book_id'];
$quantity = (int)$row['quantity'];

// Step 2: Update the book’s available volume (carrier_type_term)
$updateVolume = $con->prepare("UPDATE books SET carrier_type_term = carrier_type_term + ? WHERE book_id = ?");
$updateVolume->bind_param("ii", $quantity, $book_id);
$updateVolume->execute();

// Step 3: If the book is Unavailable, make it Available again
$checkStatus = $con->prepare("SELECT status, carrier_type_term FROM books WHERE book_id = ?");
$checkStatus->bind_param("i", $book_id);
$checkStatus->execute();
$statusResult = $checkStatus->get_result();
$book = $statusResult->fetch_assoc();

if ($book && strtolower($book['status']) === 'unavailable' && $book['carrier_type_term'] > 0) {
    $makeAvailable = $con->prepare("UPDATE books SET status = 'Available' WHERE book_id = ?");
    $makeAvailable->bind_param("i", $book_id);
    $makeAvailable->execute();
    $makeAvailable->close();
}

// Step 4: Delete the pending request
$deleteBorrow = $con->prepare("DELETE FROM borrower WHERE borrow_id = ? AND status = 'pending'");
$deleteBorrow->bind_param("i", $borrow_id);

if ($deleteBorrow->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete request.']);
}

// Close statements
$getInfo->close();
$updateVolume->close();
$checkStatus->close();
$deleteBorrow->close();
$con->close();
?>
