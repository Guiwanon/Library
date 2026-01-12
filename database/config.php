<?php
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'library_system';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // enable error reporting

try {
    $con = new mysqli($host, $db_user, $db_pass, $db_name);
    $con->set_charset("utf8mb4"); // prevent encoding issues
} catch (mysqli_sql_exception $e) {
    error_log("Database connection failed: " . $e->getMessage()); // log error
    die("We're having some technical issues. Please try again later.");
}
?>
