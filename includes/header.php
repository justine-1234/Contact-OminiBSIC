<?php
/**
 * OmniBSIC Public Header
 * 100% Offline Accessible & Pixel-Accurate to Official Brand Mockup
 */
$assetPrefix = $assetPrefix ?? '';
$pageTitle = $pageTitle ?? 'Contact Us | OmniBSIC Bank Ghana';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="Reach out to OmniBSIC Bank Ghana. We are here to help with personal and corporate banking, enquiries, support and feedback.">
    <link rel="icon" type="image/png" href="<?= $assetPrefix ?>assets/images/emblem.png">
    
    <!-- Local Stylesheet -->
    <link rel="stylesheet" href="<?= $assetPrefix ?>assets/css/style.css">
    
    <!-- Local Offline Tailwind JS Engine -->
    <script src="<?= $assetPrefix ?>assets/js/tailwind.cdn.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        omni: {
                            navy: '#0A1938',
                            dark: '#071228',
                            blue: '#134080',
                            accent: '#1e70e0',
                            cyan: '#38bdf8',
                            light: '#f0f7ff',
                            border: '#e2e8f0'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#f8fbfe] font-sans text-slate-800 antialiased flex flex-col min-h-screen selection:bg-omni-accent selection:text-white">

    <!-- Main Navigation Bar (Clean White Header Matching Official Mockup) -->
    <header class="bg-white border-b border-slate-100/80 sticky top-0 z-50 shadow-sm transition-all duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                
                <!-- Logo & Brand Mark -->
                <div class="flex items-center gap-3 sm:gap-4 flex-shrink-0">
                    <a href="<?= $assetPrefix ?>index.php" class="flex items-center group py-1">
                        <img src="<?= $assetPrefix ?>assets/images/logo.png" alt="OmniBSIC Bank" class="h-8 sm:h-11 w-auto max-w-[170px] sm:max-w-none object-contain transition-transform group-hover:scale-[1.01]">
                    </a>
                </div>

                <!-- Desktop Navigation Links (With subtle dropdown chevrons) -->
                <nav class="hidden lg:flex items-center gap-6 xl:gap-8">
                    <div class="relative group">
                        <button type="button" class="flex items-center gap-1.5 text-sm font-semibold text-slate-700 hover:text-omni-accent transition-colors py-2">
                            <span>About Us</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-omni-accent transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="relative group">
                        <button type="button" class="flex items-center gap-1.5 text-sm font-semibold text-slate-700 hover:text-omni-accent transition-colors py-2">
                            <span>Products & Services</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-omni-accent transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="relative group">
                        <button type="button" class="flex items-center gap-1.5 text-sm font-semibold text-slate-700 hover:text-omni-accent transition-colors py-2">
                            <span>Customer Support</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-omni-accent transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="relative group">
                        <button type="button" class="flex items-center gap-1.5 text-sm font-semibold text-slate-700 hover:text-omni-accent transition-colors py-2">
                            <span>Media</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-omni-accent transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>

                    <a href="<?= $assetPrefix ?>index.php" class="text-sm font-bold text-omni-accent transition-colors py-2 border-b-2 border-omni-accent">
                        Contact Us
                    </a>
                </nav>

                <!-- Desktop Right Action Buttons (Matching Mockup exactly) -->
                <div class="hidden sm:flex items-center gap-3">
                    <!-- Internet Banking (Outlined button with lock icon) -->
                    <a href="#internet-banking" class="inline-flex items-center gap-2 px-3.5 py-2.5 border border-slate-300 rounded-lg text-xs font-semibold text-slate-800 bg-white hover:bg-slate-50 hover:border-slate-400 transition-all shadow-sm">
                        <svg class="w-3.5 h-3.5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <span>Internet Banking</span>
                    </a>

                    <!-- Open Account (Solid navy button) -->
                    <a href="#open-account" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-xs font-semibold text-white bg-[#0A1938] hover:bg-[#071228] transition-all shadow-sm">
                        <span>Open Account</span>
                    </a>
                </div>

                <!-- Mobile Hamburger Toggle Button (44px tap target) -->
                <div class="flex items-center sm:hidden">
                    <button id="mobile-menu-btn" type="button" class="w-11 h-11 flex items-center justify-center rounded-lg text-slate-700 hover:text-omni-navy hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-omni-navy" aria-expanded="false" aria-label="Toggle Navigation">
                        <svg id="menu-icon-bars" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="menu-icon-close" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu (Smooth dropdown with tap-friendly links) -->
        <div id="mobile-drawer" class="hidden sm:hidden border-t border-slate-100 bg-white px-4 pt-3 pb-6 space-y-3 shadow-lg">
            <nav class="space-y-1">
                <a href="#" class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-omni-accent transition-colors">
                    About Us
                </a>
                <a href="#" class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-omni-accent transition-colors">
                    Products & Services
                </a>
                <a href="#" class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-omni-accent transition-colors">
                    Customer Support
                </a>
                <a href="#" class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-omni-accent transition-colors">
                    Media
                </a>
                <a href="<?= $assetPrefix ?>index.php" class="block px-3 py-2.5 rounded-lg text-sm font-bold text-omni-accent bg-blue-50/60 transition-colors">
                    Contact Us
                </a>
            </nav>

            <div class="pt-3 border-t border-slate-100 space-y-2">
                <a href="#internet-banking" class="w-full flex items-center justify-center gap-2 py-3 px-4 border border-slate-300 rounded-lg text-xs font-semibold text-slate-800 bg-white hover:bg-slate-50">
                    <svg class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    <span>Internet Banking</span>
                </a>
                <a href="#open-account" class="w-full flex items-center justify-center py-3 px-4 rounded-lg text-xs font-semibold text-white bg-[#0A1938] hover:bg-[#071228]">
                    <span>Open Account</span>
                </a>
            </div>

            <!-- Direct Contact Links on Mobile -->
            <div class="pt-2 text-xs text-slate-500 space-y-1">
                <div class="flex items-center gap-2 text-slate-600">
                    <span>Tel:</span>
                    <a href="tel:+233302123456" class="font-bold text-slate-800 hover:text-omni-accent">+233 302 123 456</a>
                </div>
                <div class="flex items-center gap-2 text-slate-600">
                    <span>Email:</span>
                    <a href="mailto:info@omnibsic.com" class="font-bold text-slate-800 hover:text-omni-accent">info@omnibsic.com</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById('mobile-menu-btn');
            var drawer = document.getElementById('mobile-drawer');
            var iconBars = document.getElementById('menu-icon-bars');
            var iconClose = document.getElementById('menu-icon-close');

            if (btn && drawer) {
                btn.addEventListener('click', function() {
                    var isHidden = drawer.classList.contains('hidden');
                    if (isHidden) {
                        drawer.classList.remove('hidden');
                        iconBars.classList.add('hidden');
                        iconClose.classList.remove('hidden');
                        btn.setAttribute('aria-expanded', 'true');
                    } else {
                        drawer.classList.add('hidden');
                        iconBars.classList.remove('hidden');
                        iconClose.classList.add('hidden');
                        btn.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });
    </script>
