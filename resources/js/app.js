import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('appSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');
    const mobileQuery = window.matchMedia('(max-width: 760px)');

    const setSidebar = (open) => {
        if (!sidebar || !toggle) return;
        sidebar.classList.toggle('sidebar-open', open);
        backdrop?.classList.toggle('is-visible', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        document.body.classList.toggle('sidebar-visible', open && mobileQuery.matches);
    };

    toggle?.addEventListener('click', () => setSidebar(!sidebar?.classList.contains('sidebar-open')));
    backdrop?.addEventListener('click', () => setSidebar(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setSidebar(false);
    });
    sidebar?.querySelectorAll('a:not(.is-disabled)').forEach((link) => {
        link.addEventListener('click', () => {
            if (mobileQuery.matches) setSidebar(false);
        });
    });
    mobileQuery.addEventListener('change', (event) => {
        if (!event.matches) setSidebar(false);
    });
});
