<?php
session_start();

// ✅ Unset all session variables
$_SESSION = [];

// ✅ Delete the session cookie (if exists)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000, 
        $params["path"], 
        $params["domain"], 
        $params["secure"], 
        $params["httponly"]
    );
}

// ✅ Destroy the session
session_destroy();

// 🚫 Prevent caching (no back button access after logout)
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// ✅ Redirect to login
header("Location: Admin_login.php");
exit();
?>
