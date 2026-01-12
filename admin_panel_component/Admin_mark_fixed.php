<?php
require "../database/config.php";

$message = "";
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['condition_id'], $_POST['fixed_quantity'])) {
    $condition_id = intval($_POST['condition_id']);
    $fixed_quantity = intval($_POST['fixed_quantity']);

    // Fetch the condition record
    $stmt = $con->prepare("SELECT * FROM book_condition WHERE condition_id = ?");
    $stmt->bind_param("i", $condition_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $condition = $result->fetch_assoc();
    $stmt->close();

    if ($condition) {
        $book_id = $condition['book_id'];
        $still_damaged = intval($condition['partial_quantity']); // only partial damaged books

        if ($fixed_quantity < 1) {
            $message = "Invalid fixed quantity.";
        } elseif ($fixed_quantity > $still_damaged) {
            $message = "Fixed quantity cannot exceed damaged quantity ($still_damaged).";
        } else {
            // 1) Add fixed books back to available stock
            $updateBook = $con->prepare("
                UPDATE books 
                SET carrier_type_term = carrier_type_term + ? 
                WHERE book_id = ?
            ");
            $updateBook->bind_param("ii", $fixed_quantity, $book_id);
            $updateBook->execute();
            $updateBook->close();

            // 2) Update condition table based on remaining damaged
            $remaining = $still_damaged - $fixed_quantity;
            if ($remaining === 0) {
                // All damaged books are repaired
                $updateCondition = $con->prepare("
                    UPDATE book_condition 
                    SET book_condition = 'fixed', partial_quantity = 0, updated_at = NOW() 
                    WHERE condition_id = ?
                ");
                $updateCondition->bind_param("i", $condition_id);
            } else {
                // Still some damaged books left
                $updateCondition = $con->prepare("
                    UPDATE book_condition 
                    SET partial_quantity = ?, updated_at = NOW() 
                    WHERE condition_id = ?
                ");
                $updateCondition->bind_param("ii", $remaining, $condition_id);
            }

            $updateCondition->execute();
            $updateCondition->close();

            $message = "Marked $fixed_quantity book(s) as fixed and restored to stock.";
            $success = true;
        }
    } else {
        $message = "Invalid condition ID.";
    }
} else {
    $message = "Invalid request.";
}

$con->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark as Fixed</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background-color: black;">
<script>
Swal.fire({
    icon: <?= $success ? "'success'" : "'error'" ?>,
    title: <?= $success ? "'Marked as Fixed'" : "'Error'" ?>,
    text: <?= json_encode($message) ?>,
    confirmButtonColor: <?= $success ? "'#28a745'" : "'#d33'" ?>
}).then(() => {
    window.location.href = "../Admin_all_books_damaged.php";
});
</script>
</body>
</html>
