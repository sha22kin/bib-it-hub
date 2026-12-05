@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt)
@section('og_image', $post->imageUrl())

@section('content')
@include('partials.top.about')
      @include('partials.header')



    <div id="smooth-wrapper">
       <div id="smooth-content">

          <main>

          <!-- breadcrumb-area-start -->
          <div class="breadcrumb__area breadcrumb-ptb-4 p-relative blue-bg-2">
             <div class="breadcrumb__shape-1">
                <img src="{{ asset('assets/img/breadcrumb/breadcrumb-shape-1.png') }}" alt="" />
             </div>
             <div class="breadcrumb__shape-2">
                <img src="{{ asset('assets/img/breadcrumb/breadcrumb-shape-2.png') }}" alt="" />
             </div>
             <div class="container">
                <div class="row align-items-end">
                   <div class="col-xl-9 col-lg-9 col-md-9">
                      <div class="blog-details-banner z-index-2">
                         <div class="blog-details-title-box">
                            @if ($post->category)<span>{{ $post->category }} </span>@endif
                            <h3 class="blog-details-banner-title">{{ $post->title }} </h3>
                         </div>
                         <div class="tp-blog-author-info-box d-flex align-items-center">
                            @if ($post->author_name)
                            <div class="tp-blog-avata">
                               <img src="{{ $post->avatarUrl() }}" alt="" />
                            </div>
                            @endif
                            <div class="tp-blog-author-info">
                               @if ($post->author_name)<h5>{{ $post->author_name }} </h5>@endif
                               <span>{{ collect([$post->author_role, $post->dateLabel()])->filter()->implode('  •   ') }} </span>
                            </div>
                         </div>
                      </div>
                   </div>
                   <div class="col-xl-3 col-lg-3 col-md-3">
                      <div class="blog-details-social-box z-index-3 text-md-end text-start">
                         @php($shareUrl = urlencode(url()->current()))
                         <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                         <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                         <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                         <a href="https://wa.me/?text={{ $shareUrl }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
                      </div>
                   </div>
                </div>
             </div>
          </div>
          <!-- breadcrumb-area-end --> 

          <!-- breadcrumb-banner-start --> 
          <div class="blog-details-img-area mb-80">
             <div class="container">
                <div class="row">
                   <div class="col-xl-12">
                      <div class="blog-details-big-img z-index-2">
                         <img src="{{ $post->coverUrl() }}" alt="{{ $post->title }}" />
                      </div>
                   </div>
                </div>
             </div>
          </div>
          <!-- breadcrumb-banner-end --> 



          <!-- postbox area start -->
          <div class="postbox__area pb-100">
             <div class="container">
                <div class="row">
                   <div class="col-xxl-8 col-xl-8 col-lg-8">
                      <div class="postbox__details-wrapper pr-20">
                         <article>
                            {!! $post->bodyHtml() !!}
                            @if ($post->tags)
                            <div class="postbox__details tagcloud mb-50">
                               <span>Tags: </span>
                               @foreach ($post->tags as $tag)
                                  <a href="{{ route('blog', ['tag' => $tag]) }}">{{ $tag }} </a>
                               @endforeach
                            </div>
                            @endif
                            @if ($previous || $next)
                            <div class="postbox__navigation-more mb-70 d-flex justify-content-between">
                               <div class="postbox__navigation-left d-flex align-items-center">
                                  @if ($previous)
                                  <div class="postbox__navigation-img">
                                     <a href="{{ route('blog.show', $previous) }}"><img src="{{ $previous->imageUrl() }}" alt="" /></a>
                                  </div>
                                  <div class="postbox__navigation-content">
                                     <a href="{{ route('blog.show', $previous) }}">
                                        <span>
                                           <i class="far fa-arrow-left"></i>
                                          Previous post
                                        </span>
                                     </a>
                                     <h5><a href="{{ route('blog.show', $previous) }}">{{ \Illuminate\Support\Str::limit($previous->title, 22) }} </a></h5>
                                  </div>
                                  @endif
                               </div>
                               <div class="postbox__navigation-right d-flex align-items-center">
                                  @if ($next)
                                  <div class="postbox__navigation-content">
                                     <a href="{{ route('blog.show', $next) }}">
                                        <span>
                                          Next post
                                           <i class="far fa-arrow-right"></i>
                                        </span>
                                     </a>
                                     <h5><a href="{{ route('blog.show', $next) }}">{{ \Illuminate\Support\Str::limit($next->title, 22) }} </a></h5>
                                  </div>
                                  <div class="postbox__navigation-img">
                                     <a href="{{ route('blog.show', $next) }}"><img src="{{ $next->imageUrl() }}" alt="" /></a>
                                  </div>
                                  @endif
                               </div>
                            </div>
                            @endif
                            @if ($post->author_name && $post->author_bio)
                            <div class="postbox__details-author-info-box mb-100 d-flex align-items-start">
                               <div class="postbox__details-author-avata">
                                  <img src="{{ $post->avatarUrl() }}" alt="" />
                               </div>
                               <div class="postbox__details-author-content">
                                  <h5 class="postbox__details-author-title">{{ $post->author_name }} </h5>
                                  <p>{{ $post->author_bio }} </p>
                               </div>
                            </div>
                            @endif
                            @if ($comments->isNotEmpty())
                            <div class="postbox__comment mb-65">
                               <h3 class="postbox__comment-title">{{ $comments->count() }} {{ \Illuminate\Support\Str::plural('Comment', $comments->count()) }} </h3>
                               <ul>
                                  @foreach ($comments as $comment)
                                  <li>
                                     <div class="postbox__comment-box d-flex">
                                        <div class="postbox__comment-info">
                                           <div class="postbox__comment-avater mr-20">
                                              <span class="comment-initial">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($comment->name, 0, 1)) }}</span>
                                           </div>
                                        </div>
                                        <div class="postbox__comment-text">
                                           <div class="postbox__comment-name d-flex">
                                              <h5>{{ $comment->name }} </h5>
                                              <span class="post-meta"> {{ $comment->created_at->format('F j, Y') }} </span>
                                           </div>
                                           <p>{!! nl2br(e($comment->comment)) !!} </p>
                                        </div>
                                     </div>
                                  </li>
                                  @endforeach
                               </ul>
                            </div>
                            @endif
                            <div class="postbox__comment-form">
                               <h3 class="postbox__comment-form-title">Leave A Comment </h3>
                               <form action="{{ route('comments.store') }}" method="POST" class="box">
                                 @csrf
                                 <input type="hidden" name="post" value="{{ $post->slug }}" />
                                 @include('partials.form-status', ['bag' => 'comment'])
                                  <div class="row gx-20">
                                     <div class="col-xxl-4 col-xl-6 col-lg-4">
                                        <div class="postbox__comment-input mb-35">
                                           <input type="text" class="inputText" name="name" value="{{ old('name') }}" required="" />
                                           <span class="floating-label">Your  Name </span>
                                        </div>
                                     </div>
                                     <div class="col-xxl-4 col-xl-6 col-lg-4">
                                        <div class="postbox__comment-input mb-35">
                                           <input type="text" class="inputText" name="email" value="{{ old('email') }}" required="" />
                                           <span class="floating-label">Your  Email </span>
                                        </div>
                                     </div>
                                     <div class="col-xxl-4 col-xl-6 col-lg-4">
                                        <div class="postbox__comment-input mb-35">
                                           <input type="text" class="inputText" name="website" value="{{ old('website') }}" required="" />
                                           <span class="floating-label">Your  Website </span>
                                        </div>
                                     </div>
                                     <div class="col-xxl-12">
                                        <div class="postbox__comment-input mb-20">
                                           <textarea class="textareaText" name="comment" required="">{{ old('comment') }}</textarea>
                                           <span class="floating-label-2">Your  Comment </span>
                                        </div>
                                     </div>
                                     <div class="col-xxl-12">
                                        <div class="postbox__comment-agree">
                                           <div class="form-check">
                                              <input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" name="agree" required="" />
                                              <label class="form-check-label" for="flexCheckDefault">
                                                I agree that my submitted data is being collected and stored.
                                              </label>
                                           </div>
                                        </div>
                                     </div>
                                     <div class="col-xxl-12">
                                        <div class="postbox__comment-btn">
                                           <button type="submit" class="tp-btn-inner">Post comment </button>
                                        </div>
                                     </div>
                                  </div>
                               </form>
                            </div>
                         </article>
                      </div>
                   </div>
                   <div class="col-xxl-4 col-xl-4 col-lg-4">
                      <div class="sidebar__wrapper">
                         <div class="sidebar__widget mb-40">
                            <div class="sidebar__widge-title-box">
                               <h3 class="sidebar__widget-title">Search </h3>
                            </div>
                            <div class="sidebar__widget-content">
                               <div class="sidebar__search">
                                  <form action="{{ route('blog') }}" method="GET">
                                     <div class="sidebar__search-input-2">
                                        <input type="text" name="s" value="{{ request('s') }}" placeholder="Search your keyword..." />
                                        <button type="submit">
                                           <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                              <path d="M8.01371 15.2219C11.9525 15.2219 15.1456 12.0382 15.1456 8.11096C15.1456 4.18368 11.9525 1 8.01371 1C4.07488 1 0.881836 4.18368 0.881836 8.11096C0.881836 12.0382 4.07488 15.2219 8.01371 15.2219Z" stroke="#5F6168" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                              <path d="M16.9287 16.9996L13.0508 13.1331" stroke="#5F6168" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                           </svg>
                                        </button>
                                     </div>
                                  </form>
                               </div>
                            </div>
                         </div>
                         <div class="sidebar__widget mb-40">
                            <div class="sidebar__widge-title-box">
                               <h3 class="sidebar__widget-title">Recent Post </h3>
                            </div>
                            <div class="sidebar__widget-content">
                               <div class="sidebar__post rc__post">
                                  @foreach ($recent as $item)
                                  <div class="rc__post {{ $loop->last ? '' : 'mb-20' }} d-flex">
                                     <div class="rc__post-thumb mr-20">
                                        <a href="{{ route('blog.show', $item) }}"><img src="{{ $item->imageUrl() }}" alt="" /></a>
                                     </div>
                                     <div class="rc__post-content">
                                        <h3 class="rc__post-title">
                                           <a href="{{ route('blog.show', $item) }}">{{ $item->title }} </a>
                                        </h3>
                                        <div class="rc__meta">
                                           <span>{{ $item->dateLabel() }} </span>
                                        </div>
                                     </div>
                                  </div>
                                  @endforeach
                               </div>
                            </div>
                         </div>
                         <div class="sidebar__widget mb-40">
                            <div class="sidebar__widge-title-box">
                               <h3 class="sidebar__widget-title">Categories </h3>
                            </div>
                            <div class="sidebar__widget-content">
                               <ul>
                                  @foreach ($categories as $cat)
                                     <li><a href="{{ route('blog', ['category' => $cat->category]) }}"><span><i class="fal fa-angle-right"></i>{{ $cat->category }} </span><span>{{ str_pad($cat->total, 2, '0', STR_PAD_LEFT) }} </span></a></li>
                                  @endforeach
                               </ul>
                            </div>
                         </div>
                         <div class="sidebar__widget mb-40">
                            <div class="sidebar__widge-title-box">
                               <h3 class="sidebar__widget-title">Tag Cloud </h3>
                            </div>
                            <div class="sidebar__widget-content">
                               <div class="tagcloud">
                                  @foreach ($tags as $tag)
                                     <a href="{{ route('blog', ['tag' => $tag]) }}">{{ $tag }} </a>
                                  @endforeach
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
          </div>
          <!-- postbox area end -->


          @if ($related->isNotEmpty())
          <!--Portfolio Start-->
          <div class="blog-grid-inner grey-bg pt-100 pb-50">
             <div class="container">
                <div class="row">
                   <div class="col-12">
                      <div class="popular-blog-title mb-40 text-center">
                         <h4>Related Posts </h4>
                      </div>
                   </div>
                </div>
                <div class="row">
                   <div class="col-12">
                      <div class="blog-details-slider-wrapper">
                         <div class="swiper-container blog-slider-active pb-50">
                            <div class="swiper-wrapper">
                            @foreach ($related as $item)
                            <div class="swiper-slide">
                               @include('partials.blog-card', ['post' => $item])
                            </div>
                            @endforeach 
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
          </div>
          <!--Portfolio End-->
          @endif


          </main>

          @include('partials.footers.blog-details')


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
    <script src="{{ asset('assets/js/jarallax.js') }}"></script>
    <script src="{{ asset('assets/js/ajax-form.js') }}"></script>
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollSmoother.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/split-text.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
@endsection
