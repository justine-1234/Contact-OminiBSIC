<?php
/**
 * OmniBSIC Admin Portal - Update Status & Delete Submission Handler
 * Requirements:
 * - Mark submissions as Read or Unread
 * - Delete submissions when necessary
 * - CSRF & Admin Session Protected
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('error', 'Invalid request method.');
    header('Location: messages.php');
    exit;
}

// 1. Verify CSRF Token
$token = $_POST['csrf_token'] ?? '';
if (!validateCsrfToken($token)) {
    setFlash('error', 'Security validation expired. Please try again.');
    header('Location: messages.php');
    exit;
}

$id       = (int)($_POST['message_id'] ?? 0);
$action   = trim($_POST['action'] ?? 'update_details');
$returnTo = trim($_POST['return_to'] ?? 'messages.php');

if ($id <= 0) {
    setFlash('error', 'Invalid submission identifier.');
    header('Location: messages.php');
    exit;
}

$pdo = getDBConnection();

try {
    if ($action === 'delete') {
        // Delete submission permanently
        $stmt = $pdo->prepare("DELETE FROM contact_submissions WHERE id = :id");
        $stmt->execute([':id' => $id]);
        setFlash('success', 'Submission #' . $id . ' has been permanently deleted.');
        
        // If returning to deleted view-message, redirect to messages list
        if (strpos($returnTo, 'view-message.php') !== false) {
            $returnTo = 'messages.php';
        }

    } elseif ($action === 'toggle_status') {
        // Toggle status (unread / read)
        $newStatus = trim($_POST['status'] ?? 'read');
        if (!in_array($newStatus, ['unread', 'read'])) {
            $newStatus = 'read';
        }

        $stmt = $pdo->prepare("UPDATE contact_submissions SET status = :status WHERE id = :id");
        $stmt->execute([
            ':status' => $newStatus,
            ':id'     => $id
        ]);
        setFlash('success', 'Submission #' . $id . ' marked as ' . strtoupper($newStatus) . '.');

    } else {
        // Update status & notes
        $status     = trim($_POST['status'] ?? 'read');
        $adminNotes = trim($_POST['admin_notes'] ?? '');

        if (!in_array($status, ['unread', 'read'])) {
            $status = 'read';
        }

        $stmt = $pdo->prepare("
            UPDATE contact_submissions
            SET status = :status,
                admin_notes = :admin_notes
            WHERE id = :id
        ");
        $stmt->execute([
            ':status'      => $status,
            ':admin_notes' => $adminNotes,
            ':id'          => $id
        ]);
        setFlash('success', 'Submission #' . $id . ' details updated successfully.');
    }

} catch (PDOException $e) {
    error_log("Submission action error: " . $e->getMessage());
    setFlash('error', 'A database error occurred while updating the submission.');
}

// Redirect back
header('Location: ' . $returnTo);
exit;
