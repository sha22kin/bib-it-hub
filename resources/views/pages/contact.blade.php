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
             <div class="contact-info-area pb-90">
                <div class="container">
                   <div class="row">
                      @foreach (array_slice($pc->items('contact.offices.items'), 0, 3) as $i => $office)
                      <div class="col-xl-4 col-lg-4 mb-30">
                         <div @class(['contact-info-item', 'p-relative' => $i === 1])>
                            @if ($i === 1 && $pc->text('contact.offices.badge'))
                            <div class="contact-info-badge">
                               <span>{{ $pc->text('contact.offices.badge') }}</span>
                            </div>
                            @endif
                            <div class="contact-info-img">
                               <img src="{{ asset('assets/img/contact/contact-icon-sm-'.($i + 5).'.png') }}" alt="" />
                            </div>
                            <div class="contact-info-title-box">
                               <h5 class="contact-info-title-sm">{{ $office['title'] }}</h5>
                               <p>{!! $pc->format($office['text']) !!}</p>
                            </div>
                         </div>
                      </div>
                      @endforeach
                   </div>
                </div>
             </div>

             <div class="contact-form-area pb-120">
                <div class="container">
                   <div class="row gx-0">
                      <div class="col-xl-5 col-lg-6">
                         <div class="contact-form-left">
                            <div class="contact-form-section-box pb-80">
                               <h5 class="inner-section-subtitle">{{ $pc->text('contact.form.subtitle') }}</h5>
                               <h4 class="tp-section-title pb-10">{{ $pc->html('contact.form.title_1') }} 
                               <span>
                                  <svg width="44" height="44" viewbox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                     <rect width="44" height="44" fill="url(#pattern0)"></rect>
                                     <defs>
                                     <pattern id="pattern0" patterncontentunits="objectBoundingBox" width="1" height="1">
                                     <use xlink:href="#image0_2106_35" transform="translate(-0.425532 -0.170213) scale(0.0212766)"></use>
                                     </pattern>
                                     <image id="image0_2106_35" width="83" height="66" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFMAAABCCAYAAAArOOo+AAADcklEQVR4nO2bP0wTURzHP5RqQhyMtyJNTCcTnKCLnVhs4sRmHRk10U0WFhcXiQskuDPhxirRQZMagn8WB1gatTqQiMV/qRBM6nB99oDe9Y7+3mvf8T5j03u/yyfv97vvK8dQs9ls4hAh0+8bSBNOpiBOpiBOpiBOpiBOpiBOpiBOpiCnWma1AmvzUK/JrJeVWcYeqhWovoKnDw9/fu1e72ufCplhAhUXLsrUSa3MbgKD5IsyNVMlM4nAIF5Opr71Mk8qUFEoy92LlTJ7FRgkf7X3NRRDtvyeKSkwyKOvcmsN9M6UEuiNQf3z8c8lWxwGUKbkDvTGoHAzfC3JFocBkamjhfNFKC/Ag4no70jSN5m6ZiBAadY/0SxNR39PKhIpjMrUKRD8ti4v+jtubd6vF4b0vAQDMnULVOSLcHu1XbNbPel5CZqiUb0Gb57oF6hQba1qR81JhWQkUmjZmY+nO0cRaYJtrVi52/06HS0OmmTeWm239+sVHRUOt7Wi25z8f62GFgcDJ6B6TV5ssK0V1Ur3p7di7q38kxwMHyd7FduprdW6ceakQse8BBg6OPjbzGaH9aweQVKxndpasTQdr73Bn5flxfj3mYTMyxfv9KzcBS/nH/XKi37blRfCHwyl2XCRceekQte8BBg+N3Lp/tRUgTNn+3eyHDkPo1dg/LovdHTc/2zvB8wsh0uuVmDlTrJaM8u9328Y2efPNtjc/MDE5GV9VRLg5dq7Nop6Lf4DR6ErEiky29vfWF9/r7eKBuLkyaPobHFo/d18a+sjjcae3kqCJJ2TCulfiY6SAah92rZGZpxzdxg6smWQDMDOznd2d3/qrSRE0jmp0D0voSXzT2OP/f0D/dUEKM2e7Drd8xJaMqvVL/z+1dBfTYDJGye7rls6kMC6F7e8XPKWNdHiYKFMSP6SlYkWB0tlerlkMUd3JFJYKROglGB36o5ECmtl5ovxdpypeQkWywQoxHiym5qXYLnMWDvTQCRSWC3Ty0WHeJMtDpbLhOgQb7LFIQUyo0K8qUiksF4mhId4U5FIkQqZnUK86XkJKZEJx0O86XkJKZJ5NMSbjESK1MiEdojvR4tDymTmi61Xr/skcyBew5bCy8Fcf96pAFK2M/uNkymINf9UZQNuZwriZAriZAriZAriZAriZAriZAriZAryD4xxER8vOFEDAAAAAElFTkSuQmCC"></image>
                                     </defs>
                                  </svg>
                               </span>
                              {{ $pc->text('contact.form.title_2') }}</h4>
                               <p>{{ $pc->html('contact.form.text') }}</p>
                            </div>
                            <div class="contact-form-social-box p-relative">
                               <div class="contact-form-social-item">
                                  @include('partials.social-links')
                               </div>
                               <div class="contact-form-section-img">
                                  <img src="{{ asset('assets/img/contact/contact-icon-sm-4.png') }}" alt="" />
                               </div>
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

             <div class="contact-inner-area pb-130">
                <div class="container">
                   <div class="row">
                      <div class="col-xl-12">
                         <div class="contact-inner-title-sm-wrap text-center mb-50">
                            <h4 class="contact-inner-title-sm">{{ $pc->text('contact.direct.title') }}</h4>
                            <p>{{ $pc->text('contact.direct.text') }}</p>
                         </div>
                      </div>
                   </div>
                   <div class="contact-inner-wrapper">
                      <div class="row gx-0">
                         <div class="col-xl-4 col-lg-4">
                            <div class="contact-inner-item d-flex align-items-center justify-content-center">
                               <div class="contact-inner-img contact-img-1">
                                  <img src="{{ asset('assets/img/contact/contact-icon-sm-1.png') }}" alt="" />
                               </div>
                               <div class="contact-inner-link">
                                  <a href="mailto:{{ $site->email }}">{{ $site->email }} </a>
                               </div>
                            </div>
                         </div>
                         <div class="col-xl-4 col-lg-4">
                            <div class="contact-inner-item d-flex align-items-center justify-content-center">
                               <div class="contact-inner-img contact-img-2">
                                  <img src="{{ asset('assets/img/contact/contact-icon-sm-2.png') }}" alt="" />
                               </div>
                               <div class="contact-inner-link">
                                  <a href="{{ $site->phoneHref() }}">{{ $site->phone }} </a>
                               </div>
                            </div>
                         </div>
                         <div class="col-xl-4 col-lg-4">
                            <div class="contact-inner-item d-flex align-items-center justify-content-center">
                               <div class="contact-inner-img contact-img-3">
                                  <img src="{{ asset('assets/img/contact/contact-icon-sm-3.png') }}" alt="" />
                               </div>
                               <div class="contact-inner-link">
                                  <a href="{{ $site->map_url ?: '#' }}" target="_blank" rel="noopener">{{ $site->address }} </a>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </div> 
             </div>
             <!-- tp-contact-area-end -->

             @include('partials.cta-banner')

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
