<?php
/**
 * OmniBSIC Admin Portal - Contact Submissions Management
 * 100% Offline Accessible & Fully Mobile-Optimized
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdminLogin();
$admin = getCurrentAdmin();
$flash = getFlash();

$pdo = getDBConnection();

// Status Filter
$allowedStatuses = ['unread', 'read'];
$statusFilter = isset($_GET['status']) && in_array($_GET['status'], $allowedStatuses) ? $_GET['status'] : '';

// Search Filter (Name, Email, Subject)
$search = trim($_GET['search'] ?? '');

// Date Filter
$dateFrom = trim($_GET['date_from'] ?? '');
$dateTo   = trim($_GET['date_to'] ?? '');
$datePreset = trim($_GET['date_preset'] ?? '');

if ($datePreset === 'today') {
    $dateFrom = date('Y-m-d');
    $dateTo   = date('Y-m-d');
} elseif ($datePreset === 'week') {
    $dateFrom = date('Y-m-d', strtotime('-7 days'));
    $dateTo   = date('Y-m-d');
} elseif ($datePreset === 'month') {
    $dateFrom = date('Y-m-d', strtotime('-30 days'));
    $dateTo   = date('Y-m-d');
}

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Build SQL Query
$whereConditions = [];
$params = [];

if ($statusFilter !== '') {
    $whereConditions[] = "status = :status";
    $params[':status'] = $statusFilter;
}

if ($search !== '') {
    $whereConditions[] = "(full_name LIKE :s1 OR email LIKE :s2 OR subject LIKE :s3 OR message LIKE :s4)";
    $params[':s1'] = '%' . $search . '%';
    $params[':s2'] = '%' . $search . '%';
    $params[':s3'] = '%' . $search . '%';
    $params[':s4'] = '%' . $search . '%';
}

if (!empty($dateFrom)) {
    $whereConditions[] = "DATE(submitted_at) >= :date_from";
    $params[':date_from'] = $dateFrom;
}

if (!empty($dateTo)) {
    $whereConditions[] = "DATE(submitted_at) <= :date_to";
    $params[':date_to'] = $dateTo;
}

$whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

try {
    // 1. Get Status Counts
    $countsQuery = $pdo->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'unread' THEN 1 ELSE 0 END) as unread_count,
            SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as read_count,
            SUM(CASE WHEN DATE(submitted_at) = CURDATE() THEN 1 ELSE 0 END) as today_count
        FROM contact_submissions
    ");
    $counts = $countsQuery->fetch();

    // 2. Count Filtered Records
    $countSql = "SELECT COUNT(*) FROM contact_submissions $whereClause";
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($params);
    $totalFiltered = (int)$countStmt->fetchColumn();
    $totalPages = max(1, ceil($totalFiltered / $perPage));

    // 3. Fetch Submissions
    $sql = "SELECT id, full_name, email, phone, subject, message, status, submitted_at 
            FROM contact_submissions 
            $whereClause 
            ORDER BY submitted_at DESC 
            LIMIT :offset, :perPage";
    
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
    $stmt->execute();
    $submissions = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Messages query error: " . $e->getMessage());
    $submissions = [];
    $totalFiltered = 0;
    $totalPages = 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Manage Submissions | OmniBSIC Admin CMS</title>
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

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="dashboard.php" class="px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-omni-navy hover:bg-slate-50 transition-colors">
                        Dashboard
                    </a>
                    <a href="messages.php" class="px-3 py-2 rounded-lg text-sm font-semibold text-omni-navy bg-slate-100 flex items-center gap-2">
                        <span>All Submissions</span>
                        <?php if (($counts['unread_count'] ?? 0) > 0): ?>
                            <span class="px-1.5 py-0.5 text-xs font-bold rounded-full bg-sky-500 text-white">
                                <?= (int)$counts['unread_count'] ?>
                            </span>
                        <?php endif; ?>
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
            <a href="messages.php" class="px-3 py-1.5 rounded-md bg-omni-navy text-white whitespace-nowrap flex items-center gap-1.5 shadow-sm">
                <span>All Submissions</span>
                <?php if (($counts['unread_count'] ?? 0) > 0): ?>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-sky-500 text-white font-bold"><?= (int)$counts['unread_count'] ?></span>
                <?php endif; ?>
            </a>
            <a href="../index.php" target="_blank" class="px-3 py-1.5 rounded-md text-slate-700 hover:bg-slate-200 whitespace-nowrap flex items-center gap-1 ml-auto">
                <span>Public Site &rarr;</span>
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 py-6 sm:py-8 flex-1 w-full">
        
        <!-- Flash Alert -->
        <?php if ($flash): ?>
            <div class="mb-5 p-3.5 sm:p-4 rounded-xl text-xs sm:text-sm font-medium flex items-center gap-3 <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span><?= htmlspecialchars($flash['message']) ?></span>
            </div>
        <?php endif; ?>

        <!-- Search & Filter Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 mb-6 shadow-sm">
            <div class="mb-4">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Contact Form Submissions</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Search by name, email or subject, filter by date, and manage read/unread status.</p>
            </div>

            <!-- Responsive Search & Date Form -->
            <form action="messages.php" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <?php if ($statusFilter): ?>
                    <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
                <?php endif; ?>

                <!-- Search Input -->
                <div class="lg:col-span-5">
                    <label class="block text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                        Search Name, Email or Subject
                    </label>
                    <div class="relative">
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Type name, email or subject..." class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-300 text-xs sm:text-sm focus:border-omni-navy focus:ring-2 focus:ring-omni-navy/20 outline-none">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Date Range (2 cols on mobile) -->
                <div class="grid grid-cols-2 gap-2 lg:col-span-5">
                    <div>
                        <label class="block text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                            Date From
                        </label>
                        <input type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>" class="w-full px-2.5 sm:px-3 py-2 rounded-lg border border-slate-300 text-xs sm:text-sm focus:border-omni-navy focus:ring-2 focus:ring-omni-navy/20 outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                            Date To
                        </label>
                        <input type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>" class="w-full px-2.5 sm:px-3 py-2 rounded-lg border border-slate-300 text-xs sm:text-sm focus:border-omni-navy focus:ring-2 focus:ring-omni-navy/20 outline-none">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit" class="w-full py-2 px-3 rounded-lg bg-omni-navy text-white text-xs sm:text-sm font-semibold hover:bg-omni-dark active:bg-slate-900 transition-colors flex items-center justify-center gap-1.5 min-h-[40px]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        <span>Filter</span>
                    </button>
                    <?php if ($search || $dateFrom || $dateTo || $statusFilter): ?>
                        <a href="messages.php" class="py-2 px-3 rounded-lg bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold hover:bg-slate-300 transition-colors min-h-[40px] flex items-center justify-center" title="Clear all filters">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>

            </form>
        </div>

        <!-- Filter Status Tabs (Mobile Horizontal Swipeable) -->
        <div class="flex items-center gap-2 border-b border-slate-200 mb-6 overflow-x-auto pb-1 no-scrollbar -mx-3.5 px-3.5 sm:mx-0 sm:px-0">
            <a href="messages.php<?= ($search ? '?search=' . urlencode($search) : '') . ($dateFrom ? '&date_from=' . urlencode($dateFrom) : '') . ($dateTo ? '&date_to=' . urlencode($dateTo) : '') ?>" class="px-3.5 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm font-semibold rounded-t-lg border-b-2 transition-all whitespace-nowrap <?= $statusFilter === '' ? 'border-omni-navy text-omni-navy bg-white shadow-sm' : 'border-transparent text-slate-500 hover:text-slate-800' ?>">
                All Submissions <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs bg-slate-100 text-slate-700"><?= (int)($counts['total'] ?? 0) ?></span>
            </a>
            <a href="messages.php?status=unread<?= ($search ? '&search=' . urlencode($search) : '') . ($dateFrom ? '&date_from=' . urlencode($dateFrom) : '') . ($dateTo ? '&date_to=' . urlencode($dateTo) : '') ?>" class="px-3.5 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm font-semibold rounded-t-lg border-b-2 transition-all whitespace-nowrap <?= $statusFilter === 'unread' ? 'border-sky-500 text-sky-700 bg-white shadow-sm' : 'border-transparent text-slate-500 hover:text-slate-800' ?>">
                Unread <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs bg-sky-100 text-sky-800 font-bold"><?= (int)($counts['unread_count'] ?? 0) ?></span>
            </a>
            <a href="messages.php?status=read<?= ($search ? '&search=' . urlencode($search) : '') . ($dateFrom ? '&date_from=' . urlencode($dateFrom) : '') . ($dateTo ? '&date_to=' . urlencode($dateTo) : '') ?>" class="px-3.5 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm font-semibold rounded-t-lg border-b-2 transition-all whitespace-nowrap <?= $statusFilter === 'read' ? 'border-slate-700 text-slate-800 bg-white shadow-sm' : 'border-transparent text-slate-500 hover:text-slate-800' ?>">
                Read <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs bg-slate-100 text-slate-700"><?= (int)($counts['read_count'] ?? 0) ?></span>
            </a>
        </div>

        <!-- Submissions Content Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            
            <?php if (empty($submissions)): ?>
                <div class="text-center py-14 sm:py-16 px-4">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-semibold text-slate-800">No submissions found</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-sm mx-auto">
                        <?= ($search || $dateFrom || $dateTo || $statusFilter) ? 'No inquiries match your current search and filter settings.' : 'There are currently no inquiries in the system.' ?>
                    </p>
                    <?php if ($search || $dateFrom || $dateTo || $statusFilter): ?>
                        <div class="mt-4">
                            <a href="messages.php" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-omni-navy bg-slate-100 hover:bg-slate-200 transition-colors">
                                Clear Filters
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                
                <!-- Mobile Card List View (Visible on phones) -->
                <div class="block lg:hidden divide-y divide-slate-100">
                    <?php foreach ($submissions as $msg): ?>
                        <div class="p-4 space-y-3 <?= $msg['status'] === 'unread' ? 'bg-sky-50/25' : '' ?>">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-xs font-mono text-slate-400">#<?= (int)$msg['id'] ?></span>
                                    <h3 class="font-bold text-sm text-slate-900 leading-tight"><?= htmlspecialchars($msg['full_name']) ?></h3>
                                </div>
                                <?= renderStatusBadge($msg['status']) ?>
                            </div>

                            <div class="text-xs text-slate-500 space-y-0.5">
                                <p><span class="text-slate-400">Email:</span> <?= htmlspecialchars($msg['email']) ?></p>
                                <p><span class="text-slate-400">Phone:</span> <?= htmlspecialchars($msg['phone']) ?></p>
                            </div>

                            <div class="bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                                <span class="inline-block text-[11px] font-semibold text-omni-blue bg-blue-50 px-2 py-0.5 rounded mb-1">
                                    <?= htmlspecialchars($msg['subject']) ?>
                                </span>
                                <p class="text-xs text-slate-600 line-clamp-2">
                                    <?= htmlspecialchars($msg['message']) ?>
                                </p>
                            </div>

                            <div class="flex items-center justify-between text-[11px] text-slate-400 pt-0.5">
                                <span><?= date('M j, Y g:i A', strtotime($msg['submitted_at'])) ?> (<?= formatTimeAgo($msg['submitted_at']) ?>)</span>
                            </div>

                            <!-- Mobile Action Buttons -->
                            <div class="grid grid-cols-3 gap-2 pt-1 border-t border-slate-100">
                                <a href="view-message.php?id=<?= (int)$msg['id'] ?>" class="inline-flex items-center justify-center gap-1 py-2 px-2 rounded-lg text-xs font-semibold text-white bg-omni-navy active:bg-omni-dark transition-colors">
                                    <span>Read</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>

                                <form action="update-status.php" method="POST" class="w-full">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="message_id" value="<?= (int)$msg['id'] ?>">
                                    <input type="hidden" name="status" value="<?= $msg['status'] === 'unread' ? 'read' : 'unread' ?>">
                                    <input type="hidden" name="return_to" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                                    <button type="submit" class="w-full py-2 px-2 rounded-lg text-xs font-medium text-slate-700 bg-slate-100 active:bg-slate-200 border border-slate-200 transition-colors text-center">
                                        <?= $msg['status'] === 'unread' ? 'Mark Read' : 'Unread' ?>
                                    </button>
                                </form>

                                <form action="update-status.php" method="POST" class="w-full" onsubmit="return confirm('Delete submission from <?= htmlspecialchars(addslashes($msg['full_name'])) ?>?');">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="message_id" value="<?= (int)$msg['id'] ?>">
                                    <input type="hidden" name="return_to" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                                    <button type="submit" class="w-full py-2 px-2 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 active:bg-rose-100 border border-rose-200 transition-colors text-center">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Desktop Table View -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3.5">ID & Sender</th>
                                <th class="px-5 py-3.5">Subject & Message Snippet</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Date & Time</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($submissions as $msg): ?>
                                <tr class="hover:bg-slate-50/80 transition-colors <?= $msg['status'] === 'unread' ? 'bg-sky-50/25 font-medium' : '' ?>">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="text-xs font-mono text-slate-400">#<?= (int)$msg['id'] ?></span>
                                            <div>
                                                <div class="font-semibold text-slate-900"><?= htmlspecialchars($msg['full_name']) ?></div>
                                                <div class="text-xs text-slate-500 flex items-center gap-2 mt-0.5">
                                                    <span><?= htmlspecialchars($msg['email']) ?></span>
                                                    <span>&bull;</span>
                                                    <span><?= htmlspecialchars($msg['phone']) ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 max-w-md">
                                        <span class="inline-block font-semibold text-xs text-omni-blue bg-blue-50 px-2 py-0.5 rounded mb-1">
                                            <?= htmlspecialchars($msg['subject']) ?>
                                        </span>
                                        <p class="text-xs text-slate-600 line-clamp-1 truncate">
                                            <?= htmlspecialchars(mb_substr($msg['message'], 0, 95)) ?>...
                                        </p>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <?= renderStatusBadge($msg['status']) ?>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-500">
                                        <div class="font-medium text-slate-700"><?= date('M j, Y', strtotime($msg['submitted_at'])) ?></div>
                                        <div class="text-[11px] text-slate-400"><?= date('g:i A', strtotime($msg['submitted_at'])) ?> (<?= formatTimeAgo($msg['submitted_at']) ?>)</div>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-right space-x-1.5">
                                        <a href="view-message.php?id=<?= (int)$msg['id'] ?>" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-omni-navy bg-slate-100 hover:bg-omni-navy hover:text-white transition-colors" title="Read full message">
                                            <span>Read</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </a>

                                        <form action="update-status.php" method="POST" class="inline-block">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="message_id" value="<?= (int)$msg['id'] ?>">
                                            <input type="hidden" name="status" value="<?= $msg['status'] === 'unread' ? 'read' : 'unread' ?>">
                                            <input type="hidden" name="return_to" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                                            <button type="submit" class="inline-flex items-center px-2 py-1.5 rounded text-xs text-slate-600 hover:bg-slate-200 transition-colors" title="Mark as <?= $msg['status'] === 'unread' ? 'Read' : 'Unread' ?>">
                                                <?= $msg['status'] === 'unread' ? 'Mark Read' : 'Mark Unread' ?>
                                            </button>
                                        </form>

                                        <form action="update-status.php" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to permanently delete this submission from <?= htmlspecialchars(addslashes($msg['full_name'])) ?>?');">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="message_id" value="<?= (int)$msg['id'] ?>">
                                            <input type="hidden" name="return_to" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                                            <button type="submit" class="inline-flex items-center p-1.5 rounded text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete submission">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="p-3.5 sm:p-5 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                        <div>
                            Showing <strong><?= $offset + 1 ?></strong> to <strong><?= min($offset + $perPage, $totalFiltered) ?></strong> of <strong><?= $totalFiltered ?></strong> results
                        </div>
                        <div class="flex items-center gap-1.5">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?><?= $statusFilter ? '&status=' . urlencode($statusFilter) : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $dateFrom ? '&date_from=' . urlencode($dateFrom) : '' ?><?= $dateTo ? '&date_to=' . urlencode($dateTo) : '' ?>" class="px-3 py-1.5 rounded border border-slate-300 hover:bg-slate-50 font-medium">
                                    &larr; Prev
                                </a>
                            <?php endif; ?>

                            <span class="px-3 py-1.5 font-semibold text-slate-800">
                                Page <?= $page ?> of <?= $totalPages ?>
                            </span>

                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?= $page + 1 ?><?= $statusFilter ? '&status=' . urlencode($statusFilter) : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $dateFrom ? '&date_from=' . urlencode($dateFrom) : '' ?><?= $dateTo ? '&date_to=' . urlencode($dateTo) : '' ?>" class="px-3 py-1.5 rounded border border-slate-300 hover:bg-slate-50 font-medium">
                                    Next &rarr;
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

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
