(() => {
    const root = document.documentElement;
    const savedTheme = localStorage.getItem('theme');

    if (savedTheme === 'dark') {
        root.classList.add('dark-mode');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.querySelector('[data-theme-toggle]');

        if (!toggle) {
            return;
        }

        const label = toggle.querySelector('[data-theme-label]');
        const status = document.querySelector('[data-theme-status]');

        function updateThemeControls() {
            const isDark = root.classList.contains('dark-mode');
            toggle.setAttribute('aria-pressed', String(isDark));
            label.textContent = isDark ? 'Gunakan tema terang' : 'Aktifkan tema gelap';
            status.textContent = isDark ? 'Mode gelap sedang aktif' : 'Mode terang sedang aktif';
        }

        updateThemeControls();

        toggle.addEventListener('click', () => {
            const isDark = !root.classList.contains('dark-mode');
            root.classList.toggle('dark-mode', isDark);
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateThemeControls();
        });
    });
})();
