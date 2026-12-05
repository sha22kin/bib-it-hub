@extends('layouts.app')

@section('title', 'Careers')
@section('meta_description', 'Careers at '.$site->site_name.' — work on real websites, software and apps with a friendly team.')

@section('content')
@include('partials.top.about')
      @include('partials.header')


    <div id="smooth-wrapper">
       <div id="smooth-content">

          <main>

             <!-- breadcrumb-area-start -->
             <div class="breadcrumb__area breadcrumb-height p-relative blue-bg-2">
                <div class="container">
                   <div class="breadcrumb__content">
                      <h3 class="breadcrumb__title">Build Your Career With {{ $site->site_name }}</h3>
                      <div class="breadcrumb__list">
                         <span class="child-one"><a href="{{ route('home') }}">Home </a></span>
                         <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                         <span>Careers </span>
                      </div>
                   </div>
                </div>
             </div>
             <!-- breadcrumb-area-end -->

             <!-- why-join-start -->
             <section class="bib-section">
                <div class="container">
                   <div class="bib-head text-center">
                      <span class="bib-tag">Why Join Us</span>
                      <h2 class="bib-title">Grow With a Team That <span>Builds Real Products</span></h2>
                      <p class="bib-lead">We design and build websites, software, mobile apps and ERP systems for real businesses. Join us to learn, ship and grow.</p>
                   </div>
                   <div class="row g-4">
                      @foreach ([
                         ['fa-laptop-code', '#7C5CFC', 'Real Projects', 'Work on live products used by real businesses — not just practice tasks.'],
                         ['fa-graduation-cap', '#22C58C', 'Learn Every Day', 'Modern tools like Laravel, React, Flutter and cloud hosting, with code reviews from seniors.'],
                         ['fa-users', '#FF9F43', 'Helpful Team', 'Ask questions freely. We plan together, share knowledge and solve problems as one team.'],
                         ['fa-chart-line', '#F43F80', 'Grow Your Career', 'Take on more responsibility as you grow — from your first task to leading projects.'],
                      ] as [$icon, $color, $title, $text])
                      <div class="col-lg-3 col-md-6">
                         <div class="bib-feature">
                            <span class="bib-feature__icon" style="--c: {{ $color }}"><i class="fas {{ $icon }}"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                         </div>
                      </div>
                      @endforeach
                   </div>
                </div>
             </section>
             <!-- why-join-end -->

             <!-- tp-job-area-start -->
             <section class="bib-section bib-section--soft" id="open-positions">
                <div class="container">
                   <div class="bib-head text-center">
                      <span class="bib-tag">Current Openings</span>
                      <h2 class="bib-title">Open <span>Positions</span></h2>
                   </div>
                   @forelse ($jobs as $job)
                      @include('partials.job-post')
                   @empty
                      @include('partials.no-jobs')
                   @endforelse
                </div>
             </section>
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
