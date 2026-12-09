/**
 * Menu hamburger untuk layar <= 930px.
 * Tombol membuka panel menu dari kanan. Menu tertutup lewat tombol X, tombol Esc,
 * klik di luar panel, klik salah satu link, atau saat layar diperlebar ke ukuran desktop.
 */
(() => {
    const header = document.querySelector('.site-header');
    const toggle = header?.querySelector('.site-header__toggle');
    const menu = header?.querySelector('.site-header__menu');
    const backdrop = header?.querySelector('.site-header__backdrop');

    if (!header || !toggle || !menu) {
        return;
    }

    const mobileQuery = window.matchMedia('(max-width: 930px)');

    function setOpen(open) {
        header.classList.toggle('is-open', open);
        document.documentElement.classList.toggle('menu-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');

        if (open) {
            // Fokus ke link pertama agar pengguna keyboard langsung bisa bernavigasi.
            menu.querySelector('a, summary')?.focus({ preventScroll: true });
        }
    }

    function close({ returnFocus = false } = {}) {
        if (!header.classList.contains('is-open')) {
            return;
        }

        setOpen(false);

        if (returnFocus) {
            toggle.focus();
        }
    }

    toggle.addEventListener('click', () => setOpen(!header.classList.contains('is-open')));
    backdrop?.addEventListener('click', () => close());

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            close({ returnFocus: true });
        }
    });

    // Klik link di dalam menu (termasuk link ke #kontak atau #katalog-...) menutup panel.
    menu.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            close();
        }
    });

    // Tutup panel jika layar diperlebar ke ukuran desktop.
    mobileQuery.addEventListener('change', (event) => {
        if (!event.matches) {
            close();
        }
    });
})();