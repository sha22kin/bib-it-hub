{{-- Big "Featured Product" band for the highlighted product (Garments ERP). Pick it in Admin → Products → "Featured".
     Shown on the home page, the Products page and above the CTA on inner pages. --}}
@php $erp = \App\Models\Product::spotlight(); @endphp
@if ($erp)
@php
   $erpModules = collect($erp->modules ?? []);
   $erpFeatures = collect($erp->features ?? [])->take(6);
@endphp
<!-- erp-spotlight-start -->
<section class="bib-erp" id="featured-product">
   <span class="bib-erp__glow bib-erp__glow--1"></span>
   <span class="bib-erp__glow bib-erp__glow--2"></span>
   <div class="container">
      <div class="row align-items-center g-5">
         <div class="col-lg-6">
            <span class="bib-erp__badge"><i class="fas fa-star"></i> Featured Product</span>
            <h2 class="bib-erp__title">{{ $erp->name }}</h2>
            @if ($erp->tagline)<p class="bib-erp__tagline">{{ $erp->tagline }}</p>@endif
            @if ($erp->summary)<p class="bib-erp__text">{{ $erp->summary }}</p>@endif
            @if ($erpFeatures->isNotEmpty())
               <div class="bib-erp__explorer" data-explorer>
                  <ul class="bib-erp__features">
                     @foreach ($erpFeatures as $feature)
                        <li><button type="button" @class(['active' => $loop->first]) data-text="{{ $feature['text'] ?? '' }}"><i class="fas fa-check"></i><span>{{ $feature['title'] ?? '' }}</span></button></li>
                     @endforeach
                  </ul>
                  <p class="bib-erp__detail" aria-live="polite"><i class="fas fa-info-circle"></i> <span>{{ $erpFeatures->first()['text'] ?? '' }}</span></p>
               </div>
            @endif
            <div class="bib-erp__actions">
               <a class="bib-btn bib-btn--white" href="{{ route('products.show', $erp) }}">Explore {{ $erp->name }}</a>
               <a class="bib-erp__ghost" href="{{ $erp->safeDemoUrl() ?? route('contact') }}" @if ($erp->safeDemoUrl()) target="_blank" rel="noopener" @endif><i class="far fa-play-circle"></i> Book a Free Demo</a>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="bib-erp__visual">
               <img class="bib-erp__img" src="{{ $erp->imageUrl() }}" alt="{{ $erp->name }} dashboard" loading="lazy" />
               <span class="bib-erp__float bib-erp__float--1"><i class="fas fa-industry"></i> Line-wise production</span>
               <span class="bib-erp__float bib-erp__float--2"><i class="fas fa-file-invoice-dollar"></i> LC / BTB ready</span>
               <span class="bib-erp__float bib-erp__float--3"><i class="fas fa-mobile-alt"></i> Owner dashboard</span>
            </div>
         </div>
      </div>
      @if ($erpModules->isNotEmpty())
         <div class="bib-erp__modules">
            <span class="bib-erp__modules-label">{{ $erpModules->count() }} modules:</span>
            @foreach ($erpModules as $module)
               <span class="bib-erp__chip">{{ $module }}</span>
            @endforeach
         </div>
      @endif
   </div>
</section>
<!-- erp-spotlight-end -->
@endif
