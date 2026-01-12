<?php
require "../database/config.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['book_id'], $_POST['damaged_quantity'], $_POST['remarks'])) {
    $book_id = intval($_POST['book_id']);
    $damaged_quantity = intval($_POST['damaged_quantity']);
    $remarks = trim($_POST['remarks']);

    // Get current quantity (carrier_type_term = book quantity)
    $stmt = $con->prepare("SELECT carrier_type_term FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();
    $stmt->close();

    if ($book) {
        $current_quantity = intval($book['carrier_type_term']);

        if ($damaged_quantity > 0 && $damaged_quantity <= $current_quantity) {
            $new_quantity = $current_quantity - $damaged_quantity;

            // Update books table (set new quantity)
            $update = $con->prepare("UPDATE books SET carrier_type_term = ? WHERE book_id = ?");
            $update->bind_param("ii", $new_quantity, $book_id);
            $update->execute();
            $update->close();

            // Insert record in book_condition for damaged books
            $insert = $con->prepare("INSERT INTO book_condition (book_id, book_quantity, partial_quantity, book_condition, remarks, updated_at) 
                                     VALUES (?, ?, ?, 'damaged', ?, NOW())");
            $insert->bind_param("iiis", $book_id, $current_quantity, $damaged_quantity, $remarks);
            $insert->execute();
            $insert->close();

            $message = "$damaged_quantity book(s) marked as damaged.";
            $success = true;
        } else {
            $message = "Invalid damaged quantity.";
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
    <?php if ($success): ?>
        window.location.href = "../Admin_book_preview.php?book_id=<?= $book_id ?>";
    <?php else: ?>
        window.history.back();
    <?php endif; ?>
});
</script>
</body>
</html>
