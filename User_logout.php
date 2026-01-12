<?php
session_start();

// Destroy session
session_unset();
session_destroy();

// 🚫 Prevent caching after logout
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Redirect to login
header("Location: index.php");
exit();
?>
