{{--
    Draait direct in de <head>, vóór de CSS: zet het opgeslagen thema en de class "js".
    Zo is er geen flits van het verkeerde thema en blijven [data-reveal]-elementen
    zichtbaar als JavaScript uit staat. Standaard is het donkere thema.
--}}
<script>
    (function () {
        var root = document.documentElement;
        root.classList.add('js');
        try {
            root.dataset.theme = localStorage.getItem('theme') === 'light' ? 'light' : 'dark';
        } catch (e) {
            root.dataset.theme = 'dark';
        }
    })();
</script>
