<?php
/**
 * Admin Session Authentication Guard
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Validates if the current session contains an authenticated administrator.
 * Redirects to login.php if validation fails.
 */
function check_admin_session() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: login.php");
        exit;
    }
}
?>
