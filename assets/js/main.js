

document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Menu Toggle
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileDrawer = document.getElementById('mobile-drawer') || document.getElementById('mobile-menu');
    const iconBars = document.getElementById('menu-icon-bars');
    const iconClose = document.getElementById('menu-icon-close');

    if (mobileBtn && mobileDrawer) {
        mobileBtn.addEventListener('click', function () {
            const isHidden = mobileDrawer.classList.contains('hidden');
            if (isHidden) {
                mobileDrawer.classList.remove('hidden');
                if (iconBars) iconBars.classList.add('hidden');
                if (iconClose) iconClose.classList.remove('hidden');
                mobileBtn.setAttribute('aria-expanded', 'true');
            } else {
                mobileDrawer.classList.add('hidden');
                if (iconBars) iconBars.classList.remove('hidden');
                if (iconClose) iconClose.classList.add('hidden');
                mobileBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    const contactForm = document.getElementById('omni-contact-form');
    const feedbackBox = document.getElementById('form-feedback');
    const submitBtn = document.getElementById('submit-btn');
    const btnText = document.getElementById('btn-text');
    const btnSpinner = document.getElementById('btn-spinner');
    const btnArrow = document.getElementById('btn-arrow');

    if (contactForm) {
        contactForm.addEventListener('submit', async function (e) {
            const name = document.getElementById('name')?.value.trim();
            const email = document.getElementById('email')?.value.trim();
            const phone = document.getElementById('phone')?.value.trim();
            const topic = document.getElementById('topic')?.value.trim();
            const message = document.getElementById('message')?.value.trim();

            if (!name || !email || !phone || !topic || !message) {
                showFeedback('error', 'Please fill in all required fields (Name, Email, Phone, Topic, and Message) before submitting.');
                e.preventDefault();
                return;
            }

            // Basic email validation regex
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showFeedback('error', 'Please enter a valid email address (e.g., yourname@example.com).');
                e.preventDefault();
                return;
            }

            if (window.fetch && window.FormData) {
                e.preventDefault();

                // set loading state
                setLoading(true);
                hideFeedback();

                const formData = new FormData(contactForm);

                try {
                    const response = await fetch(contactForm.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const result = await response.json();

                    setLoading(false);

                    if (result.success) {
                        showFeedback('success', result.message || 'Thank you! Your message has been sent successfully. An OmniBSIC representative will contact you shortly.');
                        contactForm.reset();
                        
                        // If new CSRF token returned, update it
                        if (result.new_csrf) {
                            const csrfInput = contactForm.querySelector('input[name="csrf_token"]');
                            if (csrfInput) csrfInput.value = result.new_csrf;
                        }

                        // Scroll smoothly to feedback box
                        feedbackBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    } else {
                        showFeedback('error', result.message || 'Failed to submit message. Please try again.');
                    }
                } catch (err) {
                    setLoading(false);
                    console.error('AJAX error:', err);
                    showFeedback('error', 'A network error occurred. Please try again or reach us by phone directly.');
                }
            }
        });
    }

    function setLoading(isLoading) {
        if (!submitBtn) return;
        submitBtn.disabled = isLoading;
        if (isLoading) {
            if (btnText) btnText.textContent = 'Sending Message...';
            if (btnSpinner) btnSpinner.classList.remove('hidden');
            if (btnArrow) btnArrow.classList.add('hidden');
            submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
        } else {
            if (btnText) btnText.textContent = 'Send Message';
            if (btnSpinner) btnSpinner.classList.add('hidden');
            if (btnArrow) btnArrow.classList.remove('hidden');
            submitBtn.classList.remove('opacity-80', 'cursor-not-allowed');
        }
    }

    function showFeedback(type, message) {
        if (!feedbackBox) return;
        feedbackBox.classList.remove('hidden');
        feedbackBox.className = 'mb-5 p-4 rounded-xl text-xs sm:text-sm font-medium flex items-start gap-3 transition-all duration-300 ' + 
            (type === 'success' 
                ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' 
                : 'bg-rose-50 text-rose-800 border border-rose-200');

        const iconSvg = type === 'success'
            ? `<svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`
            : `<svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;

        feedbackBox.innerHTML = `
            ${iconSvg}
            <div>
                <p class="font-bold">${type === 'success' ? 'Message Sent Successfully!' : 'Action Required'}</p>
                <p class="text-xs sm:text-sm mt-0.5">${message}</p>
            </div>
        `;
    }

    function hideFeedback() {
        if (!feedbackBox) return;
        feedbackBox.classList.add('hidden');
        feedbackBox.innerHTML = '';
    }
});
