<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fbf8f6">
    <title>@yield('title') — LUNARA</title>
    <link rel="stylesheet" href="{{ asset('storefront.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-account.css') }}">
</head>
<body class="customer-auth-page">
    <main class="customer-auth-shell">
        <section class="customer-auth-art">
            <a class="store-brand" href="{{ route('shop.home') }}">
                <span class="store-brand-mark">L</span>
                <span><strong>LUNARA</strong><small>WOMEN'S BOUTIQUE</small></span>
            </a>
            <div class="customer-auth-art-copy">
                <span>YOUR PERSONAL EDIT</span>
                <h1>Gaya yang<br>selalu terasa<br><em>seperti Anda.</em></h1>
                <p>Simpan pilihan dan lihat kembali perjalanan belanja Anda bersama LUNARA.</p>
            </div>
            <img src="{{ asset('storage/products/nadine-dress.jpg') }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
            <span class="customer-auth-art-shade"></span>
        </section>
        <section class="customer-auth-panel">
            <a class="customer-auth-back" href="{{ route('shop.home') }}">← Kembali ke toko</a>
            <div class="customer-auth-form-wrap">
                @yield('content')
            </div>
            <p class="customer-auth-footer">© {{ date('Y') }} LUNARA STUDIO · YOUR STYLE, YOUR STORY</p>
        </section>
    </main>
</body>
</html>
