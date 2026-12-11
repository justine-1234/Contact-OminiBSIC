<?php
/**
 * OmniBSIC Bank - Public Contact Us Page
 * 100% Offline Accessible & Pixel-Accurate to Official Brand Mockup
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Contact Details | OmniBSIC Bank Ghana';
$flash = getFlash();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero / Top Banner Section (Deep Navy Gradient with Curved Accents & Building Facade) -->
<section class="relative bg-gradient-to-r from-[#061436] via-[#081B48] to-[#0A225B] text-white pt-10 sm:pt-14 pb-28 sm:pb-36 lg:pb-44 overflow-hidden">
    
    <!-- Background Ambient Glows & Subtle Curve Accents -->
    <div class="absolute -top-24 -left-24 w-80 sm:w-96 h-80 sm:h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[400px] bg-sky-500/5 rounded-full blur-3xl pointer-events-none"></div>
    
    <!-- Subtle Hero Wave SVG in background -->
    <div class="absolute inset-0 w-full h-full opacity-15 pointer-events-none">
        <svg viewBox="0 0 1440 320" fill="none" preserveAspectRatio="none" class="w-full h-full">
            <path d="M0,96L80,122.7C160,149,320,203,480,218.7C640,235,800,213,960,176C1120,139,1280,85,1360,58.7L1440,32L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z" fill="#38bdf8"></path>
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
            
            <!-- Left Column: Title & Intro (Exact Typography from Mockup) -->
            <div class="lg:col-span-7 space-y-3 pt-1 pb-2 sm:pb-4">
                
                <!-- Horizontal Accent Bar & Subtitle -->
                <div class="flex items-center gap-2.5">
                    <div class="w-7 h-1 bg-[#1e70e0] rounded-full"></div>
                    <span class="text-xs font-bold tracking-widest uppercase text-[#38bdf8]">CONTACT US</span>
                </div>

                <!-- Main Heading -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    Contact Details
                </h1>

                <!-- Subtitle -->
                <p class="text-xs sm:text-sm lg:text-base text-slate-300 font-normal max-w-lg leading-relaxed pt-1">
                    We're here to help. Reach out to us for any enquiries, support or feedback.
                </p>
            </div>

            <!-- Right Column: Building Facade with OmniBSIC BANK Logo -->
            <!-- <div class="block lg:col-span-5 relative mt-3 lg:mt-0">
                <div class="relative overflow-hidden rounded-xl sm:rounded-2xl shadow-2xl border border-white/10 group bg-[#071536]">
                    <img src="assets/images/hero-building-mockup.jpg" alt="OmniBSIC Bank Headquarters Facade" class="w-full h-44 sm:h-52 lg:h-60 object-cover object-center transform group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#061436]/80 via-transparent to-transparent"></div> -->
                    
                    <!-- Head Office Badge -->
                    <!-- <div class="absolute bottom-2.5 left-2.5 bg-black/60 backdrop-blur-md px-2.5 py-1 rounded-md border border-white/15 text-[11px] font-semibold text-white/95 flex items-center gap-1.5"> -->
                        <!-- <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>Atlantic Tower &bull; Airport City, Accra</span>
                    </div>
                </div>
            </div>  -->

        </div>
    </div>
</section>

<!-- Floating "Get In Touch" Card Section with Flowing Background Waves -->
<div class="relative z-20 -mt-20 sm:-mt-24 lg:-mt-32 pb-14 sm:pb-20 px-3.5 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full">
    
    <!-- Flowing Wave Graphics Flanking Card (Exact aesthetic from mockup) -->
    <div class="absolute -top-12 -left-16 w-72 sm:w-96 h-72 sm:h-96 pointer-events-none opacity-40 -z-10">
        <svg viewBox="0 0 400 400" fill="none" class="w-full h-full">
            <path d="M-50,200 C50,100 150,250 250,150 C350,50 300,300 400,350 L400,400 L-50,400 Z" fill="#dbeafe"></path>
        </svg>
    </div>
    <div class="absolute -top-10 -right-16 w-72 sm:w-96 h-72 sm:h-96 pointer-events-none opacity-40 -z-10">
        <svg viewBox="0 0 400 400" fill="none" class="w-full h-full">
            <path d="M450,200 C350,100 250,250 150,150 C50,50 100,300 0,350 L0,400 L450,400 Z" fill="#e0f2fe"></path>
        </svg>
    </div>

    <!-- The Floating White Card -->
    <main class="bg-white rounded-2xl sm:rounded-3xl shadow-[0_20px_60px_-15px_rgba(8,24,68,0.08)] border border-slate-100 p-5 sm:p-8 lg:p-12 transition-all">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            
            <!-- Left Column: Contact Information (Get In Touch) -->
            <div class="lg:col-span-5 space-y-6">
                
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0A1938] tracking-tight">
                        Get In Touch
                    </h2>
                    <!-- Blue underline bar under "Get In" -->
                    <div class="w-9 h-1 bg-[#1e70e0] rounded-full mt-2 mb-3.5"></div>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-sm">
                        Our team is always ready to assist you. Fill the form and we'll get back to you as soon as possible.
                    </p>
                </div>

                <!-- Contact Details Items with Light-Blue Circular Badges -->
                <div class="space-y-4 pt-1">
                    
                    <!-- 1. Call Us -->
                    <div class="flex items-center gap-3.5 group">
                        <div class="w-11 h-11 rounded-full bg-[#eef5fc] text-[#1e70e0] flex items-center justify-center flex-shrink-0 group-hover:bg-[#1e70e0] group-hover:text-white transition-all shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="text-[11px] sm:text-xs font-semibold text-slate-400 block">Call Us</span>
                            <a href="tel:+233302123456" class="text-xs sm:text-sm font-bold text-slate-800 hover:text-[#1e70e0] transition-colors block">
                                +233 302 123 456
                            </a>
                        </div>
                    </div>

                    <!-- 2. Email Us -->
                    <div class="flex items-center gap-3.5 group">
                        <div class="w-11 h-11 rounded-full bg-[#eef5fc] text-[#1e70e0] flex items-center justify-center flex-shrink-0 group-hover:bg-[#1e70e0] group-hover:text-white transition-all shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="text-[11px] sm:text-xs font-semibold text-slate-400 block">Email Us</span>
                            <a href="mailto:info@omnibsic.com" class="text-xs sm:text-sm font-bold text-slate-800 hover:text-[#1e70e0] transition-colors block">
                                info@omnibsic.com
                            </a>
                        </div>
                    </div>

                    <!-- 3. Visit Us -->
                    <div class="flex items-center gap-3.5 group">
                        <div class="w-11 h-11 rounded-full bg-[#eef5fc] text-[#1e70e0] flex items-center justify-center flex-shrink-0 group-hover:bg-[#1e70e0] group-hover:text-white transition-all shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="text-[11px] sm:text-xs font-semibold text-slate-400 block">Visit Us</span>
                            <span class="text-xs sm:text-sm font-bold text-slate-800 block">
                                OmniBSIC Bank Head Office, Accra, Ghana
                            </span>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Right Column: Form Fields Matching Mockup Grid -->
            <div class="lg:col-span-7">
                
                <!-- Alert Feedback Box -->
                <div id="form-feedback" class="<?= $flash ? '' : 'hidden' ?> mb-4 p-3.5 sm:p-4 rounded-xl text-xs sm:text-sm font-medium flex items-start gap-3 transition-all duration-300 <?= ($flash['type'] ?? '') === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' ?>">
                    <?php if ($flash): ?>
                        <?php if ($flash['type'] === 'success'): ?>
                            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?php else: ?>
                            <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?php endif; ?>
                        <div>
                            <p class="font-bold"><?= $flash['type'] === 'success' ? 'Message Sent Successfully!' : 'Submission Notice' ?></p>
                            <p class="text-xs sm:text-sm mt-0.5"><?= htmlspecialchars($flash['message']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Form: Your Name, Your Email, Phone, Topic, Message, Send Message Button -->
                <form id="omni-contact-form" action="submit-contact.php" method="POST" class="space-y-3.5 sm:space-y-4">
                    <?= csrfField() ?>

                    <!-- Row 1: Your Name & Your Email -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        
                        <!-- Your Name -->
                        <div class="relative">
                            <label for="name" class="sr-only">Your Name</label>
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <input type="text" id="name" name="full_name" required placeholder="Your Name" autocomplete="name" class="omni-input">
                        </div>

                        <!-- Your Email -->
                        <div class="relative">
                            <label for="email" class="sr-only">Your Email</label>
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <input type="email" id="email" name="email" required placeholder="Your Email" inputmode="email" autocomplete="email" class="omni-input">
                        </div>

                    </div>

                    <!-- Row 2: Phone & Topic -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        
                        <!-- Phone -->
                        <div class="relative">
                            <label for="phone" class="sr-only">Phone</label>
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <input type="tel" id="phone" name="phone" required placeholder="Phone" inputmode="tel" autocomplete="tel" class="omni-input">
                        </div>

                        <!-- Topic -->
                        <div class="relative">
                            <label for="topic" class="sr-only">Topic</label>
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                            </div>
                            <input type="text" id="topic" name="subject" list="subject-suggestions" required placeholder="Topic" class="omni-input">
                            <datalist id="subject-suggestions">
                                <option value="General Banking Enquiry">
                                <option value="Account Opening & Requirements">
                                <option value="Internet & Mobile Banking Support">
                                <option value="Visa Debit & Credit Card Services">
                                <option value="Personal & SME Loan Inquiries">
                                <option value="Trade & Business Banking">
                                <option value="Customer Feedback or Compliment">
                            </datalist>
                        </div>

                    </div>

                    <!-- Row 3: Type your message... -->
                    <div class="relative">
                        <label for="message" class="sr-only">Message</label>
                        <div class="absolute top-3.5 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                        </div>
                        <textarea id="message" name="message" rows="4" required placeholder="Type your message..." class="omni-textarea"></textarea>
                    </div>

                    <!-- Row 4: Submit Button (Full width navy button with Send Message ->) -->
                    <div>
                        <button type="submit" id="submit-btn" class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-lg font-semibold text-sm sm:text-base text-white bg-[#0A1938] hover:bg-[#071228] active:scale-[0.99] focus:ring-4 focus:ring-blue-900/20 shadow-md hover:shadow-lg transition-all duration-200 min-h-[48px] group">
                            <span id="btn-text">Send Message</span>
                            <svg id="btn-arrow" class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                            <svg id="btn-spinner" class="hidden animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </main>

    <!-- Location: Map Section (OmniBSIC Head Office, Atlantic Tower, Airport City, Accra) -->
    <section id="location-map" class="mt-10 sm:mt-14 bg-white rounded-2xl sm:rounded-3xl shadow-[0_20px_50px_rgba(8,24,68,0.06)] border border-slate-100 overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#1e70e0] mb-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>Head Office Location</span>
                </div>
                <h3 class="text-lg sm:text-2xl font-bold text-[#0A1938]">
                    Find OmniBSIC Bank Head Office
                </h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Plot 16, Atlantic Tower, Airport City, Accra, Ghana &bull; GPS: 5.5974° N, 0.1776° W
                </p>
            </div>
            
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <a href="https://maps.google.com/?q=Atlantic+Tower+Airport+City+Accra" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#0A1938] hover:bg-[#071228] transition-colors shadow-sm whitespace-nowrap">
                    <span>Get Directions</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>
        </div>

        <!-- Google Map Container -->
        <div class="w-full h-72 sm:h-96 relative overflow-hidden bg-slate-100">
            <iframe 
                title="OmniBSIC Bank Head Office Location Map"
                src="https://maps.google.com/maps?q=Atlantic+Tower+Airport+City+Accra+Ghana&t=&z=16&ie=UTF8&iwloc=&output=embed" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                class="absolute inset-0 w-full h-full filter saturate-[0.95] contrast-[1.05]">
            </iframe>
        </div>
    </section>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
