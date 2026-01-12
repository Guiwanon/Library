<?php
require_once 'database/config.php'; // Adjust path
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendOverdueEmailsToAllUsers($con) {
    $query = "
        SELECT 
        u.user_id, 
        u.fullname, 
        u.email, 
        b.borrow_id, 
        b.book_id, 
        b.quantity, 
        b.borrow_date, 
        b.return_date, 
        b.returned_quantity, 
        bk.title AS title, 
        bk.isbn
    FROM 
        borrower b
    JOIN users u ON b.user_id = u.user_id
    JOIN books bk ON b.book_id = bk.book_id
    WHERE 
        b.return_date IS NOT NULL
        AND b.return_date != '0000-00-00'
        AND b.return_date != '0000-00-00 00:00:00'
        AND b.return_date < NOW()
        AND b.returned_quantity < b.quantity
        AND (
            b.overdue_email_sent = 0 OR 
            (b.last_email_sent_at IS NOT NULL AND b.last_email_sent_at < DATE_SUB(NOW(), INTERVAL 3 DAY))
        )
    ORDER BY 
    u.user_id;

    ";
    // Change the interval according to the preffered days to send again the email


    $result = $con->query($query);

    $usersBooks = [];

    while ($row = $result->fetch_assoc()) {
        $userId = $row['user_id'];
        if (!isset($usersBooks[$userId])) {
            $usersBooks[$userId] = [
                'fullname' => $row['fullname'],
                'email' => $row['email'],
                'books' => []
            ];
        }
        $usersBooks[$userId]['books'][] = $row;
    }

    foreach ($usersBooks as $userId => $data) {
        $fullname = $data['fullname'];
        $email = $data['email'];
        $books = $data['books'];

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'testemailforlibrary@gmail.com';
            $mail->Password = 'dith fbrd ihaf cvxq';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('testemailforlibrary@gmail.com', 'Library Admin');
            $mail->addAddress($email, $fullname);
            $mail->isHTML(true);
            $mail->Subject = 'Overdue Book Notice';

            $bookList = "";
            foreach ($books as $book) {
                $bookList .= "<li><strong>{$book['title']}</strong> (ISBN: {$book['isbn']}) - Borrowed on: " . 
                             date('M d, Y', strtotime($book['borrow_date'])) . "</li>";
            }

           $mail->Body = "
                    <div style='font-family: Arial, sans-serif; color: #333; background-color: #f9f9f9; padding: 20px; border-radius: 8px;'>
                        <h2 style='color: #004080;'>📚 Overdue Book Notification</h2>
                        <p>Dear <strong>{$fullname}</strong>,</p>
                        <p>This is a gentle reminder that you have to return the following book(s):</p>

                        <table style='width: 50%; border-collapse: collapse; margin-top: 15px;'>
                            <thead>
                                <tr>
                                    <th style='text-align: left; padding: 10px; background-color: #f0f0f0; border: 1px solid #ccc;'>Title & ISBN</th>
                                    <th style='text-align: left; padding: 10px; background-color: #f0f0f0; border: 1px solid #ccc;'>Borrowed On</th>
                                </tr>
                            </thead>
                            <tbody>
                ";
                foreach ($books as $book) {
                    $borrowDate = date('M d, Y', strtotime($book['borrow_date']));
                    $returnDate = date('Y-m-d', strtotime($book['return_date']));
                    $bookTitle = htmlspecialchars($book['title']);
                    $isbn = htmlspecialchars($book['isbn']);

                    $statusNote = '';
                    $today = date('Y-m-d');
                    if ($returnDate === $today) {
                        $statusNote = "<br><span style='color: orange;'>Today is the return date.</span>";
                    } elseif ($returnDate < $today) {
                        $statusNote = "<br><span style='color: red;'>This book is overdue!</span>";
                    }

                    $mail->Body .= "
                        <tr>
                            <td style='padding: 10px; border: 1px solid #ccc;'>
                                <strong>{$bookTitle}</strong><br><small>ISBN: {$isbn}</small>{$statusNote}
                            </td>
                            <td style='padding: 10px; border: 1px solid #ccc;'>{$borrowDate}</td>
                        </tr>
                    ";
                }


                $mail->Body .= "
                            </tbody>
                        </table>

                        <p style='margin-top: 20px;'>Please return the overdue book(s) as soon as possible to avoid further penalties.</p>

                        <p style='margin-top: 30px;'>Thank you,<br><strong>Library Admin</strong></p>
                    </div>
                ";


            $mail->send();

            // Update borrower records
            foreach ($books as $book) {
                $stmt = $con->prepare("UPDATE borrower SET overdue_email_sent = 1, last_email_sent_at = NOW() WHERE borrow_id = ?");
                $stmt->bind_param("i", $book['borrow_id']);
                $stmt->execute();
            }

        } catch (Exception $e) {
            error_log("Failed to send to $email: " . $mail->ErrorInfo);
        }
    }
}
