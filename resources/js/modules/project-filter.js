/**
 * Filter boven de projecten (Alles · Afgerond · In ontwikkeling) zonder de pagina te herladen.
 * De filterknoppen zijn gewone links naar ?status=...; zonder JavaScript filtert de server.
 * Met JavaScript tonen/verbergen we de kaarten via het hidden-attribuut en passen we de URL aan.
 */
export function initProjectFilter() {
    const filter = document.querySelector('[data-project-filter]');

    if (!filter) {
        return;
    }

    const buttons = filter.querySelectorAll('[data-filter]');
    const cards = document.querySelectorAll('[data-project-list] [data-project-status]');
    const emptyMessage = document.querySelector('[data-project-empty]');

    buttons.forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();

            const status = button.dataset.filter;
            let visible = 0;

            cards.forEach((card) => {
                const show = status === 'alles' || card.dataset.projectStatus === status;
                card.hidden = !show;
                if (show) visible++;
            });

            emptyMessage.hidden = visible > 0;

            buttons.forEach((other) => other.removeAttribute('aria-current'));
            button.setAttribute('aria-current', 'true');

            // URL bijwerken zodat de gekozen filter deelbaar is en blijft na herladen.
            const url = new URL(button.href);
            history.replaceState(null, '', url.pathname + url.search + '#projecten');
        });
    });
}
