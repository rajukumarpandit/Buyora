import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // Theme Initialisation
    const initTheme = () => {
        const theme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        updateThemeIcons(theme);
    };

    const updateThemeIcons = (theme) => {
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIcon = document.getElementById('theme-toggle-light-icon');
        if (!darkIcon || !lightIcon) return;
        
        if (theme === 'dark') {
            darkIcon.classList.add('hidden');
            lightIcon.classList.remove('hidden');
        } else {
            darkIcon.classList.remove('hidden');
            lightIcon.classList.add('hidden');
        }
    };

    window.toggleTheme = () => {
        const isDark = document.documentElement.classList.toggle('dark');
        const newTheme = isDark ? 'dark' : 'light';
        localStorage.setItem('theme', newTheme);
        updateThemeIcons(newTheme);
    };

    // Sidebar Toggling
    window.toggleSidebar = () => {
        const sidebar = document.getElementById('sidebar');
        if (!sidebar) return;

        // Desktop toggle: toggle sidebar size classes
        if (window.innerWidth >= 1024) {
            sidebar.classList.toggle('w-64');
            sidebar.classList.toggle('w-20');
            sidebar.classList.toggle('sidebar-collapsed');
            
            // If sidebar is collapsing, collapse all submenus and reset their chevrons
            if (sidebar.classList.contains('sidebar-collapsed')) {
                const submenuLists = document.querySelectorAll('.submenu-list');
                submenuLists.forEach(el => el.classList.add('hidden'));
                const chevrons = document.querySelectorAll('.menu-chevron');
                chevrons.forEach(el => el.classList.remove('rotate-180'));
            }
        } else {
            // Mobile toggle: toggle slide-in
            sidebar.classList.toggle('-translate-x-full');
            sidebar.classList.toggle('translate-x-0');
            
            const overlay = document.getElementById('sidebar-overlay');
            if (overlay) overlay.classList.toggle('hidden');
        }
    };

    // Submenu Toggling
    const submenuToggles = document.querySelectorAll('[data-toggle="submenu"]');
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            
            const sidebar = document.getElementById('sidebar');
            // If sidebar is collapsed on desktop, expand it first when clicking a submenu
            if (sidebar && sidebar.classList.contains('sidebar-collapsed') && window.innerWidth >= 1024) {
                window.toggleSidebar();
            }

            const targetId = toggle.getAttribute('data-target');
            const submenu = document.getElementById(targetId);
            if (!submenu) return;

            // Toggle height/visibility
            submenu.classList.toggle('hidden');
            
            // Toggle chevron rotation
            const chevron = toggle.querySelector('.menu-chevron');
            if (chevron) {
                chevron.classList.toggle('rotate-180');
            }
        });
    });

    // User Profile Dropdown Toggling
    const profileToggle = document.getElementById('user-menu-button');
    const profileDropdown = document.getElementById('user-menu-dropdown');
    
    if (profileToggle && profileDropdown) {
        profileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!profileToggle.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }
        });
    }

    // Initialize theme on load
    initTheme();
});
