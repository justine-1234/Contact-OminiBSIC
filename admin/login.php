<?php
/**
 * OmniBSIC Admin Portal - Sign In
 * Secure Authentication with Password Hashing & CSRF Protection
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// If already authenticated, redirect straight to dashboard
if (isAdminLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$flash = getFlash();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Verify CSRF Token
    $token = $_POST['csrf_token'] ?? '';
    if (!validateCsrfToken($token)) {
        $error = 'Security session expired. Please refresh and try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
        } else {
            try {
                $pdo = getDBConnection();
                $stmt = $pdo->prepare("
                    SELECT id, username, email, password, name 
                    FROM admins 
                    WHERE username = :username OR email = :email 
                    LIMIT 1
                ");
                $stmt->execute([
                    ':username' => $username,
                    ':email'    => $username
                ]);
                $admin = $stmt->fetch();

                if ($admin && password_verify($password, $admin['password'])) {
                    // Password correct: regenerate session ID to prevent fixation
                    session_regenerate_id(true);

                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = (int)$admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    $_SESSION['admin_name'] = $admin['name'];
                    $_SESSION['admin_email'] = $admin['email'];
                    $_SESSION['last_activity'] = time();

                    // Update last login timestamp
                    $updateStmt = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = :id");
                    $updateStmt->execute([':id' => $admin['id']]);

                    // Determine redirect URL
                    $redirect = $_SESSION['redirect_after_login'] ?? 'dashboard.php';
                    unset($_SESSION['redirect_after_login']);

                    setFlash('success', 'Welcome back, ' . $admin['name'] . '!');
                    header('Location: ' . $redirect);
                    exit;
                } else {
                    // Small artificial delay to mitigate brute force
                    usleep(300000);
                    $error = 'Invalid credentials. Please verify your username and password.';
                }
            } catch (PDOException $e) {
                error_log("Login query error: " . $e->getMessage());
                $error = 'A database error occurred. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Login | OmniBSIC Bank</title>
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
<body class="bg-gradient-to-br from-slate-900 via-omni-navy to-slate-950 min-h-screen flex items-center justify-center p-4 antialiased">

    <!-- Ambient backdrop glow -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-600/15 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-md relative z-10">
        
        <!-- Logo and Bank Name Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center bg-white p-3.5 rounded-2xl shadow-xl shadow-black/20 mb-4 border border-white/20">
                <img src="../assets/images/logo.png" alt="OmniBSIC Bank" class="h-10 w-auto">
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Admin & CMS Portal</h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1">OmniBSIC Bank Customer Inquiries Management</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-7 sm:p-8 border border-slate-100">
            
            <!-- Flash & Error Messages -->
            <?php if ($flash): ?>
                <div class="mb-5 p-3.5 rounded-xl text-xs sm:text-sm font-medium flex items-center gap-2.5 <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' ?>">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span><?= htmlspecialchars($flash['message']) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="mb-5 p-3.5 rounded-xl text-xs sm:text-sm font-medium bg-rose-50 text-rose-800 border border-rose-200 flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="space-y-4">
                <?= csrfField() ?>

                <!-- Username or Email -->
                <div>
                    <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        Username or Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <input type="text" id="username" name="username" required autofocus placeholder="Enter username or email" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:border-omni-navy focus:ring-2 focus:ring-omni-navy/20 outline-none transition-all">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Password
                        </label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input type="password" id="password" name="password" required placeholder="••••••••••••" value="" class="w-full pl-10 pr-10 py-2.5 rounded-lg border border-slate-200 text-sm focus:border-omni-navy focus:ring-2 focus:ring-omni-navy/20 outline-none transition-all">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 px-4 rounded-lg font-semibold text-sm text-white bg-omni-navy hover:bg-omni-dark focus:ring-4 focus:ring-omni-navy/20 transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                        <span>Sign In to Dashboard</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </button>
                </div>
            </form>

        </div>

        <!-- Back to Website Link -->
        <div class="text-center mt-6">
            <a href="../index.php" class="text-xs font-medium text-slate-400 hover:text-white transition-colors inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Return to OmniBSIC Bank Public Site</span>
            </a>
        </div>

    </div>

    <script>
        function togglePassword() {
            const pass = document.getElementById('password');
            if (pass.type === 'password') {
                pass.type = 'text';
            } else {
                pass.type = 'password';
            }
        }
    </script>
</body>
</html>
