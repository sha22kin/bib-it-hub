@extends('layouts.app')

@section('title', $project->title)
@section('meta_description', $project->summary)
@section('og_image', $project->imageUrl())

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
                         <h3 class="breadcrumb__title tp-char-animation">{{ $project->title }} </h3>
                         <div class="breadcrumb__list tp-title-anim">
                            <span class="child-one"><a href="{{ route('home') }}">Home </a></span>
                            <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                            <span class="child-one"><a href="{{ route('project') }}">Our Project </a></span>
                            <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                            <span>{{ $project->title }} </span>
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

          <!-- project-details-area-start -->
          <div class="project-details-area pt-100 pb-70">
             <div class="container">
                <div class="row">
                   <div class="col-12">
                      <div class="pd-thumb pd-thumb-flat mb-80">
                         <img class="w-100" src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" />
                      </div>
                   </div>
                </div>
                <div class="row">
                   <div class="col-xl-2 col-lg-2">
                      <div class="pd-details-social-box text-center">
                         <h5 class="pd-details-social-title">Share </h5>
                         <div class="pd-details-social">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                            <a href="https://wa.me/?text={{ urlencode(url()->current()) }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
                         </div>
                      </div>
                   </div>
                   <div class="col-xl-10 col-lg-10">
                      <div class="pd-details-wrapper">
                         <div class="pd-details-info">
                            <h4 class="pd-details-title">{{ $project->title }} </h4>
                            @if ($project->overview)<p>{!! nl2br(e($project->overview)) !!} </p>@endif
                         </div>
                         @if ($project->client || $project->category || $project->url)
                            <div class="pd-details-meta d-flex flex-wrap mb-50">
                               @if ($project->client)<div><span>Client </span><em>{{ $project->client }} </em></div>@endif
                               @if ($project->category)<div><span>Category </span><em>{{ $project->category }} </em></div>@endif
                               @if ($project->url)<div><span>Website </span><em><a href="{{ $project->safeUrl() }}" target="_blank" rel="noopener">Visit site <i class="fal fa-arrow-right"></i></a></em></div>@endif
                            </div>
                         @endif
                         @if ($project->points)
                            <div class="pd-details-overview">
                               <h4 class="pd-details-title">Project Overview </h4>
                               <ul>
                                  @foreach ($project->points as $point)
                                     <li>{{ $point }} </li>
                                  @endforeach
                               </ul>
                            </div>
                         @endif
                         @if ($project->gallery_1 || $project->gallery_2)
                            <div class="pd-details-solution-img-box d-flex">
                               @foreach (['gallery_1', 'gallery_2'] as $g)
                                  @if ($project->$g)
                                     <div class="pd-details-solution-img {{ $loop->first ? 'mr-20' : '' }}">
                                        <img class="w-100" src="{{ $project::fileUrl($project->$g) }}" alt="" />
                                     </div>
                                  @endif
                               @endforeach
                            </div>
                         @endif
                         @if ($project->solution)
                            <div class="pd-details-info">
                               <h4 class="pd-details-title">The Solution </h4>
                               <p>{!! nl2br(e($project->solution)) !!} </p>
                            </div>
                         @endif
                      </div>
                   </div>
                </div>
             </div>
          </div>
          <!-- project-details-area-end -->

          @if ($related->isNotEmpty())
          <!-- related-project-area-start -->
          <div class="inner-project-area pb-90">
             <div class="container">
                <div class="row">
                   <div class="col-12">
                      <div class="tp-team-section-box text-center mb-50">
                         <h3 class="tp-section-title mb-0 text-black">More Projects </h3>
                      </div>
                   </div>
                </div>
                <div class="row">
                   @foreach ($related as $item)
                      <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
                         <div class="inner-project-item">
                            <div class="inner-project-img fix p-relative">
                               <a href="{{ route('project.show', $item) }}"><img class="w-100" src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" /></a>
                               @if ($item->logo)
                                  <div class="inner-project-brand"><img src="{{ $item::fileUrl($item->logo) }}" alt="" /></div>
                               @endif
                            </div>
                            <div class="inner-project-content">
                               @if ($item->category)<span class="inner-project-category-title">{{ $item->category }} </span>@endif
                               <h4 class="inner-project-title"><a href="{{ route('project.show', $item) }}">{{ $item->title }} </a></h4>
                               @if ($item->summary)<p>{{ $item->summary }} </p>@endif
                            </div>
                         </div>
                      </div>
                   @endforeach
                </div>
             </div>
          </div>
          <!-- related-project-area-end -->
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
