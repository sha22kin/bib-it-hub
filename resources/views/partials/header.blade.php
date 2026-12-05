{{-- Site header, used on every page. Pass ['solid' => true] on pages without the purple banner at the top. --}}
<header>
       <!-- tp-header-area-start -->
       <div id="header-sticky" class="header-bottom__area header-sticky-bg-2 header-bottom__transparent header-bottom__bdr z-index-5 @if (! empty($solid)) header-solid @endif">
          <div class="container">
             <div class="row g-0 align-items-center">
                <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-4 col-6">
                   <div class="header-bottom__logo">
                      <a class="white-logo" href="{{ route('home') }}"><img src="{{ $site->logoLight() }}" alt="{{ $site->site_name }}" /></a>
                      <a class="black-logo" href="{{ route('home') }}"><img src="{{ $site->logoDark() }}" alt="{{ $site->site_name }}" /></a>
                   </div>
                </div>
                <div class="col-xxl-7 col-xl-7 col-lg-7 d-none d-lg-block">
                   <div class="header-bottom__main-menu header-bottom__main-menu-4 header-bottom__main-menu-inner">
                      <nav id="mobile-menu">
                         <ul>
                            <li>
                               <a href="{{ route('home') }}">Home </a>
                            </li>
                            <li>
                               <a href="{{ route('about') }}">About </a>
                               <ul class="submenu">
                                  <li><a href="{{ route('team') }}">Team </a></li>
                               </ul>
                            </li>
                            <li>
                               <a href="{{ route('service') }}">Service </a>
                               @php $menuServices = \App\Models\Service::active()->ordered()->get(['slug', 'category']); @endphp
                               @if ($menuServices->isNotEmpty())
                               <ul class="submenu services-submenu">
                                  @foreach ($menuServices as $menuService)
                                     <li><a href="{{ route('service.show', $menuService) }}">{{ $menuService->category }} </a></li>
                                  @endforeach
                               </ul>
                               @endif
                            </li>
                            <li><a href="{{ route('products') }}">Products </a></li>
                            <li><a href="{{ route('project') }}">Projects </a></li>
                            <li><a href="{{ route('blog') }}">Blog </a></li>
                            <li><a href="{{ route('contact') }}">Contact </a></li>
                         </ul>
                      </nav>
                   </div>
                </div>
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-8 col-6">
                   <div class="header-bottom__right d-flex align-items-center justify-content-end">
                      <div class="header-bottom__btn d-flex align-items-center">
                         <a class="tp-btn-white tp-btn-hover alt-color-black d-none d-md-inline-block" href="{{ route('contact') }}">
                            <span class="white-text">Get Started </span>
                            <b></b>
                         </a>
                         <a class="header-bottom__bar tp-menu-bar d-lg-none" href="#"><i class="fal fa-bars"></i></a>
                      </div>
                   </div>
                </div>
             </div>
          </div>
       </div>
       <!-- tp-header-area-end -->
    </header>
