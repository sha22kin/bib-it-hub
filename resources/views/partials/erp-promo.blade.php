{{-- Small promo card for the featured product (Garments ERP), used in sidebars. --}}
@php $erp = \App\Models\Product::spotlight(); @endphp
@if ($erp)
<a class="bib-erp-card mb-30" href="{{ route('products.show', $erp) }}">
   <span class="bib-erp__badge"><i class="fas fa-star"></i> Featured Product</span>
   <img src="{{ $erp->imageUrl() }}" alt="{{ $erp->name }}" loading="lazy" />
   <h4>{{ $erp->name }}</h4>
   @if ($erp->tagline)<p>{{ $erp->tagline }}</p>@endif
   <span class="bib-erp-card__more">See modules &amp; book a demo <i class="far fa-arrow-right"></i></span>
</a>
@endif
