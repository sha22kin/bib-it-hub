@extends('admin.layout')

@section('title', 'Messages')

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions">@include('admin.partials.search')</div>
        </div>
        @if ($messages->isEmpty())
            <div class="empty"><i class="fal fa-inbox"></i>No messages</div>
        @else
            <table>
                <thead><tr><th>From</th><th class="hide-sm">Message</th><th>Date</th><th></th></tr></thead>
                <tbody>
                @foreach ($messages as $m)
                    <tr @class(['unread' => ! $m->read_at])>
                        <td>
                            <a href="{{ route('admin.messages.show', $m) }}" class="name">{{ $m->name }}</a>
                            <div class="sub">{{ $m->email }}</div>
                        </td>
                        <td class="hide-sm"><div class="clip">{{ $m->message }}</div></td>
                        <td>{{ $m->created_at->format('d M Y') }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.messages.show', $m) }}" class="btn btn-sm btn-light"><i class="fal fa-eye"></i></a>
                            @include('admin.partials.delete', ['action' => route('admin.messages.destroy', $m)])
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('admin.partials.pager', ['paginator' => $messages])
        @endif
    </div>
@endsection
