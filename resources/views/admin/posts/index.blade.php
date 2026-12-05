@extends('admin.layout')

@section('title', 'Blog')

@section('action')
    <a href="{{ route('admin.posts.create') }}" class="btn"><i class="fal fa-plus"></i><span class="label">New Post</span></a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions">
                @include('admin.partials.search')
                <a href="{{ route('blog') }}" target="_blank" class="btn btn-sm btn-light"><i class="fal fa-external-link"></i> View blog</a>
            </div>
        </div>
        @if ($posts->isEmpty())
            <div class="empty"><i class="fal fa-newspaper"></i>No posts</div>
        @else
            <table>
                <thead><tr><th>Post</th><th class="hide-sm">Category</th><th class="hide-sm">Date</th><th class="hide-sm">Comments</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($posts as $p)
                    @php($scheduled = $p->published_at && $p->published_at->isFuture())
                    <tr>
                        <td>
                            <div class="service-cell">
                                <img src="{{ $p->imageUrl() }}" alt="" class="project-thumb" />
                                <div>
                                    <a href="{{ route('admin.posts.edit', $p) }}" class="name">{{ \Illuminate\Support\Str::limit($p->title, 60) }}</a>
                                </div>
                            </div>
                        </td>
                        <td class="hide-sm">{{ $p->category ?: '—' }}</td>
                        <td class="hide-sm">{{ $p->published_at?->format('M j, Y') }}</td>
                        <td class="hide-sm">{{ $p->comments_count }}</td>
                        <td>
                            @if (! $p->is_active)
                                <span class="badge muted">Draft</span>
                            @elseif ($scheduled)
                                <span class="badge warn">Scheduled</span>
                            @else
                                <span class="badge ok">Published</span>
                            @endif
                            @if ($p->is_featured) <span class="badge info">Featured</span> @endif
                        </td>
                        <td class="actions">
                            @if ($p->is_active && ! $scheduled)
                                <a href="{{ route('blog.show', $p) }}" target="_blank" class="btn btn-sm btn-light" title="View"><i class="fal fa-eye"></i></a>
                            @endif
                            <a href="{{ route('admin.posts.edit', $p) }}" class="btn btn-sm btn-light" title="Edit"><i class="fal fa-pen"></i></a>
                            @include('admin.partials.delete', ['action' => route('admin.posts.destroy', $p), 'confirm' => 'Delete this post and its comments?'])
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('admin.partials.pager', ['paginator' => $posts])
        @endif
    </div>
@endsection
