@if ($paginator->hasPages())
    <div class="pager">
        <span>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</span>
        <div class="pages">
            @if (! $paginator->onFirstPage())
                <a href="{{ $paginator->previousPageUrl() }}"><i class="fal fa-angle-left"></i></a>
            @endif
            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="current">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"><i class="fal fa-angle-right"></i></a>
            @endif
        </div>
    </div>
@endif
