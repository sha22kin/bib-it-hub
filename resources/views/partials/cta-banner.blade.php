{{-- "Ready to grow?" band shown above the footer. Texts: Admin → Page content → Shared blocks. --}}
@unless (($hideErpSpotlight ?? false) || request()->route('product')?->is_featured)
   @include('partials.erp-spotlight')
@endunless
<!-- tp-cta-area-start -->
<section class="bib-cta">
   <div class="container">
      <div class="row align-items-center g-4">
         <div class="col-lg-5 d-none d-lg-block">
            <img class="bib-cta__img" src="{{ asset('assets/img/bib/contact.png') }}" alt="" loading="lazy" />
         </div>
         <div class="col-lg-7">
            <span class="bib-tag">Let's talk</span>
            <h3 class="bib-title">{{ $pc->text('shared.cta.title') }}</h3>
            <p class="bib-cta__text">{{ $pc->html('shared.cta.text') }}</p>
            @if ($pc->text('shared.cta.button'))
               <a class="bib-btn" href="{{ route('contact') }}">{{ $pc->text('shared.cta.button') }}</a>
            @endif
         </div>
      </div>
   </div>
</section>
<!-- tp-cta-area-end -->
