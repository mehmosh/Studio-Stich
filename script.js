/**
 * Studio Stitched — Vanilla JavaScript Interactions
 * Mobile nav, search bar toggle, quantity controls, gallery lightbox,
 * form & password validation, newsletter interaction, and flash dismissal.
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Navigation Drawer
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileNavDrawer = document.getElementById('mobileNavDrawer');
    if (mobileMenuBtn && mobileNavDrawer) {
        mobileMenuBtn.addEventListener('click', () => {
            const isOpen = !mobileNavDrawer.hasAttribute('hidden');
            if (isOpen) {
                mobileNavDrawer.setAttribute('hidden', '');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
            } else {
                mobileNavDrawer.removeAttribute('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', 'true');
            }
        });
    }

    // 2. Collapsible Header Search Bar
    const searchToggleBtn = document.getElementById('searchToggleBtn');
    const headerSearchBar = document.getElementById('headerSearchBar');
    if (searchToggleBtn && headerSearchBar) {
        searchToggleBtn.addEventListener('click', () => {
            const isOpen = !headerSearchBar.hasAttribute('hidden');
            if (isOpen) {
                headerSearchBar.setAttribute('hidden', '');
                searchToggleBtn.setAttribute('aria-expanded', 'false');
            } else {
                headerSearchBar.removeAttribute('hidden');
                searchToggleBtn.setAttribute('aria-expanded', 'true');
                const input = headerSearchBar.querySelector('input[type="search"]');
                if (input) input.focus();
            }
        });
    }

    // 3. Dismissible Flash Notifications
    document.querySelectorAll('.alert-close').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alertBox = btn.closest('.alert');
            if (alertBox) alertBox.remove();
        });
    });

    // 4. Quantity Stepper Controls (Product detail & Cart)
    document.querySelectorAll('[data-qty-control]').forEach((wrap) => {
        const input = wrap.querySelector('.qty-input');
        const decBtn = wrap.querySelector('[data-qty-dec]');
        const incBtn = wrap.querySelector('[data-qty-inc]');
        if (!input) return;

        const min = parseInt(input.getAttribute('min') || '1', 10);
        const max = parseInt(input.getAttribute('max') || '99', 10);

        if (decBtn) {
            decBtn.addEventListener('click', () => {
                const current = parseInt(input.value || '1', 10);
                input.value = Math.max(min, current - 1);
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }

        if (incBtn) {
            incBtn.addEventListener('click', () => {
                const current = parseInt(input.value || '1', 10);
                input.value = Math.min(max, current + 1);
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }

        input.addEventListener('change', () => {
            let val = parseInt(input.value || '1', 10);
            if (Number.isNaN(val) || val < min) val = min;
            if (val > max) val = max;
            input.value = val;

            // Optional auto-submit on cart page
            if (wrap.dataset.autoSubmit === 'true') {
                const form = wrap.closest('form');
                if (form) form.submit();
            }
        });
    });

    // 5. Gallery Lightbox
    const lightbox = document.getElementById('galleryLightbox');
    if (lightbox) {
        const lbImg = document.getElementById('lightboxImg');
        const lbTitle = document.getElementById('lightboxTitle');
        const lbDate = document.getElementById('lightboxDate');
        const lbDesc = document.getElementById('lightboxDesc');
        const lbClose = document.getElementById('lightboxClose');

        const openLightbox = (trigger) => {
            lbImg.src = trigger.dataset.img || '';
            lbImg.alt = trigger.dataset.title || 'Crochet gallery piece';
            lbTitle.textContent = trigger.dataset.title || '';
            lbDate.textContent = trigger.dataset.date || '';
            lbDesc.textContent = trigger.dataset.desc || '';
            lightbox.removeAttribute('hidden');
            document.body.style.overflow = 'hidden';
        };

        const closeLightbox = () => {
            lightbox.setAttribute('hidden', '');
            document.body.style.overflow = '';
        };

        document.querySelectorAll('[data-lightbox-trigger]').forEach((btn) => {
            btn.addEventListener('click', () => openLightbox(btn));
        });

        if (lbClose) lbClose.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !lightbox.hasAttribute('hidden')) {
                closeLightbox();
            }
        });
    }

    // 6. Registration Password Confirmation Validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        const pwd = registerForm.querySelector('#password');
        const confirmPwd = registerForm.querySelector('#confirm_password');
        const errSpan = document.getElementById('confirmPasswordError');

        const validatePasswords = () => {
            if (!pwd || !confirmPwd || !errSpan) return true;
            if (confirmPwd.value !== '' && pwd.value !== confirmPwd.value) {
                errSpan.textContent = 'Passwords do not match.';
                confirmPwd.setCustomValidity('Passwords do not match.');
                return false;
            }
            errSpan.textContent = '';
            confirmPwd.setCustomValidity('');
            return true;
        };

        if (pwd && confirmPwd) {
            pwd.addEventListener('input', validatePasswords);
            confirmPwd.addEventListener('input', validatePasswords);
            registerForm.addEventListener('submit', (e) => {
                if (!validatePasswords()) {
                    e.preventDefault();
                }
            });
        }
    }

    // 7. Contact & Checkout Form Client-Side Validation Feedback
    document.querySelectorAll('form[data-validate-form]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            let valid = true;
            form.querySelectorAll('[required]').forEach((field) => {
                const group = field.closest('.form-group');
                let err = group ? group.querySelector('.field-error.js-err') : null;
                if (!field.value.trim() || !field.checkValidity()) {
                    valid = false;
                    if (group && !err) {
                        err = document.createElement('span');
                        err.className = 'field-error js-err';
                        group.appendChild(err);
                    }
                    if (err) {
                        err.textContent = field.validationMessage || 'Please complete this field.';
                    }
                } else if (err) {
                    err.remove();
                }
            });
            if (!valid) e.preventDefault();
        });
    });

    // 8. Newsletter Demo Interaction
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const emailInput = newsletterForm.querySelector('input[type="email"]');
            const msgEl = document.getElementById('newsletterMsg');
            if (!emailInput || !msgEl) return;

            if (!emailInput.value.trim() || !emailInput.checkValidity()) {
                msgEl.textContent = 'Please enter a valid email address.';
                return;
            }
            msgEl.textContent = `Thank you! ${emailInput.value.trim()} is on our handmade drop list.`;
            emailInput.value = '';
        });
    }
});
