/* College Lost & Found — minimal UI helpers */
(function () {
    'use strict';

    document.documentElement.dataset.js = 'ready';

    // Mobile navbar toggle
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('primary-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    // Simple tab switcher for admin sections
    document.querySelectorAll('[data-tabs]').forEach(function (wrap) {
        var buttons = wrap.querySelectorAll('[data-tab]');
        var panels = wrap.querySelectorAll('[data-panel]');
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = btn.getAttribute('data-tab');
                buttons.forEach(function (b) {
                    b.classList.toggle('active', b === btn);
                });
                panels.forEach(function (panel) {
                    panel.classList.toggle('active', panel.getAttribute('data-panel') === target);
                });
            });
        });
    });

    // Preview-only admin action buttons
    document.querySelectorAll('[data-demo-action]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            alert('Preview only — moderation actions are not connected yet.');
        });
    });

    // Preview-only forms: show a notice instead of submitting
    document.querySelectorAll('[data-demo-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            var message = form.querySelector('.form-message');
            if (message) {
                message.textContent = 'UI preview only — backend processing is not connected yet.';
            }
        });
    });
})();
