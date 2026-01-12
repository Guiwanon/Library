<?php
session_start();
require "../database/config.php"; // Adjust path

// Make sure the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../Admin_login.php");
    exit();
}

// Path to backup folder
$backupDir = __DIR__ . "/backups";

// Get the latest backup file
$backupFiles = glob($backupDir . "/backup_*.sql");

if (!$backupFiles) {
    die("No backup files found.");
}

rsort($backupFiles); // newest first
$backupFile = $backupFiles[0]; // latest file

if (!file_exists($backupFile)) {
    die("Backup file does not exist.");
}

// Send SQL file for download
header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="' . basename($backupFile) . '"');
header('Content-Length: ' . filesize($backupFile));
flush();
readfile($backupFile);
exit();
?>
