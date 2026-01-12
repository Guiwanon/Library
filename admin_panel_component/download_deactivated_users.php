<?php
require "../database/config.php";

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="deactivated_users.csv"');

// Open output stream
$output = fopen("php://output", "w");

// Output column headers
fputcsv($output, ['Full Name', 'User Type', 'Email','Contact number','Student/Faculty ID', 'Department', 'Date Registered']);

// Fetch active users
$stmt = $con->prepare("SELECT fullname, user_type, email, contact_number, SF_ID, department, created_at FROM users WHERE status = 'deactivated'");
$stmt->execute();
$result = $stmt->get_result();

// Output rows
while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit;
