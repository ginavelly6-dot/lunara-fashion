@extends('layouts.storefront')

@section('title', 'Beranda')
@section('description', 'Koleksi fashion wanita pilihan dari '.$storeName.'. Temukan busana yang terasa seperti diri Anda.')

@section('content')
    <section class="store-hero">
        <div class="store-hero-copy">
            <p class="store-eyebrow"><span></span> {{ mb_strtoupper($storeName) }}</p>
            <h1>Elegan dalam<br>setiap <em>cerita.</em></h1>
            <p class="store-hero-description">Temukan potongan favorit yang membuat hari biasa terasa lebih istimewa. Koleksi pilihan untuk menemani langkah Anda.</p>
            <a class="store-button store-button-dark" href="{{ route('shop.index') }}">Jelajahi koleksi <span aria-hidden="true">→</span></a>
            <div class="store-hero-note"><span class="hero-note-star">✳</span><span>Dikurasi dengan hati<br><small>Untuk gaya Anda, setiap hari</small></span></div>
        </div>
        <div class="store-hero-art">
            <div class="hero-photo-frame">
                <img src="{{ asset('storage/products/aurelia-dress.jpg') }}" alt="Pilihan busana dari koleksi LUNARA" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
            </div>
            <div class="hero-image-caption"><span>THE NEW EDIT</span><strong>Temukan nuansa<br>yang terasa seperti Anda.</strong></div>
            <span class="hero-decoration hero-decoration-one"></span>
            <span class="hero-decoration hero-decoration-two">L</span>
        </div>
        <span class="hero-side-note">LUNARA STUDIO · EST. 2026</span>
    </section>

    <section class="store-trust-strip" aria-label="Keunggulan LUNARA">
        <div><span>✦</span><strong>Pilihan yang dikurasi</strong><small>Detail yang terasa istimewa</small></div>
        <div><span>✿</span><strong>Gaya untuk setiap hari</strong><small>Nyaman, anggun, dan personal</small></div>
        <div><span>♡</span><strong>Layanan hangat</strong><small>Kami siap membantu di butik</small></div>
    </section>

    <section class="store-section store-category-section">
        <div class="store-section-heading">
            <div><p class="store-eyebrow">MULAI DARI SINI</p><h2>Jelajahi berdasarkan <em>kategori</em></h2></div>
            <a class="store-text-link" href="{{ route('shop.index') }}">Lihat semua koleksi <span aria-hidden="true">→</span></a>
        </div>
        @if ($categories->isNotEmpty())
            <div class="store-category-list">
                @foreach ($categories as $category)
                    <a class="store-category-chip" href="{{ route('shop.index', ['category' => $category->id]) }}">
                        <span>{{ mb_substr($category->name, 0, 1) }}</span>{{ $category->name }}<b aria-hidden="true">↗</b>
                    </a>
                @endforeach
            </div>
        @else
            <p class="store-muted">Koleksi kategori akan segera hadir.</p>
        @endif
    </section>

    <section class="store-section store-featured-section">
        <div class="store-section-heading">
            <div><p class="store-eyebrow">DIPILIH UNTUK ANDA</p><h2>Favorit <em>LUNARA</em></h2></div>
            <a class="store-text-link" href="{{ route('shop.index') }}">Jelajahi semua <span aria-hidden="true">→</span></a>
        </div>
        @if ($products->isNotEmpty())
            <div class="shop-product-grid">
                @foreach ($products as $product)
                    @include('storefront.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @else
            <div class="store-empty-state"><span>✿</span><h3>Koleksi sedang disiapkan</h3><p>Silakan kembali lagi untuk melihat pilihan terbaru dari LUNARA.</p></div>
        @endif
    </section>

    <section class="store-visit-banner">
        <div><p class="store-eyebrow">PENGALAMAN LUNARA</p><h2>Temukan yang paling<br><em>menjadi diri Anda.</em></h2></div>
        <p>Jadikan keranjang sebagai daftar pilihan, lalu kunjungi butik kami. Tim LUNARA siap membantu menemukan ukuran dan warna yang tepat.</p>
        <a class="store-button store-button-light" href="{{ route('shop.index') }}">Lihat koleksi <span aria-hidden="true">→</span></a>
    </section>
@endsection
