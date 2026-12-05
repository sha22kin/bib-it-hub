@extends('layouts.app')

@section('title', 'Team')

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
                         <h3 class="breadcrumb__title tp-char-animation">Team Member </h3>
                         <div class="breadcrumb__list tp-title-anim">
                            <span class="child-one"><a href="#">Home </a></span>
                            <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                            <span>Team Member </span>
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

          <!-- tp-team-area-start -->
          <div class="tp-team-area tp-team-inner pt-100 pb-75">
             <div class="container">
                <div class="tp-team-section-wrapper tp-team-inner-section mb-70">
                   <div class="row">
                      <div class="col-xl-12 col-lg-12 col-md-12">
                         <div class="tp-team-section-box text-center">
                            <h5 class="inner-section-subtitle pb-10">Talented Team </h5>
                            <h3 class="tp-section-title mb-0 text-black">Meet our Team Members </h3>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="row">
                   @forelse ($members as $member)
                      @include('partials.team-card', ['about' => false])
                   @empty
                      <div class="col-12">
                         <div class="bib-empty">
                            <span class="bib-empty__icon"><i class="fas fa-users"></i></span>
                            <h3>Team profiles are coming soon</h3>
                            <p>Our designers, developers and marketers will be introduced here shortly. Meanwhile, talk to us about your project — or join the team.</p>
                            <a class="bib-btn" href="{{ route('contact') }}">Talk to Our Team</a>
                            <a class="bib-btn bib-btn--ghost" href="{{ route('career') }}">See Careers</a>
                         </div>
                      </div>
                   @endforelse
                </div>
             </div>
          </div>
          <!-- tp-team-area-end -->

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
