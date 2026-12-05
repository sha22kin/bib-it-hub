@extends('admin.layout')

@section('title', 'Subscribers')

@section('action')
    <a href="{{ route('admin.subscribers.export') }}" class="btn"><i class="fal fa-file-csv"></i><span class="label">Export CSV</span></a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions">@include('admin.partials.search')</div>
        </div>
        @if ($subscribers->isEmpty())
            <div class="empty"><i class="fal fa-inbox"></i>No subscribers</div>
        @else
            <table>
                <thead><tr><th>Email</th><th>Subscribed</th><th></th></tr></thead>
                <tbody>
                @foreach ($subscribers as $s)
                    <tr>
                        <td>{{ $s->email }}</td>
                        <td>{{ $s->created_at->format('d M Y') }}</td>
                        <td class="actions">@include('admin.partials.delete', ['action' => route('admin.subscribers.destroy', $s), 'confirm' => 'Remove this subscriber?'])</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('admin.partials.pager', ['paginator' => $subscribers])
        @endif
    </div>
@endsection
