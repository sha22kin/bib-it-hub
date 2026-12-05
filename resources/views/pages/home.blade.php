@extends('layouts.app')


@section('content')
@include('partials.top.home')
      @include('partials.header', ['solid' => true])


       <div id="smooth-wrapper">
          <div id="smooth-content">

             <main class="fix">

                <!-- tp-hero-area-start -->
                <div class="tp-hero-area tp-hero-five__ptb-5 p-relative grey-bg-2 fix">
                   <div class="tp-hero-five__shape-2">
                      <img src="{{ asset('assets/img/hero/hero-circle-5-1.png') }}" alt="" />
                   </div>
                   <div class="tp-hero-five__shape-3">
                      <img src="{{ asset('assets/img/hero/hero-circle-5-2.png') }}" alt="" />
                   </div>
                   <div class="tp-hero-five__shape-4">
                      <img src="{{ asset('assets/img/hero/hero-circle-5-3.png') }}" alt="" />
                   </div>
                   <div class="container">
                      <div class="row align-items-center">
                         <div class="col-xl-7 col-lg-6 order-2">
                            <div class="tp-hero-five-section-wrap">
                               <div class="tp-hero-five-section-box z-index">
                                  @php
                                     // first [word] gets the drawn underline, the others are just coloured
                                     $heroLines = preg_split('/\R/', trim($pc->text('home.hero.title')));
                                     $underlined = false;
                                     $heroLines = array_map(function ($line) use (&$underlined) {
                                         return preg_replace_callback('/\[(.+?)\]/u', function ($m) use (&$underlined) {
                                             if ($underlined) {
                                                 return '<span class="child-2">'.$m[1].'</span>';
                                             }
                                             $underlined = true;

                                             return '<span class="child-1 p-relative">'.$m[1].' '.view('partials.hero-underline')->render().'</span>';
                                         }, e(trim($line)));
                                     }, $heroLines);
                                  @endphp
                                  <h3 class="tp-hero-title-5 hero-text-anim-2">
                                     @foreach ($heroLines as $line)
                                        <i><i class="child-2">{!! $line !!} @unless ($loop->last)<br />@endunless</i></i>
                                     @endforeach
                                  </h3>
                                  <p class="wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".5s">{{ $pc->text('home.hero.text') }}</p>
                               </div>
                               <div class="tp-hero-five-btn-box d-flex align-items-center wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".7s">
                                  @if ($pc->text('home.hero.button_1'))<a class="tp-btn-blue-lg purple-bg circle-effect mr-15 mb-20" href="{{ route('contact') }}">{{ $pc->text('home.hero.button_1') }}</a>@endif
                                  @if ($pc->text('home.hero.button_2'))<a class="tp-btn-grey mb-20" href="{{ route('service') }}">{{ $pc->text('home.hero.button_2') }}</a>@endif
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                   <div class="tp-hero-five-2-thumb-main p-relative">
                      <div class="tp-hero-five-2-thumb">
                         <img class="tp-hero-five-2-thumb-inner" src="{{ asset('assets/img/hero/hero-shape-5-1-1.png') }}" alt="" />
                      </div>
                      <div class="tp-hero-five-2-sub-img-1 d-none d-md-block">
                         <img src="{{ asset('assets/img/hero/home-shape-1-1.png') }}" alt="" />
                      </div>
                      <div class="tp-hero-five-2-sub-img-2 d-none d-md-block">
                         <img src="{{ asset('assets/img/hero/home-shape-1-2.png') }}" alt="" />
                      </div>
                   </div>
                </div>
                <!-- tp-hero-area-end -->

                <!-- tp-video-area-start -->
                <div class="tp-vedio-area p-relative pt-120">
                   <div class="container-fluid">
                      <div class="row justify-content-center">
                         <div class="col-xl-10">
                            <div class="tp-vedio-sction-box pb-70">
                               <h4 class="tp-vedio-title">{{ $pc->html('home.video.title') }}</h4>
                            </div>
                         </div>
                      </div>
                      <div class="row">
                         <div class="col-12">
                            <div class="tp-vedio-wrap">
                               @php $videoUrl = $pc->text('home.video.video_url'); @endphp
                               <a @class(['tp-cursor-point-area', 'popup-video' => $videoUrl]) href="{{ $videoUrl ?: '#' }}">
                                  <video class="play-video" id="myVideo" autoplay="" muted="" playsinline="" loop="">
                                     <source src="{{ asset('videos/intro-video.mp4') }}" type="video/mp4">
                                  </source></video>
                               </a>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
                <!-- tp-video-area-end -->


                <!-- tp-fun-fact-area-start -->
                <div class="tp-fun-fact-area tp-fun-fact-2 pt-100 pb-60">
                   <div class="container">
                      <div class="row">
                         <div class="col-12">
                            <div class="tp-fun-fact-section-title text-center pb-60">
                               <h4 class="tp-fun-fact-title">{{ $pc->text('home.stats.title') }}</h4>
                            </div>
                         </div>
                      </div>
                      <div class="row">
                         @foreach (array_slice($pc->items('home.stats.items'), 0, 3) as $i => $stat)
                         <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 mb-60 tp-counter-br">
                            <div class="tp-fun-fact-item bg-color-{{ $i + 1 }} tp-fun-fact-space-{{ $i + 1 }} d-flex align-items-center">
                               <h4>{{ $stat['number'] }} <span>{{ $stat['suffix'] }}</span></h4>
                               <p>{!! $pc->format($stat['label']) !!}</p>
                            </div>
                         </div>
                         @endforeach
                      </div>
                   </div>
                </div>
                <!-- tp-fun-fact-area-end -->

                <!-- tp-service-area-start -->
                <div class="tp-service-area tp-services-five-item-bg-color p-relative fix">
                   <div class="container-fluid p-0">
                      <div class="tp-service-five-bg" data-background="{{ asset('assets/img/service/service-5-1-bg.png') }}"></div>
                      <div class="row g-0 align-items-center">
                         <div class="col-lg-6">
                            <div class="tp-service-five-section-box">
                               <span class="tp-section-subtitle-5">{{ $pc->text('home.services.subtitle') }}</span>
                               <h3 class="tp-section-title-5 pb-15">{{ $pc->html('home.services.title') }}</h3>
                               <p class="pb-20">{{ $pc->text('home.services.text') }}</p>
                               @if ($pc->text('home.services.button'))<a class="tp-btn-yellow-lg text-black" href="{{ route('service') }}">{{ $pc->text('home.services.button') }}</a>@endif
                            </div>
                         </div>
                         <div class="col-lg-6">
                            <div class="row g-0">
                               @foreach (\App\Models\Service::active()->ordered()->take(4)->get() as $homeService)
                               <div class="col-md-6">
                                  <div class="tp-service-five-item z-index">
                                     <div class="tp-services-five-item-bg">
                                        <div class="inner"></div>
                                     </div>
                                     <div class="tp-service-five-wrapper">
                                        <div class="tp-service-five-icon">
                                           <img src="{{ asset('assets/img/service/sv-icon-5-'.($loop->index + 1).'.png') }}" alt="" />
                                        </div>
                                        <div class="tp-service-five-content">
                                           <h3 class="tp-service-five-title-sm"><a href="{{ route('service.show', $homeService) }}">{{ $homeService->category }}</a></h3>
                                           <p>{{ \Illuminate\Support\Str::limit($homeService->title, 80) }}</p>
                                        </div>
                                     </div>
                                     <div class="tp-service-five-btn text-end">
                                        <a href="{{ route('service.show', $homeService) }}" aria-label="{{ $homeService->category }}"><i class="far fa-arrow-right"></i></a>
                                     </div>
                                  </div>
                               </div>
                               @endforeach
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
                <!-- tp-service-area-end -->

                @include('partials.showcase-sliders')

                <!-- tp-cta-area-start -->
                <div class="tp-plan-area tp-plan-space">
                   <div class="container">
                      <div class="row align-items-center">
                         <div class="col-xl-7 col-lg-7 wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".3s">
                            <div class="tp-plan-img-box p-relative">
                            <div class="tp-plan-img-1">
                                  <img src="{{ asset('assets/img/plan/plan-1.png') }}" alt="" />
                            </div> 
                            <div class="tp-plan-img-2 d-none d-sm-block">
                                  <img src="{{ asset('assets/img/plan/plan-2.png') }}" alt="" />
                            </div> 
                            <div class="tp-plan-img-3 d-none d-sm-block">
                                  <img src="{{ asset('assets/img/plan/plan-3.png') }}" alt="" />
                            </div> 
                            <div class="tp-plan-img-4">
                                  <img src="{{ asset('assets/img/plan/plan-4.png') }}" alt="" />
                            </div> 
                            <div class="tp-plan-img-5">
                                  <img src="{{ asset('assets/img/plan/plan-5.png') }}" alt="" />
                            </div> 
                            <div class="tp-plan-img-6 d-none d-sm-block">
                                  <img src="{{ asset('assets/img/plan/plan-6.png') }}" alt="" />
                            </div> 
                            </div>
                         </div>
                         <div class="col-xl-5 col-lg-5 wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".5s">
                            <div class="tp-plan-section-box">
                                  <div class="tp-plan-section-icon pb-30">
                                     <img src="{{ asset('assets/img/cta/cta-title-icon-1.png') }}" alt="" />
                                  </div>
                                  <span class="tp-section-subtitle-5 text-black">{{ $pc->text('home.why.subtitle') }}</span>
                                  <h3 class="tp-section-title-5 text-black pb-15">{{ $pc->html('home.why.title') }}</h3>
                                  <p class=" mb-0 pb-30">{{ $pc->text('home.why.text') }}</p>
                                  <div class="tp-plan-feature">
                                     <ul>
                                        @foreach ($pc->lines('home.why.points') as $point)
                                        <li><i class="far fa-check"></i>{{ $point }}</li>
                                        @endforeach
                                     </ul>
                                  </div>
                            </div> 
                         </div>
                      </div>
                   </div>
                </div>
                <!-- tp-cta-area-end -->

                <!-- tp-cta-area-start -->
                <div class="tp-plan-area tp-plan-2-space fix">
                   <div class="container">
                      <div class="row align-items-center">
                         <div class="col-xl-5 col-lg-5 wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".3s">
                         <div class="tp-plan-section-box">
                               <div class="tp-plan-section-icon pb-30">
                                  <img src="{{ asset('assets/img/cta/cta-title-icon-2.png') }}" alt="" />
                               </div>
                               <span class="tp-section-subtitle-5 text-black">{{ $pc->text('home.process.subtitle') }}</span>
                               <h3 class="tp-section-title-5 text-black pb-25">{{ $pc->html('home.process.title') }}</h3>
                         </div>
                         <div class="tp-custom-accordio-2">
                               <div class="accordion" id="accordionExample">
                                  @foreach ($pc->items('home.process.items') as $i => $step)
                                  <div class="accordion-items">
                                     <h2 class="accordion-header" id="process-head-{{ $i }}">
                                        <button @class(['accordion-buttons', 'collapsed' => $i > 0]) type="button" data-bs-toggle="collapse" data-bs-target="#process-{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="process-{{ $i }}">
                                          {{ $step['title'] }}
                                        </button>
                                     </h2>
                                     <div id="process-{{ $i }}" @class(['accordion-collapse', 'collapse', 'show' => $i === 0]) aria-labelledby="process-head-{{ $i }}" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">{{ $step['text'] }}</div>
                                     </div>
                                  </div>
                                  @endforeach
                               </div>
                         </div>

                         </div>
                         <div class="col-xl-7 col-lg-7  wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".5s">
                            <div class="tp-plan-2-img-box p-relative">
                               <div class="tp-plan-2-img-1">
                                  <img src="{{ asset('assets/img/plan/plan-1-1.png') }}" alt="" />
                            </div> 
                               <div class="tp-plan-2-img-2 d-none d-sm-block">
                                  <img src="{{ asset('assets/img/plan/plan-1-2.png') }}" alt="" />
                            </div> 
                               <div class="tp-plan-2-img-3">
                                  <img src="{{ asset('assets/img/plan/plan-1-3.png') }}" alt="" />
                            </div> 
                               <div class="tp-plan-2-img-4">
                                  <img src="{{ asset('assets/img/plan/plan-1-4.png') }}" alt="" />
                            </div> 
                               <div class="tp-plan-2-img-5 d-none d-sm-block">
                                  <img src="{{ asset('assets/img/plan/plan-1-5.png') }}" alt="" />
                            </div> 
                               <div class="tp-plan-2-img-6 d-none d-sm-block">
                                  <img src="{{ asset('assets/img/plan/plan-1-6.png') }}" alt="" />
                            </div> 
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
                <!-- tp-cta-area-end -->

                @include('partials.testimonials', ['heading' => 'home.testimonials'])

                <!-- tp-feature-area-start -->
                <div class="tp-feature-area grey-bg-3 pt-120 pb-110">
                   <div class="container">
                      <div class="row">
                         <div class="col-12">
                            <div class="tp-feature-five-section-box text-center mb-40">
                               <h3 class="tp-section-title-5 text-black">{{ $pc->html('home.features.title') }}</h3>
                               <p>{{ $pc->text('home.features.text') }}</p>
                            </div>
                         </div>
                      </div>
                      <div class="row gx-0 tp-feature-five-wrapper-main">
                         @foreach (array_slice($pc->items('home.features.items'), 0, 4) as $i => $feature)
                         <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="tp-feature-five-wrapper">
                               <div class="tp-feature-five-item tp-feature-five-item-{{ $i + 1 }} text-center z-index">
                                  <div class="tp-feature-five-icon p-relative">
                                     <img src="{{ asset('assets/img/feature/fea-icon-5-'.($i + 1).'.png') }}" alt="" />
                                     <div class="tp-feature-five-shape-color tp-feature-five-shape-color-{{ $i + 1 }}"></div>
                                  </div>
                                  <div class="tp-feature-five-content">
                                     <h4 class="tp-feature-five-title-sm">{!! $pc->format($feature['title']) !!}</h4>
                                     <p>{!! $pc->format($feature['text']) !!}</p>
                                  </div>
                                  @if ($pc->text('home.features.button'))
                                  <div class="tp-feature-five-btn">
                                     <a class="tp-btn-purple" href="{{ route('service') }}">{{ $pc->text('home.features.button') }}</a>
                                  </div>
                                  @endif
                               </div>
                            </div>
                         </div>
                         @endforeach
                      </div>
                      <div class="row">
                         <div class="col-12">
                            <div class="tp-feature-five-link text-center">
                               <span>{{ $pc->text('home.features.link_text') }} <a href="{{ route('contact') }}">{{ $pc->text('home.features.link_label') }}</a></span>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
                <!-- tp-feature-area-end -->

                <!-- tp-integration-area-start -->
                <div class="tp-intigration-area tp-intigration-five-space fix">
                   <div class="container">
                      <div class="row">
                         <div class="col-12">
                            <div class="tp-intigration-five-wrapper p-relative">
                               <div class="tp-intigration-five-section-box text-center">
                                  <h3 class="tp-section-title-5 pb-10 text-black">{{ $pc->html('home.tech.title') }}</h3>
                                  <p>{{ $pc->html('home.tech.text') }}</p>
                                  <div class="tp-intigration-five-btn">
                                     <a class="tp-btn-blue-lg purple-bg circle-effect-black" href="{{ route('contact') }}">{{ $pc->text('home.tech.button') }}</a>
                                  </div>
                               </div>
                               <div class="tp-intigration-five-circle-img-1 tp-zoom-thumb d-none d-lg-block">
                                  <img src="{{ asset('assets/img/feature/fea-circle-5-1.png') }}" alt="AWS" title="AWS" />
                               </div>
                               <div class="tp-intigration-five-circle-img-2 tp-zoom-thumb d-none d-md-block">
                                  <img src="{{ asset('assets/img/tech/tech-2.png') }}" alt="Laravel" title="Laravel" />
                               </div>
                               <div class="tp-intigration-five-circle-img-3 tp-zoom-thumb d-none d-lg-block">
                                  <img src="{{ asset('assets/img/tech/tech-3.png') }}" alt="React" title="React" />
                               </div>
                               <div class="tp-intigration-five-circle-img-4 tp-zoom-thumb d-none d-md-block">
                                  <img src="{{ asset('assets/img/tech/tech-4.png') }}" alt="Vue.js" title="Vue.js" />
                               </div>
                               <div class="tp-intigration-five-circle-img-5 tp-zoom-thumb d-none d-md-block">
                                  <img src="{{ asset('assets/img/tech/tech-5.png') }}" alt="PHP" title="PHP" />
                               </div>
                               <div class="tp-intigration-five-circle-img-6 tp-zoom-thumb d-none d-lg-block">
                                  <img src="{{ asset('assets/img/tech/tech-6.png') }}" alt="Node.js" title="Node.js" />
                               </div>
                               <div class="tp-intigration-five-circle-img-7 tp-zoom-thumb d-none d-lg-block">
                                  <img src="{{ asset('assets/img/tech/tech-7.png') }}" alt="WordPress" title="WordPress" />
                               </div>
                               <div class="tp-intigration-five-circle-img-8 tp-zoom-thumb d-none d-lg-block">
                                  <img src="{{ asset('assets/img/tech/tech-8.png') }}" alt="Python" title="Python" />
                               </div>
                               <div class="tp-intigration-five-circle-img-9 tp-zoom-thumb d-none d-md-block">
                                  <img src="{{ asset('assets/img/tech/tech-9.png') }}" alt="Flutter" title="Flutter" />
                               </div>
                               <div class="tp-intigration-five-circle-img-10 tp-zoom-thumb d-none d-md-block">
                                  <img src="{{ asset('assets/img/tech/tech-10.png') }}" alt="Android" title="Android" />
                               </div>
                               <div class="tp-intigration-five-circle-img-11 tp-zoom-thumb">
                                  <img src="{{ asset('assets/img/feature/fea-circle-5-11.png') }}" alt="" />
                               </div>
                               <div class="tp-intigration-five-circle-img-12 tp-zoom-thumb">
                                  <img src="{{ asset('assets/img/feature/fea-circle-5-12.png') }}" alt="" />
                               </div>
                               <div class="tp-intigration-five-circle-img-13 tp-zoom-thumb">
                                  <img src="{{ asset('assets/img/feature/fea-circle-5-13.png') }}" alt="" />
                               </div>
                               <div class="tp-intigration-five-circle-img-14 tp-zoom-thumb">
                                  <img src="{{ asset('assets/img/feature/fea-circle-5-14.png') }}" alt="" />
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
                <!-- tp-integration-area-end -->

                <!-- tp-cta-area-start -->
                <div class="tp-cta-area pt-120 pb-120 mb-120 tp-cta-five-bg p-relative" data-background="{{ asset('assets/img/cta/cta-bg-5-1.png') }}">
                <div class="tp-cta-five-shape-1 d-none d-md-block">
                   <img src="{{ asset('assets/img/cta/cta-shape-5-1.png') }}" alt="" />
                </div> 
                <div class="tp-cta-five-shape-2 d-none d-md-block">
                   <img src="{{ asset('assets/img/cta/cta-shape-5-2.png') }}" alt="" />
                </div> 
                   <div class="container-fluid g-0">
                      <div class="row g-0">
                         <div class="col-12">
                            <div class="tp-cta-five-section-box text-center">
                               <span class="tp-section-subtitle-5">{{ $pc->text('home.cta.subtitle') }}</span>
                               <h3 class="tp-section-title-5 pb-30">{{ $pc->html('home.cta.title') }}</h3>
                               <div class="tp-cta-five-btn">
                                  <a class="tp-btn-yellow-lg circle-effect" href="{{ route('contact') }}">{{ $pc->text('home.cta.button') }}</a>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
                <!-- tp-cta-area-end -->


             </main>

             @include('partials.footers.home')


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
    <script src="{{ asset('assets/js/split-text.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
@endsection
