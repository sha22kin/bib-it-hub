@extends('layouts.app')

@section('title', 'Contact')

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
                            <div class="about-banner-content">
                               <h4 class="about-banner-title" data-parallax='{"y": 1000, "smoothness": 10}'>
                                  {{ $pc->html('contact.banner.title', '', '<span>%s</span>') }}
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
                         <div class="about-img about-img-height p-relative" data-background="{{ asset('assets/img/contact/contact-banner.jpg') }}">
                            <div class="about-img-content">
                               <h4 class="about-img-title" data-parallax='{"y": 1000, "smoothness": 10}'>
                                  {{ $pc->html('contact.banner.title', '', '<span>%s</span>') }}
                               </h4>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!-- tp-breadcrumb-header-area-end -->

             <!-- tp-contact-area-strat -->
             <div class="bib-section pt-0 pb-0">
                <div class="container">
                   <div class="row g-4">
                      @foreach (array_slice($pc->items('contact.offices.items'), 0, 3) as $i => $office)
                      <div class="col-lg-4 col-md-6">
                         <div @class(['bib-info-card', 'bib-info-card--main' => $i === 1])>
                            @if ($i === 1 && $pc->text('contact.offices.badge'))<span class="bib-info-card__badge">{{ $pc->text('contact.offices.badge') }}</span>@endif
                            <span class="bib-info-card__icon"><i class="fas {{ ['fa-headset', 'fa-building', 'fa-globe-asia'][$i] }}"></i></span>
                            <h5>{{ $office['title'] }}</h5>
                            <p>{!! $pc->format($office['text']) !!}</p>
                         </div>
                      </div>
                      @endforeach
                   </div>
                </div>
             </div>

             <div class="contact-form-area bib-contact-form">
                <div class="container">
                   <div class="row gx-0">
                      <div class="col-xl-5 col-lg-6">
                         <div class="contact-form-left">
                            <div class="contact-form-section-box pb-80">
                               <h5 class="inner-section-subtitle">{{ $pc->text('contact.form.subtitle') }}</h5>
                               <h4 class="tp-section-title pb-10">{{ $pc->html('contact.form.title_1') }} {{ $pc->text('contact.form.title_2') }}</h4>
                               <p>{{ $pc->html('contact.form.text') }}</p>
                            </div>
                            <div class="contact-form-social-box p-relative">
                               @if ($site->socials())
                               <div class="contact-form-social-item">
                                  @include('partials.social-links')
                               </div>
                               @endif
                            </div>
                         </div>
                      </div>
                      <div class="col-xl-7 col-lg-6">
                         <div class="contact-form-right-warp">
                            <div class="postbox__comment-form">
                               <form action="{{ route('contact.store') }}" method="POST" class="box">
                              @csrf
                              @include('partials.form-status', ['bag' => 'contact'])
                                  <div class="row gx-20">
                                     <div class="col-12">
                                        <div class="postbox__comment-input mb-30">
                                           <input type="text" class="inputText" name="name" value="{{ old('name') }}" required="" />
                                           <span class="floating-label">Full  Name </span>
                                        </div>
                                     </div>
                                     <div class="col-12">
                                        <div class="postbox__comment-input mb-30">
                                           <input type="text" class="inputText" name="email" value="{{ old('email') }}" required="" />
                                           <span class="floating-label">Your Email </span>
                                        </div>
                                     </div>
                                     <div class="col-12">
                                        <div class="postbox__comment-input mb-35">
                                           <input type="text" class="inputText" name="phone" value="{{ old('phone') }}" required="" />
                                           <span class="floating-label">Phone Number </span>
                                        </div>
                                     </div>
                                     <div class="col-12">
                                        <div class="postbox__select mb-30">
                                           <select name="inquiry">
                                              <option value="">{{ $pc->text('contact.form.select') }}</option>
                                              @foreach (\App\Models\Service::active()->ordered()->pluck('category')->unique() as $topic)
                                                 <option value="{{ $topic }}" @selected(old('inquiry') === $topic)>{{ $topic }}</option>
                                              @endforeach
                                              <option value="Other" @selected(old('inquiry') === 'Other')>Other</option>
                                           </select>
                                        </div>
                                     </div>
                                     <div class="col-xxl-12">
                                        <div class="postbox__comment-input mb-30">
                                           <textarea class="textareaText" name="message" required="">{{ old('message') }}</textarea>
                                           <span class="floating-label-2">Message... </span>
                                        </div>
                                     </div>
                                     <div class="col-xxl-12">
                                        <div class="postbox__btn-box">
                                           <button type="submit" class="submit-btn w-100">{{ $pc->text('contact.form.button') }}</button>
                                        </div>
                                     </div>
                                  </div>
                               </form>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>

             @if ($site->hasContact())
             <div class="bib-section pt-0">
                <div class="container">
                   <div class="bib-head text-center">
                      <h2 class="bib-title">{{ $pc->text('contact.direct.title') }}</h2>
                      <p class="bib-lead">{{ $pc->text('contact.direct.text') }}</p>
                   </div>
                   <div class="row g-4 justify-content-center">
                      @if ($site->email)
                      <div class="col-lg-4 col-md-6"><a class="bib-direct" href="mailto:{{ $site->email }}"><span class="bib-direct__icon"><i class="fas fa-envelope"></i></span><span><small>Email us</small>{{ $site->email }}</span></a></div>
                      @endif
                      @if ($site->phone)
                      <div class="col-lg-4 col-md-6"><a class="bib-direct" href="{{ $site->phoneHref() }}"><span class="bib-direct__icon"><i class="fas fa-phone-alt"></i></span><span><small>Call us</small>{{ $site->phone }}</span></a></div>
                      @endif
                      @if ($site->address)
                      <div class="col-lg-4 col-md-6"><a class="bib-direct" href="{{ $site->map_url ?: '#' }}" @if ($site->map_url) target="_blank" rel="noopener" @endif><span class="bib-direct__icon"><i class="fas fa-map-marker-alt"></i></span><span><small>Visit us</small>{{ $site->address }}</span></a></div>
                      @endif
                   </div>
                </div>
             </div>
             @endif
             <!-- tp-contact-area-end -->

             @include('partials.cta-banner', ['hideErpSpotlight' => true])

          </main>

          @include('partials.footers.price')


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
    <script src="{{ asset('assets/js/split-text.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
@endsection
