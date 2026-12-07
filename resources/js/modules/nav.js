/**
 * Navigatie: hamburgermenu op mobiel en een rand onder de header bij scrollen.
 */
export function initNavigation() {
    const header = document.querySelector('[data-header]');
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-nav-menu]');

    if (!header || !toggle || !menu) return;

    const label = toggle.querySelector('[data-nav-toggle-label]');

    const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        menu.classList.toggle('is-open', open);
        label.textContent = open ? toggle.dataset.labelClose : toggle.dataset.labelOpen;
    };

    toggle.addEventListener('click', () => setOpen(!isOpen()));

    // Sluit het menu na het klikken op een link (handig op mobiel).
    menu.addEventListener('click', (event) => {
        if (event.target.closest('a')) setOpen(false);
    });

    // Escape sluit het menu en zet de focus terug op de knop.
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(false);
            toggle.focus();
        }
    });

    // Klikken buiten de header sluit het menu ook.
    document.addEventListener('click', (event) => {
        if (isOpen() && !header.contains(event.target)) setOpen(false);
    });

    // Rand onder de header zodra de pagina gescrold is.
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}
