{{--
    Herbruikbaar formulierveld met label, foutmelding en toegankelijke koppelingen.
    Gebruik: <x-form.field name="email" type="email" label="E-mailadres" required />
    Werkt voor input-types en type="textarea". Extra attributen gaan door naar het invoerveld.
--}}
@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'hint' => null,
])

@php
    $id = $attributes->get('id', 'field-'.$name);
    $hasError = $errors->has($name);
    $describedBy = collect([
        $hint ? $id.'-hint' : null,
        $hasError ? $id.'-error' : null,
    ])->filter()->implode(' ');
    $current = old($name, $value);
@endphp

<div class="form__field">
    <label for="{{ $id }}" class="form__label">
        {{ $label }}
        @if ($hint)
            <span id="{{ $id }}-hint" class="form__hint">({{ $hint }})</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $id }}"
            name="{{ $name }}"
            {{ $attributes->except('id')->class(['form__input', 'has-error' => $hasError]) }}
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        >{{ $current }}</textarea>
    @else
        <input
            type="{{ $type }}"
            id="{{ $id }}"
            name="{{ $name }}"
            @if ($type !== 'file' && $type !== 'password') value="{{ $current }}" @endif
            {{ $attributes->except('id')->class(['form__input', 'has-error' => $hasError]) }}
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        >
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="form__error">{{ $message }}</p>
    @enderror
</div>
