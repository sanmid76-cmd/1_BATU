// KADIN Kota Batu - Frontend & Interactive Financial Dashboard Scripts
document.addEventListener('DOMContentLoaded', () => {
    // Mobile menu toggle
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Sidebar toggle for internal portal
    const sidebarBtn = document.getElementById('sidebar-toggle-btn');
    const sidebar = document.getElementById('portal-sidebar');
    const sidebarBackdrop = document.getElementById('sidebar-backdrop');
    if (sidebarBtn && sidebar) {
        const toggleSidebar = () => {
            sidebar.classList.toggle('-translate-x-full');
            if (sidebarBackdrop) sidebarBackdrop.classList.toggle('hidden');
        };
        sidebarBtn.addEventListener('click', toggleSidebar);
        if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', toggleSidebar);
    }
});
