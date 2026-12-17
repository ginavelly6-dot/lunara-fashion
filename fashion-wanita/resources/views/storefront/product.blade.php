@extends('layouts.storefront')

@section('title', $product->name)
@section('description', \Illuminate\Support\Str::limit(strip_tags($product->description ?: $product->name.' — koleksi LUNARA'), 155))

@section('content')
    <div class="store-breadcrumb"><a href="{{ route('shop.home') }}">Beranda</a><span>/</span><a href="{{ route('shop.index') }}">Koleksi</a><span>/</span><strong>{{ $product->name }}</strong></div>

    <section class="product-detail-layout">
        <div class="product-detail-image">
            <img src="{{ $product->image_path ? asset('storage/'.$product->image_path) : asset('images/product-placeholder.svg') }}" alt="{{ $product->name }}" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
            <span class="detail-image-caption">LUNARA · {{ mb_strtoupper($product->category?->name ?? 'COLLECTION') }}</span>
        </div>
        <div class="product-detail-copy">
            <p class="store-eyebrow">{{ $product->brand?->name ?? 'LUNARA COLLECTION' }} <span>·</span> {{ $product->category?->name }}</p>
            <h1>{{ $product->name }}</h1>
            <strong class="product-detail-price">Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</strong>
            <div class="product-detail-divider"></div>
            <p class="product-detail-description">{{ $product->description ?: 'Potongan pilihan LUNARA yang dirancang untuk menemani gaya Anda dengan nyaman dan percaya diri.' }}</p>

            @if ($product->variants->isNotEmpty())
                <label class="detail-variant-field" for="detailVariant">
                    <span>Pilih ukuran & warna</span>
                    <select id="detailVariant">
                        <option value="">Pilih variasi</option>
                        @foreach ($product->variants as $variant)
                            <option value="{{ $variant->id }}" data-size="{{ $variant->size }}" data-color="{{ $variant->color }}" data-stock="{{ $variant->stock }}">
                                {{ $variant->size }} · {{ $variant->color }} — tersisa {{ $variant->stock }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <button class="store-button store-button-dark store-add-button" type="button"
                    data-add-product
                    data-product-id="{{ $product->id }}"
                    data-product-name="{{ $product->name }}"
                    data-product-price="{{ $product->selling_price }}"
                    data-product-image="{{ $product->image_path ? asset('storage/'.$product->image_path) : asset('images/product-placeholder.svg') }}">
                    Tambahkan ke pilihan <span aria-hidden="true">+</span>
                </button>
            @else
                <div class="detail-unavailable"><span></span> Ukuran dan warna produk ini sedang habis.</div>
                <button class="store-button store-button-dark store-add-button" type="button" disabled>Stok belum tersedia</button>
            @endif

            <div class="detail-service-note"><span>♡</span><p><strong>Butuh bantuan memilih?</strong><br>Tunjukkan pilihan Anda kepada staf LUNARA di butik.</p></div>
            <div class="detail-small-print"><span>01</span> Koleksi pilihan LUNARA <span>02</span> Transaksi diselesaikan di kasir butik</div>
        </div>
    </section>

    @if ($relatedProducts->isNotEmpty())
        <section class="store-section related-section">
            <div class="store-section-heading"><div><p class="store-eyebrow">MUNGKIN ANDA SUKA</p><h2>Lengkapi <em>pilihan Anda</em></h2></div><a class="store-text-link" href="{{ route('shop.index') }}">Semua koleksi <span aria-hidden="true">→</span></a></div>
            <div class="shop-product-grid">
                @foreach ($relatedProducts as $product)
                    @include('storefront.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif
@endsection
