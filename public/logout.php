<?php
// public/logout.php
session_start();

// === 1. Destroy all session data ===
$_SESSION = [];

// === 2. Delete session cookie (if any) ===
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

// === 3. Destroy session file on server ===
session_destroy();

// === 4. Optional: Log logout event (for security) ===
error_log("User logged out at " . date('Y-m-d H:i:s') . " from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));

// === 5. Redirect to login page with success message ===
header("Location: login.php?logout=1");
exit;
?>