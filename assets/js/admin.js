/**
 * Script CMS admin.
 */
(function () {
    'use strict';

    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('adminOverlay');
    const toggle  = document.getElementById('adminMenuToggle');
    const closeBtn = document.getElementById('adminSidebarClose');

    function openSidebar() {
        if (!sidebar) return;
        sidebar.classList.remove('hidden');
        sidebar.classList.add('flex');
        if (overlay) overlay.classList.remove('hidden');
    }

    function closeSidebar() {
        if (!sidebar) return;
        sidebar.classList.add('hidden');
        sidebar.classList.remove('flex');
        if (overlay) overlay.classList.add('hidden');
    }

    if (toggle) toggle.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    // ---------------------------------------------------------------
    // Konfirmasi hapus
    // ---------------------------------------------------------------
    document.querySelectorAll('[data-delete]').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            const msg = form.getAttribute('data-delete') || 'Hapus data ini?';
            if (!window.confirm(msg)) {
                ev.preventDefault();
            }
        });
    });

    // ---------------------------------------------------------------
    // Toggle status aktif via AJAX (opsional, fallback ke form)
    // ---------------------------------------------------------------
    document.querySelectorAll('[data-toggle-url]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const url = btn.getAttribute('data-toggle-url');
            btn.disabled = true;
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.ok) {
                        window.location.reload();
                    } else {
                        btn.disabled = false;
                        alert(data.message || 'Gagal mengubah status.');
                    }
                })
                .catch(function () {
                    btn.disabled = false;
                    alert('Terjadi kesalahan jaringan.');
                });
        });
    });

    // ---------------------------------------------------------------
    // Slug otomatis dari judul
    // ---------------------------------------------------------------
    const titleInput = document.querySelector('[data-slug-source]');
    const slugInput  = document.querySelector('[data-slug-target]');
    if (titleInput && slugInput) {
        let touched = slugInput.value.trim() !== '';
        slugInput.addEventListener('input', function () { touched = true; });
        titleInput.addEventListener('input', function () {
            if (touched) return;
            slugInput.value = titleInput.value
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        });
    }

    // ---------------------------------------------------------------
    // Pilih semua permission
    // ---------------------------------------------------------------
    const checkAll = document.getElementById('checkAll');
    if (checkAll) {
        checkAll.addEventListener('change', function () {
            document.querySelectorAll('.perm-check:not([disabled])').forEach(function (cb) {
                cb.checked = checkAll.checked;
            });
        });
        const boxes = document.querySelectorAll('.perm-check:not([disabled])');
        const syncCheckAll = function () {
            const total = boxes.length;
            const checked = document.querySelectorAll('.perm-check:not([disabled]):checked').length;
            checkAll.checked = total > 0 && total === checked;
            checkAll.indeterminate = checked > 0 && checked < total;
        };
        boxes.forEach(function (cb) {
            cb.addEventListener('change', syncCheckAll);
        });
        syncCheckAll();
    }

    // ---------------------------------------------------------------
    // Bulk action: checkbox, counter, tombol terapkan
    // ---------------------------------------------------------------
    function initBulk(opts) {
        const form = document.getElementById(opts.form);
        if (!form) return;

        const checkAll = document.getElementById(opts.checkAll);
        const counter  = document.getElementById(opts.counter);
        const applyBtn = document.getElementById(opts.apply);
        const rows     = () => Array.from(form.querySelectorAll(opts.row));
        const action   = opts.action ? document.getElementById(opts.action) : null;

        function sync() {
            const all = rows();
            const checked = all.filter((c) => c.checked);

            if (counter) counter.textContent = checked.length;

            if (applyBtn) {
                const needAction = action ? action.value !== '' : true;
                applyBtn.disabled = checked.length === 0 || !needAction;
            }

            if (checkAll) {
                checkAll.checked = all.length > 0 && checked.length === all.length;
                checkAll.indeterminate = checked.length > 0 && checked.length < all.length;
            }
        }

        if (checkAll) {
            checkAll.addEventListener('change', function () {
                rows().forEach((c) => { c.checked = checkAll.checked; });
                sync();
            });
        }

        form.querySelectorAll(opts.row).forEach(function (cb) {
            cb.addEventListener('change', sync);
        });

        if (action) action.addEventListener('change', sync);

        // konfirmasi untuk aksi hapus
        form.addEventListener('submit', function (ev) {
            // pastikan penanda bulk selalu benar, walau ada input `aksi` lain
            // yang ikut terkirim (mis. sisa <form> bersarang pada HTML lama)
            var aksiInput = form.querySelector('input[name="aksi"]');
            if (aksiInput) {
                aksiInput.value = 'bulk';
            }

            var val = action ? action.value : '';
            if (!val) {
                ev.preventDefault();
                window.alert('Pilih aksi yang ingin diterapkan terlebih dahulu.');
                return;
            }

            if (val === 'hapus') {
                const n = rows().filter((c) => c.checked).length;
                if (!window.confirm('Hapus ' + n + ' item terpilih? Tindakan ini tidak dapat dibatalkan.')) {
                    ev.preventDefault();
                    return;
                }
            }
        });

        sync();
    }

    initBulk({
        form: 'formBulkBerita',
        checkAll: 'checkAllBerita',
        row: '.checkRowBerita',
        counter: 'bulkCountBerita',
        apply: 'bulkApplyBerita',
        action: 'bulkActionBerita',
    });

    initBulk({
        form: 'formBulkGaleri',
        checkAll: 'checkAllGaleri',
        row: '.checkRowGaleri',
        counter: 'bulkCountGaleri',
        apply: 'bulkApplyGaleri',
        action: 'bulkActionGaleri',
    });

    // ---------------------------------------------------------------
    // Hapus satu baris dari dalam form bulk
    // (tombol data-row-delete, dikirim sebagai form POST terpisah)
    // ---------------------------------------------------------------
    document.querySelectorAll('[data-row-delete]').forEach(function (btn) {
        btn.addEventListener('click', function (ev) {
            // cegah handler [data-confirm] global ikut memunculkan dialog kedua
            ev.preventDefault();
            ev.stopPropagation();

            var url = btn.getAttribute('data-row-delete');
            var msg = btn.getAttribute('data-row-confirm')
                || btn.getAttribute('data-confirm')
                || 'Hapus data ini?';

            if (!window.confirm(msg)) {
                return;
            }

            var form = document.createElement('form');
            form.method = 'post';
            form.action = url;
            form.style.display = 'none';

            // token CSRF diambil dari form bulk terdekat
            var scope = btn.closest('form') || document;
            var tokenInput = scope.querySelector('input[name="_token"]');
            var token = tokenInput ? tokenInput.value : '';

            var fields = { aksi: 'hapus', _token: token };

            // kirim id eksplisit agar tidak bergantung pada query string
            var idMatch = /[?&]id=(\d+)/.exec(url || '');
            if (idMatch) {
                fields.id = idMatch[1];
            }

            Object.keys(fields).forEach(function (key) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = fields[key];
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        });
    });

    // ---------------------------------------------------------------
    // Konfirmasi form belum disimpan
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
