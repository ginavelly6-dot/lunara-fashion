@extends('layouts.storefront')

@section('title', 'Koleksi')
@section('description', 'Jelajahi koleksi fashion wanita LUNARA Studio.')

@section('content')
    <section class="catalog-intro">
        <p class="store-eyebrow">THE LUNARA COLLECTION</p>
        <h1>Temukan <em>favorit</em> Anda.</h1>
        <p>Potongan pilihan untuk menemani hari-hari yang berarti.</p>
    </section>

    <section class="catalog-content">
        <form class="catalog-filter-bar" method="GET" action="{{ route('shop.index') }}">
            <label class="catalog-search">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.5"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk atau gaya..." aria-label="Cari produk">
            </label>
            <label class="catalog-select-wrap">
                <span class="visually-hidden">Kategori</span>
                <select name="category" aria-label="Pilih kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="catalog-select-wrap">
                <span class="visually-hidden">Urutkan harga</span>
                <select name="sort" aria-label="Urutkan produk">
                    <option value="">Terbaru</option>
                    <option value="price_low" @selected(request('sort') === 'price_low')>Harga terendah</option>
                    <option value="price_high" @selected(request('sort') === 'price_high')>Harga tertinggi</option>
                </select>
            </label>
            <button class="store-button store-button-outline" type="submit">Terapkan</button>
        </form>

        <div class="catalog-result-heading"><span>{{ $products->total() }} pilihan untuk Anda</span>@if(request('q'))<span>Hasil untuk “{{ request('q') }}”</span>@endif</div>

        @if ($products->isNotEmpty())
            <div class="shop-product-grid">
                @foreach ($products as $product)
                    @include('storefront.partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="store-pagination">{{ $products->links() }}</div>
        @else
            <div class="store-empty-state"><span>⌕</span><h3>Belum menemukan yang dicari</h3><p>Coba kata kunci atau kategori lain.</p><a class="store-text-link" href="{{ route('shop.index') }}">Hapus filter <span aria-hidden="true">→</span></a></div>
        @endif
    </section>
@endsection
