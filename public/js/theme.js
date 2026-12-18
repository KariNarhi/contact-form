// Dark/light mode. Runs in <head> (not deferred) so the theme is set before first paint.
(() => {
    const root = document.documentElement;
    const read = () => {
        try {
            return localStorage.getItem('theme');
        } catch {
            return null; // storage blocked: fall back to the system setting
        }
    };
    const save = (theme) => {
        try {
            localStorage.setItem('theme', theme);
        } catch {
            // not persisted, still works for this page view
        }
    };

    const saved = read();
    const initial = saved === 'light' || saved === 'dark'
        ? saved
        : (matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
    root.setAttribute('data-bs-theme', initial);

    document.addEventListener('DOMContentLoaded', () => {
        const button = document.getElementById('theme-toggle');
        if (!button) {
            return;
        }
        const sync = () => {
            const light = root.getAttribute('data-bs-theme') === 'light';
            button.setAttribute('aria-pressed', String(light));
            button.classList.toggle('is-active', light);
        };
        button.addEventListener('click', () => {
            const next = root.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light';
            root.setAttribute('data-bs-theme', next);
            save(next);
            sync();
        });
        sync();
    });
})();
