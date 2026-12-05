@extends('layouts.app')

@section('title', 'Careers')

@section('content')
@include('partials.top.about')
      @include('partials.header')


    <div id="smooth-wrapper">
       <div id="smooth-content">

          <main>

             <!-- breadcrumb-area-start -->
             <div class="breadcrumb__area breadcrumb-height-3 p-relative blue-bg-2 fix">
                <div class="breadcrumb__shape-1">
                   <img src="{{ asset('assets/img/breadcrumb/breadcrumb-shape-1.png') }}" alt="" />
                </div>
                <div class="breadcrumb__shape-2">
                   <img src="{{ asset('assets/img/breadcrumb/breadcrumb-shape-2.png') }}" alt="" />
                </div>
                <div class="container">
                   <div class="breadcrumb__content-wrap">
                      <div class="row justify-content-center">
                         <div class="col-xl-12">
                            <div class="breadcrumb__content text-center z-index-3 mb-60">
                               <h3 class="breadcrumb__title">Build Your Career With  <br /> The Lemon Team </h3>
                               <div class="breadcrumb__text">
                                  <p>Work without distraction on your own or with your team. </p>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- breadcrumb-area-end -->

             <!-- carrer-banner-area-start -->
             <div class="carrer-banner-area carrer-banner-space">
                <div class="container">
                   <div class="row align-items-center">
                      <div class="col-xl-3 col-lg-3 col-md-6">
                         <div class="carrer-banner-img-item">
                            <img src="{{ asset('assets/img/career/image-1.png') }}" alt="" />
                         </div>
                      </div>
                      <div class="col-xl-6 col-lg-6 col-md-6">
                         <div class="carrer-banner-img-item parallax-main">
                            <img class="parallax-img" src="{{ asset('assets/img/career/image-2.png') }}" alt="" data-parallax='{"y": 300, "smoothness": 10}' />
                         </div>
                      </div>
                      <div class="col-xl-3 col-lg-3 d-none d-lg-block">
                         <div class="carrer-banner-img-item mb-20">
                            <img src="{{ asset('assets/img/career/image-3.png') }}" alt="" />
                         </div>
                         <div class="carrer-banner-img-item">
                            <img src="{{ asset('assets/img/career/image-4.png') }}" alt="" />
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- carrer-banner-area-end -->

             <!-- tp-platform-area-start -->
             <div class="tp-platform-area tp-platform-inner pt-120 p-relative z-index">
                <div class="container">
                   <div class="row align-items-end mb-60">
                      <div class="col-xl-7 col-lg-6 wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".3s">
                         <div class="tp-platform-section-box">
                            <h5 class="inner-section-subtitle pb-10">What we offer </h5>
                            <h3 class="tp-section-title">Our Platform </h3>
                         </div>
                      </div>
                      <div class="col-xl-5 col-lg-6  wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".5s">
                         <div class="tp-platform-text">
                            <p>Explore how Avalance can help you toassess security
                              controls continuously.
                            </p>
                         </div>
                      </div>
                   </div>
                   <div class="row align-items-center">
                      <div class="col-xl-2 col-lg-2 d-none d-xl-block">
                         <div class="tp-platform-img-box">
                            <img src="{{ asset('assets/img/payment/platform-1.png') }}" alt="" />
                         </div>
                      </div>
                      <div class="col-xl-10 col-lg-12">
                         <div class="row-custom-wrapper">
                            <div class="row-custom">
                               <div class="col-custom">
                                  <div class="tp-panel-item">
                                     <div class="tp-panel-content">
                                        <span>01. </span>
                                        <h4 class="tp-panel-title child-one">Firewall & VPN </h4>
                                     </div>
                                  </div>
                                  <div class="tp-panel-item-2">
                                     <div class="tp-panel-content-2">
                                        <span>01. </span>
                                        <h4 class="tp-panel-title-2">Live Security </h4>
                                        <p>Blocks infected website tracking
                                          programs and annoying. </p>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-custom">
                                  <div class="tp-panel-item">
                                     <div class="tp-panel-content">
                                        <span>02. </span>
                                        <h4 class="tp-panel-title child-two">Hack Protection </h4>
                                     </div>
                                  </div>
                                  <div class="tp-panel-item-2">
                                     <div class="tp-panel-content-2">
                                        <span>02. </span>
                                        <h4 class="tp-panel-title-2">Hack Protection </h4>
                                        <p>Blocks infected website tracking
                                          programs and annoying. </p>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-custom active">
                                  <div class="tp-panel-item">
                                     <div class="tp-panel-content">
                                        <span>03. </span>
                                        <h4 class="tp-panel-title child-three">Live Security </h4>
                                     </div>
                                  </div>
                                  <div class="tp-panel-item-2">
                                     <div class="tp-panel-content-2">
                                        <span>03. </span>
                                        <h4 class="tp-panel-title-2">Live Security </h4>
                                        <p>Blocks infected website tracking
                                          programs and annoying. </p>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-custom">
                                  <div class="tp-panel-item">
                                     <div class="tp-panel-content">
                                        <span>04. </span>
                                        <h4 class="tp-panel-title child-four">Online Support </h4>
                                     </div>
                                  </div>
                                  <div class="tp-panel-item-2">
                                     <div class="tp-panel-content-2">
                                        <span>04. </span>
                                        <h4 class="tp-panel-title-2">Online Support </h4>
                                        <p>Blocks infected website tracking
                                          programs and annoying. </p>
                                     </div>
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-platform-area-end -->

             <!-- tp-job-area-start -->
             <div class="job-area pt-120 pb-120">
                <div class="container">
                   <div class="row">
                      <div class="col-xl-12">
                         <div class="job-section-box text-center mb-40">
                            <h3 class="tp-section-title">Open Positions </h3>
                            <p>Borem ipsum dolor sit amet, consectetur adipiscing elit. Nulla scelerisque tristique  <br />
                              Et amet risus enim molestie sit purus sit. </p>
                         </div>
                      </div>
                   </div>
                   @forelse ($jobs as $job)
                      @include('partials.job-post')
                   @empty
                      <p class="text-center">No open positions right now.</p>
                   @endforelse
                </div>
             </div>
             <!-- tp-job-area-end -->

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
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollSmoother.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
@endsection
