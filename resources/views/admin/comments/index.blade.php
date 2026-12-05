@extends('admin.layout')

@section('title', 'Comments')

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions tabs">
                @foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved'] as $key => $label)
                    <a href="{{ route('admin.comments.index', array_filter(['status' => $key])) }}" @class(['active' => request('status', '') === $key])>{{ $label }}</a>
                @endforeach
            </div>
        </div>
        @if ($comments->isEmpty())
            <div class="empty"><i class="fal fa-comment-slash"></i>No comments</div>
        @else
            <table>
                <thead><tr><th>Author</th><th class="hide-sm">Comment</th><th class="hide-sm">Post</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($comments as $c)
                    <tr>
                        <td>{{ $c->name }}<div class="sub">{{ $c->email }}</div></td>
                        <td class="hide-sm"><div class="clip" title="{{ $c->comment }}">{{ $c->comment }}</div></td>
                        <td class="hide-sm"><a href="{{ route('blog.show', $c->post) }}" target="_blank">{{ $postTitles[$c->post] ?? $c->post }}</a></td>
                        <td><span class="badge {{ $c->approved ? 'ok' : 'warn' }}">{{ $c->approved ? 'Approved' : 'Pending' }}</span></td>
                        <td class="actions">
                            <form action="{{ route('admin.comments.toggle', $c) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $c->approved ? 'btn-light' : 'btn-success' }}" title="{{ $c->approved ? 'Hide' : 'Approve' }}">
                                    <i class="fal {{ $c->approved ? 'fa-eye-slash' : 'fa-check' }}"></i>
                                </button>
                            </form>
                            @include('admin.partials.delete', ['action' => route('admin.comments.destroy', $c)])
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('admin.partials.pager', ['paginator' => $comments])
        @endif
    </div>
@endsection
