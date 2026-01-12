<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require "../database/config.php";

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = intval($_POST['user_id']);
    $message = trim($_POST['message']);

    $stmt = $con->prepare("SELECT email, fullname FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($email, $full_name);
    $stmt->fetch();
    $stmt->close();

    if (!$email) {
        echo json_encode([
            'status' => 'error',
            'title' => 'User Not Found',
            'text' => 'No user found with the given ID.'
        ]);
        exit;
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'testemailforlibrary@gmail.com';
        $mail->Password = 'dith fbrd ihaf cvxq'; // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('testemailforlibrary@gmail.com', 'Library Admin');
        $mail->addAddress($email, $full_name);

        $mail->isHTML(false);
        $mail->Subject = 'Message from Library Admin';
        $mail->Body = "Hello $full_name,\n\n$message\n\nRegards,\nLibrary Admin";

        $mail->send();

        echo json_encode([
            'status' => 'success',
            'title' => 'Message Sent',
            'text' => 'Email successfully sent to the user.'
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'title' => 'Sending Failed',
            'text' => 'Mailer Error: ' . $mail->ErrorInfo
        ]);
    }
}
