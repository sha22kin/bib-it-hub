{{-- Site footer, used on every page. --}}
@php $footerServices = \App\Models\Service::active()->ordered()->get(['slug', 'category']); @endphp
<footer class="bib-footer">
   <div class="bib-footer__main">
      <div class="container">
         <div class="bib-footer__top">
            <a class="bib-footer__logo" href="{{ route('home') }}"><img src="{{ $site->logoLight() }}" alt="{{ $site->site_name }}" /></a>
            @if ($site->phone || $site->email)
            <div class="bib-footer__contact">
               <span class="bib-footer__icon"><i class="fal fa-phone-alt"></i></span>
               <div>
                  @if ($site->phone)<a href="{{ $site->phoneHref() }}">{{ $site->phone }}</a>@endif
                  @if ($site->email)<a href="mailto:{{ $site->email }}">{{ $site->email }}</a>@endif
               </div>
            </div>
            @endif
            @if ($site->address)
            <div class="bib-footer__contact">
               <span class="bib-footer__icon"><i class="fal fa-map-marker-alt"></i></span>
               <div>
                  @if ($site->map_url)
                     <a href="{{ $site->map_url }}" target="_blank" rel="noopener">{{ $site->address }}</a>
                  @else
                     <span>{{ $site->address }}</span>
                  @endif
               </div>
            </div>
            @endif
            @unless ($site->hasContact())
            <a class="bib-btn bib-btn--white" href="{{ route('contact') }}">Get a Free Quote</a>
            @endunless
         </div>

         <div class="row bib-footer__cols">
            <div class="col-lg-4 col-md-6">
               <h4 class="bib-footer__title">About Us</h4>
               <p>{{ $site->site_description }}</p>
               @if ($site->socials())<div class="bib-footer__social">@include('partials.social-links')</div>@endif
            </div>
            <div class="col-lg-2 col-md-6 col-6">
               <h4 class="bib-footer__title">Our Links</h4>
               <ul>
                  <li><a href="{{ route('home') }}">Home</a></li>
                  <li><a href="{{ route('about') }}">About Us</a></li>
                  <li><a href="{{ route('products') }}">Our Products</a></li>
                  @if ($footerErp = \App\Models\Product::spotlight())
                     <li><a href="{{ route('products.show', $footerErp) }}">{{ $footerErp->name }}<span class="bib-hot">Hot</span></a></li>
                  @endif
                  <li><a href="{{ route('project') }}">Projects</a></li>
                  <li><a href="{{ route('blog') }}">Blog</a></li>
                  <li><a href="{{ route('contact') }}">Contact Us</a></li>
               </ul>
            </div>
            <div class="col-lg-3 col-md-6 col-6">
               <h4 class="bib-footer__title">Our Services</h4>
               <ul>
                  @foreach ($footerServices as $footerService)
                     <li><a href="{{ route('service.show', $footerService) }}">{{ $footerService->category }}</a></li>
                  @endforeach
               </ul>
            </div>
            <div class="col-lg-3 col-md-6">
               <h4 class="bib-footer__title">Newsletter</h4>
               <p>Tips, news and offers — straight to your inbox.</p>
               <form class="bib-footer__form" action="{{ route('newsletter.store') }}" method="POST">
                  @csrf
                  <input type="email" name="email" value="{{ old('email') }}" placeholder="Your email address" required aria-label="Email address" />
                  <button type="submit" aria-label="Subscribe"><i class="far fa-paper-plane"></i></button>
               </form>
               @include('partials.form-status', ['bag' => 'newsletter'])
               <ul class="bib-footer__mini">
                  @if (\App\Models\TeamMember::active()->exists())<li><a href="{{ route('team') }}">Team</a></li>@endif
                  <li><a href="{{ route('career') }}">Careers</a></li>
                  <li><a href="{{ route('integrations') }}">Integrations</a></li>
               </ul>
            </div>
         </div>
      </div>
   </div>
   <div class="bib-footer__bottom">
      <div class="container">
         <span>&copy; {{ date('Y') }} <a href="{{ route('home') }}">{{ $site->site_name }}</a>. All rights reserved.</span>
      </div>
   </div>
</footer>
