<?php
require "../database/config.php";

$message = "";
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['condition_id'], $_POST['found_quantity'])) {
    $condition_id = intval($_POST['condition_id']);
    $found_quantity = intval($_POST['found_quantity']);

    // Fetch the condition record
    $stmt = $con->prepare("SELECT * FROM book_condition WHERE condition_id = ?");
    $stmt->bind_param("i", $condition_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $condition = $result->fetch_assoc();
    $stmt->close();

    if ($condition) {
        $book_id = $condition['book_id'];
        $still_lost = intval($condition['partial_quantity']); // use ONLY partial_quantity

        if ($found_quantity < 1) {
            $message = "Invalid found quantity.";
        } elseif ($found_quantity > $still_lost) {
            $message = "Found quantity cannot exceed lost quantity ($still_lost).";
        } else {
            // 1) Add found books back to available stock
            $updateBook = $con->prepare("
                UPDATE books 
                SET carrier_type_term = carrier_type_term + ? 
                WHERE book_id = ?
            ");
            $updateBook->bind_param("ii", $found_quantity, $book_id);
            $updateBook->execute();
            $updateBook->close();

            $remaining = $still_lost - $found_quantity;

            // Ensure Philippine timezone
            date_default_timezone_set('Asia/Manila');

            // Format date like "Aug. 21, 2025 09:20 pm"
            $formattedDate = date("M. j, Y h:i a");

            if ($remaining === 0) {
                // All previously lost books are recovered
                $remarks = "Found all $found_quantity book(s) on $formattedDate";
                $updateCondition = $con->prepare("
                    UPDATE book_condition 
                    SET book_condition = 'found', 
                        partial_quantity = 0, 
                        remarks = ?, 
                        updated_at = NOW() 
                    WHERE condition_id = ?
                ");
                $updateCondition->bind_param("si", $remarks, $condition_id);
            } else {
                // Still some lost books left
                $remarks = "Found $found_quantity book(s) on $formattedDate";
                $updateCondition = $con->prepare("
                    UPDATE book_condition 
                    SET partial_quantity = ?, 
                        remarks = ?, 
                        updated_at = NOW() 
                    WHERE condition_id = ?
                ");
                $updateCondition->bind_param("isi", $remaining, $remarks, $condition_id);
            }


            $updateCondition->execute();
            $updateCondition->close();

            $message = "Marked $found_quantity book(s) as found and restored to stock.";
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
    <title>Mark as Found</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background-color: black;">
<script>
Swal.fire({
    icon: <?= $success ? "'success'" : "'error'" ?>,
    title: <?= $success ? "'Marked as Found'" : "'Error'" ?>,
    text: <?= json_encode($message) ?>,
    confirmButtonColor: <?= $success ? "'#28a745'" : "'#d33'" ?>
}).then(() => {
    window.location.href = "../Admin_all_books_lost.php";
});
</script>
</body>
</html>
