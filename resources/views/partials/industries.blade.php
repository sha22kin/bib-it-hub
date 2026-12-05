{{-- Industries we serve. $mode = 'tabs' (Home, interactive) or 'grid' (About). Data: database/data/industries.php --}}
@php
   $industries = require database_path('data/industries.php');
   $industryProducts = \App\Models\Product::active()->whereIn('slug', array_column($industries, 'product'))->get()->keyBy('slug');
   $mode = $mode ?? 'tabs';
@endphp
<section class="bib-section bib-section--soft">
   <div class="container">
      <div class="bib-head text-center">
         <span class="bib-tag">Industries We Serve</span>
         <h2 class="bib-title">Software Built For <span>Your Industry</span></h2>
         <p class="bib-lead">Every business works differently. We know the daily work of these industries and build software that fits it.</p>
      </div>

      @if ($mode === 'tabs')
      <div class="bib-ind" data-tabs>
         <div class="bib-ind__list" role="tablist">
            @foreach ($industries as $i => $ind)
               <button type="button" role="tab" @class(['bib-ind__tab', 'active' => $i === 0]) data-tab="ind-{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" style="--c: {{ $ind['color'] }}">
                  <span class="bib-ind__icon"><i class="fas {{ $ind['icon'] }}"></i></span>{{ $ind['name'] }}<i class="far fa-angle-right bib-ind__arrow"></i>
               </button>
            @endforeach
         </div>
         <div class="bib-ind__panels">
            @foreach ($industries as $i => $ind)
               @php $indProduct = $industryProducts[$ind['product']] ?? null; @endphp
               <div @class(['bib-ind__panel', 'active' => $i === 0]) id="ind-{{ $i }}" role="tabpanel" style="--c: {{ $ind['color'] }}">
                  <div class="row g-4 align-items-center">
                     <div class="col-md-7">
                        <span class="bib-ind__big-icon"><i class="fas {{ $ind['icon'] }}"></i></span>
                        <h3>{{ $ind['name'] }}</h3>
                        <p>{{ $ind['text'] }}</p>
                        <ul class="bib-checks">
                           @foreach ($ind['points'] as $point)<li><i class="fas fa-check"></i>{{ $point }}</li>@endforeach
                        </ul>
                        @if ($indProduct)
                           <a class="bib-btn" href="{{ route('products.show', $indProduct) }}">See {{ $indProduct->name }}</a>
                        @else
                           <a class="bib-btn" href="{{ route('contact') }}">Talk to Us</a>
                        @endif
                     </div>
                     @if ($indProduct)
                     <div class="col-md-5 d-none d-md-block">
                        <a class="bib-ind__product" href="{{ route('products.show', $indProduct) }}">
                           <img src="{{ $indProduct->imageUrl() }}" alt="{{ $indProduct->name }}" loading="lazy" />
                           <span><strong>{{ $indProduct->name }}</strong>{{ $indProduct->tagline }}</span>
                        </a>
                     </div>
                     @endif
                  </div>
               </div>
            @endforeach
         </div>
      </div>
      @else
      <div class="row g-4">
         @foreach ($industries as $ind)
            @php $indProduct = $industryProducts[$ind['product']] ?? null; @endphp
            <div class="col-lg-4 col-md-6">
               <a class="bib-feature bib-feature--link" href="{{ $indProduct ? route('products.show', $indProduct) : route('contact') }}">
                  <span class="bib-feature__icon" style="--c: {{ $ind['color'] }}"><i class="fas {{ $ind['icon'] }}"></i></span>
                  <h3>{{ $ind['name'] }}</h3>
                  <p>{{ $ind['text'] }}</p>
                  @if ($indProduct)<span class="bib-feature__more">{{ $indProduct->name }} <i class="far fa-arrow-right"></i></span>@endif
               </a>
            </div>
         @endforeach
      </div>
      @endif
   </div>
</section>
