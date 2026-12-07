<x-layouts.admin :title="__('admin.projects.new')">
    <div class="admin-toolbar">
        <h1>{{ __('admin.projects.new') }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data" class="form admin-form">
        @csrf
        @include('admin.projects._form')
    </form>
</x-layouts.admin>
