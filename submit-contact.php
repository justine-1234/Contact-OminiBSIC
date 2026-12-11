<?php
/**
 * OmniBSIC Contact Form Submission Handler
 * Inserts into contact_submissions with PDO Prepared Statements + CSRF Protection + Duplicate Prevention
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Detect if this is an AJAX request
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
       || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

function respond(bool $success, string $message, bool $isAjax, string $redirect = 'index.php') {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success'  => $success,
            'message'  => $message,
            'new_csrf' => getCsrfToken()
        ]);
        exit;
    } else {
        setFlash($success ? 'success' : 'error', $message);
        header('Location: ' . $redirect);
        exit;
    }
}

// Ensure request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', $isAjax);
}

// 1. Verify CSRF Token
$token = $_POST['csrf_token'] ?? '';
if (!validateCsrfToken($token)) {
    respond(false, 'Security validation failed (invalid CSRF token). Please refresh the page and try again.', $isAjax);
}

// 2. Extract and Sanitize Inputs (Supports both full_name/name and subject/topic)
$fullName = trim($_POST['full_name'] ?? ($_POST['name'] ?? ''));
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$subject  = trim($_POST['subject'] ?? ($_POST['topic'] ?? ''));
$message  = trim($_POST['message'] ?? '');

// 3. Strict Form Validation
if (empty($fullName) || empty($email) || empty($phone) || empty($subject) || empty($message)) {
    respond(false, 'All fields are required. Please fill in your full name, email, phone, subject and message.', $isAjax);
}

if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
    respond(false, 'Please enter a valid full name (between 2 and 100 characters).', $isAjax);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Please provide a valid email address (e.g., name@example.com).', $isAjax);
}

if (strlen($phone) < 7 || strlen($phone) > 30) {
    respond(false, 'Please provide a valid phone number (between 7 and 30 characters).', $isAjax);
}

if (mb_strlen($subject) < 2 || mb_strlen($subject) > 150) {
    respond(false, 'Please specify an inquiry subject (between 2 and 150 characters).', $isAjax);
}

if (mb_strlen($message) < 10) {
    respond(false, 'Your message is too short. Please provide at least 10 characters so we can assist you properly.', $isAjax);
}

if (mb_strlen($message) > 5000) {
    respond(false, 'Your message exceeds the 5,000 character limit.', $isAjax);
}

// Capture client details for audit trail
$ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
$userAgent = substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', 0, 500);

try {
    $pdo = getDBConnection();

    // 4. Duplicate Submission Protection
    if (isDuplicateSubmission($pdo, $email, $phone, $message)) {
        respond(false, 'Duplicate submission detected: You have already submitted this enquiry recently. Our customer team will contact you shortly.', $isAjax);
    }

    // 5. Insert Record using PDO Prepared Statement into contact_submissions
    $stmt = $pdo->prepare("
        INSERT INTO contact_submissions (
            full_name, email, phone, subject, message, status, ip_address, user_agent, submitted_at
        ) VALUES (
            :full_name, :email, :phone, :subject, :message, 'unread', :ip_address, :user_agent, NOW()
        )
    ");

    $stmt->execute([
        ':full_name'  => $fullName,
        ':email'      => $email,
        ':phone'      => $phone,
        ':subject'    => $subject,
        ':message'    => $message,
        ':ip_address' => $ipAddress,
        ':user_agent' => $userAgent
    ]);

    // Regenerate CSRF token after successful submission to avoid replay
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    respond(true, 'Thank you! Your message has been sent successfully. An OmniBSIC Bank representative will reach out to you shortly.', $isAjax);

} catch (PDOException $e) {
    error_log("Database submission error: " . $e->getMessage());
    respond(false, 'A temporary database error occurred. Please try again later or contact our direct phone lines.', $isAjax);
}
