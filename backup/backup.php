<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../PHPMailer/src/Exception.php';
require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer/src/SMTP.php';

header('Content-Type: application/json');
date_default_timezone_set('Asia/Manila');

// ================================
// 1. Create Backup Directory
// ================================
$backupDir = __DIR__ . "/backups";
if (!is_dir($backupDir)) mkdir($backupDir, 0777, true);

// Temporary file for new dump
$tempFile = $backupDir . "/temp_backup.sql";

// Run mysqldump
$mysqldump = "\"C:\\xampp\\mysql\\bin\\mysqldump.exe\" -u root --databases library_system --add-drop-database --add-drop-table --routines --events --single-transaction --default-character-set=utf8mb4 > \"$tempFile\"";
system($mysqldump, $result);

if ($result !== 0 || !file_exists($tempFile)) {
    echo json_encode([
        'success' => false,
        'title'   => 'Backup Failed',
        'message' => 'Database backup failed. Check mysqldump path or permissions.'
    ]);
    exit;
}

// ================================
// 2. Compare With Last Backup (ignore comments/metadata)
// ================================
function normalizeDump($file) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $clean = [];
    foreach ($lines as $line) {
        $trimmed = trim($line);

        // skip comments and dump headers
        if (strpos($trimmed, '--') === 0) continue;
        if (strpos($trimmed, '/*!') === 0) continue;

        $clean[] = $trimmed;
    }
    return md5(implode("\n", $clean));
}

$latestBackup = null;
$backupFiles = glob($backupDir . "/backup_*.sql");
if ($backupFiles) {
    rsort($backupFiles); // newest first
    $latestBackup = $backupFiles[0];
}

if ($latestBackup && normalizeDump($latestBackup) === normalizeDump($tempFile)) {
    unlink($tempFile); // remove temp file
    echo json_encode([
        'success' => false,
        'title'   => 'No Changes',
        'message' => 'Database has not changed since the last backup. No new backup created.'
    ]);
    exit;
}


// Rename temp file to final backup name
$backupFile = $backupDir . "/backup_" . date("Y-m-d_H-i-s") . ".sql";
rename($tempFile, $backupFile);

// ================================
// Delete previous backups except the latest
// ================================
$allBackups = glob($backupDir . "/backup_*.sql");
foreach ($allBackups as $file) {
    if ($file !== $backupFile) {
        unlink($file);
    }
}

// ================================
// 3. Email the Backup
// ================================
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'testemailforlibrary@gmail.com'; // your Gmail
    $mail->Password = 'dith fbrd ihaf cvxq';           // Gmail App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('testemailforlibrary@gmail.com', 'Library Backup Bot');
    $mail->addAddress('christianguiwanon2@gmail.com', 'Library Admin');

    $mail->addAttachment($backupFile);

    $mail->isHTML(false);
    $mail->Subject = 'Library System Backup - ' . date("Y-m-d H:i:s");
    $mail->Body    = "Attached is the latest database backup file.";

    $mail->send();

    echo json_encode([
        'success' => true,
        'title'   => 'Backup Completed',
        'message' => 'Database backed up and emailed successfully.',
        'file'    => basename($backupFile)
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'title'   => 'Email Failed',
        'message' => 'Backup saved locally but email failed: ' . $mail->ErrorInfo,
        'file'    => basename($backupFile)
    ]);
}


