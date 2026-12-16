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
        /* "View Details" buttons on gallery cards open the same lightbox. */
        document.querySelectorAll('[data-lightbox-btn]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var idx = parseInt(btn.getAttribute('data-lightbox-btn'), 10) || 0;
                var anchor = lightboxItems[idx];
                if (anchor) { anchor.click(); }
            });
        });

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

/**
 * Project Update — Phases 7 + 16.
 * - Testimonial slider: one card, autoplay every 20s, prev/next, dots,
 *   pause on hover/focus, keyboard arrows, GSAP fade when available.
 * - GSAP ScrollTrigger reveals for service/project/gallery cards.
 * - Active navbar link while scrolling the homepage sections.
 * All guarded: works with no GSAP, no slider, and reduced motion.
 */
(function () {
    'use strict';

    var prefersReducedMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.addEventListener('DOMContentLoaded', function () {
        /* --- Testimonial slider --- */
        var slider = document.getElementById('testimonial-slider');
        if (slider) {
            var slides = Array.prototype.slice.call(slider.querySelectorAll('.testimonial-slide'));
            var dots = Array.prototype.slice.call(slider.querySelectorAll('.testimonial-dot'));
            var prevBtn = document.getElementById('testimonial-prev');
            var nextBtn = document.getElementById('testimonial-next');
            var current = 0;
            var timer = null;
            var delay = parseInt(slider.getAttribute('data-autoplay'), 10) || 20000;
            var paused = false;

            var show = function (index) {
                if (!slides.length) { return; }
                current = (index + slides.length) % slides.length;
                slides.forEach(function (slide, i) {
                    var active = i === current;
                    slide.classList.toggle('is-active', active);
                    slide.hidden = !active;
                    slide.setAttribute('aria-hidden', active ? 'false' : 'true');
                });
                dots.forEach(function (dot, i) {
                    dot.classList.toggle('is-active', i === current);
                    dot.setAttribute('aria-selected', i === current ? 'true' : 'false');
                });
                if (!prefersReducedMotion && window.gsap) {
                    window.gsap.fromTo(slides[current], { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.5, ease: 'power2.out', clearProps: 'all' });
                }
            };
            var start = function () {
                stop();
                if (slides.length > 1 && !prefersReducedMotion) {
                    timer = window.setInterval(function () { if (!paused) { show(current + 1); } }, delay);
                }
            };
            var stop = function () { if (timer) { window.clearInterval(timer); timer = null; } };
            if (prevBtn) { prevBtn.addEventListener('click', function () { show(current - 1); start(); }); }
            if (nextBtn) { nextBtn.addEventListener('click', function () { show(current + 1); start(); }); }
            dots.forEach(function (dot, i) {
                dot.addEventListener('click', function () { show(i); start(); });
            });
            slider.addEventListener('mouseenter', function () { paused = true; });
            slider.addEventListener('mouseleave', function () { paused = false; });
            slider.addEventListener('focusin', function () { paused = true; });
            slider.addEventListener('focusout', function () { paused = false; });
            slider.addEventListener('keydown', function (event) {
                if (event.key === 'ArrowLeft') { event.preventDefault(); show(current - 1); start(); }
                if (event.key === 'ArrowRight') { event.preventDefault(); show(current + 1); start(); }
            });
            start();
        }

        /* --- GSAP ScrollTrigger: staggered card reveals (only where useful) --- */
        if (!prefersReducedMotion && window.gsap && window.ScrollTrigger) {
            window.gsap.registerPlugin(window.ScrollTrigger);
            var groups = ['.uni-card'];
            groups.forEach(function (selector) {
                var els = document.querySelectorAll(selector);
                if (!els.length) { return; }
                window.gsap.from(els, {
                    y: 28, opacity: 0, duration: 0.7, stagger: 0.08, ease: 'power2.out',
                    clearProps: 'all',
                    scrollTrigger: { trigger: els[0].closest('section'), start: 'top 85%' }
                });
            });
        }

        /* --- Navbar dropdowns: close on Escape (Bootstrap also handles
           outside clicks; this keeps keyboard users covered) --- */
        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') { return; }
            document.querySelectorAll('.site-navbar .dropdown-menu.show').forEach(function (menu) {
                var toggle = menu.previousElementSibling;
                if (toggle && window.bootstrap && window.bootstrap.Dropdown) {
                    var instance = window.bootstrap.Dropdown.getInstance(toggle);
                    if (instance) { instance.hide(); }
                }
            });
        });

        /* --- Active navbar link on scroll (homepage sections) --- */
        var navLinks = document.querySelectorAll('.site-navbar .nav-link[href^="#"], .site-navbar .nav-link[href^="index.php#"]');
        var sections = [];
        navLinks.forEach(function (link) {
            var hash = link.getAttribute('href').split('#')[1];
            var sec = hash && document.getElementById(hash);
            if (sec) { sections.push({ link: link, section: sec }); }
        });
        if (sections.length && 'IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) { return; }
                    sections.forEach(function (item) {
                        item.link.classList.toggle('active', item.section === entry.target);
                    });
                });
            }, { rootMargin: '-40% 0px -55% 0px' });
            sections.forEach(function (item) { observer.observe(item.section); });
        }
    });
})();

/**
 * Client update — JavaScript form validation (quote form).
 * Progressive enhancement only: inline AR/EN errors before submit;
 * server-side validation + CSRF in quote-submit.php remain authoritative.
 * Runs in capture phase so an invalid form never reaches the AJAX handler.
 */
(function () {
    'use strict';
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('quote-form');
        if (!form) { return; }
        var ar = (document.documentElement.lang || '').indexOf('ar') === 0;
        var msg = ar ? {
            required: 'هذا الحقل مطلوب.', name: 'الاسم مطلوب (3–100 حرف).',
            phone: 'يرجى إدخال رقم جوال صحيح (9–15 رقمًا).', city: 'المدينة مطلوبة (2–100 حرف).',
            service: 'يرجى اختيار خدمة.', details: 'تفاصيل المشروع مطلوبة (10–2000 حرف).'
        } : {
            required: 'This field is required.', name: 'Full name is required (3–100 characters).',
            phone: 'Please enter a valid phone number (9–15 digits).', city: 'City is required (2–100 characters).',
            service: 'Please choose a service.', details: 'Project details are required (10–2000 characters).'
        };
        function setError(input, text) {
            input.classList.add('is-invalid');
            input.setAttribute('aria-invalid', 'true');
            var fb = document.createElement('div');
            fb.className = 'invalid-feedback d-block js-validation-error';
            fb.textContent = text;
            input.after(fb);
        }
        function clearErrors() {
            form.querySelectorAll('.js-validation-error').forEach(function (el) { el.remove(); });
            form.querySelectorAll('[aria-invalid="true"]').forEach(function (el) {
                el.classList.remove('is-invalid'); el.removeAttribute('aria-invalid');
            });
        }
        function validate() {
            clearErrors();
            var ok = true, first = null;
            function check(name, valid, text) {
                var input = form.querySelector('[name="' + name + '"]');
                if (input && !valid) { setError(input, text); ok = false; if (!first) { first = input; } }
            }
            var val = function (name) {
                var el = form.querySelector('[name="' + name + '"]');
                return el ? el.value.trim() : '';
            };
            var name = val('full_name'), phone = val('phone'), city = val('city'),
                service = val('service_id'), details = val('project_details');
            var digits = phone.replace(/[^0-9]/g, '');
            check('full_name', name.length >= 3 && name.length <= 100, msg.name);
            check('phone', /^[+0-9][0-9\s-]*$/.test(phone) && digits.length >= 9 && digits.length <= 15, msg.phone);
            check('city', city.length >= 2 && city.length <= 100, msg.city);
            check('service_id', service !== '', msg.service);
            check('project_details', details.length >= 10 && details.length <= 2000, msg.details);
            if (first) { first.focus(); }
            return ok;
        }
        form.addEventListener('submit', function (event) {
            if (!validate()) { event.preventDefault(); event.stopImmediatePropagation(); }
        }, true);
        form.addEventListener('input', function (event) {
            var t = event.target;
            if (t && t.classList) {
                t.classList.remove('is-invalid'); t.removeAttribute('aria-invalid');
                var fb = t.nextElementSibling;
                if (fb && fb.classList.contains('js-validation-error')) { fb.remove(); }
            }
        });
    });
})();
