<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#faf7f7">
    <title>@yield('title') — LUNARA</title>
    <link rel="stylesheet" href="{{ asset('dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('catalog.css') }}">
    <link rel="stylesheet" href="{{ asset('supply.css') }}">
    <link rel="stylesheet" href="{{ asset('sales.css') }}">
</head>
<body>
    @include('partials.icon-library')
    <div class="app-shell">
        @include('partials.sidebar')
        <main class="main-content">
            <header class="topbar">
                <button class="icon-button mobile-menu-button" id="menuToggle" type="button" aria-label="Buka menu">
                    <svg aria-hidden="true"><use href="#icon-menu"/></svg>
                </button>
                <div class="breadcrumbs"><span>Workspace</span><span class="breadcrumb-divider">/</span><strong>@yield('breadcrumb')</strong></div>
                <div class="topbar-actions">
                    <label class="search-box">
                        <svg aria-hidden="true"><use href="#icon-search"/></svg>
                        <input id="menuSearch" type="search" placeholder="Cari menu..." autocomplete="off" aria-label="Cari menu navigasi">
                        <kbd>⌘ K</kbd>
                    </label>
                    <span class="topbar-date" id="todayDate"></span>
                    <div class="notification-wrap">
                        <button class="icon-button notification-button" id="notificationToggle" type="button" aria-label="Lihat notifikasi" aria-expanded="false">
                            <svg aria-hidden="true"><use href="#icon-bell"/></svg><i></i>
                        </button>
                        <div class="notification-popover" id="notificationPopover" hidden>
                            <strong>Notifikasi</strong>
                            <p>Belum ada notifikasi baru.</p>
                        </div>
                    </div>
                    <span class="topbar-avatar" aria-label="{{ auth()->user()->name }}">
                        {{ collect(explode(' ', auth()->user()->name))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}
                    </span>
                </div>
            </header>
            <div class="page-content">
                @yield('content')
            </div>
        </main>
    </div>
    <script src="{{ asset('dashboard.js') }}" defer></script>
    <script src="{{ asset('catalog.js') }}" defer></script>
    <script src="{{ asset('supply.js') }}" defer></script>
    <script src="{{ asset('pos.js') }}" defer></script>
</body>
</html>
