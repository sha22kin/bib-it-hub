@extends('layouts.app')

@section('title', 'Service')

@section('content')
@include('partials.top.about')
      @include('partials.header')



    <div id="smooth-wrapper">
       <div id="smooth-content">

          <main>

             <!-- tp-breadcrumb-area-start -->
             <div class="about-banner-area p-relative">
                <div class="about-shape-1 z-index-3">
                   <img src="{{ asset('assets/img/breadcrumb/breadcrumb-shape-1.png') }}" alt="" />
                </div>
                <div class="about-shape-2 z-index-3">
                   <img src="{{ asset('assets/img/breadcrumb/breadcrumb-shape-2.png') }}" alt="" />
                </div>
                <div class="about-banner p-relative z-index fix">
                   <div class="container">
                      <div class="row">
                         <div class="col-xl-12">
                            <div class="about-banner-content">
                               <h4 class="about-banner-title" data-parallax='{"y": 1000, "smoothness": 10}'>
                                  {{ $pc->html('service.banner.title', '', '<span>%s</span>') }}
                               </h4>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-breadcrumb-area-end -->

             <!-- tp-breadcrumb-header-area-start -->
             <div class="about-img-area mb-100 z-index-3">
                <div class="container">
                   <div class="row">
                      <div class="col-12">
                         <div class="about-img about-img-height p-relative" data-background="{{ asset('assets/img/breadcrumb/breadcrumb-2.jpg') }}">
                            <div class="about-img-content">
                               <h4 class="about-img-title" data-parallax='{"y": 1000, "smoothness": 10}'>
                                  {{ $pc->html('service.banner.title', '', '<span>%s</span>') }}
                               </h4>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-breadcrumb-header-area-end -->

             <!-- tp-service-area-strat -->
             <div class="tp-service-area pb-120 z-index">
                <div class="container">
                   <div class="row">
                      <div class="col-xl-12">
                         <div class="tp-service-section-wrapper mb-60 d-flex justify-content-between align-items-end">
                            <h3 class="tp-section-title tp-title-anim">{{ $pc->html('service.list.title') }}</h3>
                               <a class="tp-btn-inner tp-btn-hover alt-color-black wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".3s" href="{{ route('contact') }}">
                                  <span>{{ $pc->text('service.list.button') }}</span>
                                  <b></b>
                               </a>
                         </div>
                      </div>
                   </div>
                   <div class="row justify-content-center">
                      @foreach ($services as $service)
                         @include('partials.service-card')
                      @endforeach
                   </div>
                </div>
             </div>
             <!-- tp-service-area-end -->

             <!-- tp-card-area-start -->
             <div class="tp-card-area tp-card-space pt-100 pb-175">
                <div class="container">
                   <div class="row">
                      <div class="col-xl-6 col-lg-6 wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".3s">
                         <div class="tp-card-thumb-wrapper p-relative">
                            <div class="tp-card-main-img">
                               <img src="{{ asset('assets/img/card/card-bg.png') }}" alt="" />
                            </div>
                            <div class="tp-card-img-1">
                               <img src="{{ asset('assets/img/card/card-shape-1.png') }}" alt="" />
                            </div>
                            <div class="tp-card-img-2 d-none d-sm-block">
                               <img src="{{ asset('assets/img/card/card-img-1.png') }}" alt="" />
                            </div>
                            <div class="tp-card-img-3 d-none d-sm-block">
                               <img src="{{ asset('assets/img/card/card-img-2.png') }}" alt="" />
                            </div>
                            <div class="tp-card-img-4 d-none d-sm-block">
                               <img src="{{ asset('assets/img/card/card-img-3.png') }}" alt="" />
                            </div>
                            <div class="tp-card-img-5">
                               <img src="{{ asset('assets/img/card/card-img-4.png') }}" alt="" />
                            </div>
                         </div>
                      </div>
                      <div class="col-xl-6 col-lg-6 wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".5s">
                         <div class="tp-card-title-box">
                            <h3 class="tp-section-title pb-15">{{ $pc->text('service.block_1.title') }}</h3>
                            <p>{{ $pc->text('service.block_1.text') }}</p>
                               <a class="tp-btn-inner tp-btn-hover alt-color-black" href="{{ route('contact') }}">
                                  <span>{{ $pc->text('service.block_1.button') }}</span>
                                  <b></b>
                               </a>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-card-area-end -->

             <!-- tp-sales-area-start -->
             <div class="tp-sales-area tp-sales-space">
                <div class="container">
                   <div class="row align-items-center">
                      <div class="col-xl-6 col-lg-6 order-1 order-md-1 wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".3s">
                         <div class="tp-sales-section-box pb-20">
                            <h3 class="tp-section-title pb-15">{{ $pc->text('service.block_2.title') }}</h3>
                            <p>{{ $pc->text('service.block_2.text') }}</p>
                         </div>
                         <div class="tp-sales-feature">
                            <ul>
                               @foreach (array_slice($pc->lines('service.block_2.points'), 0, 3) as $i => $point)
                               <li class="{{ ['yellow-1', 'purple-2', 'green-3'][$i] }}"><span><i class="far fa-check"></i>  <em>{{ $point }}</em></span></li>
                               @endforeach
                            </ul>
                         </div>
                      </div>
                      <div class="col-xl-6 col-lg-6 order-0 order-md-2 wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".5s">
                         <div class="tp-sales-img-wrapper p-relative text-end">
                            <div class="tp-sales-main-thumb">
                               <img src="{{ asset('assets/img/card/sale-1.png') }}" alt="" />
                            </div>
                            <div class="tp-sales-sub-img-1">
                               <img src="{{ asset('assets/img/card/sale-2.png') }}" alt="" />
                            </div>
                            <div class="tp-sales-sub-img-2 d-none d-sm-block">
                               <img src="{{ asset('assets/img/card/sale-3.png') }}" alt="" />
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-sales-area-end -->

             @include('partials.testimonials', ['heading' => 'home.testimonials'])

             <!-- tp-faq-area-start -->
             <div class="tp-faq-area pt-140 pb-120">
                <div class="container">
                   <div class="row">
                      <div class="col-xl-6 col-lg-6 wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".3s">
                         <div class="tp-faq-left-wrapper p-relative">
                            <div class="tp-faq-section-box tp-inner-font tp-inner-faq-box pb-20">
                               <h4 class="inner-section-subtitle">{{ $pc->text('service.faq.subtitle') }}</h4>
                               <h3 class="tp-section-title">{{ $pc->text('service.faq.title') }}</h3>
                               <p>{{ $pc->text('service.faq.text') }}</p>
                            </div>
                            <div class="tp-faq-btn">
                               <a class="tp-btn-inner tp-btn-hover alt-color-black" href="{{ route('contact') }}">
                                  <span>{{ $pc->text('service.faq.button') }}</span>
                                  <b></b>
                               </a>
                            </div>
                            <div class="tp-faq-img">
                               <img src="{{ asset('assets/img/faq/faq-1.png') }}" alt="" />
                            </div>
                            <div class="tp-faq-border-shape d-none">
                               <img src="{{ asset('assets/img/faq/faq-border-shape.png') }}" alt="" />
                            </div>
                         </div>
                      </div>
                      <div class="col-xl-6 col-lg-6 wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".5s">
                         <div class="tp-custom-accordion">
                            <div class="accordion tp-inner-font" id="accordionExample">
                               @foreach ($pc->items('service.faq.items') as $i => $faq)
                               <div @class(['accordion-items', 'tp-faq-active' => $i === 0])>
                                  <h2 class="accordion-header" id="faq-head-{{ $i }}">
                                     <button @class(['accordion-buttons', 'collapsed' => $i > 0]) type="button" data-bs-toggle="collapse" data-bs-target="#faq-{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="faq-{{ $i }}">
                                       {{ $faq['question'] }}
                                        <span class="accordion-btn"></span>
                                     </button>
                                  </h2>
                                  <div id="faq-{{ $i }}" @class(['accordion-collapse', 'collapse', 'show' => $i === 0]) aria-labelledby="faq-head-{{ $i }}" data-bs-parent="#accordionExample">
                                     <div class="accordion-body">{{ $faq['answer'] }}</div>
                                  </div>
                               </div>
                               @endforeach
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-faq-area-end -->

             @include('partials.cta-banner')

          </main>

          @include('partials.footers.about')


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
