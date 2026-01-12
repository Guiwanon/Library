<?php
require "../database/config.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['book_id'], $_POST['lost_quantity'])) {
    $book_id = intval($_POST['book_id']);
    $lost_quantity = intval($_POST['lost_quantity']);

    // Get current quantity (carrier_type_term = book quantity)
    $stmt = $con->prepare("SELECT carrier_type_term FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();
    $stmt->close();

    if ($book) {
        $current_quantity = intval($book['carrier_type_term']);

        if ($lost_quantity > 0 && $lost_quantity <= $current_quantity) {
            $new_quantity = $current_quantity - $lost_quantity;

            // Update books table (set new quantity)
            $update = $con->prepare("UPDATE books SET carrier_type_term = ? WHERE book_id = ?");
            $update->bind_param("ii", $new_quantity, $book_id);
            $update->execute();
            $update->close();

            // Insert record in book_condition for lost books
            $insert = $con->prepare("INSERT INTO book_condition (book_id, book_quantity, partial_quantity, book_condition, remarks, updated_at) 
                                     VALUES (?, ?, ?, 'Lost', 'Marked as lost by admin', NOW())");
            $insert->bind_param("iii", $book_id, $current_quantity, $lost_quantity);
            $insert->execute();
            $insert->close();

            $message = "$lost_quantity book(s) marked as lost.";
            $success = true;
        } else {
            $message = "Invalid lost quantity.";
        }
    } else {
        $message = "Book not found.";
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
    <?php if ($success): ?>
        window.location.href = "../Admin_book_preview.php?book_id=<?= $book_id ?>";
    <?php else: ?>
        window.history.back(); // stay/go back if there's an error
    <?php endif; ?>
});
</script>
</body>
</html>
