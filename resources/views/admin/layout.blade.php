<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title') · {{ $site->site_name }} Admin</title>
    <link rel="icon" href="{{ $site->faviconUrl() }}" />
    <link rel="stylesheet" href="{{ asset('admin-assets/inter.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin-assets/admin.css') }}?v={{ filemtime(public_path('admin-assets/admin.css')) }}" />
    <script>
        document.documentElement.dataset.theme = localStorage.getItem('admin-theme') || 'light';
    </script>
</head>
<body>
<script>if (localStorage.getItem('admin-collapsed') && innerWidth > 900) document.body.classList.add('collapsed');</script>

<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <span class="brand-icon"><i class="fas fa-chart-network"></i></span>
        <span class="brand-text">{{ $site->site_name }}</span>
    </a>
    @php
        // [url, active?, icon, label, badge count] — or a string for a section heading.
        $link = fn ($route, $pattern, $icon, $label, $count = 0, $params = []) => [route($route, $params), request()->routeIs($pattern), $icon, $label, $count];
        $catType = request()->routeIs('admin.categories.*') ? request()->route('type') : null;
        $links = [
            $link('admin.dashboard', 'admin.dashboard', 'fa-th-large', 'Dashboard'),
            'Content',
            // a group: ['group' => [icon, label], 'items' => [...links]]
            ['group' => ['fa-file-alt', 'Page content'], 'items' => collect(\App\Support\PageContent::pages())->map(fn ($p, $key) => [
                route('admin.content.edit', $key), request()->routeIs('admin.content.*') && request()->route('page') === $key, $p[1], $p[0], 0,
            ])->values()->all()],
            ['group' => ['fa-layer-group', 'Services'], 'items' => [
                $link('admin.services.index', 'admin.services.*', 'fa-list-ul', 'All services'),
                [route('admin.categories.index', 'service'), $catType === 'service', 'fa-tags', 'Categories', 0],
            ]],
            ['group' => ['fa-newspaper', 'Blog'], 'items' => [
                $link('admin.posts.index', 'admin.posts.*', 'fa-list-ul', 'All posts'),
                [route('admin.categories.index', 'blog'), $catType === 'blog', 'fa-tag', 'Categories', 0],
            ]],
            $link('admin.products.index', 'admin.products.*', 'fa-cubes', 'Products'),
            $link('admin.projects.index', 'admin.projects.*', 'fa-briefcase', 'Projects'),
            $link('admin.team.index', 'admin.team.*', 'fa-user-friends', 'Team'),
            $link('admin.jobs.index', 'admin.jobs.*', 'fa-user-tie', 'Jobs'),
            'Inbox',
            $link('admin.messages.index', 'admin.messages.*', 'fa-envelope', 'Messages', $unreadMessages),
            $link('admin.applications.index', 'admin.applications.*', 'fa-file-user', 'Applications', $unreadApplications),
            $link('admin.comments.index', 'admin.comments.*', 'fa-comments', 'Comments', $pendingComments),
            'Audience',
            $link('admin.subscribers.index', 'admin.subscribers.*', 'fa-paper-plane', 'Subscribers'),
            $link('admin.users.index', 'admin.users.*', 'fa-users', 'Users'),
        ];
    @endphp
    <nav class="nav">
        @foreach ($links as $item)
            @if (is_string($item))
                <div class="nav-section">{{ $item }}</div>
            @elseif (isset($item['group']))
                @php $groupOpen = collect($item['items'])->contains(fn ($sub) => $sub[1]); @endphp
                <div @class(['nav-group', 'open' => $groupOpen, 'has-active' => $groupOpen])>
                    <button type="button" class="nav-group-toggle" title="{{ $item['group'][1] }}" aria-expanded="{{ $groupOpen ? 'true' : 'false' }}">
                        <i class="fal {{ $item['group'][0] }}"></i> <span class="nav-text">{{ $item['group'][1] }}</span>
                        <i class="fal fa-angle-down nav-caret"></i>
                    </button>
                    <div class="nav-sub">
                        @foreach ($item['items'] as $sub)
                            <a href="{{ $sub[0] }}" title="{{ $item['group'][1] }} · {{ $sub[3] }}" @class(['active' => $sub[1]])>
                                <i class="fal {{ $sub[2] }}"></i> <span class="nav-text">{{ $sub[3] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <a href="{{ $item[0] }}" title="{{ $item[3] }}" @class(['active' => $item[1]])>
                    <i class="fal {{ $item[2] }}"></i> <span class="nav-text">{{ $item[3] }}</span>
                    @if ($item[4]) <span class="count">{{ $item[4] }}</span> @endif
                </a>
            @endif
        @endforeach

        <div class="nav-section">Account</div>
        <a href="{{ route('admin.settings.edit') }}" title="Settings" @class(['active' => request()->routeIs('admin.settings.*')])><i class="fal fa-sliders-h"></i> <span class="nav-text">Settings</span></a>
        <a href="{{ route('home') }}" target="_blank" title="View site"><i class="fal fa-globe"></i> <span class="nav-text">View site</span></a>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" title="Log out"><i class="fal fa-sign-out"></i> <span class="nav-text">Log out</span></a>
    </nav>
</aside>
<div class="overlay"></div>

<div class="main">
    <header class="topbar">
        <button class="icon-btn" data-sidebar-toggle title="Toggle sidebar"><i class="fal fa-columns"></i></button>
        <h1>@yield('title')</h1>
        <div class="spacer"></div>
        @yield('action')
        <div class="divider hide-sm"></div>
        <a href="{{ route('admin.messages.index') }}" class="icon-btn" title="Unread messages">
            <i class="fal fa-bell"></i>
            @if ($unreadMessages) <span class="dot"></span> @endif
        </a>
        <button class="icon-btn" data-theme-toggle title="Theme"><i class="fal fa-sun"></i></button>
    </header>

    <main class="content">
        @if (session('ok')) <div class="flash ok">{{ session('ok') }}</div> @endif
        @if (session('error')) <div class="flash error">{{ session('error') }}</div> @endif
        @yield('content')
    </main>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" hidden>@csrf</form>
<script src="{{ asset('admin-assets/admin.js') }}?v={{ filemtime(public_path('admin-assets/admin.js')) }}"></script>
</body>
</html>
