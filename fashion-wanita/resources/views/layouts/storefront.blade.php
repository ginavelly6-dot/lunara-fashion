<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fbf8f6">
    <meta name="description" content="@yield('description', 'Temukan koleksi fashion wanita pilihan di LUNARA Studio.')">
    <title>@yield('title') — LUNARA Studio</title>
    <link rel="stylesheet" href="{{ asset('storefront.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-account.css') }}">
</head>
<body class="storefront-body">
    <div class="store-announcement">Koleksi pilihan, dibuat untuk menemani setiap cerita Anda</div>
    <header class="store-header">
        <a class="store-brand" href="{{ route('shop.home') }}" aria-label="LUNARA beranda">
            <span class="store-brand-mark">L</span>
            <span><strong>LUNARA</strong><small>WOMEN'S BOUTIQUE</small></span>
        </a>
        <nav class="store-nav" aria-label="Navigasi toko">
            <a class="{{ request()->routeIs('shop.home') ? 'is-current' : '' }}" href="{{ route('shop.home') }}">Beranda</a>
            <a class="{{ request()->routeIs('shop.index', 'shop.show') ? 'is-current' : '' }}" href="{{ route('shop.index') }}">Koleksi</a>
            <a href="{{ route('shop.home') }}#tentang">Tentang kami</a>
        </nav>
        <div class="store-header-actions">
            @if (auth()->check() && auth()->user()->role === 'customer')
                <a class="store-customer-link" href="{{ route('customer.account') }}">Akun saya</a>
            @else
                <a class="store-customer-link" href="{{ route('customer.login') }}">Masuk pelanggan</a>
                <a class="store-owner-link" href="{{ auth()->check() ? route('dashboard') : route('login') }}">Area Owner</a>
            @endif
            <a class="store-cart-link" href="{{ route('shop.cart') }}" aria-label="Keranjang pilihan">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><path d="M3.5 4h2l2.1 10.1a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 1.9-1.4L21 8H6.1M10 20a.8.8 0 1 0 0-1.6.8.8 0 0 0 0 1.6Zm7 0a.8.8 0 1 0 0-1.6.8.8 0 0 0 0 1.6Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Pilihan saya</span><b data-cart-count>0</b>
            </a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="store-footer" id="tentang">
        <a class="store-brand store-brand-footer" href="{{ route('shop.home') }}">
            <span class="store-brand-mark">L</span>
            <span><strong>LUNARA</strong><small>WOMEN'S BOUTIQUE</small></span>
        </a>
        <p>Potongan yang terasa istimewa. Temukan gaya yang paling menjadi diri Anda.</p>
        <span class="store-footer-note">© {{ date('Y') }} LUNARA Studio</span>
    </footer>

    <div class="store-toast" data-store-toast role="status" aria-live="polite" hidden></div>
    <script src="{{ asset('storefront.js') }}" defer></script>
</body>
</html>
