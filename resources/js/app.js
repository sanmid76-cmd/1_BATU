// KADIN Kota Batu - Frontend & Interactive Financial Dashboard Scripts
document.addEventListener('DOMContentLoaded', () => {
    // Mobile menu toggle
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
            const isOpen = !mobileMenu.classList.toggle('hidden');
            mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // Sidebar toggle for internal portal
    const sidebarBtn = document.getElementById('sidebar-toggle-btn');
    const sidebar = document.getElementById('portal-sidebar');
    const sidebarBackdrop = document.getElementById('sidebar-backdrop');
    if (sidebarBtn && sidebar) {
        const toggleSidebar = () => {
            const isOpen = sidebar.classList.toggle('-translate-x-full') === false;
            sidebarBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (sidebarBackdrop) sidebarBackdrop.classList.toggle('hidden', !isOpen);
        };
        sidebarBtn.addEventListener('click', toggleSidebar);
        if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', toggleSidebar);
    }
});
