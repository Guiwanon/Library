<?php
require "../database/config.php";

$message = "";
$success = false;

// Source page (borrowed or overdue)
$source = isset($_POST['source']) ? $_POST['source'] : 'borrowed';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['borrow_id'], $_POST['damaged_quantity'])) {
    $borrow_id = intval($_POST['borrow_id']);
    $damaged_quantity = intval($_POST['damaged_quantity']);
    $user_remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : ''; // ✅ Capture typed remarks

    // Fetch original borrow details
    $stmt = $con->prepare("SELECT book_id, user_id, quantity FROM borrower WHERE borrow_id = ?");
    $stmt->bind_param("i", $borrow_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $borrow = $result->fetch_assoc();
    $stmt->close();

    if ($borrow) {   
        $book_id = $borrow['book_id'];
        $user_id = $borrow['user_id'];
        $original_quantity = $borrow['quantity'];   
        $remaining_quantity = $original_quantity - $damaged_quantity;

        // Safety check
        if ($damaged_quantity > $original_quantity || $damaged_quantity <= 0) {
            $message = "Invalid damaged quantity.";
        } else {
            // Case 1: All books are damaged
            if ($remaining_quantity === 0) {
                $update = $con->prepare("
                    UPDATE borrower 
                    SET quantity = 0,
                        status = 'returned',
                        remarks =   ?,
                        return_date = NOW()
                    WHERE borrow_id = ?
                ");
                $update->bind_param("si", $user_remarks, $borrow_id);
                $update->execute();
                $update->close();
            } 
            // Case 2: Partial damaged
            else {
                $update = $con->prepare("
                    UPDATE borrower 
                    SET quantity = ?, 
                        remarks = ?
                    WHERE borrow_id = ?
                ");
                $update->bind_param("isi", $remaining_quantity, $user_remarks, $borrow_id);
                $update->execute();
                $update->close();
            }

            // Insert record into book_condition table
            $insert = $con->prepare("
                INSERT INTO book_condition (book_id, user_id, borrow_id, book_quantity, partial_quantity, book_condition, remarks) 
                VALUES (?, ?, ?, ?, ?, 'damaged', ?)
            ");
            $insert->bind_param("iiiiss", $book_id, $user_id, $borrow_id, $original_quantity, $damaged_quantity, $user_remarks);
            $insert->execute();
            $insert->close();

            $message = ($remaining_quantity === 0) ? "All books marked as damaged." : "Some books marked as damaged.";
            $success = true;
        }
    } else {
        $message = "Borrow record not found.";
    }

    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Damaged</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background-color: black;">
<script>
    Swal.fire({
        icon: <?= $success ? "'success'" : "'error'" ?>,
        title: <?= $success ? "'Marked as Damaged'" : "'Error'" ?>,
        text: <?= json_encode($message) ?>,
        confirmButtonColor: <?= $success ? "'#3085d6'" : "'#d33'" ?>
    }).then(() => {
        window.location.href = <?= ($source === 'overdue') ? "'../Admin_all_books_overdue.php'" : "'../Admin_all_books_borrowed.php'" ?>;
    });
</script>
</body>
</html>
