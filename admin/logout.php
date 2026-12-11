<?php
/**
 * OmniBSIC Admin Portal - Sign Out Handler
 */

require_once __DIR__ . '/../includes/functions.php';

// Unset all session values
$_SESSION = [];

// Clear session cookie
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

// Destroy session
session_destroy();

// Start fresh session for the logged out notification
session_start();
setFlash('info', 'You have been securely signed out of OmniBSIC Admin.');

header('Location: login.php');
exit;
