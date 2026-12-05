{{-- Client reviews slider (Home, Services). Texts: Admin → Page content. --}}
@php $reviews = $pc->items('shared.testimonials.items'); @endphp
@if ($reviews)
<!-- tp-testimonial-area-start -->
<div class="tp-testimonial-area pt-130 pb-130 fix" data-background="{{ asset('assets/img/testimonial/testi-bg-5-1.jpg') }}">
   <div class="container">
      <div class="row align-items-end tp-testimonial-five-section-space">
         <div class="col-md-8">
            <div class="tp-testimonial-five-section-box">
               <span class="tp-section-subtitle-5">{{ $pc->text($heading.'.subtitle') }}</span>
               <h3 class="tp-section-title-5">{{ $pc->html($heading.'.title') }}</h3>
            </div>
         </div>
         <div class="col-md-4">
            <div class="tp-testimonial-five-arrow d-flex align-items-center justify-content-start justify-content-md-end">
               <div class="test-next">
                  <button aria-label="Previous"><i class="far fa-arrow-left"></i></button>
               </div>
               <div class="test-prev">
                  <button aria-label="Next"><i class="far fa-arrow-right"></i></button>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="container-fluid p-0">
      <div class="row g-0">
         <div class="col-12">
            <div class="tp-testimonial-five-slider-section">
               <div class=" swiper-container testimonial-five-slider-active">
                  <div class="swiper-wrapper">
                     @foreach ($reviews as $review)
                     <div class="swiper-slide">
                        <div class="tp-testimonial-five-item">
                           <div class="tp-testimonial-five-wrapper d-flex justify-content-between align-items-center">
                              <div class="tp-testimonial-five-top-info d-flex align-items-center">
                                 <div class="tp-testimonial-five-avata">
                                    <span class="review-initials">{{ collect(preg_split('/\s+/', trim($review['name'])))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}</span>
                                 </div>
                                 <div class="tp-testimonial-five-author-info">
                                    <h4>{{ $review['name'] }}</h4>
                                    <span>{{ $review['role'] }}</span>
                                 </div>
                              </div>
                              <div class="tp-testimonial-five-brand d-none d-sm-block review-stars" aria-label="5 stars">
                                 @for ($s = 0; $s < 5; $s++)<i class="fas fa-star"></i>@endfor
                              </div>
                           </div>
                           <div class="tp-testimonial-five-content">
                              <p>“{{ $review['quote'] }}”</p>
                           </div>
                        </div>
                     </div>
                     @endforeach
                  </div>
               </div>
               <div class="tp-scrollbar"></div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- tp-testimonial-area-end -->
@endif
