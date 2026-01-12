<?php
require '../database/config.php';

$book_id = $_GET['book_id'] ?? 0;
$book_id = intval($book_id);

$history = [];

// Borrow history
$q1 = $con->prepare("SELECT b.borrow_date, b.return_date, b.status, 'Borrowed' AS action, 
                            u.fullname AS user, u.user_type, b.quantity AS qty, b.remarks 
                     FROM borrower b 
                     LEFT JOIN users u ON b.user_id = u.user_id
                     WHERE b.book_id = ?");
$q1->bind_param("i", $book_id);
$q1->execute();
$res1 = $q1->get_result();
while ($row = $res1->fetch_assoc()) {
    $dateToUse = (!empty($row['return_date']) && strtolower($row['status']) === 'returned') 
        ? $row['return_date'] 
        : $row['borrow_date'];

    $dateObj = new DateTime($dateToUse);
    $action = (strtolower($row['status']) === 'returned') ? 'Returned' : $row['action'];

    $history[] = [
        'date' => $dateObj->format('M. j, Y h:i a'),
        'action' => $action,
        'user' => $row['user'],
        'user_type' => $row['user_type'], // ✅ added
        'quantity' => $row['qty'],
        'remarks' => $row['remarks']
    ];
}
$q1->close();

// Lost/Damaged/Archived (book_condition table)
$q2 = $con->prepare("SELECT bc.updated_at AS date, bc.book_condition AS action, 
                            u.fullname AS user, u.user_type, bc.partial_quantity AS qty, bc.remarks 
                     FROM book_condition bc 
                     LEFT JOIN users u ON bc.user_id = u.user_id
                     WHERE bc.book_id = ?");
$q2->bind_param("i", $book_id);
$q2->execute();
$res2 = $q2->get_result();
while ($row = $res2->fetch_assoc()) {
    $dateObj = new DateTime($row['date']);
    $history[] = [
        'date' => $dateObj->format('M. j, Y h:i a'),
        'action' => ucfirst($row['action']), 
        'user' => $row['user'],
        'user_type' => $row['user_type'], // ✅ added
        'quantity' => $row['qty'],
        'remarks' => $row['remarks']
    ];
}
$q2->close();

// Sort newest first
usort($history, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));

header('Content-Type: application/json');
echo json_encode($history);
