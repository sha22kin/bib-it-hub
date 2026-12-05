@extends('admin.layout')

@section('title', 'Projects')

@section('action')
    <a href="{{ route('admin.projects.create') }}" class="btn"><i class="fal fa-plus"></i><span class="label">Add Project</span></a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions"><a href="{{ route('project') }}" target="_blank" class="btn btn-sm btn-light"><i class="fal fa-external-link"></i> View page</a></div>
        </div>
        @if ($projects->isEmpty())
            <div class="empty"><i class="fal fa-briefcase"></i>No projects</div>
        @else
            <table>
                <thead><tr><th style="width: 70px">#</th><th>Project</th><th class="hide-sm">Category</th><th class="hide-sm">Client</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($projects as $p)
                    <tr>
                        <td>{{ $p->sort_order }}</td>
                        <td>
                            <div class="service-cell">
                                <img src="{{ $p->imageUrl() }}" alt="" class="project-thumb" />
                                <div>
                                    <a href="{{ route('admin.projects.edit', $p) }}" class="name">{{ $p->title }}</a>
                                </div>
                            </div>
                        </td>
                        <td class="hide-sm">{{ $p->category ?: '—' }}</td>
                        <td class="hide-sm">{{ $p->client ?: '—' }}</td>
                        <td><span class="badge {{ $p->is_active ? 'ok' : 'muted' }}">{{ $p->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td class="actions">
                            @if ($p->is_active)
                                <a href="{{ route('project.show', $p) }}" target="_blank" class="btn btn-sm btn-light" title="View"><i class="fal fa-eye"></i></a>
                            @endif
                            <a href="{{ route('admin.projects.edit', $p) }}" class="btn btn-sm btn-light" title="Edit"><i class="fal fa-pen"></i></a>
                            @include('admin.partials.delete', ['action' => route('admin.projects.destroy', $p), 'confirm' => 'Delete this project?'])
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
