<?php
require '../database/config.php';
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Something went wrong.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $book_id = intval($_POST['book_id']);

    $stmt = $con->prepare("DELETE FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $book_id);

    if ($stmt->execute()) {
        $response = ['status' => 'success', 'message' => 'The book has been deleted.'];
    } else {
        $response = ['status' => 'error', 'message' => 'Failed to delete the book.'];
    }
    $stmt->close();
}

echo json_encode($response);
exit;
