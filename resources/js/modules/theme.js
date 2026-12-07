/**
 * Licht/donker thema. De keuze wordt bewaard in localStorage.
 *
 * Het thema wordt al vóór het laden van de CSS gezet door een klein inline script in
 * de <head> (partials/theme-script.blade.php), zodat de pagina niet eerst "flitst".
 * Deze module regelt alleen de knop.
 */
const STORAGE_KEY = 'theme';

/** localStorage kan geblokkeerd zijn (bijv. privémodus), dus altijd met try/catch. */
function saveTheme(theme) {
    try {
        localStorage.setItem(STORAGE_KEY, theme);
    } catch {
        // Niet erg: het thema geldt dan alleen voor deze pagina.
    }
}

export function initThemeToggle() {
    const root = document.documentElement;

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        const updateLabel = () => {
            const isLight = root.dataset.theme === 'light';
            button.setAttribute('aria-label', isLight ? button.dataset.labelDark : button.dataset.labelLight);
        };

        updateLabel();

        button.addEventListener('click', () => {
            const next = root.dataset.theme === 'light' ? 'dark' : 'light';
            root.dataset.theme = next;
            saveTheme(next);
            updateLabel();
        });
    });
}
