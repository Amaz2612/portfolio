<x-layouts.admin :title="__('admin.messages.title')">
    <a href="{{ route('admin.messages.index') }}" class="back-link">
        <x-icon name="arrow-left" />
        {{ __('admin.messages.back') }}
    </a>

    <article class="message">
        <header class="message__header">
            <h1>{{ $message->name }}</h1>
            <dl class="message__meta">
                <div>
                    <dt>E-mail</dt>
                    <dd><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd>
                </div>
                <div>
                    <dt>{{ __('admin.messages.company') }}</dt>
                    <dd>{{ $message->company ?: '–' }}</dd>
                </div>
                <div>
                    <dt>{{ __('admin.messages.received') }}</dt>
                    <dd><time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->translatedFormat('j F Y, H:i') }}</time></dd>
                </div>
            </dl>
        </header>

        <x-prose :text="$message->message" class="message__body" />

        <div class="admin-form__actions">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: je bericht via mijn portfolio') }}" class="btn btn--primary">
                <x-icon name="mail" />
                {{ __('admin.messages.reply') }}
            </a>

            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="{{ __('admin.messages.confirm_delete') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn--danger">{{ __('admin.messages.delete') }}</button>
            </form>
        </div>
    </article>
</x-layouts.admin>
