@extends('layouts.app')

@section('title', 'Integrations')

@section('content')
@include('partials.top.about')
      @include('partials.header')


       <div id="smooth-wrapper">
          <div id="smooth-content">

             <main>

             <!-- breadcrumb-area-start -->
             <div class="breadcrumb__area breadcrumb-ptb-3 p-relative blue-bg-2">
                <div class="breadcrumb__shape-1">
                   <img src="{{ asset('assets/img/breadcrumb/breadcrumb-shape-1.png') }}" alt="" />
                </div>
                <div class="breadcrumb__shape-2">
                   <img src="{{ asset('assets/img/breadcrumb/breadcrumb-shape-2.png') }}" alt="" />
                </div>
                <div class="container">
                   <div class="row">
                      <div class="col-xl-5 col-lg-7">
                         <div class="breadcrumb__content z-index-1">
                            <h3 class="breadcrumb__title tp-char-animation">Integrations </h3>
                            <div class="breadcrumb__list wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".4s">
                               <span class="child-one"><a href="#">Home </a></span>
                               <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                               <span>Integrations </span>
                            </div>
                         </div>
                      </div>
                      <div class="col-xl-7 col-lg-5 col-lg-4 text-center text-md-end">
                         <div class="breadcrumb__img p-relative text-start z-index">
                            <img class="z-index-3" src="{{ asset('assets/img/breadcrumb/breadcrumb-4.png') }}" alt="" />
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- breadcrumb-area-end -->

             <!-- tp-feature-area-start -->
             <div class="tp-feature-area pt-100 pb-30">
                <div class="container">
                   <div class="row">
                      <div class="col-12">
                         <div class="tp-feature-five-section-box text-center mb-40">
                            <h3 class="tp-section-title-5 text-black">{{ $pc->html('home.features.title') }}</h3>
                            <p>{{ $pc->text('home.features.text') }}</p>
                         </div>
                      </div>
                   </div>
                   <div class="row gx-0 tp-feature-five-wrapper-main tp-feature-inner">
                      @foreach (array_slice($pc->items('home.features.items'), 0, 4) as $i => $feature)
                      <div class="col-xl-3 col-lg-6 col-md-6">
                         <div class="tp-feature-five-wrapper">
                            <div class="tp-feature-five-item tp-feature-five-item-{{ $i + 1 }} text-center z-index">
                               <div class="tp-feature-five-icon p-relative">
                                  <img src="{{ asset('assets/img/feature/fea-icon-5-'.($i + 1).'.png') }}" alt="" />
                                  <div class="tp-feature-five-shape-color tp-feature-five-shape-color-{{ $i + 1 }}"></div>
                               </div>
                               <div class="tp-feature-five-content">
                                  <h4 class="tp-feature-five-title-sm">{!! $pc->format($feature['title']) !!}</h4>
                                  <p>{!! $pc->format($feature['text']) !!}</p>
                               </div>
                               @if ($pc->text('home.features.button'))
                               <div class="tp-feature-five-btn">
                                  <a class="tp-btn-purple" href="{{ route('service') }}">{{ $pc->text('home.features.button') }}</a>
                               </div>
                               @endif
                            </div>
                         </div>
                      </div>
                      @endforeach
                   </div>
                </div>
             </div>
             <!-- tp-feature-area-end -->

             <!-- tp-integration-area-start -->
             <div class="tp-integration-area pb-130 tp-integration-mlr">
                <div class="container">
                   <div class="row align-items-end tp-integration-section-space">
                      <div class="col-xl-6 col-lg-8">
                         <div class="tp-integration-section-box">
                            <h5 class="tp-integration-subtitle">Technologies </h5>
                            <h3 class="tp-section-title-3">{{ $pc->html('home.tech.title') }}</h3>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="tp-integration-slider-wrapper pt-50 pb-50" data-background="{{ asset('assets/img/integration/integration-bg.jpg') }}">
                   <div class="tp-integration-slider-active">
                      <div class="tp-integration-slider-main">
                         <div class="tp-integration-slider-item">
                            <img src="{{ asset('assets/img/integration/integration-1.png') }}" alt="" />
                         </div>
                      </div>
                      <div class="tp-integration-slider-main">
                         <div class="tp-integration-slider-item">
                            <img src="{{ asset('assets/img/integration/integration-2.png') }}" alt="" />
                         </div>
                      </div>
                      <div class="tp-integration-slider-main">
                         <div class="tp-integration-slider-item">
                            <img src="{{ asset('assets/img/integration/integration-3.png') }}" alt="" />
                         </div>
                      </div>
                      <div class="tp-integration-slider-main">
                         <div class="tp-integration-slider-item">
                            <img src="{{ asset('assets/img/integration/integration-4.png') }}" alt="" />
                         </div>
                      </div>
                   </div>
                   <div class="tp-integration-slider-active-2 carousel-rtl" dir="rtl">
                      <div class="tp-integration-slider-main">
                         <div class="tp-integration-slider-item">
                            <img src="{{ asset('assets/img/integration/integration-5.png') }}" alt="" />
                         </div>
                      </div>
                      <div class="tp-integration-slider-main">
                         <div class="tp-integration-slider-item">
                            <img src="{{ asset('assets/img/integration/integration-6.png') }}" alt="" />
                         </div>
                      </div>
                      <div class="tp-integration-slider-main">
                         <div class="tp-integration-slider-item">
                            <img src="{{ asset('assets/img/integration/integration-7.png') }}" alt="" />
                         </div>
                      </div>
                      <div class="tp-integration-slider-main">
                         <div class="tp-integration-slider-item">
                            <img src="{{ asset('assets/img/integration/integration-8.png') }}" alt="" />
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-integration-area-end -->

             </main>

             @include('partials.footers.price')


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
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollSmoother.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/split-text.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
@endsection
