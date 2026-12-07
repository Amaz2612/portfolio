<x-layouts.admin :title="__('admin.cv.title')">
    <div class="admin-toolbar">
        <h1>{{ __('admin.cv.title') }}</h1>
        @if ($exists)
            <a href="{{ route('cv.show') }}" class="btn btn--secondary" target="_blank" rel="noopener">{{ __('admin.cv.view') }}</a>
        @endif
    </div>

    <p class="text-muted admin-intro">
        @if ($exists)
            {{ __('admin.cv.current', ['size' => round($size / 1024).' KB', 'date' => $updatedAt->translatedFormat('j F Y, H:i')]) }}
        @else
            {{ __('admin.cv.missing') }}
        @endif
    </p>

    <form method="POST" action="{{ route('admin.cv.update') }}" enctype="multipart/form-data" class="form admin-form">
        @csrf
        @method('PUT')

        <fieldset class="admin-form__group">
            <legend>{{ __('admin.cv.replace') }}</legend>
            <x-form.field name="cv" type="file" accept="application/pdf" :label="__('admin.cv.field')" :hint="__('admin.cv.hint')" required />
        </fieldset>

        <div class="admin-form__actions">
            <button type="submit" class="btn btn--primary">{{ __('admin.cv.save') }}</button>
        </div>
    </form>
</x-layouts.admin>
