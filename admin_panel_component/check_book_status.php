<?php
require '../database/config.php';

if (isset($_POST['book_id'])) {
    $book_id = intval($_POST['book_id']);

    // Check if book is borrowed
    $stmt = $con->prepare("
        SELECT COUNT(*) AS cnt 
        FROM borrower 
        WHERE book_id = ? AND status = 'Borrowed'
    ");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    echo json_encode([
        'borrowed' => $result['cnt'] > 0
    ]);
}
?>
