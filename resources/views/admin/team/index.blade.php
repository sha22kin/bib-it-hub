@extends('admin.layout')

@section('title', 'Team')

@section('action')
    <a href="{{ route('admin.team.create') }}" class="btn"><i class="fal fa-plus"></i><span class="label">Add Member</span></a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions"><a href="{{ route('team') }}" target="_blank" class="btn btn-sm btn-light"><i class="fal fa-external-link"></i> View page</a></div>
        </div>
        @if ($members->isEmpty())
            <div class="empty"><i class="fal fa-user-friends"></i>No team members</div>
        @else
            <table>
                <thead><tr><th style="width: 70px">#</th><th>Member</th><th class="hide-sm">Position</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($members as $m)
                    <tr>
                        <td>{{ $m->sort_order }}</td>
                        <td>
                            <div class="service-cell">
                                <img src="{{ $m->photoUrl() }}" alt="" class="avatar-img" />
                                <div>
                                    <a href="{{ route('admin.team.edit', $m) }}" class="name">{{ $m->name }}</a>
                                </div>
                            </div>
                        </td>
                        <td class="hide-sm">{{ $m->position }}</td>
                        <td>
                            <span class="badge {{ $m->is_active ? 'ok' : 'muted' }}">{{ $m->is_active ? 'Active' : 'Hidden' }}</span>
                            @if ($m->is_leader) <span class="badge info">Leader</span> @endif
                        </td>
                        <td class="actions">
                            @if ($m->is_active)
                                <a href="{{ route('team.show', $m) }}" target="_blank" class="btn btn-sm btn-light" title="View"><i class="fal fa-eye"></i></a>
                            @endif
                            <a href="{{ route('admin.team.edit', $m) }}" class="btn btn-sm btn-light" title="Edit"><i class="fal fa-pen"></i></a>
                            @include('admin.partials.delete', ['action' => route('admin.team.destroy', $m), 'confirm' => 'Delete this member?'])
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
