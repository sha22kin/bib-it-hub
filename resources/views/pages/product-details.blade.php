@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', $product->summary)
@section('og_image', $product->imageUrl())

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
                         <h3 class="breadcrumb__title tp-char-animation">{{ $product->name }} </h3>
                         <div class="breadcrumb__list tp-title-anim">
                            <span class="child-one"><a href="{{ route('home') }}">Home </a></span>
                            <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                            <span class="child-one"><a href="{{ route('products') }}">Our Products </a></span>
                            <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                            <span>{{ $product->name }} </span>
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

          <!-- product-details-area-start -->
          <div class="product-details-area pt-100 pb-60">
             <div class="container">
                <div class="row align-items-center">
                   <div class="col-lg-6 mb-40 wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".2s">
                      <div class="product-details__info">
                         @if ($product->category)<span class="product-details__badge">{{ $product->category }}</span>@endif
                         <h2 class="tp-section-title product-details__title">{{ $product->name }}</h2>
                         @if ($product->tagline)<p class="product-details__tagline">{{ $product->tagline }}</p>@endif
                         @if ($product->summary)<p>{{ $product->summary }}</p>@endif
                         <div class="product-details__btns">
                            <a class="tp-btn-blue-lg purple-bg circle-effect" href="{{ route('contact') }}">{{ $pc->text('products.details.demo_button') }}</a>
                            @if ($product->safeDemoUrl())
                               <a class="tp-btn-grey" href="{{ $product->safeDemoUrl() }}" target="_blank" rel="noopener">{{ $pc->text('products.details.live_button') }} <i class="far fa-arrow-right"></i></a>
                            @endif
                         </div>
                      </div>
                   </div>
                   <div class="col-lg-6 mb-40 wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".4s">
                      <div class="product-details__img">
                         <img class="w-100" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" />
                      </div>
                   </div>
                </div>

                @if ($product->overview)
                <div class="row">
                   <div class="col-12">
                      <div class="product-details__overview mb-60">
                         @foreach (preg_split('/\R\s*\R/', trim($product->overview)) as $paragraph)
                            <p>{!! nl2br(e($paragraph)) !!}</p>
                         @endforeach
                      </div>
                   </div>
                </div>
                @endif

                @if ($product->features)
                <div class="row">
                   <div class="col-12">
                      <h3 class="tp-section-title text-center mt-30 mb-40">{{ $pc->html('products.details.features_title') }}</h3>
                   </div>
                   @foreach ($product->features as $feature)
                   <div class="col-xl-4 col-md-6 mb-30">
                      <div class="product-feature">
                         <span class="product-feature__icon"><i class="far fa-check"></i></span>
                         <div>
                            <h5 class="product-feature__title">{{ $feature['title'] ?? '' }}</h5>
                            <p>{{ $feature['text'] ?? '' }}</p>
                         </div>
                      </div>
                   </div>
                   @endforeach
                </div>
                @endif

                @if ($product->modules || $product->ideal_for)
                <div class="row mt-30">
                   @if ($product->modules)
                   <div class="col-lg-7 mb-30">
                      <div class="product-box">
                         <h4 class="product-box__title">{{ $pc->text('products.details.modules_title') }}</h4>
                         <div class="product-modules">
                            @foreach ($product->modules as $module)<span>{{ $module }}</span>@endforeach
                         </div>
                      </div>
                   </div>
                   @endif
                   @if ($product->ideal_for)
                   <div class="col-lg-5 mb-30">
                      <div class="product-box product-box--purple">
                         <h4 class="product-box__title">{{ $pc->text('products.details.ideal_title') }}</h4>
                         <ul class="product-ideal">
                            @foreach ($product->ideal_for as $item)<li><i class="far fa-check"></i>{{ $item }}</li>@endforeach
                         </ul>
                      </div>
                   </div>
                   @endif
                </div>
                @endif

                @if ($product->gallery_1 || $product->gallery_2)
                <div class="row mt-30">
                   @foreach (['gallery_1', 'gallery_2'] as $g)
                      @if ($product->$g)
                         <div class="col-md-6 mb-30">
                            <div class="product-details__img"><img class="w-100" src="{{ $product::fileUrl($product->$g) }}" alt="{{ $product->name }}" /></div>
                         </div>
                      @endif
                   @endforeach
                </div>
                @endif
             </div>
          </div>
          <!-- product-details-area-end -->

          @if ($related->isNotEmpty())
          <!-- related-products-area-start -->
          <div class="product-area pb-90">
             <div class="container">
                <div class="row">
                   <div class="col-12">
                      <div class="tp-team-section-box text-center mb-50">
                         <h3 class="tp-section-title mb-0 text-black">{{ $pc->text('products.details.related_title') }}</h3>
                      </div>
                   </div>
                </div>
                <div class="row">
                   @foreach ($related as $product)
                      @include('partials.product-card')
                   @endforeach
                </div>
             </div>
          </div>
          <!-- related-products-area-end -->
          @endif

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
