(() => {
    const key = 'txnd-site-theme';
    const root = document.documentElement;
    const system = window.matchMedia('(prefers-color-scheme: dark)');
    const readPreference = () => {
        try {
            const value = localStorage.getItem(key);
            return value === 'dark' || value === 'light' ? value : null;
        } catch {
            return null;
        }
    };

    let preference = readPreference();
    const render = () => {
        const theme = preference || (system.matches ? 'dark' : 'light');
        root.dataset.siteTheme = theme;
        const meta = document.querySelector('meta[name="theme-color"]');
        if (meta) meta.content = theme === 'dark' ? '#172331' : '#fafdff';
        document.querySelectorAll('[data-site-theme-toggle]').forEach(button => {
            button.hidden = false;
            button.setAttribute('aria-pressed', String(theme === 'dark'));
        });
    };

    render();
    document.addEventListener('DOMContentLoaded', () => {
        render();
        document.querySelectorAll('[data-site-theme-toggle]').forEach(button => {
            button.addEventListener('click', () => {
                preference = root.dataset.siteTheme === 'dark' ? 'light' : 'dark';
                try {
                    localStorage.setItem(key, preference);
                } catch {
                    // Keep using the chosen theme on the current page.
                }
                render();
            });
        });
    });

    if (system.addEventListener) system.addEventListener('change', render);
    window.addEventListener('storage', event => {
        if (event.key === key || event.key === null) {
            preference = readPreference();
            render();
        }
    });
})();
