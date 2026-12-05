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
<div class="showcase-area bib-section pb-60">
   <div class="container">
      <div class="bib-head text-center">
         <span class="bib-tag">{{ $pc->text('home.showcase.subtitle') }}</span>
         <h2 class="bib-title">{{ $pc->html('home.showcase.title') }}</h2>
         @if ($pc->text('home.showcase.text'))<p class="bib-lead">{{ $pc->text('home.showcase.text') }}</p>@endif
      </div>
   </div>

   @if ($productSet->isNotEmpty())
   <div class="marquee marquee--left" style="--duration: {{ max(28, $productSet->count() * 4) }}s">
      <div class="marquee__track">
         @foreach ([false, true] as $copy)
            @foreach ($productSet as $i => $product)
               <div class="marquee__item" @if ($copy) aria-hidden="true" inert @endif>
                  @include('partials.showcase-card', ['url' => route('products.show', $product), 'image' => $product->imageUrl(), 'name' => $product->name, 'badge' => $product->is_featured ? '★ Featured' : $product->category])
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
