@extends('layouts.app')

@section('title', $service->category)
@section('meta_description', $service->overview)

@section('content')
@include('partials.top.about')
      @include('partials.header')



    <div id="smooth-wrapper">
       <div id="smooth-content">

          <main>

          <!-- breadcrumb-area-start -->
          <div class="breadcrumb__area breadcrumb-height p-relative blue-bg-2">
             <div class="breadcrumb__shape-1">
                <img src="{{ asset('assets/img/breadcrumb/breadcrumb-shape-1.png') }}" alt="" />
             </div>
             <div class="breadcrumb__shape-2">
                <img src="{{ asset('assets/img/breadcrumb/breadcrumb-shape-2.png') }}" alt="" />
             </div>
             <div class="container">
                <div class="row">
                   <div class="col-xl-8 col-lg-7">
                      <div class="breadcrumb__content">
                         <h3 class="breadcrumb__title tp-char-animation">{{ $service->category }} </h3>
                         <div class="breadcrumb__list tp-title-anim">
                            <span class="child-one"><a href="{{ route('home') }}">Home </a></span>
                            <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                            <span class="child-one"><a href="{{ route('service') }}">Services </a></span>
                            <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                            <span>{{ $service->category }} </span>
                         </div>
                      </div>
                   </div>
                   <div class="col-xl-4 col-lg-5 col-lg-4 text-center text-md-end">
                      <div class="breadcrumb__img p-relative text-start z-index">
                         <img class="z-index-3" src="{{ asset('assets/img/breadcrumb/breadcrumb-3.png') }}" alt="" />
                         <div class="breadcrumb__sub-img wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".4s">
                            <img src="{{ asset('assets/img/breadcrumb/breadcrumb-sub-1.png') }}" alt="" />
                         </div>
                      </div>
                   </div>
                </div>
             </div>
          </div>
          <!-- breadcrumb-area-end -->

          <!-- service-details-area-start -->
          <div class="sv-details-area sv-details-space pt-100 pb-100">
             <div class="container">
                <div class="row">
                   <div class="col-xl-4 col-lg-4">
                      <div class="sv-details-widget">
                         <div class="sv-details-category mb-30">
                            <div class="sv-details-category-title">
                               <h4 class="sv-details-title-sm">Service Category </h4>
                            </div>
                            <div class="sv-details-category-list">
                               <ul>
                                  @foreach ($services as $item)
                                  <li @class(['active' => $item->is($service)])>
                                     <a href="{{ route('service.show', $item) }}"><span>{{ $item->category }} </span><i class="fal fa-angle-right"></i></a>
                                  </li>
                                  @endforeach
                               </ul>
                            </div>
                         </div>
                         @include('partials.erp-promo')
                         <div class="tp-service__dashboard mb-30" data-background="{{ asset('assets/img/service/sv-bg.jpg') }}">
                            <div class="tp-service__top-content">
                               <h3 class="tp-service__title-white">{{ $pc->html('service.sidebar.title') }}</h3>
                               <p>{{ $pc->html('service.sidebar.text') }}</p>
                               <a class="tp-btn-orange tp-btn-hover alt-color-white" href="{{ route('contact') }}">
                                  <span>{{ $pc->text('service.sidebar.button') }}</span>
                                  <b></b>
                               </a>
                            </div>
                            <div class="tp-service__dashdboard-sm-img">
                               <img class="wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".3s" src="{{ asset('assets/img/service/sv-dashbord.png') }}" alt="" />
                            </div>
                         </div>
                         <div class="sv-details-social-box mb-30">
                            <h4 class="sv-details-title-sm">Share it. </h4>
                            <div class="sv-details-social-link">
                               @php $shareUrl = urlencode(url()->current()); @endphp
                               <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                               <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ urlencode($service->category) }}" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                               <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                               <a href="https://wa.me/?text={{ $shareUrl }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
                            </div>
                         </div>
                      </div>
                   </div>
                   <div class="col-xl-8 col-lg-8">
                      <div class="sv-details-wrapper">
                         <div class="sv-details-thumb mb-45">
                            <img class="w-100" src="{{ $service->imageUrl() }}" alt="{{ $service->category }}" />
                         </div>
                         <div class="sv-details-title-box mb-50">
                            <span class="sv-intro-sub">{{ $service->category }}</span>
                            <h4 class="sv-details-title">{!! nl2br(e($service->title)) !!}</h4>
                            @if ($service->overview)
                            <p>{!! nl2br(e($service->overview)) !!} </p>
                            @endif
                         </div>

                         @if (! empty($service->deliverables))
                         <div class="sv-block mb-50">
                            <h4 class="sv-details-text-title pb-10">What’s Included </h4>
                            <ul class="sv-included">
                               @foreach ($service->deliverables as $item)
                               <li><i class="fas fa-check"></i><span>{{ $item }}</span></li>
                               @endforeach
                            </ul>
                         </div>
                         @endif
                         @if (! empty($service->features))
                         <div class="sv-details-text mb-35">
                            <h4 class="sv-details-text-title pb-10">Why Choose {{ $site->site_name }} </h4>
                            <ul>
                               @foreach ($service->features as $feature)
                               <li>
                                  <i class="fal fa-check"></i>
                                  <p>
                                    {{ $feature['title'] }}  <br />
                                     <span>{{ $feature['text'] }} </span>
                                  </p>
                               </li>
                               @endforeach
                            </ul>
                         </div>
                         @endif
                         @if ($service->challenge)
                         <div class="sv-details-text-2 mb-50">
                            <h4 class="sv-details-text-title">The Challenge &amp; Our Solution </h4>
                            <p>{!! nl2br(e($service->challenge)) !!} </p>
                         </div>
                         @endif

                         @if (! empty($service->process))
                         <div class="sv-block mb-50">
                            <h4 class="sv-details-text-title pb-10">How We Work </h4>
                            <div class="row g-3">
                               @foreach ($service->process as $step)
                               <div class="col-md-6">
                                  <div class="sv-step">
                                     <span class="sv-step__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                     <h5 class="sv-step__title">{{ $step['title'] }}</h5>
                                     <p>{{ $step['text'] }}</p>
                                  </div>
                               </div>
                               @endforeach
                            </div>
                         </div>
                         @endif

                         @if (! empty($service->technologies))
                         <div class="sv-block">
                            <h4 class="sv-details-text-title pb-10">Tools &amp; Technologies </h4>
                            <div class="sv-tech">
                               @foreach ($service->technologies as $tech)
                               <span>{{ $tech }}</span>
                               @endforeach
                            </div>
                         </div>
                         @endif
                         @if (! empty($service->faqs))
                         <div class="tp-faq-area pt-50">
                            <div class="container p-0">
                               <div class="row g-0">
                                  <div class="col-xl-12">
                                     <h4 class="sv-details-title">Frequently Asked Questions </h4>
                                     <div class="tp-custom-accordion">
                                        <div class="accordion tp-inner-font" id="accordionExample">
                                           @foreach ($service->faqs as $faq)
                                           @php $open = $loop->count > 1 ? $loop->index === 1 : false; @endphp
                                           <div @class(['accordion-items', 'tp-faq-active' => $open])>
                                              <h2 class="accordion-header" id="faq-heading-{{ $loop->index }}">
                                                 <button @class(['accordion-buttons', 'collapsed' => ! $open]) type="button" data-bs-toggle="collapse" data-bs-target="#faq-{{ $loop->index }}" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="faq-{{ $loop->index }}">
                                                   {{ $faq['question'] }}
                                                    <span class="accordion-btn"></span>
                                                 </button>
                                              </h2>
                                              <div id="faq-{{ $loop->index }}" @class(['accordion-collapse', 'collapse', 'show' => $open]) aria-labelledby="faq-heading-{{ $loop->index }}" data-bs-parent="#accordionExample">
                                                 <div class="accordion-body">
                                                   {!! nl2br(e($faq['answer'])) !!}
                                                 </div>
                                              </div>
                                           </div>
                                           @endforeach
                                        </div>
                                     </div>
                                  </div>
                               </div>
                            </div>
                         </div>
                         @endif
                      </div>
                   </div>
                </div>
             </div>
          </div>
          <!-- service-details-area-end -->

          @include('partials.testimonials', ['heading' => 'home.testimonials'])

          @include('partials.cta-banner')

          </main>

          @include('partials.footers.service-details')


       </div>
    </div>

    <!-- JS here -->
@endsection

@section('scripts')
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/waypoints.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/js/magnific-popup.js') }}"></script>
    <script src="{{ asset('assets/js/counterup.js') }}"></script>
    <script src="{{ asset('assets/js/wow.js') }}"></script>
    <script src="{{ asset('assets/js/nice-select.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.js') }}"></script>
    <script src="{{ asset('assets/js/meanmenu.js') }}"></script>
    <script src="{{ asset('assets/js/tilt.jquery.js') }}"></script>
    <script src="{{ asset('assets/js/isotope-pkgd.js') }}"></script>
    <script src="{{ asset('assets/js/imagesloaded-pkgd.js') }}"></script>
    <script src="{{ asset('assets/js/ajax-form.js') }}"></script>
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/split-text.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollSmoother.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
@endsection
