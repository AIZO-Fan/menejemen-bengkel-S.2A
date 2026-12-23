
/* =========================================
   PUBLIC WEBSITE INTERACTIONS
   Frontend-only JavaScript
   Independent from Laravel routes and backend logic.
========================================= */

document.addEventListener('DOMContentLoaded', () => {

    /* =========================================
       01. MOBILE MENU ELEMENT SELECTION
       Mengambil elemen tombol menu dan navigasi mobile.
    ========================================= */

    const menuButton = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.getElementById('mobile-menu');

    // Menghentikan proses jika elemen menu tidak ditemukan.
    if (!menuButton || !mobileMenu) {
        return;
    }

    /* =========================================
       02. MENU ICON MANAGEMENT
       Mengambil ikon menu terbuka dan tertutup.
    ========================================= */

    const openIcon = menuButton.querySelector('[data-menu-open-icon]');
    const closeIcon = menuButton.querySelector('[data-menu-close-icon]');

    /* =========================================
       03. MOBILE MENU STATE MANAGEMENT
       Mengatur kondisi menu terbuka atau tertutup.
    ========================================= */

    const setMenuState = (isOpen) => {
        mobileMenu.classList.toggle('hidden', !isOpen);

        // Memperbarui status aksesibilitas tombol.
        menuButton.setAttribute('aria-expanded', String(isOpen));

        menuButton.setAttribute(
            'aria-label',
            isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'
        );

        // Mengatur pergantian ikon menu.
        openIcon?.classList.toggle('hidden', isOpen);
        closeIcon?.classList.toggle('hidden', !isOpen);
    };

    /* =========================================
       04. MOBILE MENU TOGGLE EVENT
       Membuka dan menutup menu saat tombol diklik.
    ========================================= */

    menuButton.addEventListener('click', () => {
        setMenuState(menuButton.getAttribute('aria-expanded') !== 'true');
    });

    /* =========================================
       05. NAVIGATION LINK INTERACTION
       Menutup menu setelah pengguna memilih navigasi.
    ========================================= */

    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuState(false));
    });

    /* =========================================
       06. RESPONSIVE MENU BEHAVIOR
       Menutup menu otomatis ketika layar beralih
       ke ukuran desktop (minimal 768px).
    ========================================= */

    window.matchMedia('(min-width: 768px)').addEventListener('change', (event) => {
        if (event.matches) {
            setMenuState(false);
        }
    });

});
