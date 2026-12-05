{{-- Site header, used on every page (white bar, fixed to the top). --}}
@php
   $menuServices = \App\Models\Service::active()->ordered()->get(['slug', 'category']);
   $menuProducts = \App\Models\Product::active()->ordered()->get(['slug', 'name', 'is_featured']);
@endphp
<header>
   <div id="header-sticky" class="bib-header">
      <div class="container">
         <div class="bib-header__inner">
            <a class="bib-header__logo" href="{{ route('home') }}"><img src="{{ $site->logoDark() }}" alt="{{ $site->site_name }}" /></a>

            <nav id="mobile-menu" class="bib-nav d-none d-lg-block">
               <ul>
                  <li{!! request()->routeIs('home') ? ' class="active"' : '' !!}><a href="{{ route('home') }}">Home </a></li>
                  <li @class(['has-dropdown', 'active' => request()->routeIs('service', 'service.show')])>
                     <a href="{{ route('service') }}">Services </a>
                     @if ($menuServices->isNotEmpty())
                     <ul class="submenu">
                        @foreach ($menuServices as $menuService)
                           <li><a href="{{ route('service.show', $menuService) }}">{{ $menuService->category }} </a></li>
                        @endforeach
                     </ul>
                     @endif
                  </li>
                  <li @class(['has-dropdown', 'active' => request()->routeIs('products', 'products.show')])>
                     <a href="{{ route('products') }}">Products </a>
                     @if ($menuProducts->isNotEmpty())
                     <ul class="submenu">
                        @foreach ($menuProducts as $menuProduct)
                           <li><a href="{{ route('products.show', $menuProduct) }}">{{ $menuProduct->name }}@if ($menuProduct->is_featured)<span class="bib-hot">Hot</span>@endif </a></li>
                        @endforeach
                     </ul>
                     @endif
                  </li>
                  <li{!! request()->routeIs('project', 'project.show') ? ' class="active"' : '' !!}><a href="{{ route('project') }}">Projects </a></li>
                  <li @class(['has-dropdown', 'active' => request()->routeIs('about', 'team', 'team.show')])>
                     <a href="{{ route('about') }}">About </a>
                     <ul class="submenu">
                        <li><a href="{{ route('about') }}">About Us </a></li>
                        @if (\App\Models\TeamMember::active()->exists())<li><a href="{{ route('team') }}">Team </a></li>@endif
                     </ul>
                  </li>
                  <li{!! request()->routeIs('blog', 'blog.show') ? ' class="active"' : '' !!}><a href="{{ route('blog') }}">Blog </a></li>
                  <li{!! request()->routeIs('contact') ? ' class="active"' : '' !!}><a href="{{ route('contact') }}">Contact </a></li>
               </ul>
            </nav>

            <div class="bib-header__right">
               <a class="bib-quote d-none d-md-inline-flex" href="{{ route('contact') }}">
                  <span class="bib-quote__icon"><i class="far fa-angle-right"></i></span>
                  <span>Get A Quote</span>
               </a>
               <a class="bib-header__bar tp-menu-bar d-lg-none" href="#" aria-label="Menu"><i class="fal fa-bars"></i></a>
            </div>
         </div>
      </div>
   </div>
</header>
