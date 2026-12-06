import './bootstrap';

const showTheme = (theme) => {
    document.querySelectorAll('[data-set-theme]').forEach((button) => {
        button.classList.toggle('menu-active', button.dataset.setTheme === theme);
    });
    document.querySelectorAll('[data-theme-name]').forEach((label) => {
        label.textContent = theme;
    });
};

showTheme(document.documentElement.dataset.theme);

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-set-theme]');

    if (button) {
        document.documentElement.dataset.theme = button.dataset.setTheme;
        localStorage.setItem('theme', button.dataset.setTheme);
        showTheme(button.dataset.setTheme);
    }

    document.querySelectorAll('details.dropdown[open]').forEach((dropdown) => {
        if (!dropdown.contains(event.target)) {
            dropdown.open = false;
        }
    });
});
