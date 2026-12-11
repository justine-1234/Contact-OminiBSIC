<?php
/**
 * OmniBSIC Contact System
 * Admin Authentication & Session Security Guard
 */

require_once __DIR__ . '/functions.php';

// Session inactivity timeout: 2 hours (7200 seconds)
$sessionTimeout = 7200;

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $sessionTimeout)) {
    // Session expired
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    session_start();
    setFlash('warning', 'Your session has expired due to inactivity. Please log in again.');
}
$_SESSION['last_activity'] = time();

/**
 * Check if the current user is authenticated as an admin
 */
function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && !empty($_SESSION['admin_id']);
}

/**
 * Enforce admin authentication guard.
 * Redirects to login page if unauthenticated.
 */
function requireAdminLogin(string $loginPath = 'login.php'): void {
    if (!isAdminLoggedIn()) {
        $currentUrl = $_SERVER['REQUEST_URI'] ?? '';
        $_SESSION['redirect_after_login'] = $currentUrl;
        setFlash('error', 'Authentication required. Please sign in to access the OmniBSIC Admin Portal.');
        header('Location: ' . $loginPath);
        exit;
    }
}

/**
 * Return currently authenticated admin info
 */
function getCurrentAdmin(): ?array {
    if (!isAdminLoggedIn()) {
        return null;
    }
    return [
        'id'       => $_SESSION['admin_id'] ?? null,
        'username' => $_SESSION['admin_username'] ?? 'admin',
        'email'    => $_SESSION['admin_email'] ?? '',
        'name'     => $_SESSION['admin_name'] ?? 'Administrator'
    ];
}
