/**
 * Roadmap-editor in het beheer: taken toevoegen en verwijderen zonder de pagina te herladen.
 * Nieuwe regels komen uit een <template>; '__INDEX__' wordt vervangen door een uniek nummer,
 * zodat elke taak een eigen naam krijgt (roadmap[3][taak], roadmap[3][klaar]).
 */
export function initRoadmapEditor() {
    document.querySelectorAll('[data-roadmap-editor]').forEach((editor) => {
        const list = editor.querySelector('[data-roadmap-list]');
        const template = editor.querySelector('[data-roadmap-template]');
        const addButton = editor.querySelector('[data-roadmap-add]');
        let nextIndex = Number(editor.dataset.nextIndex);

        // De knoppen werken alleen met JavaScript, dus pas nu tonen.
        addButton.hidden = false;
        list.querySelectorAll('[data-roadmap-remove]').forEach((button) => {
            button.hidden = false;
        });

        addButton.addEventListener('click', () => {
            const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
            list.insertAdjacentHTML('beforeend', html);

            const item = list.lastElementChild;
            item.querySelector('[data-roadmap-remove]').hidden = false;
            item.querySelector('input[type="text"]').focus();
        });

        // Eén listener op de lijst vangt ook klikken op later toegevoegde regels op.
        list.addEventListener('click', (event) => {
            const button = event.target.closest('[data-roadmap-remove]');

            if (!button) {
                return;
            }

            button.closest('[data-roadmap-item]').remove();
            addButton.focus(); // focus niet kwijtraken voor toetsenbordgebruikers
        });
    });
}
