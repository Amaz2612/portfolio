{{--
    Voortgangsbalk met percentage, toegankelijk via role="progressbar".
    Gebruik: <x-progress :value="40" id="progress-quotevault" />
--}}
@props(['value', 'id'])

<div {{ $attributes->except('id')->class('progress') }}>
    <div class="progress__header">
        <span id="{{ $id }}-label">{{ __('site.projects.progress') }}</span>
        <span class="progress__value">{{ $value }}%</span>
    </div>
    <div class="progress__track" role="progressbar" aria-labelledby="{{ $id }}-label"
        aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100">
        <span class="progress__bar" style="width: {{ $value }}%"></span>
    </div>
</div>
