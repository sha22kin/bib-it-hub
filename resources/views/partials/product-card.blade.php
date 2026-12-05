{{-- One product card. In the 4-column grid (Products page, More Products), or $bare = true for the home slider. --}}
@php $index = $index ?? $loop->index; $bare = $bare ?? false; @endphp
@unless ($bare)
<div class="col-xl-3 col-lg-4 col-md-6 mb-30 wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="{{ ['.2s', '.4s', '.6s', '.8s'][$index % 4] }}">
@endunless
   <a @class(['product-card', 'product-card--featured' => $product->is_featured]) href="{{ route('products.show', $product) }}">
      @if ($product->is_featured)<span class="product-card__hot"><i class="fas fa-star"></i> Featured</span>@endif
      <div class="product-card__img">
         <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" />
         @if ($product->category && ! $product->is_featured)<span class="product-card__badge">{{ $product->category }}</span>@endif
      </div>
      <div class="product-card__body">
         <h4 class="product-card__title">{{ $product->name }}</h4>
         @if ($product->summary)<p class="product-card__text">{{ $product->summary }}</p>@endif
         <span class="product-card__link">{{ $pc->text('products.list.button') ?: 'View Details' }} <i class="far fa-arrow-right"></i></span>
      </div>
   </a>
@unless ($bare)
</div>
@endunless
