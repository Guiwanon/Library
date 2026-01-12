<?php
require "../database/config.php";

$message = "";
$success = false;

// Source page (borrowed or overdue)
$source = isset($_POST['source']) ? $_POST['source'] : 'borrowed';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['borrow_id'], $_POST['lost_quantity'])) {
    $borrow_id = $_POST['borrow_id'];
    $lost_quantity = intval($_POST['lost_quantity']);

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
        $remaining_quantity = $original_quantity - $lost_quantity;

        // Safety check
        if ($lost_quantity > $original_quantity || $lost_quantity <= 0) {
            $message = "Invalid lost quantity.";
        } else {
            // Case 1: All books are lost
            if ($remaining_quantity === 0) {
                $update = $con->prepare("
                    UPDATE borrower 
                    SET quantity = 0,
                        status = 'returned',
                        remarks = 'lost',
                        return_date = NOW()
                    WHERE borrow_id = ?
                ");
                $update->bind_param("i", $borrow_id);
                $update->execute();
                $update->close();
            } 
            // Case 2: Partial lost
            else {
                $update = $con->prepare("
                    UPDATE borrower 
                    SET quantity = ?, 
                        remarks = 'partially lost'
                    WHERE borrow_id = ?
                ");
                $update->bind_param("ii", $remaining_quantity, $borrow_id);
                $update->execute();
                $update->close();
            }

            // Insert record into book_condition table
            $insert = $con->prepare("
                INSERT INTO book_condition (book_id, user_id, borrow_id, book_quantity, partial_quantity, book_condition, remarks) 
                VALUES (?, ?, ?, ?, ?, 'lost', ?)
            ");
            $insert_remarks = ($remaining_quantity === 0) ? 'fully lost' : 'partially lost';
            $insert->bind_param("iiiiss", $book_id, $user_id, $borrow_id, $original_quantity, $lost_quantity, $insert_remarks);
            $insert->execute();
            $insert->close();

            $message = ($remaining_quantity === 0) ? "All books marked as lost." : "Some books marked as lost.";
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
    <title>Mark Lost</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background-color: black;">
<script>
    Swal.fire({
        icon: <?= $success ? "'success'" : "'error'" ?>,
        title: <?= $success ? "'Marked as Lost'" : "'Error'" ?>,
        text: <?= json_encode($message) ?>,
        confirmButtonColor: <?= $success ? "'#3085d6'" : "'#d33'" ?>
    }).then(() => {
        window.location.href = <?= ($source === 'overdue') ? "'../Admin_all_books_overdue.php'" : "'../Admin_all_books_borrowed.php'" ?>;
    });
</script>
</body>
</html>
