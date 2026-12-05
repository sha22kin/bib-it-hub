{{-- Home: two endless card rows — products move right → left, services left → right. Pauses on hover. --}}
@php
    // repeat short lists so one set is wider than the screen, then render it twice for a seamless loop
    $fill = function ($items) {
        $set = collect($items)->values();
        while ($set->isNotEmpty() && $set->count() < 8) {
            $set = $set->concat($items)->values();
        }

        return $set;
    };
    $showcaseProducts = \App\Models\Product::active()->ordered()->get();
    $showcaseServices = \App\Models\Service::active()->ordered()->get();
    $productSet = $fill($showcaseProducts);
    $serviceSet = $fill($showcaseServices);
@endphp
@if ($productSet->isNotEmpty() || $serviceSet->isNotEmpty())
<!-- showcase-sliders-start -->
<div class="showcase-area pt-120 pb-80">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="tp-team-section-box text-center mb-50">
               <h5 class="inner-section-subtitle pb-10">{{ $pc->text('home.showcase.subtitle') }}</h5>
               <h3 class="tp-section-title mb-15 text-black">{{ $pc->html('home.showcase.title') }}</h3>
               @if ($pc->text('home.showcase.text'))<p class="product-area__text">{{ $pc->text('home.showcase.text') }}</p>@endif
            </div>
         </div>
      </div>
   </div>

   @if ($productSet->isNotEmpty())
   <div class="marquee marquee--left" style="--duration: {{ max(28, $productSet->count() * 4) }}s">
      <div class="marquee__track">
         @foreach ([false, true] as $copy)
            @foreach ($productSet as $i => $product)
               <div class="marquee__item" @if ($copy) aria-hidden="true" inert @endif>
                  @include('partials.showcase-card', ['url' => route('products.show', $product), 'image' => $product->imageUrl(), 'name' => $product->name, 'badge' => $product->category])
               </div>
            @endforeach
         @endforeach
      </div>
   </div>
   @endif

   @if ($serviceSet->isNotEmpty())
   <div class="marquee marquee--right" style="--duration: {{ max(28, $serviceSet->count() * 4) }}s">
      <div class="marquee__track">
         @foreach ([false, true] as $copy)
            @foreach ($serviceSet as $i => $service)
               <div class="marquee__item" @if ($copy) aria-hidden="true" inert @endif>
                  @include('partials.showcase-card', ['url' => route('service.show', $service), 'image' => $service->imageUrl(), 'name' => $service->category, 'badge' => 'Service'])
               </div>
            @endforeach
         @endforeach
      </div>
   </div>
   @endif
</div>
<!-- showcase-sliders-end -->
@endif
