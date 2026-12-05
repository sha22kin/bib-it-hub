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


             @include('partials.industries', ['mode' => 'grid'])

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
                      @if ($pc->text('about.company.video_url'))
                      <div class="col-xl-4">
                         @if ($pc->text('about.company.video_url'))
                         <div class="ab-company-video">
                            <a class="popup-video" href="{{ $pc->text('about.company.video_url') }}" aria-label="{{ $pc->text('about.company.video_label') }}"><i class="fas fa-play"></i></a>
                            <span>{{ $pc->text('about.company.video_label') }}</span>
                         </div>
                         @endif
                      </div>
                      @endif
                      <div class="{{ $pc->text('about.company.video_url') ? 'col-xl-8' : 'col-12' }}">
                         <div class="row">
                            @foreach (array_slice($pc->items('about.company.stats') ?: \App\Support\SiteFacts::all(), 0, 3) as $i => $stat)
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
                         <img class="bib-split__img" src="{{ asset('assets/img/bib/process.png') }}" alt="" loading="lazy" />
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
             @php $journey = $pc->items('about.timeline.items'); @endphp
             @if ($journey)
             <section class="bib-section bib-section--soft">
                <div class="container">
                   <div class="bib-head text-center">
                      <span class="bib-tag">{{ $pc->text('about.timeline.subtitle') }}</span>
                      <h2 class="bib-title">{{ $pc->text('about.timeline.title') }}</h2>
                   </div>
                   <div class="bib-timeline">
                      @foreach ($journey as $i => $step)
                      <div class="bib-timeline__item">
                         <span class="bib-timeline__dot">{{ $i + 1 }}</span>
                         <span class="bib-timeline__date">{{ $step['date'] }}</span>
                         <h3>{{ str_replace("
", ' ', $step['title']) }}</h3>
                         <p>{{ str_replace("
", ' ', $step['text']) }}</p>
                      </div>
                      @endforeach
                   </div>
                </div>
             </section>
             @endif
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
                   @foreach ($jobs as $job)
                      @include('partials.job-post')
                   @endforeach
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
