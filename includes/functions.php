<?php
/**
 * OmniBSIC Contact System
 * Core Helper Functions
 */

if (session_status() === PHP_SESSION_NONE) {
    // Configure secure session cookie defaults
    $cookieParams = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => $cookieParams['lifetime'],
        'path'     => '/',
        'domain'   => $cookieParams['domain'],
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

/**
 * Generate or get existing CSRF token
 */
function getCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render CSRF input field
 */
function csrfField(): string {
    $token = htmlspecialchars(getCsrfToken(), ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 * Validate CSRF token
 */
function validateCsrfToken(?string $token): bool {
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize plain string input
 */
function sanitizeInput(string $data): string {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Set flash message
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type'    => $type, // 'success', 'error', 'info', 'warning'
        'message' => $message
    ];
}

/**
 * Retrieve and clear flash message
 */
function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Check for duplicate submission within recent timeframe (120 seconds)
 */
function isDuplicateSubmission(PDO $pdo, string $email, string $phone, string $message): bool {
    $stmt = $pdo->prepare("
        SELECT id FROM contact_submissions
        WHERE email = :email
          AND phone = :phone
          AND message = :message
          AND submitted_at >= (NOW() - INTERVAL 2 MINUTE)
        LIMIT 1
    ");
    $stmt->execute([
        ':email'   => $email,
        ':phone'   => $phone,
        ':message' => $message
    ]);
    return (bool) $stmt->fetch();
}

/**
 * Format relative time (e.g. "5 minutes ago", "Just now")
 */
function formatTimeAgo(string $datetime): string {
    $timestamp = strtotime($datetime);
    if (!$timestamp) return $datetime;

    $diff = time() - $timestamp;

    if ($diff < 60) {
        return 'Just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' min' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hr' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M j, Y g:i A', $timestamp);
    }
}

/**
 * Render status badge for Unread (New) vs Read
 */
function renderStatusBadge(string $status): string {
    switch (strtolower($status)) {
        case 'unread':
        case 'new':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800 border border-sky-200">
                <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span> Unread
            </span>';
        case 'read':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Read
            </span>';
        default:
            return '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">' . htmlspecialchars(ucfirst($status)) . '</span>';
    }
}
