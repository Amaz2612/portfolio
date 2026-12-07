<x-layouts.admin :title="__('admin.messages.title')">
    <div class="admin-toolbar">
        <h1>{{ __('admin.messages.title') }}</h1>
    </div>

    @if ($messages->isEmpty())
        <p class="text-muted">{{ __('admin.messages.empty') }}</p>
    @else
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('admin.messages.from') }}</th>
                        <th scope="col">{{ __('admin.messages.company') }}</th>
                        <th scope="col">{{ __('admin.messages.received') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($messages as $message)
                        <tr @class(['is-unread' => ! $message->isRead()])>
                            <th scope="row">
                                <a href="{{ route('admin.messages.show', $message) }}">{{ $message->name }}</a>
                                @unless ($message->isRead())
                                    <span class="status status--on">{{ __('admin.messages.unread') }}</span>
                                @endunless
                                <span class="table__sub">{{ str($message->message)->limit(80) }}</span>
                            </th>
                            <td>{{ $message->company ?: '–' }}</td>
                            <td>
                                <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->translatedFormat('j M Y, H:i') }}</time>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $messages->links('pagination::simple-default') }}
    @endif
</x-layouts.admin>
