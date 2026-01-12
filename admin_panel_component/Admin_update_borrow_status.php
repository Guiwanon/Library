<?php
require "../database/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $borrow_id = intval($_POST['borrow_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $approvedQty = intval($_POST['quantity'] ?? 1);
    $custom_return_date = $_POST['return_date'] ?? null;

    if ($borrow_id > 0) {

        // ✅ Get borrower + user type + USER STATUS
        $stmt = $con->prepare("
            SELECT b.quantity, b.book_id, u.user_type, u.status 
            FROM borrower b
            JOIN users u ON b.user_id = u.user_id
            WHERE b.borrow_id = ?
        ");
        $stmt->bind_param("i", $borrow_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $borrower = $res->fetch_assoc();
        $stmt->close();

        if (!$borrower) {
            echo json_encode(["success" => false, "message" => "Borrow request not found."]);
            exit;
        }

        //  User must be ACTIVE
        if (strtolower($borrower['status']) !== "active") {
            echo json_encode([
                "success" => false,
                "message" => "User is not active and cannot borrow books."
            ]);
            exit;
        }

        $requestedQty = intval($borrower['quantity']);
        $bookId = intval($borrower['book_id']);
        $userType = strtolower($borrower['user_type']);

        if ($approvedQty > $requestedQty) {
            echo json_encode(["success" => false, "message" => "Approved quantity cannot exceed requested quantity."]);
            exit;
        }

        // Remaining stock if partial approval
        $remaining = $requestedQty - $approvedQty;

        // Borrower status
        $newStatus = ($remaining > 0) ? "Partial" : "Borrowed";

        // Get settings for borrow duration
        $settings = $con->query("SELECT student_barrowing_duration, faculty_barrowing_duration FROM settings LIMIT 1")->fetch_assoc();

        if ($custom_return_date) {
            $return_date = $custom_return_date;
        } else {
            if ($userType === 'student') {
                $days = intval($settings['student_barrowing_duration']);
            } else {
                $days = intval($settings['faculty_barrowing_duration']);
            }
            $return_date = date("Y-m-d H:i:s", strtotime("+$days days"));
        }

        // Update borrower record
        $stmt = $con->prepare("
            UPDATE borrower 
            SET quantity = ?, status = ?, returned_quantity = 0, borrow_date = NOW(), return_date = ? 
            WHERE borrow_id = ?
        ");
        $stmt->bind_param("issi", $approvedQty, $newStatus, $return_date, $borrow_id);
        $successBorrower = $stmt->execute();
        $stmt->close();

        // Return leftover to stock
        $successBooks = true;
        if ($remaining > 0) {
            $stmt = $con->prepare("UPDATE books SET carrier_type_term = carrier_type_term + ? WHERE book_id = ?");
            $stmt->bind_param("ii", $remaining, $bookId);
            $successBooks = $stmt->execute();
            $stmt->close();
        }

        // Response
        if ($successBorrower && $successBooks) {
            if ($remaining > 0) {
                echo json_encode([
                    "success" => true,
                    "message" => "Approved $approvedQty book(s). $remaining returned to stock. (Status: Partial)",
                    "return_date" => $return_date
                ]);
            } else {
                echo json_encode([
                    "success" => true,
                    "message" => "Approved full request of $approvedQty book(s). (Status: Borrowed)",
                    "return_date" => $return_date
                ]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Failed to update records."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Invalid request."]);
    }

    $con->close();
}
?>
