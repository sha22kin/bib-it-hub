@extends('admin.layout')

@section('title', 'Users')

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions">@include('admin.partials.search')</div>
        </div>
        @if ($users->isEmpty())
            <div class="empty"><i class="fal fa-user-slash"></i>No users</div>
        @else
            <table>
                <thead><tr><th>User</th><th>Role</th><th class="hide-sm">Joined</th><th></th></tr></thead>
                <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>{{ $u->name }}<div class="sub">{{ $u->email }}</div></td>
                        <td><span class="badge {{ $u->is_admin ? 'ok' : 'muted' }}">{{ $u->is_admin ? 'Admin' : 'User' }}</span></td>
                        <td class="hide-sm">{{ $u->created_at->format('d M Y') }}</td>
                        <td class="actions">
                            @unless ($u->is(auth()->user()))
                                <form action="{{ route('admin.users.toggle-admin', $u) }}" method="POST" data-confirm="{{ $u->is_admin ? 'Remove admin access?' : 'Make this user an admin?' }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-light" title="{{ $u->is_admin ? 'Remove admin' : 'Make admin' }}">
                                        <i class="fal {{ $u->is_admin ? 'fa-user-minus' : 'fa-user-shield' }}"></i>
                                    </button>
                                </form>
                                @include('admin.partials.delete', ['action' => route('admin.users.destroy', $u), 'confirm' => 'Delete this user?'])
                            @endunless
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('admin.partials.pager', ['paginator' => $users])
        @endif
    </div>
@endsection
