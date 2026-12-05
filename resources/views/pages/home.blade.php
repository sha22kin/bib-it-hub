@extends('layouts.app')

@php
   $homeServices = \App\Models\Service::active()->ordered()->get();
   $homeProjects = \App\Models\Project::active()->ordered()->take(6)->get();
   $projectCats = $homeProjects->pluck('category')->filter()->unique()->values();
   $reviews = $pc->items('shared.testimonials.items');
   $colors = ['#FF9F43', '#7C5CFC', '#22C58C', '#F43F80', '#38BDF8', '#F59E0B', '#8B5CF6', '#14B8A6'];
   $serviceIcon = function ($name) {
       $name = strtolower($name);
       foreach (['commerce' => 'fa-shopping-cart', 'website' => 'fa-laptop-code', 'software' => 'fa-code', 'mobile' => 'fa-mobile-alt', 'ui' => 'fa-pencil-ruler', 'marketing' => 'fa-bullhorn', 'seo' => 'fa-search'] as $k => $icon) {
           if (str_contains($name, $k)) return $icon;
       }
       return 'fa-cogs';
   };
   $oneLine = fn ($key) => new \Illuminate\Support\HtmlString(str_replace(' <br />', ' ', (string) $pc->html($key)));
@endphp

@section('content')
@include('partials.top.home')
      @include('partials.header')

       <div id="smooth-wrapper">
          <div id="smooth-content">

             <main class="fix bib-home">

                <!-- hero -->
                <section class="bib-hero">
                   <span class="bib-hero__dot bib-hero__dot--1"></span>
                   <span class="bib-hero__dot bib-hero__dot--2"></span>
                   <div class="container">
                      <div class="row align-items-center g-5">
                         <div class="col-lg-6">
                            @if ($spotlight = \App\Models\Product::spotlight())
                               <a class="bib-hero__chip" href="{{ route('products.show', $spotlight) }}"><b>New</b> {{ $spotlight->name }} — {{ $spotlight->tagline }} <i class="far fa-arrow-right"></i></a>
                            @endif
                            <span class="bib-eyebrow">{{ $pc->text('home.hero.subtitle') }}</span>
                            <h1 class="bib-hero__title">{{ $oneLine('home.hero.title') }}</h1>
                            <p class="bib-hero__text">{{ $pc->text('home.hero.text') }}</p>
                            <div class="bib-hero__actions">
                               @if ($pc->text('home.hero.button_1'))<a class="bib-btn" href="{{ route('contact') }}">{{ $pc->text('home.hero.button_1') }}</a>@endif
                               @if ($pc->text('home.hero.button_2'))
                               <a class="bib-link-btn" href="{{ route('service') }}"><span class="bib-quote__icon"><i class="far fa-angle-right"></i></span>{{ $pc->text('home.hero.button_2') }}</a>
                               @endif
                            </div>
                         </div>
                         <div class="col-lg-6">
                            <img class="bib-hero__img" src="{{ asset('assets/img/bib/hero.png') }}" alt="{{ $site->site_name }} — websites, software and apps" />
                         </div>
                      </div>
                   </div>
                </section>

                <!-- numbers -->
                <section class="bib-stats bib-pattern">
                   <div class="container">
                      <div class="row g-4 justify-content-center">
                         @foreach (array_slice($pc->items('home.stats.items'), 0, 4) as $i => $stat)
                         <div class="col-lg-3 col-6">
                            <div class="bib-stat">
                               <span class="bib-stat__icon" style="--c: {{ $colors[$i % 8] }}"><i class="fas {{ ['fa-rocket', 'fa-smile', 'fa-headset', 'fa-award'][$i % 4] }}"></i></span>
                               <span class="bib-stat__label">{{ str_replace("\n", ' ', $stat['label'] ?? '') }}</span>
                               <span class="bib-stat__num">{{ $stat['number'] ?? '' }}{{ $stat['suffix'] ?? '' }}</span>
                            </div>
                         </div>
                         @endforeach
                      </div>
                   </div>
                </section>

                <!-- featured product: Garments ERP -->
                @include('partials.erp-spotlight')

                <!-- services -->
                <section class="bib-section">
                   <div class="container">
                      <div class="bib-head text-center">
                         <span class="bib-tag">{{ $pc->text('home.services.subtitle') }}</span>
                         <h2 class="bib-title">{{ $oneLine('home.services.title') }}</h2>
                         <p class="bib-lead">{{ $pc->text('home.services.text') }}</p>
                      </div>
                      <div class="row g-4 justify-content-center">
                         @foreach ($homeServices as $i => $service)
                         <div class="col-lg-4 col-md-6">
                            <a class="bib-service" href="{{ route('service.show', $service) }}">
                               <span class="bib-service__icon" style="--c: {{ $colors[$i % 8] }}"><i class="fas {{ $serviceIcon($service->category) }}"></i></span>
                               <h3 class="bib-service__title">{{ $service->category }}</h3>
                               <p>{{ \Illuminate\Support\Str::limit(strtok((string) $service->overview, "\n"), 140, preserveWords: true) }}</p>
                               <span class="bib-service__more">Read More</span>
                            </a>
                         </div>
                         @endforeach
                      </div>
                   </div>
                </section>

                @include('partials.showcase-sliders')

                <!-- about / why us -->
                <section class="bib-section bib-section--soft">
                   <div class="container">
                      <div class="row align-items-center g-5">
                         <div class="col-lg-6 order-lg-1 order-2">
                            <img class="bib-split__img" src="{{ asset('assets/img/bib/about.png') }}" alt="" loading="lazy" />
                         </div>
                         <div class="col-lg-6 order-lg-2 order-1">
                            <span class="bib-tag">{{ $pc->text('home.why.subtitle') }}</span>
                            <h2 class="bib-title">{{ $oneLine('home.why.title') }}</h2>
                            <p class="bib-text">{{ $pc->text('home.why.text') }}</p>
                            <ul class="bib-checks">
                               @foreach ($pc->lines('home.why.points') as $point)
                                  <li><i class="fas fa-check"></i>{{ $point }}</li>
                               @endforeach
                            </ul>
                            <a class="bib-btn" href="{{ route('about') }}">About Us</a>
                         </div>
                      </div>
                   </div>
                </section>

                <!-- technologies -->
                <section class="bib-section pb-0">
                   <div class="container">
                      <div class="bib-head text-center">
                         <span class="bib-tag">Technologies</span>
                         <h2 class="bib-title">{{ $oneLine('home.tech.title') }}</h2>
                         <p class="bib-lead">{{ $pc->text('home.tech.text') }}</p>
                      </div>
                   </div>
                   <div class="bib-tech">
                      <div class="container">
                         <div class="bib-tech__row">
                            @foreach (['tech-2' => 'Laravel', 'tech-5' => 'PHP', 'tech-3' => 'React', 'tech-4' => 'Vue.js', 'tech-9' => 'Flutter', 'tech-6' => 'Node.js', 'tech-7' => 'WordPress', 'tech-8' => 'Python', 'tech-10' => 'Android'] as $file => $name)
                               <span class="bib-tech__item" title="{{ $name }}"><img src="{{ asset("assets/img/tech/$file.png") }}" alt="{{ $name }}" loading="lazy" /><em>{{ $name }}</em></span>
                            @endforeach
                         </div>
                      </div>
                   </div>
                </section>

                <!-- process -->
                <section class="bib-section">
                   <div class="container">
                      <div class="row align-items-center g-5">
                         <div class="col-lg-6">
                            <span class="bib-tag">{{ $pc->text('home.process.subtitle') }}</span>
                            <h2 class="bib-title">{{ $oneLine('home.process.title') }}</h2>
                            <div class="bib-steps">
                               @foreach ($pc->items('home.process.items') as $i => $step)
                               <div class="bib-step">
                                  <span class="bib-step__icon" style="--c: {{ $colors[$i % 8] }}"><i class="fas {{ ['fa-lightbulb', 'fa-pencil-ruler', 'fa-code', 'fa-rocket', 'fa-life-ring', 'fa-chart-line'][$i % 6] }}"></i></span>
                                  <div>
                                     <h3 class="bib-step__title">{{ $step['title'] ?? '' }}</h3>
                                     <p>{{ $step['text'] ?? '' }}</p>
                                  </div>
                               </div>
                               @endforeach
                            </div>
                         </div>
                         <div class="col-lg-6">
                            <img class="bib-split__img" src="{{ asset('assets/img/bib/process.png') }}" alt="" loading="lazy" />
                         </div>
                      </div>
                   </div>
                </section>

                <!-- portfolio -->
                @if ($homeProjects->isNotEmpty())
                <section class="bib-section bib-section--soft">
                   <div class="container">
                      <div class="bib-head text-center">
                         <span class="bib-tag">Projects</span>
                         <h2 class="bib-title">Take A Look At Our Latest Work</h2>
                      </div>
                      @if ($projectCats->count() > 1)
                      <div class="bib-filter" role="tablist">
                         <button type="button" class="active" data-filter="*">All</button>
                         @foreach ($projectCats as $cat)
                            <button type="button" data-filter="{{ \Illuminate\Support\Str::slug($cat) }}">{{ $cat }}</button>
                         @endforeach
                      </div>
                      @endif
                      <div class="row g-4" data-filter-grid>
                         @foreach ($homeProjects as $project)
                         <div class="col-lg-4 col-md-6" data-cat="{{ \Illuminate\Support\Str::slug((string) $project->category) }}">
                            <a class="bib-work" href="{{ route('project.show', $project) }}">
                               <span class="bib-work__img"><img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" loading="lazy" /></span>
                               <span class="bib-work__body">
                                  <span class="bib-work__cat">{{ $project->category }}</span>
                                  <span class="bib-work__title">{{ $project->title }}</span>
                               </span>
                            </a>
                         </div>
                         @endforeach
                      </div>
                      <div class="text-center mt-50">
                         <a class="bib-btn" href="{{ route('project') }}">See More</a>
                      </div>
                   </div>
                </section>
                @endif

                <!-- testimonials -->
                @if ($reviews)
                <section class="bib-reviews bib-pattern">
                   <div class="container">
                      <div class="row align-items-center g-5">
                         <div class="col-lg-4">
                            <span class="bib-tag bib-tag--light">{{ $pc->text('home.testimonials.subtitle') }}</span>
                            <h2 class="bib-title text-white">{{ $oneLine('home.testimonials.title') }}</h2>
                         </div>
                         <div class="col-lg-8">
                            <div class="row g-4">
                               @foreach (array_slice($reviews, 0, 3) as $review)
                               <div class="col-md-4">
                                  <div class="bib-review">
                                     <p>“{{ $review['quote'] ?? '' }}”</p>
                                     <div class="bib-review__who">
                                        <span class="bib-review__avatar">{{ collect(preg_split('/\s+/', trim($review['name'] ?? '')))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}</span>
                                        <div>
                                           <strong>{{ $review['name'] ?? '' }}</strong>
                                           <span>{{ $review['role'] ?? '' }}</span>
                                           <span class="bib-review__stars">@for ($s = 0; $s < 5; $s++)<i class="fas fa-star"></i>@endfor</span>
                                        </div>
                                     </div>
                                  </div>
                               </div>
                               @endforeach
                            </div>
                         </div>
                      </div>
                   </div>
                </section>
                @endif

                <!-- contact -->
                <section class="bib-section" id="get-in-touch">
                   <div class="container">
                      <div class="row align-items-center g-5">
                         <div class="col-lg-5 d-none d-lg-block">
                            <img class="bib-split__img" src="{{ asset('assets/img/bib/contact.png') }}" alt="" loading="lazy" />
                         </div>
                         <div class="col-lg-7">
                            <div class="bib-form-card">
                               <h2 class="bib-title">Get In Touch With {{ $site->site_name }}</h2>
                               <span class="bib-underline"></span>
                               @include('partials.form-status', ['bag' => 'contact'])
                               <form action="{{ route('contact.store') }}" method="POST" class="bib-form">
                                  @csrf
                                  <div class="row g-3">
                                     <div class="col-12"><input type="text" name="name" value="{{ old('name') }}" placeholder="Full Name" required /></div>
                                     <div class="col-md-6"><input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required /></div>
                                     <div class="col-md-6"><input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone No." required /></div>
                                     <div class="col-12">
                                        <select name="inquiry" aria-label="Choose service">
                                           <option value="">Choose Service</option>
                                           @foreach ($homeServices->pluck('category')->unique() as $topic)
                                              <option value="{{ $topic }}" @selected(old('inquiry') === $topic)>{{ $topic }}</option>
                                           @endforeach
                                           <option value="Other" @selected(old('inquiry') === 'Other')>Other</option>
                                        </select>
                                     </div>
                                     <div class="col-12"><textarea name="message" rows="4" placeholder="Message" required>{{ old('message') }}</textarea></div>
                                     <div class="col-12"><button type="submit" class="bib-btn bib-btn--dark w-100">Submit Now</button></div>
                                  </div>
                               </form>
                            </div>
                         </div>
                      </div>
                   </div>
                </section>

             </main>

             @include('partials.footers.home')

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
    <script>
      // portfolio filter tabs
      document.querySelectorAll('.bib-filter button').forEach(function (btn) {
         btn.addEventListener('click', function () {
            document.querySelectorAll('.bib-filter button').forEach(function (b) { b.classList.toggle('active', b === btn); });
            var f = btn.dataset.filter;
            document.querySelectorAll('[data-filter-grid] > [data-cat]').forEach(function (col) {
               col.style.display = (f === '*' || col.dataset.cat === f) ? '' : 'none';
            });
         });
      });
    </script>
@endsection
