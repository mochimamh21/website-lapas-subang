/**
 * Script global website Lapas Kelas IIA Subang.
 */
(function () {
    'use strict';

    // ---------------------------------------------------------------
    // Toggle navigasi seluler
    // ---------------------------------------------------------------
    const navToggle = document.getElementById('navToggle');
    const mobileNav = document.getElementById('mobileNav');

    if (navToggle && mobileNav) {
        navToggle.addEventListener('click', function () {
            const open = mobileNav.classList.toggle('hidden') === false;
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            const icon = navToggle.querySelector('.material-symbols-outlined');
            if (icon) {
                icon.textContent = open ? 'close' : 'menu';
            }
        });
    }

    // ---------------------------------------------------------------
    // Tutup flash message
    // ---------------------------------------------------------------
    document.querySelectorAll('.flash-close').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const item = btn.closest('.flash-item');
            if (item) {
                item.remove();
            }
        });
    });

    // auto-hide flash setelah 6 detik
    document.querySelectorAll('.flash-item').forEach(function (item) {
        setTimeout(function () {
            item.style.transition = 'opacity .3s ease';
            item.style.opacity = '0';
            setTimeout(function () { item.remove(); }, 320);
        }, 6000);
    });

    // ---------------------------------------------------------------
    // Konfirmasi aksi destruktif
    // ---------------------------------------------------------------
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (ev) {
            if (!window.confirm(el.getAttribute('data-confirm'))) {
                ev.preventDefault();
            }
        });
    });

    // ---------------------------------------------------------------
    // Counter karakter textarea/input
    // ---------------------------------------------------------------
    document.querySelectorAll('[data-counter]').forEach(function (input) {
        const target = document.querySelector(input.getAttribute('data-counter'));
        if (!target) {
            return;
        }
        const max = input.getAttribute('maxlength') || 0;
        const update = function () {
            target.textContent = max
                ? input.value.length + ' / ' + max
                : String(input.value.length);
        };
        input.addEventListener('input', update);
        update();
    });

    // ---------------------------------------------------------------
    // Filter kategori sederhana (galeri & berita)
    // ---------------------------------------------------------------
    document.querySelectorAll('[data-filter-group]').forEach(function (group) {
        const scope = document.querySelector(group.getAttribute('data-filter-group'));
        if (!scope) {
            return;
        }
        const items = scope.querySelectorAll('[data-category]');

        group.querySelectorAll('[data-filter]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                group.querySelectorAll('[data-filter]').forEach(function (b) {
                    b.classList.remove('bg-primary-container', 'text-on-primary', 'font-bold');
                    b.classList.add('bg-surface-container-low', 'text-on-surface-variant');
                });
                btn.classList.add('bg-primary-container', 'text-on-primary', 'font-bold');
                btn.classList.remove('bg-surface-container-low', 'text-on-surface-variant');

                const value = btn.getAttribute('data-filter');
                items.forEach(function (item) {
                    const match = value === 'semua' || item.getAttribute('data-category') === value;
                    item.classList.toggle('hidden', !match);
                });
            });
        });
    });

    // ---------------------------------------------------------------
    // Preview gambar sebelum upload
    // ---------------------------------------------------------------
    document.querySelectorAll('[data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            const target = document.querySelector(input.getAttribute('data-preview'));
            if (!target || !input.files || !input.files[0]) {
                return;
            }
            const reader = new FileReader();
            reader.onload = function (ev) {
                target.src = ev.target.result;
                target.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        });
    });

    // ---------------------------------------------------------------
    // Konfirmasi navigasi keluar formulir yang belum disimpan
    // ---------------------------------------------------------------
    document.querySelectorAll('form[data-dirty-check]').forEach(function (form) {
        let dirty = false;
        form.addEventListener('input', function () { dirty = true; });
        form.addEventListener('submit', function () { dirty = false; });
        window.addEventListener('beforeunload', function (ev) {
            if (dirty) {
                ev.preventDefault();
                ev.returnValue = '';
            }
        });
    });
})();
