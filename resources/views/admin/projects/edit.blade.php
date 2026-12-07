<x-layouts.admin :title="__('admin.projects.edit')">
    <div class="admin-toolbar">
        <h1>{{ __('admin.projects.edit') }}: {{ $project->title }}</h1>

        {{-- Apart formulier voor verwijderen; de bevestiging gebeurt in confirm.js --}}
        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" data-confirm="{{ __('admin.projects.confirm_delete') }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn--danger btn--small">{{ __('admin.projects.delete') }}</button>
        </form>
    </div>

    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="form admin-form">
        @csrf
        @method('PUT')
        @include('admin.projects._form')
    </form>
</x-layouts.admin>
