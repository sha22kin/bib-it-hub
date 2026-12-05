{{-- Mobile menu panel (opened by the header's hamburger button). --}}
    <!-- tp-offcanvus-area-start -->
    <div class="tpoffcanvas-area">
       <div class="tpoffcanvas">
          <div class="tpoffcanvas__close-btn">
             <button class="close-btn"><i class="fal fa-times"></i></button>
          </div>
          <div class="tpoffcanvas__logo text-center">
             <a href="{{ route('home') }}">
                <img src="{{ $site->logoLight() }}" alt="{{ $site->site_name }}" />
             </a>
          </div>
          <div class="mobile-menu"></div>
          <div class="tpoffcanvas__social">
             <div class="social-icon text-center">
                @include('partials.social-links')
             </div>
          </div>
       </div>
    </div>
    <div class="body-overlay"></div>
