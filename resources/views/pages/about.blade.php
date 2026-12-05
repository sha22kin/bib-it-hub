@extends('layouts.app')

@section('title', 'About')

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
                            <div class="about-banner-content z-index-5">
                               <h4 class="about-banner-title" data-parallax='{"y": 1000, "smoothness": 10}'>
                                  {{ $pc->html('about.banner.title', '', '<span>%s</span>') }}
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
                                  {{ $pc->html('about.banner.title', '', '<span>%s</span>') }}
                               </h4>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-breadcrumb-header-area-end -->


             <!--ab-brand-area-start -->
             <div class="ab-brand-area">
                <div class="container">
                   <div class="ab-brand-border-bottom pb-90">
                      <div class="row">
                         <div class="col-12">
                            <div class="ab-brand-section-box text-center mb-50">
                               <h4 class="ab-brand-title">{{ $pc->text('about.brands.title') }}</h4>
                               <p>{{ $pc->text('about.brands.text') }}</p>
                            </div>
                         </div>
                      </div>
                      <div class="row justify-content-center">
                         <div class="col-xl-10">
                            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 justify-content-center">
                               <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".2s">
                                  <div class="ab-brand-item mb-25">
                                     <img src="{{ asset('assets/img/brand/brand-inner-1.png') }}" alt="" />
                                  </div>
                               </div>
                               <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".4s">
                                  <div class="ab-brand-item mb-25">
                                     <img src="{{ asset('assets/img/brand/brand-inner-2.png') }}" alt="" />
                                  </div>
                               </div>
                               <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".6s">
                                  <div class="ab-brand-item mb-25">
                                     <img src="{{ asset('assets/img/brand/brand-inner-3.png') }}" alt="" />
                                  </div>
                               </div>
                               <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".8s">
                                  <div class="ab-brand-item mb-25">
                                     <img src="{{ asset('assets/img/brand/brand-inner-4.png') }}" alt="" />
                                  </div>
                               </div>
                               <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".9s">
                                  <div class="ab-brand-item mb-25">
                                     <img src="{{ asset('assets/img/brand/brand-inner-5.png') }}" alt="" />
                                  </div>
                               </div>
                               <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1s">
                                  <div class="ab-brand-item mb-25">
                                     <img src="{{ asset('assets/img/brand/brand-inner-6.png') }}" alt="" />
                                  </div>
                               </div>
                               <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.1s">
                                  <div class="ab-brand-item mb-25">
                                     <img src="{{ asset('assets/img/brand/brand-inner-7.png') }}" alt="" />
                                  </div>
                               </div>
                               <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.2s">
                                  <div class="ab-brand-item mb-25">
                                     <img src="{{ asset('assets/img/brand/brand-inner-8.png') }}" alt="" />
                                  </div>
                               </div>
                               <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.3s">
                                  <div class="ab-brand-item mb-25">
                                     <img src="{{ asset('assets/img/brand/brand-inner-9.png') }}" alt="" />
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!--ab-brand-area-end -->

             <!--ab-company-area-start -->
             <div class="ab-company-area pt-105 pb-100">
                <div class="container">
                   <div class="row ab-company-section-space">
                      <div class="col-xl-6">
                         <div class="ab-company-section-box">
                            <h4 class="inner-section-subtitle">{{ $pc->text('about.company.subtitle') }}</h4>
                            <h3 class="tp-section-title">{{ $pc->html('about.company.title') }}</h3>
                         </div>
                      </div>
                      <div class="col-xl-6 wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".5s">
                         <div class="ab-company-right">
                            <div class="ab-company-section-text">
                               @foreach ($pc->lines('about.company.paragraphs') as $paragraph)
                                  <p @class(['pb-10' => ! $loop->last])>{!! $pc->format($paragraph) !!}</p>
                               @endforeach
                            </div>
                         </div>
                      </div>
                   </div>
                   <div class="row align-items-center">
                      <div class="col-xl-4">
                         @if ($pc->text('about.company.video_url'))
                         <div class="ab-company-video">
                            <a class="popup-video" href="{{ $pc->text('about.company.video_url') }}" aria-label="{{ $pc->text('about.company.video_label') }}"><i class="fas fa-play"></i></a>
                            <span>{{ $pc->text('about.company.video_label') }}</span>
                         </div>
                         @endif
                      </div>
                      <div class="col-xl-8">
                         <div class="row">
                            @foreach (array_slice($pc->items('about.company.stats'), 0, 3) as $i => $stat)
                            <div class="col-md-4 col-sm-4 mb-40">
                               <div @class(['ab-company-fun-fact-wrap d-flex', 'justify-content-start' => $i === 0, 'justify-content-md-center justify-content-left' => $i > 0, 'ab-company-border-none' => $loop->last])>
                                  <div class="ab-company-fun-fact">
                                     <span>{{ $stat['top'] }}</span>
                                     <h4>{{ $stat['number'] }} <em>{{ $stat['suffix'] }}</em></h4>
                                     <p>{{ $stat['label'] }}</p>
                                  </div>
                               </div>
                            </div>
                            @endforeach
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!--ab-company-area-end -->

             <!-- tp-about-area-start -->
             <div class="tp-about__area tp-about__pt-pb pb-160">
                <div class="container">
                   <div class="row align-items-center">
                      <div class="col-xl-6 col-lg-6 wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".2s">
                         <div class="tp-about__img-wrapper text-center text-lg-end p-relative">
                            <div class="tp-about__bg-shape">
                               <img src="{{ asset('assets/img/about/about-bg-shape.png') }}" alt="" />
                            </div>
                            <div class="tp-about__main-img z-index">
                               <img src="{{ asset('assets/img/about/about-2.jpg') }}" alt="" />
                            </div>
                            <div class="tp-about__sub-img-1 d-none d-sm-block z-index-3">
                               <img src="{{ asset('assets/img/about/about-1.jpg') }}" alt="" />
                            </div>
                            <div class="tp-about__sub-img-2 d-none d-sm-block">
                               <img src="{{ asset('assets/img/about/about-3.jpg') }}" alt="" />
                            </div>
                            <div class="tp-about__sub-img-3 d-none d-sm-block z-index-3">
                               <img src="{{ asset('assets/img/about/about-5.png') }}" alt="" />
                            </div>
                         </div>
                      </div>
                      <div class="col-xl-6 col-lg-6 wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".6s">
                         <div class="tp-about__right">
                            <div class="tp-about__section-box">
                               <h4 class="tp-section-subtitle">{{ $pc->text('about.mission.subtitle') }}</h4>
                               <h3 class="tp-section-title mb-15">{{ $pc->html('about.mission.title') }}</h3>
                               <p>{{ $pc->text('about.mission.text') }}</p>
                            </div>
                            <div class="tp-about__list">
                               <ul>
                                  @foreach ($pc->lines('about.mission.points') as $point)
                                  <li><i class="fal fa-check"></i>{{ $point }}</li>
                                  @endforeach
                               </ul>
                            </div>
                            <div class="tp-about__btn">
                               <a class="tp-btn tp-btn-inner tp-btn-hover alt-color-black" href="{{ route('contact') }}">
                                  <span>{{ $pc->text('about.mission.button') }}</span>
                                  <b></b>
                               </a>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-about-area-end -->

             <!-- tp-team-area-start -->
             @if ($leaders->isNotEmpty())
             <div class="tp-team-area grey-bg pt-120 pb-95">
                <div class="container">
                   <div class="tp-team-section-wrapper tp-team-inner-section mb-70">
                      <div class="row align-items-end">
                         <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="tp-team-section-box text-center text-sm-start">
                               <h5 class="inner-section-subtitle pb-10">{{ $pc->text('about.team.subtitle') }}</h5>
                               <h3 class="tp-section-title mb-0 text-black">{{ $pc->text('about.team.title') }}</h3>
                            </div>
                         </div>
                         <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="tp-team-top-content text-center text-md-end">
                               <a class="tp-btn-inner tp-btn-hover alt-color-orange" href="{{ route('team') }}">
                                  <span>View All </span>
                                  <b></b>
                               </a>
                            </div>
                         </div>
                      </div>
                   </div>
                   <div class="row">
                      @foreach ($leaders as $member)
                         @include('partials.team-card', ['about' => true])
                      @endforeach
                   </div>
                </div>
             </div>
             @endif
             <!-- tp-team-area-end -->

             <!-- tp-journey-area-start -->
             <div class="journey-area p-relative fix">
                <div class="journey-grey-bg grey-bg"></div>
                <div class="container">
                   <div class="row">
                      <div class="col-12">
                         <div class="journey-section-box">
                            <h5 class="inner-section-subtitle pb-10">{{ $pc->text('about.timeline.subtitle') }}</h5>
                            <h3 class="ab-brand-title pb-0 mb-0">{{ $pc->text('about.timeline.title') }}</h3>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="container-fluid g-0">
                   <div class="row g-0">
                      <div class="col-xl-12">
                         <div class="journey-slider-wrapper">
                            <div class="swiper-container journey-slider-active">
                               <div class="swiper-wrapper">
                                  @foreach ($pc->items('about.timeline.items') as $i => $step)
                                  <div class="swiper-slide">
                                     <div class="journey-slider-item p-relative">
                                        <div class="journey-stroke-text">
                                           <h2>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</h2>
                                        </div>
                                        <div class="journey-slider-meta">
                                        <span>{{ $step['date'] }}</span>
                                        </div>
                                        <div class="journey-slider-content">
                                           <h4 class="journey-slider-title">{!! $pc->format($step['title']) !!}</h4>
                                           <p>{!! $pc->format($step['text']) !!}</p>
                                        </div>
                                     </div>
                                  </div>
                                  @endforeach
                               </div>
                            </div>
                            <div class="tp-scrollbar"></div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-journey-area-end -->

             <!-- tp-job-area-start -->
             @if ($jobs->isNotEmpty())
             <div class="job-area pt-120 pb-120">
                <div class="container">
                   <div class="row">
                      <div class="col-xl-12">
                         <div class="job-section-box text-center mb-40">
                            <h4 class="inner-section-subtitle">{{ $pc->text('about.jobs.subtitle') }}</h4>
                            <h3 class="tp-section-title">{{ $pc->html('about.jobs.title') }}</h3>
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
             @endif
             <!-- tp-job-area-end -->

             @include('partials.cta-banner')

          </main>

          @include('partials.footers.about')


    </div>
    </div>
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
