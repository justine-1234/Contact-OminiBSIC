<?php
/**
 * OmniBSIC Admin Portal - View Contact Submission
 * 100% Offline Accessible & Fully Mobile-Optimized
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdminLogin();
$admin = getCurrentAdmin();
$flash = getFlash();

$pdo = getDBConnection();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    setFlash('error', 'Invalid submission identifier.');
    header('Location: messages.php');
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT id, full_name, email, phone, subject, message, status, admin_notes, ip_address, user_agent, submitted_at
        FROM contact_submissions
        WHERE id = :id
        LIMIT 1
    ");
    $stmt->execute([':id' => $id]);
    $msg = $stmt->fetch();

    if (!$msg) {
        setFlash('error', 'The requested submission could not be found.');
        header('Location: messages.php');
        exit;
    }

    // Automatically mark as 'read' if it was unread upon opening
    if ($msg['status'] === 'unread') {
        $updateReadStmt = $pdo->prepare("UPDATE contact_submissions SET status = 'read' WHERE id = :id");
        $updateReadStmt->execute([':id' => $id]);
        $msg['status'] = 'read';
    }

} catch (PDOException $e) {
    error_log("View submission query error: " . $e->getMessage());
    setFlash('error', 'Database query error.');
    header('Location: messages.php');
    exit;
}

// Mailto link
$mailtoSubject = rawurlencode("OmniBSIC Bank: Regarding your enquiry on " . $msg['subject']);
$mailtoBody = rawurlencode("Dear " . $msg['full_name'] . ",\n\nThank you for reaching out to OmniBSIC Bank Ghana.\n\nIn response to your inquiry:\n\"" . $msg['message'] . "\"\n\nKind regards,\n" . ($admin['name'] ?? 'OmniBSIC Customer Support') . "\nOmniBSIC Bank Ghana Ltd.");
$mailtoLink = "mailto:" . htmlspecialchars($msg['email']) . "?subject=" . $mailtoSubject . "&body=" . $mailtoBody;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Inquiry #<?= (int)$msg['id'] ?> - <?= htmlspecialchars($msg['full_name']) ?> | OmniBSIC Admin</title>
    <link rel="icon" type="image/png" href="../assets/images/emblem.png">
    
    <!-- Local Stylesheet & Offline Bundled Tailwind Engine -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/tailwind.cdn.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        omni: {
                            navy: '#0A1938',
                            dark: '#071228',
                            blue: '#134080',
                            accent: '#0284c7',
                            cyan: '#38bdf8'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 font-sans text-slate-800 min-h-screen flex flex-col antialiased">

    <!-- Top Admin Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <div class="flex items-center gap-3 sm:gap-4">
                    <a href="dashboard.php" class="flex items-center">
                        <img src="../assets/images/logo.png" alt="OmniBSIC Bank" class="h-8 sm:h-9 w-auto">
                    </a>
                    <span class="hidden sm:inline-block px-2.5 py-0.5 rounded text-xs font-semibold bg-omni-navy text-white">
                        Admin CMS
                    </span>
                </div>

                <nav class="hidden md:flex items-center gap-1">
                    <a href="dashboard.php" class="px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-omni-navy hover:bg-slate-50 transition-colors">
                        Dashboard
                    </a>
                    <a href="messages.php" class="px-3 py-2 rounded-lg text-sm font-semibold text-omni-navy bg-slate-100 flex items-center gap-2">
                        <span>All Submissions</span>
                    </a>
                    <a href="../index.php" target="_blank" class="px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-omni-navy hover:bg-slate-50 transition-colors flex items-center gap-1.5">
                        <span>View Public Page</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </nav>

                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="hidden sm:flex items-center gap-2 text-right">
                        <div class="w-8 h-8 rounded-full bg-omni-navy text-white font-semibold flex items-center justify-center text-xs">
                            <?= strtoupper(substr($admin['name'] ?? 'A', 0, 1)) ?>
                        </div>
                        <div class="text-xs">
                            <p class="font-semibold text-slate-800 leading-tight"><?= htmlspecialchars($admin['name'] ?? 'Admin') ?></p>
                            <p class="text-slate-400"><?= htmlspecialchars($admin['email'] ?? 'admin@omnibsic.com.gh') ?></p>
                        </div>
                    </div>

                    <a href="logout.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="hidden xs:inline">Sign Out</span>
                    </a>
                </div>

            </div>
        </div>

        <!-- Mobile Admin Navigation Bar -->
        <div class="flex md:hidden border-t border-slate-200 bg-slate-50 px-3.5 py-1.5 gap-2 overflow-x-auto text-xs font-semibold no-scrollbar">
            <a href="dashboard.php" class="px-3 py-1.5 rounded-md text-slate-700 hover:bg-slate-200 whitespace-nowrap">
                Dashboard
            </a>
            <a href="messages.php" class="px-3 py-1.5 rounded-md bg-omni-navy text-white whitespace-nowrap shadow-sm">
                All Submissions
            </a>
            <a href="../index.php" target="_blank" class="px-3 py-1.5 rounded-md text-slate-700 hover:bg-slate-200 whitespace-nowrap flex items-center gap-1 ml-auto">
                <span>Public Site &rarr;</span>
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-3.5 sm:px-6 lg:px-8 py-6 sm:py-8 flex-1 w-full">
        
        <!-- Breadcrumbs & Status -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <a href="messages.php" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-omni-navy transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Back to Submissions</span>
            </a>

            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-400 font-mono">ID #<?= (int)$msg['id'] ?></span>
                <?= renderStatusBadge($msg['status']) ?>
            </div>
        </div>

        <!-- Flash Alert -->
        <?php if ($flash): ?>
            <div class="mb-5 p-3.5 sm:p-4 rounded-xl text-xs sm:text-sm font-medium flex items-center gap-3 <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span><?= htmlspecialchars($flash['message']) ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- Main Inquiry Details (Col 8) -->
            <div class="lg:col-span-8 space-y-6">
                
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-7">
                    
                    <!-- Subject Header -->
                    <div class="border-b border-slate-100 pb-4 mb-4 sm:pb-5 sm:mb-5">
                        <span class="inline-block px-2.5 sm:px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-omni-blue mb-2">
                            <?= htmlspecialchars($msg['subject']) ?>
                        </span>
                        <h1 class="text-lg sm:text-2xl font-bold text-slate-900 leading-snug">
                            Enquiry from <?= htmlspecialchars($msg['full_name']) ?>
                        </h1>
                        <p class="text-xs text-slate-400 mt-1 flex flex-wrap items-center gap-1.5 sm:gap-2">
                            <span><?= date('M j, Y \a\t g:i A', strtotime($msg['submitted_at'])) ?></span>
                            <span>&bull;</span>
                            <span><?= formatTimeAgo($msg['submitted_at']) ?></span>
                        </p>
                    </div>

                    <!-- Contact Details Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 bg-slate-50 p-3.5 sm:p-4 rounded-xl border border-slate-100 mb-5 text-xs sm:text-sm">
                        <div>
                            <span class="block text-slate-400 uppercase font-semibold text-[11px]">Email Address</span>
                            <a href="<?= $mailtoLink ?>" class="font-semibold text-omni-navy hover:text-omni-accent flex items-center gap-1.5 mt-0.5 break-all">
                                <svg class="w-3.5 h-3.5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <span><?= htmlspecialchars($msg['email']) ?></span>
                            </a>
                        </div>
                        <div>
                            <span class="block text-slate-400 uppercase font-semibold text-[11px]">Phone Number</span>
                            <a href="tel:<?= htmlspecialchars($msg['phone']) ?>" class="font-semibold text-omni-navy hover:text-omni-accent flex items-center gap-1.5 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <span><?= htmlspecialchars($msg['phone']) ?></span>
                            </a>
                        </div>
                    </div>

                    <!-- Full Message Body -->
                    <div>
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Message Body</h2>
                        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200 text-slate-800 text-xs sm:text-sm leading-relaxed whitespace-pre-wrap font-sans">
                            <?= nl2br(htmlspecialchars($msg['message'])) ?>
                        </div>
                    </div>

                    <!-- Direct Action Buttons (Full width on mobile) -->
                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2.5 sm:gap-3">
                        <a href="<?= $mailtoLink ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-white bg-omni-navy active:bg-omni-dark transition-all shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>Reply via Email Client</span>
                        </a>

                        <a href="tel:<?= htmlspecialchars($msg['phone']) ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-all border border-slate-200">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>Call Customer</span>
                        </a>
                    </div>

                </div>

                <!-- Technical Audit Box -->
                <div class="bg-white rounded-2xl border border-slate-200 p-4 text-xs text-slate-500 space-y-2">
                    <h3 class="font-semibold text-slate-700 uppercase tracking-wider text-[11px]">Audit Information</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2">
                        <div>
                            <span class="text-slate-400">Sender IP:</span> <span class="font-mono text-slate-700"><?= htmlspecialchars($msg['ip_address'] ?? 'Unknown') ?></span>
                        </div>
                        <div>
                            <span class="text-slate-400">Submitted:</span> <span class="text-slate-700"><?= date('M j, Y g:i A', strtotime($msg['submitted_at'])) ?></span>
                        </div>
                    </div>
                    <div>
                        <span class="text-slate-400">User Agent:</span>
                        <span class="font-mono text-[10px] text-slate-600 block mt-0.5 break-all"><?= htmlspecialchars($msg['user_agent'] ?? 'Unknown') ?></span>
                    </div>
                </div>

            </div>

            <!-- Actions & Notes (Col 4) -->
            <div class="lg:col-span-4 space-y-5">
                
                <!-- Status & Internal Staff Notes Card -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-6">
                    <h2 class="text-sm sm:text-base font-bold text-slate-900 mb-3 sm:mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-omni-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Submission Management</span>
                    </h2>

                    <form action="update-status.php" method="POST" class="space-y-3.5">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update_details">
                        <input type="hidden" name="message_id" value="<?= (int)$msg['id'] ?>">
                        <input type="hidden" name="return_to" value="view-message.php?id=<?= (int)$msg['id'] ?>">

                        <div>
                            <label for="status" class="block text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                                Read / Unread Status
                            </label>
                            <select id="status" name="status" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-xs sm:text-sm font-medium focus:border-omni-navy focus:ring-2 focus:ring-omni-navy/20 outline-none bg-white min-h-[44px]">
                                <option value="unread" <?= $msg['status'] === 'unread' ? 'selected' : '' ?>>
                                    🔵 Mark as Unread (New)
                                </option>
                                <option value="read" <?= $msg['status'] === 'read' ? 'selected' : '' ?>>
                                    ⚪ Mark as Read (Opened)
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="admin_notes" class="block text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                                Staff Notes
                            </label>
                            <textarea id="admin_notes" name="admin_notes" rows="4" placeholder="Add confidential notes or follow-up details..." class="w-full p-2.5 sm:p-3 rounded-lg border border-slate-300 text-xs sm:text-sm focus:border-omni-navy focus:ring-2 focus:ring-omni-navy/20 outline-none leading-relaxed"><?= htmlspecialchars($msg['admin_notes'] ?? '') ?></textarea>
                            <p class="text-[11px] text-slate-400 mt-0.5">Internal view only.</p>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs sm:text-sm font-semibold text-white bg-omni-navy hover:bg-omni-dark active:bg-slate-900 transition-all shadow-sm min-h-[44px]">
                            Save Changes
                        </button>
                    </form>
                </div>

                <!-- Danger Zone: Delete Submission -->
                <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-4 sm:p-6">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-rose-700 mb-1.5">Delete Submission</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 mb-3">Permanently remove this submission from the database. This action cannot be undone.</p>
                    
                    <form action="update-status.php" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this submission?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="message_id" value="<?= (int)$msg['id'] ?>">
                        <input type="hidden" name="return_to" value="messages.php">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors flex items-center justify-center gap-2 min-h-[44px]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Delete This Submission</span>
                        </button>
                    </form>
                </div>

            </div>

        </div>

    </main>

    <footer class="bg-white border-t border-slate-200 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-400">
            &copy; <?= date('Y') ?> OmniBSIC Bank Ghana Admin CMS Portal.
        </div>
    </footer>

</body>
</html>
