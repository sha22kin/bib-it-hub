@extends('layouts.app')

@section('title', 'Blog')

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
                      <div class="col-xl-9 col-lg-7">
                         <div class="breadcrumb__content">
                            <h3 class="breadcrumb__title tp-char-animation">Read our blogs </h3>
                            <div class="breadcrumb__list wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".4s">
                               <span class="child-one"><a href="{{ route('home') }}">Home </a></span>
                               <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                               <span>Blog </span>
                            </div>
                         </div>
                      </div>
                      <div class="col-xl-3 col-lg-5 col-lg-4 text-center text-md-end">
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

             <!-- blog-grid-area-start -->
             @if ($featured->isNotEmpty())
             <div class="blog-grid-area pt-100 pb-100">
                <div class="container">
                   <div class="row">
                      <div class="col-12">
                         <div class="blog-grid-arrow p-relative">
                            <div class="grid-next d-none d-sm-block">
                               <button>
                                  <i class="far fa-angle-left"></i>
                                  <svg width="36" height="100" viewbox="0 0 36 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                     <path d="M4.99999 14C0 7.5 0.5 3.5 0 0L-0.000484467 99.5C-0.000415802 96.7234 1.00003 88 23 71.5C44.9999 55 32.5 37.1667 24 30.5C19.8333 27.1667 9.48375 19.8289 4.99999 14Z" fill="white"></path>
                                  </svg>
                               </button>
                            </div>
                            <div class="grid-prev d-none d-sm-block">
                               <button>
                                  <i class="far fa-angle-right"></i>
                                  <svg width="36" height="100" viewbox="0 0 36 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                     <path d="M30.3164 14C35.3164 7.5 34.8164 3.5 35.3164 0L35.3169 99.5C35.3168 96.7234 34.3164 88 12.3164 71.5C-9.68354 55 2.81642 37.1667 11.3164 30.5C15.4831 27.1667 25.8327 19.8289 30.3164 14Z" fill="white"></path>
                                  </svg>
                               </button>
                            </div>
                            <div class="swiper-container blog-grid-slider-active">
                               <div class="swiper-wrapper">
                                  @foreach ($featured as $post)
                                  <div class="swiper-slide">
                                     <div class="blog-grid-slider blog-grid-slider-bg d-flex align-items-center blog-grid-slider-height" data-background="{{ $post->coverUrl() }}">
                                        <div class="blog-grid-slider-wrapper">
                                           <div class="blog-grid-slider-meta">
                                              @if ($post->category)<span class="child-one">{{ $post->category }} </span>@endif
                                              <span class="child-two">{{ $post->dateLabel() }} </span>
                                           </div>
                                           <div class="blog-grid-slider-title-box">
                                              <h4 class="blog-grid-slider-title"><a href="{{ route('blog.show', $post) }}">{{ $post->title }} </a></h4>
                                              @if ($post->excerpt)<p>{{ $post->excerpt }} </p>@endif
                                           </div>
                                           @if ($post->author_name)
                                              <div class="tp-blog-author-info-box blog-grid-avata-box d-flex align-items-center">
                                                 <div class="tp-blog-avata">
                                                    <img src="{{ $post->avatarUrl() }}" alt="" />
                                                 </div>
                                                 <div class="tp-blog-author-info">
                                                    <h5>{{ $post->author_name }} </h5>
                                                    @if ($post->author_role)<span>{{ $post->author_role }} </span>@endif
                                                 </div>
                                              </div>
                                           @endif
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
             </div>
             @endif
             <!-- blog-grid-area-end -->

             <!--Portfolio Start-->
             <div class="portfolio blog-grid-inner mb-80">
                <div class="container">
                   <div class="row justify-content-center">
                      <div class="col-lg-8">
                         <div class="tp-about__section-box text-center mb-40">
                            <h4 class="inner-section-subtitle">Blog &amp; Guides </h4>
                            <h3 class="tp-section-title">Ideas To Grow <span>Your Business</span></h3>
                            <p>Practical guides on websites, software, ERP and digital marketing from the {{ $site->site_name }} team.</p>
                         </div>
                      </div>
                   </div>
                   @if ($filter)
                   <div class="row">
                      <div class="col-12 text-center mb-35 blog-filter-info">
                         @foreach ($filter as $label => $value)<span>{{ $label }}: <b>{{ $value }}</b> </span>@endforeach
                         <a href="{{ route('blog') }}">Clear <i class="fal fa-times"></i></a>
                      </div>
                   </div>
                   @elseif ($categories->count() > 1)
                   <div class="row">
                      <div class="col-xl-12">
                         <div class="portfolio-filter masonary-menu text-center mb-35">
                            <button data-filter="*" class="active"><span>All </span></button>
                            @foreach ($categories as $category)
                               <button data-filter=".cat-{{ \Illuminate\Support\Str::slug($category) }}"><span>{{ $category }} </span></button>
                            @endforeach
                         </div>
                      </div>
                   </div>
                   @endif
                   <div class="row grid blog-grid-inner">
                      @forelse ($posts as $post)
                         <div class="col-xl-4 col-lg-6 col-md-6 mb-30 grid-item {{ $post->filterClass() }}">
                            @include('partials.blog-card')
                         </div>
                      @empty
                         <div class="col-12"><p class="text-center">No posts found.</p></div>
                      @endforelse
                   </div>
                   @include('partials.blog-pagination', ['paginator' => $posts])
                </div>
             </div>
             <!--Portfolio End-->

             @include('partials.cta-banner')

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
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollSmoother.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/split-text.min.js') }}"></script>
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
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
@endsection
