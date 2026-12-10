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
