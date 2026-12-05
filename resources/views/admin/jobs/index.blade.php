@extends('admin.layout')

@section('title', 'Jobs')

@section('action')
    <a href="{{ route('admin.jobs.create') }}" class="btn"><i class="fal fa-plus"></i><span class="label">Add Job</span></a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions"><a href="{{ route('career') }}" target="_blank" class="btn btn-sm btn-light"><i class="fal fa-external-link"></i> View page</a></div>
        </div>
        @if ($jobs->isEmpty())
            <div class="empty"><i class="fal fa-user-tie"></i>No jobs</div>
        @else
            <table>
                <thead><tr><th style="width: 70px">#</th><th>Job</th><th class="hide-sm">Type</th><th class="hide-sm">Location</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($jobs as $j)
                    <tr>
                        <td>{{ $j->sort_order }}</td>
                        <td>
                            <a href="{{ route('admin.jobs.edit', $j) }}" class="name">{{ $j->title }}</a>
                        </td>
                        <td class="hide-sm">{{ $j->type }}</td>
                        <td class="hide-sm">{{ $j->location ?: '—' }}</td>
                        <td><span class="badge {{ $j->is_active ? 'ok' : 'muted' }}">{{ $j->is_active ? 'Open' : 'Hidden' }}</span></td>
                        <td class="actions">
                            @if ($j->is_active)
                                <a href="{{ route('career.show', $j) }}" target="_blank" class="btn btn-sm btn-light" title="View"><i class="fal fa-eye"></i></a>
                            @endif
                            <a href="{{ route('admin.jobs.edit', $j) }}" class="btn btn-sm btn-light" title="Edit"><i class="fal fa-pen"></i></a>
                            @include('admin.partials.delete', ['action' => route('admin.jobs.destroy', $j), 'confirm' => 'Delete this job?'])
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
