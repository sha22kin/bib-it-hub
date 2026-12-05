<!doctype html>
 <html class="no-js" lang="zxx">

 <head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    @php
        // Inline @section values arrive HTML-escaped; decode so {{ }} below escapes them once.
        $yielded = fn ($name) => trim(html_entity_decode($__env->yieldContent($name), ENT_QUOTES | ENT_HTML5));
        $pageTitle = $site->title($yielded('title'));
        $metaDescription = $yielded('meta_description') ?: $site->meta_description;
        $ogImage = $yielded('og_image') ?: $site->ogImageUrl();
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDescription), 300) }}" />
    @if ($site->meta_keywords)<meta name="keywords" content="{{ $site->meta_keywords }}" />@endif
    @if ($site->google_verification)<meta name="google-site-verification" content="{{ $site->google_verification }}" />@endif
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="canonical" href="{{ url()->current() }}" />

    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $site->site_name }}" />
    <meta property="og:title" content="{{ $pageTitle }}" />
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDescription), 300) }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    @if ($ogImage)<meta property="og:image" content="{{ $ogImage }}" />@endif
    <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}" />

    <link rel="shortcut icon" href="{{ $site->faviconUrl() }}" />

    @if ($site->google_analytics)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $site->google_analytics }}"></script>
    <script>window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', @json($site->google_analytics));</script>
    @endif

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom-animation.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/spacing.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}?v={{ filemtime(public_path('assets/css/custom.css')) }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}?v={{ filemtime(public_path('assets/css/theme.css')) }}" />
 </head>

 <body>
@yield('content')

    @auth
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
    @endauth
@yield('scripts')
<script src="{{ asset('assets/js/bib.js') }}?v={{ filemtime(public_path('assets/js/bib.js')) }}" defer></script>
 </body>

 </html>
