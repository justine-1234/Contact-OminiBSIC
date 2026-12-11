<?php


require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdminLogin();
$admin = getCurrentAdmin();
$flash = getFlash();

$pdo = getDBConnection();

// Fetch 4 Exact Metrics
$stats = [
    'total'   => 0,
    'new'     => 0, // unread
    'read'    => 0,
    'today'   => 0
];

try {
    $countsQuery = $pdo->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'unread' THEN 1 ELSE 0 END) as unread_count,
            SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as read_count,
            SUM(CASE WHEN DATE(submitted_at) = CURDATE() THEN 1 ELSE 0 END) as today_count
        FROM contact_submissions
    ");
    $counts = $countsQuery->fetch();

    $stats['total'] = (int)($counts['total'] ?? 0);
    $stats['new']   = (int)($counts['unread_count'] ?? 0);
    $stats['read']  = (int)($counts['read_count'] ?? 0);
    $stats['today'] = (int)($counts['today_count'] ?? 0);

    // Fetch Latest Recent Submissions
    $recentStmt = $pdo->query("
        SELECT id, full_name, email, phone, subject, message, status, submitted_at 
        FROM contact_submissions 
        ORDER BY submitted_at DESC 
        LIMIT 6
    ");
    $recentMessages = $recentStmt->fetchAll();

} catch (PDOException $e) {
    error_log("Dashboard query error: " . $e->getMessage());
    $recentMessages = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Admin Dashboard | OmniBSIC CMS</title>
    <link rel="icon" type="image/png" href="../assets/images/emblem.png">
    
   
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

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="dashboard.php" class="px-3 py-2 rounded-lg text-sm font-semibold text-omni-navy bg-slate-100">
                        Dashboard
                    </a>
                    <a href="messages.php" class="px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-omni-navy hover:bg-slate-50 transition-colors flex items-center gap-2">
                        <span>All Submissions</span>
                        <?php if ($stats['new'] > 0): ?>
                            <span class="px-1.5 py-0.5 text-xs font-bold rounded-full bg-sky-500 text-white animate-pulse">
                                <?= $stats['new'] ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <a href="../index.php" target="_blank" class="px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-omni-navy hover:bg-slate-50 transition-colors flex items-center gap-1.5">
                        <span>View Public Page</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </nav>

                <!-- Right Admin Status & Logout -->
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

        <!-- Mobile Admin Navigation Bar (Quick Switching) -->
        <div class="flex md:hidden border-t border-slate-200 bg-slate-50 px-3.5 py-1.5 gap-2 overflow-x-auto text-xs font-semibold no-scrollbar">
            <a href="dashboard.php" class="px-3 py-1.5 rounded-md bg-omni-navy text-white whitespace-nowrap shadow-sm">
                Dashboard
            </a>
            <a href="messages.php" class="px-3 py-1.5 rounded-md text-slate-700 hover:bg-slate-200 whitespace-nowrap flex items-center gap-1.5">
                <span>All Submissions</span>
                <?php if ($stats['new'] > 0): ?>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-sky-500 text-white font-bold"><?= $stats['new'] ?></span>
                <?php endif; ?>
            </a>
            <a href="../index.php" target="_blank" class="px-3 py-1.5 rounded-md text-slate-700 hover:bg-slate-200 whitespace-nowrap flex items-center gap-1 ml-auto">
                <span>Public Site &rarr;</span>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 py-6 sm:py-8 flex-1 w-full">
        
        <?php if ($flash): ?>
            <div class="mb-5 p-3.5 sm:p-4 rounded-xl text-xs sm:text-sm font-medium flex items-center gap-3 <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span><?= htmlspecialchars($flash['message']) ?></span>
            </div>
        <?php endif; ?>

        <!-- Welcome Banner -->
        <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div>
                <h1 class="text-xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Submissions Overview
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Manage enquiries from the OmniBSIC Bank public contact page.
                </p>
            </div>
            <div>
                <a href="messages.php" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-white bg-omni-navy hover:bg-omni-dark shadow-sm transition-all w-full sm:w-auto">
                    <span>View All Submissions</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>

        <!-- 4 Metric Cards (Clean 2x2 Grid on Mobile, 4 Cols on Desktop) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 mb-6 sm:mb-8">
            
            <!-- Metric 1: Total Messages -->
            <div class="bg-white rounded-xl sm:rounded-2xl p-3.5 sm:p-5 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Total Messages</p>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-slate-100 text-omni-navy flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-2 sm:mt-3">
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight"><?= number_format($stats['total']) ?></p>
                    <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">All submissions</p>
                </div>
            </div>

            <!-- Metric 2: New Messages (Unread) -->
            <div class="bg-white rounded-xl sm:rounded-2xl p-3.5 sm:p-5 border border-sky-200 shadow-sm flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1 sm:w-1.5 h-full bg-sky-500"></div>
                <div class="flex items-center justify-between">
                    <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-sky-600">New Messages</p>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-2 sm:mt-3">
                    <p class="text-2xl sm:text-3xl font-extrabold text-sky-900 leading-tight"><?= number_format($stats['new']) ?></p>
                    <p class="text-[11px] sm:text-xs text-sky-600 mt-0.5 font-medium">Unread submissions</p>
                </div>
            </div>

            <!-- Metric 3: Read Messages -->
            <div class="bg-white rounded-xl sm:rounded-2xl p-3.5 sm:p-5 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-500">Read Messages</p>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-2 sm:mt-3">
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-700 leading-tight"><?= number_format($stats['read']) ?></p>
                    <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Already opened</p>
                </div>
            </div>

            <!-- Metric 4: Today's Messages -->
            <div class="bg-white rounded-xl sm:rounded-2xl p-3.5 sm:p-5 border border-emerald-200 shadow-sm flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1 sm:w-1.5 h-full bg-emerald-500"></div>
                <div class="flex items-center justify-between">
                    <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-emerald-600">Today's</p>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-2 sm:mt-3">
                    <p class="text-2xl sm:text-3xl font-extrabold text-emerald-900 leading-tight"><?= number_format($stats['today']) ?></p>
                    <p class="text-[11px] sm:text-xs text-emerald-600 mt-0.5 font-medium">Submitted today</p>
                </div>
            </div>

        </div>

        <!-- Recent Submissions Section -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-200 flex flex-row items-center justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Recent Contact Submissions</h2>
                    <p class="text-xs text-slate-500">Inquiries received from public website</p>
                </div>
                <a href="messages.php" class="text-xs font-semibold text-omni-accent hover:underline flex items-center gap-1 whitespace-nowrap">
                    <span>View all</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <?php if (empty($recentMessages)): ?>
                <div class="text-center py-12 sm:py-16 px-4">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-semibold text-slate-800">No contact submissions yet</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Submissions from the public contact page will appear here in real time.</p>
                </div>
            <?php else: ?>
                <!-- Mobile Card List View (Phones) -->
                <div class="block md:hidden divide-y divide-slate-100">
                    <?php foreach ($recentMessages as $msg): ?>
                        <div class="p-4 space-y-2.5 <?= $msg['status'] === 'unread' ? 'bg-sky-50/25' : '' ?>">
                            <div class="flex items-center justify-between gap-2">
                                <div class="font-bold text-sm text-slate-900"><?= htmlspecialchars($msg['full_name']) ?></div>
                                <?= renderStatusBadge($msg['status']) ?>
                            </div>
                            <div class="text-xs text-slate-500 flex items-center gap-1.5 flex-wrap">
                                <span><?= htmlspecialchars($msg['email']) ?></span>
                                <span>&bull;</span>
                                <span><?= htmlspecialchars($msg['phone']) ?></span>
                            </div>
                            <div class="bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                                <span class="inline-block text-[11px] font-semibold text-omni-blue bg-blue-50 px-2 py-0.5 rounded mb-1">
                                    <?= htmlspecialchars($msg['subject']) ?>
                                </span>
                                <p class="text-xs text-slate-600 line-clamp-2">
                                    <?= htmlspecialchars($msg['message']) ?>
                                </p>
                            </div>
                            <div class="flex items-center justify-between pt-1">
                                <span class="text-[11px] text-slate-400"><?= formatTimeAgo($msg['submitted_at']) ?></span>
                                <a href="view-message.php?id=<?= (int)$msg['id'] ?>" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-omni-navy active:bg-omni-dark transition-colors">
                                    <span>Open</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Desktop Table View -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3.5">Sender</th>
                                <th class="px-6 py-3.5">Subject & Message</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5">Submitted At</th>
                                <th class="px-6 py-3.5 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($recentMessages as $msg): ?>
                                <tr class="hover:bg-slate-50/80 transition-colors <?= $msg['status'] === 'unread' ? 'bg-sky-50/20' : '' ?>">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900"><?= htmlspecialchars($msg['full_name']) ?></div>
                                        <div class="text-xs text-slate-500 flex items-center gap-2 mt-0.5">
                                            <span><?= htmlspecialchars($msg['email']) ?></span>
                                            <span>&bull;</span>
                                            <span><?= htmlspecialchars($msg['phone']) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 max-w-md">
                                        <span class="inline-block font-medium text-xs text-omni-blue bg-blue-50 px-2 py-0.5 rounded mb-1">
                                            <?= htmlspecialchars($msg['subject']) ?>
                                        </span>
                                        <p class="text-xs text-slate-600 line-clamp-1 truncate">
                                            <?= htmlspecialchars(mb_substr($msg['message'], 0, 95)) ?>...
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?= renderStatusBadge($msg['status']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500">
                                        <div><?= date('M j, Y g:i A', strtotime($msg['submitted_at'])) ?></div>
                                        <div class="text-[11px] text-slate-400"><?= formatTimeAgo($msg['submitted_at']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <a href="view-message.php?id=<?= (int)$msg['id'] ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-omni-navy bg-slate-100 hover:bg-omni-navy hover:text-white transition-colors">
                                            <span>Open Message</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <footer class="bg-white border-t border-slate-200 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-400">
            &copy; <?= date('Y') ?> OmniBSIC Bank Ghana Admin CMS Portal.
        </div>
    </footer>

</body>
</html>
