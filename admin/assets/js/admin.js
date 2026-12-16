/**
 * Admin panel JS (Stage 4).
 * - Mobile sidebar toggle.
 * - Delete confirmations (forms with data-confirm).
 * - Image preview on file inputs (inputs with data-preview-target).
 */
(function () {
    'use strict';

    var menuBtn = document.getElementById('adminMenuBtn');
    var sidebar = document.getElementById('adminSidebar');
    if (menuBtn && sidebar) {
        menuBtn.addEventListener('click', function () {
            var open = sidebar.classList.toggle('open');
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function (event) {
            if (sidebar.classList.contains('open')
                && !sidebar.contains(event.target)
                && event.target !== menuBtn
                && !menuBtn.contains(event.target)) {
                sidebar.classList.remove('open');
                menuBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('input[type="file"][data-preview-target]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.querySelector(input.getAttribute('data-preview-target'));
            if (!target || !input.files || !input.files[0]) {
                return;
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                target.src = e.target.result;
                target.style.display = '';
            };
            reader.readAsDataURL(input.files[0]);
        });
    });
})();

/**
 * Client update — admin form validation (progressive enhancement).
 * Checks required fields, maxlength, email/url/number types and file
 * size/type inline before submit. Server validation + CSRF unchanged.
 */
(function () {
    'use strict';
    document.querySelectorAll('form[novalidate]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var ok = true, first = null;
            form.querySelectorAll('.js-validation-error').forEach(function (el) { el.remove(); });
            form.querySelectorAll('input, textarea, select').forEach(function (input) {
                if (input.type === 'hidden' || input.disabled) { return; }
                var error = '';
                var value = (input.value || '').trim();
                if (input.hasAttribute('required') && value === '') { error = 'This field is required.'; }
                if (!error && input.maxLength > 0 && value.length > input.maxLength) {
                    error = 'Must be ' + input.maxLength + ' characters or less.';
                }
                if (!error && value !== '' && input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                    error = 'Please enter a valid email address.';
                }
                if (!error && value !== '' && input.type === 'url') {
                    try { new URL(value); } catch (e) { error = 'Please enter a full URL starting with https://'; }
                }
                if (!error && input.type === 'file' && input.files && input.files[0]) {
                    var file = input.files[0];
                    if (file.size > 2 * 1024 * 1024) { error = 'Image must be 2 MB or smaller.'; }
                    else if (['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) === -1) {
                        error = 'Only JPG, PNG or WebP images are allowed.';
                    }
                }
                input.classList.toggle('is-invalid', !!error);
                if (error) {
                    ok = false; if (!first) { first = input; }
                    var fb = document.createElement('div');
                    fb.className = 'invalid-feedback d-block js-validation-error';
                    fb.textContent = error;
                    input.after(fb);
                }
            });
            if (!ok) { event.preventDefault(); if (first) { first.focus(); } }
        });
    });
})();
