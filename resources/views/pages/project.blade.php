@extends('layouts.app')

@section('title', 'Our Project')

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
                         <h3 class="breadcrumb__title tp-char-animation">Our Project </h3>
                         <div class="breadcrumb__list tp-title-anim">
                            <span class="child-one"><a href="{{ route('home') }}">Home </a></span>
                            <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                            <span>Our Project </span>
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

          <!-- project-area-start -->
          <div class="inner-project-area pt-100 pb-90">
             <div class="container">
                <div class="row">
                   <div class="col-12">
                      <div class="tp-team-section-box text-center mb-50">
                         <h5 class="inner-section-subtitle pb-10">Our Work </h5>
                         <h3 class="tp-section-title mb-0 text-black">Recent Projects </h3>
                      </div>
                   </div>
                </div>
                @if ($categories->count() > 1)
                   <div class="row">
                      <div class="col-12">
                         <div class="portfolio-filter masonary-menu text-center mb-35">
                            <button data-filter="*" class="active"><span>Show All </span></button>
                            @foreach ($categories as $category)
                               <button data-filter=".cat-{{ \Illuminate\Support\Str::slug($category) }}"><span>{{ $category }} </span></button>
                            @endforeach
                         </div>
                      </div>
                   </div>
                @endif
                <div class="row grid">
                   @forelse ($projects as $project)
                      <div class="col-xl-3 col-lg-4 col-md-6 grid-item {{ $project->filterClass() }} mb-30">
                         <div class="inner-project-item">
                            <div class="inner-project-img fix p-relative">
                               <a href="{{ route('project.show', $project) }}"><img class="w-100" src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" /></a>
                               @if ($project->logo)
                                  <div class="inner-project-brand">
                                     <img src="{{ $project::fileUrl($project->logo) }}" alt="" />
                                  </div>
                               @endif
                            </div>
                            <div class="inner-project-content">
                               @if ($project->category)<span class="inner-project-category-title">{{ $project->category }} </span>@endif
                               <h4 class="inner-project-title"><a href="{{ route('project.show', $project) }}">{{ $project->title }} </a></h4>
                               @if ($project->summary)<p>{{ $project->summary }} </p>@endif
                            </div>
                         </div>
                      </div>
                   @empty
                      <div class="col-12"><p class="text-center">No projects yet.</p></div>
                   @endforelse
                </div>
             </div>
          </div>
          <!-- project-area-end -->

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
