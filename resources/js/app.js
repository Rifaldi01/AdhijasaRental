import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('appSidebar');
    const toggle = document.getElementById('sidebarToggle');

    toggle?.addEventListener('click', () => {
        sidebar?.classList.toggle('sidebar-open');
    });

    document.addEventListener('click', (event) => {
        if (!sidebar || !toggle || window.innerWidth > 760) return;
        if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
            sidebar.classList.remove('sidebar-open');
        }
    });
});
