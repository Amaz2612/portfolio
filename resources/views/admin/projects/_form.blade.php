{{-- Gedeeld formulier voor aanmaken en bewerken. $project is een nieuw of bestaand Project. --}}
@php
    // Na een validatiefout is old('tech') al een array (zie ProjectRequest::prepareForValidation).
    $tech = old('tech', $project->tech ?? []);
    $techValue = is_array($tech) ? implode(', ', $tech) : $tech;
    $currentRole = old('role', $project->role?->value);
    $currentStatus = old('status', $project->status?->value);
    $roadmap = old('roadmap', $project->roadmap) ?? [];
@endphp

@if ($errors->any())
    <p class="alert alert--error" role="alert">{{ __('site.contact.has_errors') }}</p>
@endif

<fieldset class="admin-form__group">
    <legend>Basis</legend>

    <div class="form__row">
        <x-form.field name="title" :label="__('admin.projects.fields.title')" :value="$project->title" required />
        <x-form.field name="slug" :label="__('admin.projects.fields.slug')" :value="$project->slug" :hint="__('admin.projects.fields.slug_hint')" />
    </div>

    <x-form.field name="summary" type="textarea" rows="2" maxlength="300" :label="__('admin.projects.fields.summary')" :value="$project->summary" :hint="__('admin.projects.fields.summary_hint')" required />

    <x-form.field name="tech" :label="__('admin.projects.fields.tech')" :value="$techValue" :hint="__('admin.projects.fields.tech_hint')" required />

    <div class="form__row">
        <div class="form__field">
            <label for="field-role" class="form__label">{{ __('admin.projects.fields.role') }}</label>
            <select id="field-role" name="role" @class(['form__input', 'has-error' => $errors->has('role')]) required>
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected($currentRole === $role->value)>{{ $role->label() }}</option>
                @endforeach
            </select>
            @error('role') <p class="form__error">{{ $message }}</p> @enderror
        </div>
        <x-form.field name="role_note" :label="__('admin.projects.fields.role_note')" :value="$project->role_note" :hint="__('admin.projects.fields.role_note_hint')" />
    </div>
    <x-form.field name="badge" :label="__('admin.projects.fields.badge')" :value="$project->badge" :hint="__('admin.projects.fields.badge_hint')" />
</fieldset>

<fieldset class="admin-form__group">
    <legend>Status en voortgang</legend>

    <div class="form__row">
        <div class="form__field">
            <label for="field-status" class="form__label">{{ __('admin.projects.fields.status') }}</label>
            <select id="field-status" name="status" @class(['form__input', 'has-error' => $errors->has('status')]) required>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($currentStatus === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            @error('status') <p class="form__error">{{ $message }}</p> @enderror
        </div>
        <x-form.field name="verwachte_oplevering" :label="__('admin.projects.fields.verwachte_oplevering')" :value="$project->verwachte_oplevering" :hint="__('admin.projects.fields.verwachte_oplevering_hint')" />
    </div>

    <x-form.field name="progress" type="number" min="0" max="100" :label="__('admin.projects.fields.progress')" :value="$project->progress" :hint="__('admin.projects.fields.progress_hint')" />

    {{--
        Roadmap-editor. Zonder JavaScript staat er altijd één lege regel om een taak toe te voegen;
        met JavaScript (resources/js/modules/roadmap-editor.js) kun je regels toevoegen en verwijderen.
    --}}
    <div class="roadmap-editor" data-roadmap-editor data-next-index="{{ count($roadmap) + 1 }}">
        <p class="form__label" id="roadmap-label">
            {{ __('admin.projects.fields.roadmap') }}
            <span class="form__hint">({{ __('admin.projects.fields.roadmap_hint') }})</span>
        </p>

        <ol class="roadmap-editor__list" role="list" aria-labelledby="roadmap-label" data-roadmap-list>
            @foreach ($roadmap as $index => $item)
                @include('admin.projects._roadmap-item', ['index' => $index, 'item' => $item])
            @endforeach
            @include('admin.projects._roadmap-item', ['index' => count($roadmap), 'item' => null])
        </ol>

        <template data-roadmap-template>
            @include('admin.projects._roadmap-item', ['index' => '__INDEX__', 'item' => null])
        </template>

        @foreach (['roadmap', 'roadmap.*.taak'] as $key)
            @error($key) <p class="form__error">{{ $message }}</p> @enderror
        @endforeach

        <button type="button" class="btn btn--secondary btn--small" data-roadmap-add hidden>
            {{ __('admin.projects.roadmap.add') }}
        </button>
    </div>
</fieldset>

<fieldset class="admin-form__group">
    <legend>Verhaal (detailpagina)</legend>
    <p class="form__hint">{{ __('admin.projects.fields.story_hint') }}</p>
    <x-form.field name="problem" type="textarea" rows="5" :label="__('admin.projects.fields.problem')" :value="$project->problem" :hint="__('admin.projects.fields.problem_hint')" />
    <x-form.field name="solution" type="textarea" rows="7" :label="__('admin.projects.fields.solution')" :value="$project->solution" :hint="__('admin.projects.fields.paragraph_hint')" required />
    <x-form.field name="learnings" type="textarea" rows="5" :label="__('admin.projects.fields.learnings')" :value="$project->learnings" :hint="__('admin.projects.fields.paragraph_hint')" required />
</fieldset>

<fieldset class="admin-form__group">
    <legend>Links en weergave</legend>

    <div class="form__row">
        <x-form.field name="github_url" type="url" :label="__('admin.projects.fields.github_url')" :value="$project->github_url" placeholder="https://github.com/..." />
        <x-form.field name="demo_url" type="url" :label="__('admin.projects.fields.demo_url')" :value="$project->demo_url" placeholder="https://..." />
    </div>

    <div class="form__row">
        <x-form.field name="sort_order" type="number" min="0" :label="__('admin.projects.fields.sort_order')" :value="$project->sort_order ?? 0" :hint="__('admin.projects.fields.sort_order_hint')" />

        <div class="form__field form__field--center">
            {{-- Verborgen 0 zorgt dat een uitgevinkte checkbox ook wordt meegestuurd. --}}
            <input type="hidden" name="is_published" value="0">
            <label class="form__check">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published))>
                {{ __('admin.projects.fields.is_published') }}
            </label>
        </div>
    </div>
</fieldset>

<fieldset class="admin-form__group">
    <legend>Screenshots</legend>

    @if ($project->exists && $project->screenshots->isNotEmpty())
        <p class="form__label">{{ __('admin.projects.fields.current_screenshots') }}</p>
        <ul class="screenshot-list" role="list">
            @foreach ($project->screenshots as $screenshot)
                <li class="screenshot-list__item">
                    <img src="{{ $screenshot->url }}" alt="{{ $screenshot->caption ?: __('site.projects.screenshot_alt', ['title' => $project->title]) }}">
                    <div class="form__field">
                        <label for="caption-{{ $screenshot->id }}" class="form__label">{{ __('admin.projects.fields.caption') }}</label>
                        <input type="text" id="caption-{{ $screenshot->id }}" name="captions[{{ $screenshot->id }}]" value="{{ old('captions.'.$screenshot->id, $screenshot->caption) }}" class="form__input" maxlength="150">
                    </div>
                    <label class="form__check">
                        <input type="checkbox" name="delete_screenshots[]" value="{{ $screenshot->id }}">
                        {{ __('admin.projects.fields.delete_screenshot') }}
                    </label>
                </li>
            @endforeach
        </ul>
    @endif

    <div class="form__field">
        <label for="field-screenshots" class="form__label">
            {{ __('admin.projects.fields.screenshots') }}
            <span class="form__hint">({{ __('admin.projects.fields.screenshots_hint') }})</span>
        </label>
        <input type="file" id="field-screenshots" name="screenshots[]" accept="image/jpeg,image/png,image/webp" multiple class="form__input">
        @foreach (['screenshots', 'screenshots.*'] as $key)
            @error($key) <p class="form__error">{{ $message }}</p> @enderror
        @endforeach
    </div>
</fieldset>

<div class="admin-form__actions">
    <button type="submit" class="btn btn--primary">{{ __('admin.projects.save') }}</button>
    <a href="{{ route('admin.projects.index') }}" class="btn btn--ghost">{{ __('admin.projects.cancel') }}</a>
</div>
