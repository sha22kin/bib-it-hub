{{-- Template pagination ("basic-pagination") for a LengthAwarePaginator --}}
@if ($paginator->hasPages())
   <div class="basic-pagination text-center mt-30">
      <nav>
         <ul>
            @unless ($paginator->onFirstPage())
               <li><a href="{{ $paginator->previousPageUrl() }}" aria-label="Previous"><i class="far fa-angle-left"></i></a></li>
            @endunless
            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
               <li><a @class(['current' => $page === $paginator->currentPage()]) href="{{ $url }}">{{ $page }} </a></li>
            @endforeach
            @if ($paginator->hasMorePages())
               <li><a href="{{ $paginator->nextPageUrl() }}" aria-label="Next"><i class="far fa-angle-right"></i></a></li>
            @endif
         </ul>
      </nav>
   </div>
@endif
