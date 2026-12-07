<x-layouts.admin :title="__('admin.projects.title')">
    <div class="admin-toolbar">
        <h1>{{ __('admin.projects.title') }}</h1>
        <a href="{{ route('admin.projects.create') }}" class="btn btn--primary">{{ __('admin.projects.new') }}</a>
    </div>

    @if ($projects->isEmpty())
        <p class="text-muted">{{ __('admin.projects.empty') }}</p>
    @else
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('admin.projects.columns.title') }}</th>
                        <th scope="col">{{ __('admin.projects.columns.role') }}</th>
                        <th scope="col">{{ __('admin.projects.columns.phase') }}</th>
                        <th scope="col">{{ __('admin.projects.columns.screenshots') }}</th>
                        <th scope="col">{{ __('admin.projects.columns.status') }}</th>
                        <th scope="col">{{ __('admin.projects.columns.order') }}</th>
                        <th scope="col"><span class="visually-hidden">{{ __('admin.projects.columns.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <th scope="row">
                                <a href="{{ route('admin.projects.edit', $project) }}">{{ $project->title }}</a>
                            </th>
                            <td>{{ $project->role->label() }}</td>
                            <td>
                                {{ $project->status->label() }}@if ($project->isInDevelopment()) ({{ $project->progressPercentage() }}%)@endif
                            </td>
                            <td>{{ $project->screenshots_count }}</td>
                            <td>
                                <span @class(['status', 'status--on' => $project->is_published])>
                                    {{ $project->is_published ? __('admin.projects.published') : __('admin.projects.draft') }}
                                </span>
                            </td>
                            <td>{{ $project->sort_order }}</td>
                            <td class="table__actions">
                                @if ($project->is_published)
                                    <a href="{{ route('projects.show', $project) }}" class="btn btn--ghost btn--small" target="_blank" rel="noopener">
                                        {{ __('admin.projects.view_action') }}<span class="visually-hidden">: {{ $project->title }}</span>
                                    </a>
                                @endif
                                <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn--secondary btn--small">
                                    {{ __('admin.projects.edit_action') }}<span class="visually-hidden">: {{ $project->title }}</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.admin>
