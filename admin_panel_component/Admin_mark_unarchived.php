<?php
require "../database/config.php";

$message = "";
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Case 1: Archived via book_condition
    if (isset($_POST['condition_id'], $_POST['unarchive_quantity'])) {
        $condition_id = intval($_POST['condition_id']);
        $unarchive_quantity = intval($_POST['unarchive_quantity']);

        // Fetch the condition record
        $stmt = $con->prepare("SELECT * FROM book_condition WHERE condition_id = ?");
        $stmt->bind_param("i", $condition_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $condition = $result->fetch_assoc();
        $stmt->close();

        if ($condition) {
            $book_id = $condition['book_id'];
            $still_archived = intval($condition['partial_quantity']); 

            if ($unarchive_quantity < 1) {
                $message = "Invalid unarchive quantity.";
            } elseif ($unarchive_quantity > $still_archived) {
                $message = "Unarchive quantity cannot exceed archived quantity ($still_archived).";
            } else {
                // Restore stock
                $updateBook = $con->prepare("
                    UPDATE books 
                    SET carrier_type_term = carrier_type_term + ? 
                    WHERE book_id = ?
                ");
                $updateBook->bind_param("ii", $unarchive_quantity, $book_id);
                $updateBook->execute();
                $updateBook->close();

                // Update book_condition table
                $remaining = $still_archived - $unarchive_quantity;
                if ($remaining === 0) {
                    $updateCondition = $con->prepare("
                        UPDATE book_condition 
                        SET book_condition = 'unarchived', partial_quantity = 0, updated_at = NOW() 
                        WHERE condition_id = ?
                    ");
                    $updateCondition->bind_param("i", $condition_id);
                } else {
                    $updateCondition = $con->prepare("
                        UPDATE book_condition 
                        SET partial_quantity = ?, updated_at = NOW() 
                        WHERE condition_id = ?
                    ");
                    $updateCondition->bind_param("ii", $remaining, $condition_id);
                }

                $updateCondition->execute();
                $updateCondition->close();

                $message = "Marked $unarchive_quantity book(s) as unarchived and restored to stock.";
                $success = true;
            }
        } else {
            $message = "Invalid condition ID.";
        }
    }

    // Case 2: Archived via books.status
    elseif (isset($_POST['book_id'], $_POST['direct_unarchive'])) {
        $book_id = intval($_POST['book_id']);

        $updateBook = $con->prepare("
            UPDATE books 
            SET status = 'Available'
            WHERE book_id = ?
        ");
        $updateBook->bind_param("i", $book_id);
        if ($updateBook->execute()) {
            $message = "Book has been unarchived successfully.";
            $success = true;
        } else {
            $message = "Failed to unarchive book.";
        }
        $updateBook->close();
    }

    else {
        $message = "Invalid request.";
    }
}

$con->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark as Unarchived</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background-color: black;">
<script>
Swal.fire({
    icon: <?= $success ? "'success'" : "'error'" ?>,
    title: <?= $success ? "'Marked as Unarchived'" : "'Error'" ?>,
    text: <?= json_encode($message) ?>,
    confirmButtonColor: <?= $success ? "'#28a745'" : "'#d33'" ?>
}).then(() => {
    window.location.href = "../Admin_all_books_archived.php";
});
</script>
</body>
</html>
