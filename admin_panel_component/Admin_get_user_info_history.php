<?php
// Enable error reporting for debugging (disable on production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set JSON response header early
header('Content-Type: application/json');

require "../database/config.php";

// Check if ID is provided
if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Missing user ID']);
    exit;
}

$userId = intval($_GET['id']);

// Fetch user info
$userStmt = $con->prepare("SELECT fullname, created_at, updated_at, profile_picture FROM users WHERE user_id = ?");
if (!$userStmt) {
    echo json_encode(['error' => 'Failed to prepare user query']);
    exit;
}
$userStmt->bind_param("i", $userId);
$userStmt->execute();
$userResult = $userStmt->get_result();
$user = $userResult->fetch_assoc();
$userStmt->close();

if (!$user) {
    echo json_encode(['error' => 'User not found']);
    exit;
}

// Fetch borrow history
$borrowStmt = $con->prepare("
    SELECT 
        b.borrow_date, 
        b.return_date, 
        b.status, 
        b.quantity, 
        COALESCE(b.returned_quantity, 0) as returned_quantity,
        k.title AS book_title, 
        k.book_image
    FROM 
        borrower b 
    JOIN 
        books k ON b.book_id = k.book_id 
    WHERE 
        b.user_id = ? 
    ORDER BY 
        b.borrow_date DESC
");
if (!$borrowStmt) {
    echo json_encode(['error' => 'Failed to prepare borrow history query']);
    exit;
}
$borrowStmt->bind_param("i", $userId);
$borrowStmt->execute();
$borrowResult = $borrowStmt->get_result();

$borrowHistory = [];
while ($row = $borrowResult->fetch_assoc()) {
    // Assign a readable status label
   $row['status_label'] = match ($row['status']) {
        'returned' => 'Returned',
        'partial' => 'Partially Returned',
        'borrowed' => (
            empty($row['return_date']) ||
            $row['return_date'] === '0000-00-00' ||
            $row['return_date'] === '0000-00-00 00:00:00' ||
            strtotime($row['return_date']) > time()
        ) ? 'Borrowed' : 'Overdue',
        default => ucfirst($row['status'])
    };
    $borrowHistory[] = $row;
}
$borrowStmt->close();

// Output as JSON
echo json_encode([
    'user' => $user,
    'history' => $borrowHistory
]);
