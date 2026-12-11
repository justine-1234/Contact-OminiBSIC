<?php
/**
 * OmniBSIC Public Footer
 * Pixel-Accurate to Official Brand Mockup with 100% Offline Resilience
 */
$assetPrefix = $assetPrefix ?? '';
?>
    <!-- Bottom Brand Commitment Banner (Exact match to Mockup) -->
    <section class="bg-[#071536] text-white relative overflow-hidden border-t border-white/5">
        <!-- Background Gradients & Soft Curve Accents -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#061230] via-[#081B48] to-[#0A225B] pointer-events-none"></div>
        <div class="absolute -right-24 -bottom-24 w-80 sm:w-96 h-80 sm:h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -top-20 w-72 sm:w-80 h-72 sm:h-80 bg-sky-500/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-10 sm:py-14 md:py-16">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 md:gap-12 text-center md:text-left">
                
                <!-- Left: Commitment Heading with Accent Bar -->
                <div class="flex flex-col items-center md:items-start max-w-xl">
                    <div class="w-8 h-1 bg-[#1e70e0] rounded-full mb-3"></div>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight">
                        Your Financial Well-being,<br class="hidden sm:inline"> Our Commitment
                    </h2>
                </div>

                <!-- Right: Divider & White Official OmniBSIC Logo -->
                <div class="flex items-center gap-6 md:gap-10">
                    <div class="hidden md:block h-14 w-[1px] bg-white/20"></div>
                    <img src="<?= $assetPrefix ?>assets/images/logo-white.png" alt="OmniBSIC Bank" class="h-10 sm:h-14 w-auto object-contain brightness-110 transition-transform hover:scale-105">
                </div>

            </div>
        </div>
    </section>

    <!-- Main Footer with Navigation, Social Links & Compliance -->
    <footer class="bg-[#040C1E] text-slate-300 pt-10 sm:pt-14 pb-8 border-t border-white/10 text-xs sm:text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 sm:gap-8 mb-10 sm:mb-12">
                
                <!-- Col 1: Bank Profile & Social Channels -->
                <div class="col-span-2 space-y-3.5">
                    <img src="<?= $assetPrefix ?>assets/images/logo-white.png" alt="OmniBSIC Bank" class="h-8 sm:h-9 w-auto">
                    <p class="text-xs text-slate-400 leading-relaxed max-w-sm">
                        OmniBSIC Bank Ghana is a licensed universal bank delivering innovative retail, commercial, and corporate banking solutions with customer-centric service excellence.
                    </p>
                    <div class="pt-1">
                        <h4 class="text-[11px] font-bold uppercase tracking-wider text-white mb-2.5">Connect With Us</h4>
                        <div class="flex items-center gap-2.5">
                            <!-- LinkedIn -->
                            <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#1e70e0] text-white flex items-center justify-center transition-colors" aria-label="LinkedIn">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <!-- Facebook -->
                            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#1e70e0] text-white flex items-center justify-center transition-colors" aria-label="Facebook">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                            </a>
                            <!-- Twitter / X -->
                            <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#1e70e0] text-white flex items-center justify-center transition-colors" aria-label="X Twitter">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                            <!-- Instagram -->
                            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#1e70e0] text-white flex items-center justify-center transition-colors" aria-label="Instagram">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <!-- YouTube -->
                            <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#1e70e0] text-white flex items-center justify-center transition-colors" aria-label="YouTube">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Personal Banking -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-2.5">Personal Banking</h3>
                    <ul class="space-y-1.5 text-xs text-slate-400">
                        <li><a href="#" class="hover:text-white transition-colors">Current Accounts</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Savings & Deposits</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Visa Cards</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Consumer Loans</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Remittances</a></li>
                    </ul>
                </div>

                <!-- Col 3: Business Banking -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-2.5">Business & SME</h3>
                    <ul class="space-y-1.5 text-xs text-slate-400">
                        <li><a href="#" class="hover:text-white transition-colors">Corporate Accounts</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">SME Financing</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Trade Finance</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Treasury</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Cash Management</a></li>
                    </ul>
                </div>

                <!-- Col 4: Support & Links -->
                <div class="col-span-2 md:col-span-1">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-2.5">Customer Support</h3>
                    <ul class="space-y-1.5 text-xs text-slate-400">
                        <li><a href="<?= $assetPrefix ?>index.php" class="text-sky-400 font-semibold hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="#location-map" class="hover:text-white transition-colors">Branches & ATMs</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Security & Fraud</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">FAQs</a></li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Sub-Footer -->
            <div class="pt-6 sm:pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-3 sm:gap-4 text-center md:text-left text-xs text-slate-400">
                <p>&copy; <?= date('Y') ?> OmniBSIC Bank Ghana Ltd. Regulated by Bank of Ghana. Insured by GDPC.</p>
                <div class="flex items-center gap-4 sm:gap-6 flex-wrap justify-center">
                    <a href="#" class="hover:text-white transition-colors">Privacy Notice</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                    <a href="<?= $assetPrefix ?>admin/login.php" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-white/10 text-slate-200 hover:bg-white/20 hover:text-white transition-all font-semibold">
                        <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <span>Staff CMS Portal</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Main Client JS -->
    <script src="<?= $assetPrefix ?>assets/js/main.js"></script>
</body>
</html>
