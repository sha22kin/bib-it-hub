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

             <!-- one team -->
             <section class="bib-section bib-section--soft">
                <div class="container">
                   <div class="row align-items-center g-5">
                      <div class="col-lg-6">
                         <img class="bib-split__img" src="{{ asset('assets/img/bib/about.png') }}" alt="" loading="lazy" />
                      </div>
                      <div class="col-lg-6">
                         <span class="bib-tag">One Team</span>
                         <h2 class="bib-title">{{ $pc->text('service.block_1.title') }}</h2>
                         <p class="bib-text">{{ $pc->text('service.block_1.text') }}</p>
                         @if ($pc->text('service.block_1.button'))<a class="bib-btn" href="{{ route('contact') }}">{{ $pc->text('service.block_1.button') }}</a>@endif
                      </div>
                   </div>
                </div>
             </section>

             <!-- quality -->
             <section class="bib-section">
                <div class="container">
                   <div class="row align-items-center g-5">
                      <div class="col-lg-6 order-2 order-lg-1">
                         <span class="bib-tag">Our Promise</span>
                         <h2 class="bib-title">{{ $pc->text('service.block_2.title') }}</h2>
                         <p class="bib-text">{{ $pc->text('service.block_2.text') }}</p>
                         <ul class="bib-checks">
                            @foreach ($pc->lines('service.block_2.points') as $point)<li><i class="fas fa-check"></i>{{ $point }}</li>@endforeach
                         </ul>
                      </div>
                      <div class="col-lg-6 order-1 order-lg-2">
                         <img class="bib-split__img" src="{{ asset('assets/img/bib/process.png') }}" alt="" loading="lazy" />
                      </div>
                   </div>
                </div>
             </section>

             @include('partials.testimonials', ['heading' => 'home.testimonials'])

             @include('partials.faq', ['class' => 'bib-section--soft'])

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
