<?php
require "../database/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['borrow_id'], $_POST['return_quantity'])) {
    $borrow_id = intval($_POST['borrow_id']);
    $return_quantity = intval($_POST['return_quantity']);
    date_default_timezone_set('Asia/Manila');
    $currentDateTime = date("Y-m-d H:i:s");   

    // Get current book and borrowing info
    $stmt = $con->prepare("SELECT book_id, user_id, quantity, returned_quantity FROM borrower WHERE borrow_id = ? AND status != 'returned'");
    $stmt->bind_param("i", $borrow_id);
    $stmt->execute();
    $stmt->bind_result($book_id, $user_id, $borrowed_quantity, $returned_quantity);
    $stmt->fetch();
    $stmt->close();

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Return Result</title>
        <script src="../js/sweet_alert.js"></script>
    </head>
    <body style="background-color: black;">
    <?php

    if (!empty($book_id) && $return_quantity > 0 && ($returned_quantity + $return_quantity) <= ($borrowed_quantity + $returned_quantity)) {
        // Step 1: Fetch original return_date
        $stmt = $con->prepare("SELECT return_date FROM borrower WHERE borrow_id = ?");
        $stmt->bind_param("i", $borrow_id);
        $stmt->execute();
        $stmt->bind_result($original_return_date);
        $stmt->fetch();
        $stmt->close();

        $new_returned_quantity = $returned_quantity + $return_quantity;
        $new_remaining_quantity = $borrowed_quantity - $return_quantity;
        $update_return_date = false;

        if ($original_return_date !== '0000-00-00' && strtotime($currentDateTime) < strtotime($original_return_date)) {
            $update_return_date = true;
        }

        // Step 2: Update borrower record
        if ($new_returned_quantity >= ($borrowed_quantity + $returned_quantity)) {
            // ✅ All copies returned
            $updateBorrow = $con->prepare("UPDATE borrower SET returned_quantity = ?, quantity = 0, return_date = ?, status = 'returned' WHERE borrow_id = ?");
            $updateBorrow->bind_param("isi", $new_returned_quantity, $currentDateTime, $borrow_id);
        } else {
            // ⚠️ Partial return
            $updateBorrow = $con->prepare("UPDATE borrower SET returned_quantity = ?, quantity = ? , status = 'partial' WHERE borrow_id = ?");
            $updateBorrow->bind_param("iii", $new_returned_quantity, $new_remaining_quantity, $borrow_id);
        }

        $updateBorrow->execute();
        $updateBorrow->close();

        // ✅ Check if user still has any unreturned and overdue books
        $checkDelinquent = $con->prepare("
            SELECT COUNT(*) 
            FROM borrower 
            WHERE user_id = ? AND status != 'returned'
        ");
        $checkDelinquent->bind_param("i", $user_id);
        $checkDelinquent->execute();
        $checkDelinquent->bind_result($pendingCount);
        $checkDelinquent->fetch();
        $checkDelinquent->close();

        // ✅ If none, update user status back to 'active'
        if ($pendingCount == 0) {
            $updateUserStatus = $con->prepare("UPDATE users SET status = 'active' WHERE user_id = ?");
            $updateUserStatus->bind_param("i", $user_id);
            $updateUserStatus->execute();
            $updateUserStatus->close();
        }


        // Step 3: Update book stock
        $updateBook = $con->prepare("UPDATE books SET carrier_type_term = carrier_type_term + ? WHERE book_id = ?");
        $updateBook->bind_param("ii", $return_quantity, $book_id);
        $updateBook->execute();
        $updateBook->close();

        // Step 4: Check current available quantity and update status if applicable
        $checkAvailable = $con->prepare("SELECT carrier_type_term FROM books WHERE book_id = ?");
        $checkAvailable->bind_param("i", $book_id);
        $checkAvailable->execute();
        $checkAvailable->bind_result($available_quantity);
        $checkAvailable->fetch();
        $checkAvailable->close();

        if ($available_quantity > 0) {
            $updateBookStatus = $con->prepare("UPDATE books SET status = 'available' WHERE book_id = ?");
            $updateBookStatus->bind_param("i", $book_id);
            $updateBookStatus->execute();
            $updateBookStatus->close();
        }

        $con->close();
        ?>
        <script>
            Swal.fire({
                title: 'Book Returned!',
                text: '<?= ($new_remaining_quantity == 0) ? "All copies have been returned." : "$return_quantity returned. Remaining borrowed: $new_remaining_quantity." ?>',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '../Admin_user_preview.php?id=<?= $user_id ?>';
            });
        </script>
        <?php
    } else {
        ?>
        <script>
            Swal.fire({
                title: 'Invalid Return',
                text: 'Return quantity exceeds remaining borrowable amount or book already fully returned.',
                icon: 'warning',
                confirmButtonText: 'Back'
            }).then(() => {
                window.location.href = '../Admin_user_preview.php?id=<?= $user_id ?>';
            });
        </script>
        <?php
    }
    ?>
    </body>
    </html>
    <?php
    exit;
} else {
    header("Location: ../Admin_user_preview.php");
    exit;
}
