@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
@include('partials.top.about')
      @include('partials.header', ['solid' => true])


    <div id="smooth-wrapper">
       <div id="smooth-content">

          <main>
             <div class="tp-error-area tp-error-ptb p-relative">
                <div class="tp-error-left-shape">
                   <img src="{{ asset('assets/img/login/error-shape.png') }}" alt="" />
                </div>
                <div class="container">
                   <div class="row">
                      <div class="col-xl-12">
                         <div class="tp-error-content-box text-center mb-40">
                            <img src="{{ asset('assets/img/login/text-404.png') }}" alt="" />
                         </div>
                         <div class="tp-error-text-box text-center">
                            <h4 class="error-title-sm">Oops.! Page Not Found! </h4>
                            <p>The page you are looking for does not exist' </p>
                            <a class="tp-btn-inner tp-btn-hover alt-color-black" href="#">
                               <span> Back To Home </span>
                               <b></b>
                            </a>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
          </main>

          @include('partials.footers.error')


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
    <script src="{{ asset('assets/js/smooth-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollSmoother.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
@endsection
