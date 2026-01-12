<?php
session_start();
require '../database/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? null;
    $selected_books = $_POST['selected_books'] ?? [];
    $quantities = $_POST['quantities'] ?? [];
    $custom_return_date = $_POST['return_date'] ?? null;

    if (!$user_id || empty($selected_books)) {
        $_SESSION['swal'] = [
            'type' => 'warning',
            'title' => 'No Books Selected',
            'text' => 'Please select at least one book to borrow.'
        ];
        header("Location: ../Admin_user_preview.php?id=" . urlencode($user_id));
        exit;
    }

    date_default_timezone_set('Asia/Manila');
    $borrow_date = date("Y-m-d H:i:s");
    $return_date = $custom_return_date ?? date("Y-m-d", strtotime("+7 days"));

    $con->begin_transaction();

    try {
        $lastCopyAlert = [];

        foreach ($selected_books as $book_id) {
            $quantity = isset($quantities[$book_id]) ? (int)$quantities[$book_id] : 0;
            if ($quantity <= 0) continue;

            $check = $con->prepare("SELECT title, carrier_type_term FROM books WHERE book_id = ?");
            $check->bind_param("i", $book_id);
            $check->execute();
            $result = $check->get_result();
            $book = $result->fetch_assoc();

            if (!$book || $book['carrier_type_term'] < $quantity) {
                throw new Exception("Not enough copies available for book ID: $book_id");
            }

            $remaining = $book['carrier_type_term'] - $quantity;
  
            if ($remaining === 0) {
                $lastCopyAlert[] = $book['title']; 
            }

            $insert = $con->prepare("INSERT INTO borrower (book_id, user_id, quantity, borrow_date, return_date, status, remarks) VALUES (?, ?, ?, ?, ?, 'borrowed', '')");
            $insert->bind_param("iiiss", $book_id, $user_id, $quantity, $borrow_date, $return_date);
            $insert->execute();

            $update = $con->prepare("UPDATE books SET carrier_type_term = carrier_type_term - ? WHERE book_id = ?");
            $update->bind_param("ii", $quantity, $book_id);
            $update->execute();

            if ($remaining === 0) {
                $updateStatus = $con->prepare("UPDATE books SET status = 'unavailable' WHERE book_id = ?");
                $updateStatus->bind_param("i", $book_id);
                $updateStatus->execute();
            }
        }

        $con->commit();

        if (!empty($lastCopyAlert)) {
            $_SESSION['swal'] = [
                'type' => 'info',
                'title' => 'Last Copy Notice',
                'text' => 'You borrowed the last copy of: ' . implode(', ', $lastCopyAlert)
            ];
        } else {
            $_SESSION['swal'] = [
                'type' => 'success',
                'title' => 'Success!',
                'text' => 'Books successfully borrowed.'
            ];
        }

    } catch (Exception $e) {
        $con->rollback();
        $_SESSION['swal'] = [
            'type' => 'error',
            'title' => 'Failed',
            'text' => 'Borrowing failed: ' . $e->getMessage()
        ];
    }

    header("Location: ../Admin_user_preview.php?id=" . urlencode($user_id));
    exit;
} else {
    $_SESSION['swal'] = [
        'type' => 'error',
        'title' => 'Invalid Request',
        'text' => 'Please submit the form properly.'
    ];
    header("Location: ../Admin_user_preview.php");
    exit;
}
?>
