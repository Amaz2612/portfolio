{{-- Eén regel van de roadmap-editor. $index is een getal, of '__INDEX__' in de <template>. --}}
<li class="roadmap-editor__item" data-roadmap-item>
    {{-- Verborgen 0 zorgt dat een uitgevinkte checkbox ook wordt meegestuurd. --}}
    <input type="hidden" name="roadmap[{{ $index }}][klaar]" value="0">
    <input type="checkbox" name="roadmap[{{ $index }}][klaar]" value="1" @checked($item['klaar'] ?? false)
        aria-label="{{ __('admin.projects.roadmap.done') }}">
    <input type="text" name="roadmap[{{ $index }}][taak]" value="{{ $item['taak'] ?? '' }}" class="form__input"
        maxlength="150" placeholder="{{ __('admin.projects.roadmap.placeholder') }}" aria-label="{{ __('admin.projects.roadmap.task') }}">
    <button type="button" class="btn btn--ghost btn--small" data-roadmap-remove hidden>
        {{ __('admin.projects.roadmap.remove') }}
    </button>
</li>
