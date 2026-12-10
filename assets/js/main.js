/**
 * Luxury Stone & Marble — Stage 1 JavaScript.
 * - Bootstrap handles the hamburger menu and tooltips (guarded below).
 * - GSAP hero entrance runs only when GSAP loaded AND the user has
 *   not asked for reduced motion AND the hero elements exist.
 * - No errors if GSAP / Bootstrap are absent (e.g. offline).
 */
(function () {
    'use strict';

    var prefersReducedMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.addEventListener('DOMContentLoaded', function () {
        // Bootstrap tooltips (floating buttons), if Bootstrap is present.
        if (window.bootstrap && typeof window.bootstrap.Tooltip === 'function') {
            var triggers = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            triggers.forEach(function (el) {
                new window.bootstrap.Tooltip(el);
            });
        }

        // GSAP hero entrance — subtle, and skipped for reduced motion.
        if (!prefersReducedMotion && window.gsap) {
            var heroTitle = document.querySelector('.hero-title');
            var heroDesc = document.querySelector('.hero-description');
            var heroActions = document.querySelector('.hero-actions');
            if (heroTitle || heroDesc || heroActions) {
                window.gsap.from('.hero-title, .hero-description, .hero-actions, .hero-badge', {
                    y: 24,
                    opacity: 0,
                    duration: 0.9,
                    stagger: 0.12,
                    ease: 'power2.out',
                    clearProps: 'all'
                });
            }
        }
    });
})();

/**
 * Stage 2 additions — appended, Stage 1 code above is untouched.
 * - Scroll reveal (.reveal -> .revealed) via IntersectionObserver.
 * - Animated stat counters (data-count), skipped for reduced motion.
 * - Gallery lightbox: collects [data-lightbox] on the page, opens the
 *   shared #gallery-lightbox modal, with Prev / Next.
 * - Subtle hero parallax on scroll (translate only, guarded).
 * Everything is guarded: no errors if GSAP / Bootstrap / elements absent.
 */
(function () {
    'use strict';

    var prefersReducedMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.addEventListener('DOMContentLoaded', function () {
        /* --- Scroll reveal --- */
        var revealEls = document.querySelectorAll('.reveal');
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            revealEls.forEach(function (el) { el.classList.add('revealed'); });
        } else {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            revealEls.forEach(function (el) { observer.observe(el); });
        }

        /* --- Stat counters --- */
        var counters = document.querySelectorAll('.stat-number[data-count]');
        counters.forEach(function (el) {
            var target = parseInt(el.getAttribute('data-count'), 10) || 0;
            if (prefersReducedMotion || target === 0) {
                el.textContent = String(target);
                return;
            }
            var start = null;
            var duration = 1200;
            var step = function (timestamp) {
                if (!start) { start = timestamp; }
                var progress = Math.min((timestamp - start) / duration, 1);
                el.textContent = String(Math.round(target * progress));
                if (progress < 1) { window.requestAnimationFrame(step); }
            };
            window.requestAnimationFrame(step);
        });

        /* --- Gallery lightbox --- */
        var lightboxItems = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox]'));
        var lightboxModal = document.getElementById('gallery-lightbox');
        var lightboxImage = document.getElementById('lightbox-image');
        var lightboxLabel = document.getElementById('gallery-lightbox-label');
        var currentIndex = 0;
        var showLightbox = function (index) {
            if (!lightboxItems.length || !lightboxImage) { return; }
            currentIndex = (index + lightboxItems.length) % lightboxItems.length;
            var item = lightboxItems[currentIndex];
            lightboxImage.src = item.getAttribute('data-src') || '';
            lightboxImage.alt = item.getAttribute('data-caption') || '';
            if (lightboxLabel) { lightboxLabel.textContent = item.getAttribute('data-caption') || ''; }
        };
        lightboxItems.forEach(function (item, index) {
            item.addEventListener('click', function (event) {
                event.preventDefault();
                showLightbox(index);
                if (lightboxModal && window.bootstrap && window.bootstrap.Modal) {
                    var modal = window.bootstrap.Modal.getOrCreateInstance(lightboxModal);
                    modal.show();
                }
            });
        });
        var prevBtn = document.getElementById('lightbox-prev');
        var nextBtn = document.getElementById('lightbox-next');
        if (prevBtn) { prevBtn.addEventListener('click', function () { showLightbox(currentIndex - 1); }); }
        if (nextBtn) { nextBtn.addEventListener('click', function () { showLightbox(currentIndex + 1); }); }

        /* --- Hero parallax (subtle, desktop only, no reduced motion) --- */
        if (!prefersReducedMotion) {
            var hero = document.querySelector('.hero');
            var marble = document.querySelector('.hero-marble');
            if (hero && marble) {
                var ticking = false;
                window.addEventListener('scroll', function () {
                    if (ticking) { return; }
                    ticking = true;
                    window.requestAnimationFrame(function () {
                        var y = window.scrollY || 0;
                        if (y < window.innerHeight) {
                            marble.style.transform = 'translateY(' + (y * 0.12) + 'px)';
                        }
                        ticking = false;
                    });
                }, { passive: true });
            }
        }
    });
})();

/**
 * Stage 3 additions — quotation form (AJAX with normal-POST fallback).
 * Client-side checks are UX only; quote-submit.php validates everything.
 * - Pre-selects the service when a quote button carries data-service-id.
 * - Submits via fetch, shows JSON success/errors in #quote-alert.
 * - On network failure the form falls back to a normal POST submit.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('quote-form');
        var modal = document.getElementById('quote-modal');
        var select = document.getElementById('quote-service');

        // Pre-select service from the button that opened the modal.
        if (modal && select && window.bootstrap) {
            modal.addEventListener('show.bs.modal', function (event) {
                var trigger = event && event.relatedTarget;
                var serviceId = trigger && trigger.getAttribute ? trigger.getAttribute('data-service-id') : null;
                if (serviceId) { select.value = serviceId; }
            });
        }

        if (!form) { return; }

        var alertBox = document.getElementById('quote-alert');
        var submitBtn = document.getElementById('quote-submit-btn');

        var showAlert = function (kind, text) {
            if (!alertBox) { return; }
            alertBox.className = 'alert alert-' + kind;
            alertBox.textContent = text;
            alertBox.classList.remove('d-none');
        };
        var clearFieldErrors = function () {
            form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
            form.querySelectorAll('.invalid-feedback.d-block').forEach(function (el) { el.remove(); });
        };

        form.addEventListener('submit', function (event) {
            // Basic client-side check only; server is authoritative.
            if (!form.checkValidity()) { return; } // let the browser show native hints
            if (!window.fetch) { return; } // no JS fetch: normal POST fallback
            event.preventDefault();
            clearFieldErrors();
            if (submitBtn) { submitBtn.disabled = true; }
            fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: new FormData(form)
            }).then(function (res) { return res.json(); }).then(function (data) {
                if (submitBtn) { submitBtn.disabled = false; }
                if (data && data.success) {
                    showAlert('success', data.message || '');
                    form.reset();
                    return;
                }
                var errors = (data && data.errors) || {};
                var first = Object.keys(errors).map(function (k) { return errors[k]; }).join(' ');
                showAlert('danger', first || 'Error');
                Object.keys(errors).forEach(function (field) {
                    var input = form.querySelector('[name="' + field + '"]');
                    if (input) {
                        input.classList.add('is-invalid');
                        var fb = document.createElement('div');
                        fb.className = 'invalid-feedback d-block';
                        fb.textContent = errors[field];
                        input.after(fb);
                    }
                });
            }).catch(function () {
                // Network/JSON failure: fall back to a normal POST submit.
                if (submitBtn) { submitBtn.disabled = false; }
                form.submit();
            });
        });
    });
})();
