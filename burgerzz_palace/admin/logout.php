<?php
/**
 * Burgerzz Palace - Staff Sign-out
 */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Clear all active sessions
$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Redirect back to main page login
header("Location: ../login.php");
exit();
?>
