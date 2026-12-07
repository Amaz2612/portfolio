/**
 * Vraagt om bevestiging voor formulieren met een data-confirm attribuut,
 * bijvoorbeeld bij het verwijderen van een project in het beheer.
 */
export function initConfirmForms() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
}
