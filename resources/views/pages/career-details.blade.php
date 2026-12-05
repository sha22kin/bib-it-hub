@extends('layouts.app')

@section('title', $job->title.' - Careers')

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
                         <div class="breadcrumb__content z-index-3">
                            <h3 class="breadcrumb__title tp-char-animation">Careers Details </h3>
                            <div class="breadcrumb__list wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".4s">
                               <span class="child-one"><a href="{{ route('home') }}">Home </a></span>
                               <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                               <span class="child-one"><a href="{{ route('career') }}">Careers page </a></span>
                               <span class="dvdr"><i class="fal fa-angle-right"></i></span>
                               <span>{{ $job->title }} </span>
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

             <div class="career-details-area career-border-bottom pt-110 pb-110">
                <div class="container">
                   <div class="row align-content-start">
                      <div class="col-xl-7 col-lg-7">
                         <div class="career-details-wrapper">
                            <div class="career-details-title-box">
                               @if ($job->category)<span>{{ $job->category }} </span>@endif
                               <h4 class="career-details-title">{{ $job->title }} </h4>
                            </div>
                            <div class="career-details-location-box">
                               @if ($job->location)
                               <span>
                                  <svg width="15" height="17" viewbox="0 0 15 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                     <path d="M1 7.10747C1 3.73441 3.93813 1 7.5625 1C11.1869 1 14.125 3.73441 14.125 7.10747C14.125 10.4541 12.0305 14.3593 8.76256 15.7558C8.00076 16.0814 7.12424 16.0814 6.36244 15.7558C3.09452 14.3593 1 10.4541 1 7.10747Z" stroke="#5F6168" stroke-width="1.5"></path>
                                     <path d="M9.4375 7.56274C9.4375 8.59828 8.59803 9.43774 7.5625 9.43774C6.52697 9.43774 5.6875 8.59828 5.6875 7.56274C5.6875 6.52721 6.52697 5.68774 7.5625 5.68774C8.59803 5.68774 9.4375 6.52721 9.4375 7.56274Z" stroke="#5F6168" stroke-width="1.5"></path>
                                  </svg>
                                 {{ $job->location }}
                               </span>
                               @endif
                               <span>
                                  <svg width="17" height="17" viewbox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                     <path d="M8.5 15.75C12.5041 15.75 15.75 12.5041 15.75 8.5C15.75 4.49594 12.5041 1.25 8.5 1.25C4.49594 1.25 1.25 4.49594 1.25 8.5C1.25 12.5041 4.49594 15.75 8.5 15.75Z" stroke="#5F6168" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                     <path d="M8.5 5.52838V9.42838L11.1 10.7284" stroke="#5F6168" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                  </svg>
                                 {{ $job->type }}
                               </span>
                               @if ($job->level)<span>{{ $job->level }} </span>@endif
                            </div>
                            @foreach ($job->sections ?? [] as $section)
                            <div class="career-details-job-responsiblity {{ $loop->last ? '' : 'mb-45' }}">
                               @if ($section['title'])<h4 class="career-details-title-sm">{{ $section['title'] }} </h4>@endif
                               @if ($section['text'])<p @class(['pb-15' => $section['items']])>{!! nl2br(e($section['text'])) !!} </p>@endif
                               @if ($section['items'])
                                  <div class="career-details-job-list">
                                     <ul>
                                        @foreach ($section['items'] as $item)
                                           <li>
                                              <i class="fal fa-long-arrow-right"></i>
                                              {{ $item }}
                                           </li>
                                        @endforeach
                                     </ul>
                                  </div>
                               @endif
                            </div>
                            @endforeach
                         </div>
                      </div>
                      <div class="col-xl-5 col-lg-5 career-details-pin">
                         <div class="col-xxl-12">
                            <div class="postbox__apply-btn-border">
                               <div id="my-btn" class="postbox__apply-btn-box">
                                  <a class="submit-btn mb-50 w-100" href="javascript:void(0)">Apply For This Job </a>
                               </div>
                            </div>
                         </div>
                         <div id="show" class="career-details-hide-wrapper" style="display: {{ session('status_career') || $errors->career->any() ? 'block' : 'none' }};">
                            <div class="career-details-apply-info-box pb-10">
                               <div class="career-details-profile-box pb-20">
                                  <h4 class="career-details-title-xs">Profile </h4>
                                  <p>Basic information about you </p>
                               </div>
                               <div class="postbox__comment-form">
                                  <form action="{{ route('career.apply') }}" method="POST" enctype="multipart/form-data" class="box" id="career-form">
                                       @csrf
                                       <input type="hidden" name="position" value="{{ $job->title }}" />
                                       @include('partials.form-status', ['bag' => 'career'])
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
                                           <div class="postbox__comment-input mb-30">
                                              <input type="text" class="inputText" name="phone" value="{{ old('phone') }}" required="" />
                                              <span class="floating-label">Phone </span>
                                           </div>
                                        </div>
                                        <div class="col-12">
                                           <div class="postbox__comment-input mb-35">
                                              <input type="text" class="inputText" name="address" value="{{ old('address') }}" required="" />
                                              <span class="floating-label">Address </span>
                                           </div>
                                        </div>
                                     </div>
                                  </form>
                               </div>
                            </div>
                            <div class="career-details-apply-info-box">
                               <div class="career-details-profile-box pb-20">
                                  <h4 class="career-details-title-xs">Application Details </h4>
                                  <p>Summarize your relevant experience </p>
                               </div>
                               <div class="postbox__comment-form">
                                  <form action="#" class="box">
                                     <div class="row gx-20">
                                        <div class="col-12">
                                           <div class="postbox__comment-input mb-30">
                                              <input type="text" class="inputText" name="linkedin" value="{{ old('linkedin') }}" required="" form="career-form" />
                                              <span class="floating-label">LinkedIn Profile </span>
                                           </div>
                                        </div>
                                        <div class="col-12">
                                           <div class="postbox__comment-input mb-30">
                                              <input type="text" class="inputText" name="website" value="{{ old('website') }}" required="" form="career-form" />
                                              <span class="floating-label">Personal website </span>
                                           </div>
                                        </div>
                                        <div class="col-12">
                                           <div class="postbox__select mb-30">
                                              <select name="experience" form="career-form">
                                                 <option />Years of experience 
                                                 <option />01 Year 
                                                 <option />02 Year 
                                                 <option />03 Year 
                                                 <option />04 Year 
                                                 <option />05 Year 
                                              </select>
                                           </div>
                                        </div>
                                        <div class="col-12">
                                           <div class="postbox__comment-input mb-35">
                                              <input type="text" class="inputText" name="expected_salary" value="{{ old('expected_salary') }}" required="" form="career-form" />
                                              <span class="floating-label">Expected salary </span>
                                           </div>
                                        </div>
                                     </div>
                                  </form>
                               </div>
                               <div class="col-xxl-12">
                                  <div class="postbox__authorization-title-box">
                                     <h5 class="career-details-title-xs pb-15">US work authorization <span>* </span></h5>
                                  </div>
                                  <div class="postbox__authorization p-relative">
                                     <div class="switcher mb-15">
                                        <label for="toggle-0">
                                           <small class="switcher-icon">
                                              <svg width="15" height="11" viewbox="0 0 15 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                 <path d="M1 5.5H13.0305" stroke="#5F6168" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                 <path d="M10.0234 1.5L14.0336 5.5L10.0234 9.5" stroke="#5F6168" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                              </svg>
                                             Are you legally authorized to work in the  <br /> United States?
                                           </small>
                                           <input type="checkbox" id="toggle-0" name="work_authorized" value="1" form="career-form" />
                                           <span><small></small></span>
                                        </label>
                                     </div>
                                     <div class="switcher">
                                        <label for="toggle-1">
                                           <small class="switcher-icon">
                                              <svg width="15" height="11" viewbox="0 0 15 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                 <path d="M1 5.5H13.0305" stroke="#5F6168" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                 <path d="M10.0234 1.5L14.0336 5.5L10.0234 9.5" stroke="#5F6168" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                              </svg>
                                             Do you or will you require sponsorship for a US  <br /> employment visa (e.g. H-1B)?
                                           </small>
                                           <input type="checkbox" id="toggle-1" name="needs_sponsorship" value="1" form="career-form" />
                                           <span><small></small></span>
                                        </label>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-xxl-12">
                                  <div class="postbox__comment-input mb-30">
                                     <textarea class="textareaText" name="note" form="career-form" required="">{{ old('note') }}</textarea>
                                     <span class="floating-label-2">Personal note </span>
                                  </div>
                               </div>
                               <div class="col-xxl-12">
                                  <div class="postbox__resume-title-box">
                                     <h5 class="career-details-title-xs pb-15">Upload a recent resume or CV </h5>
                                  </div>
                                  <div class="postbox__resume mb-30">
                                     <input id="cv" type="file" name="cv" accept=".pdf,.doc,.docx" form="career-form" hidden="" />
                                     <label for="cv">
                                        <span>
                                           <svg width="18" height="15" viewbox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                              <path d="M11.9133 10.4519L9.00453 7.54309L6.0957 10.4519" stroke="#202124" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                              <path d="M9.00391 7.54309V14.0879" stroke="#202124" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                              <path d="M15.1044 12.1899C15.8137 11.8032 16.374 11.1914 16.6969 10.4509C17.0198 9.7104 17.0869 8.88347 16.8877 8.1006C16.6884 7.31774 16.2341 6.62352 15.5965 6.12752C14.9588 5.63152 14.1742 5.36198 13.3664 5.36145H12.4501C12.23 4.51006 11.8197 3.71966 11.2502 3.04965C10.6806 2.37965 9.96657 1.84748 9.16174 1.49315C8.35691 1.13883 7.48222 0.971567 6.60344 1.00395C5.72467 1.03632 4.86466 1.2675 4.08808 1.68009C3.31151 2.09268 2.63857 2.67595 2.11986 3.38605C1.60115 4.09615 1.25017 4.9146 1.09331 5.77988C0.936443 6.64515 0.977774 7.53472 1.21419 8.38172C1.45061 9.22872 1.87597 10.0111 2.45829 10.67" stroke="#202124" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                              <path d="M11.9133 10.4519L9.00453 7.54309L6.0957 10.4519" stroke="#202124" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                           </svg>
                                          Drag to upload your resume, or browse
                                        </span>
                                     </label>
                                  </div>
                               </div>
                               <div class="col-xxl-12">
                                  <div class="postbox__btn-box mb-50">
                                     <button type="submit" form="career-form" class="submit-btn w-100">Submit Application </button>
                                  </div>
                               </div>
                            </div>
                         </div>
                         <div class="col-xxl-12">
                            <div class="career-details-social-box mb-20">
                               @if ($site->facebook)<a class="facebook" href="{{ $site->facebook }}" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>@endif
                               @if ($site->twitter)<a class="twitter" href="{{ $site->twitter }}" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>@endif
                               @if ($site->instagram)
                               <a class="instagram p-relative" href="{{ $site->instagram }}" target="_blank" rel="noopener">
                                  <div class="insta-bg"></div>
                                  <i class="fab fa-instagram"></i>
                               </a>
                               @endif
                               @if ($site->linkedin)<a class="linkedin" href="{{ $site->linkedin }}" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>@endif
                            </div>
                            <div class="career-details-bottom-text text-center">
                               <a href="#">Employee at {{ $site->site_name }}? </a>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>

             <!-- tp-job-area-start -->
             @if ($jobs->isNotEmpty())
             <div class="job-area pt-120 pb-120">
                <div class="container">
                   <div class="row">
                      <div class="col-xl-12">
                         <div class="job-section-box text-center mb-40">
                            <h3 class="tp-section-title">Open Positions </h3>
                            <p>Borem ipsum dolor sit amet, consectetur adipiscing elit. Nulla scelerisque tristique  <br />
                              Et amet risus enim molestie sit purus sit. </p>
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
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollSmoother.min.js') }}"></script>
    <script src="{{ asset('assets/js/split-text.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
@endsection
