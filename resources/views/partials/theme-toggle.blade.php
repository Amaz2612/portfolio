{{-- Themaknop; het aria-label wordt door theme.js bijgewerkt na elke klik. --}}
<button
    type="button"
    class="theme-toggle"
    data-theme-toggle
    aria-label="{{ __('site.theme.to_light') }}"
    data-label-light="{{ __('site.theme.to_light') }}"
    data-label-dark="{{ __('site.theme.to_dark') }}"
>
    <x-icon name="sun" class="theme-toggle__dark" />
    <x-icon name="moon" class="theme-toggle__light" />
</button>
