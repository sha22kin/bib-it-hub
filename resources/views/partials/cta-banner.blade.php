{{-- "Ready to grow?" banner (About, Services, Contact). Texts: Admin → Page content → Shared blocks. --}}
<!-- tp-cta-area-start -->
<div class="tp-cta-area p-relative">
   <div class="tp-cta-grey-bg grey-bg-2"></div>
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="tp-cta-bg" data-background="{{ asset('assets/img/cta/cta-bg.jpg') }}">
               <div class="tp-cta-content tp-inner-font text-center">
                  <h3 class="tp-section-title text-white">{{ $pc->text('shared.cta.title') }}</h3>
                  <p>{{ $pc->html('shared.cta.text') }}</p>
                  @if ($pc->text('shared.cta.button'))
                     <a class="tp-btn-inner white-bg text-black" href="{{ route('contact') }}">{{ $pc->text('shared.cta.button') }}</a>
                  @endif
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- tp-cta-area-end -->
