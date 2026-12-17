@extends('layouts.storefront')

@section('title', 'Pilihan Saya')

@section('content')
    <section class="catalog-intro cart-intro">
        <p class="store-eyebrow">YOUR LUNARA EDIT</p>
        <h1>Pilihan <em>Anda.</em></h1>
        <p>Simpan produk yang menarik perhatian Anda dalam satu daftar.</p>
    </section>

    <section class="store-cart-layout" id="storeCart">
        <div class="store-cart-main">
            <div class="cart-title-row"><h2>Daftar pilihan</h2><button class="cart-clear-button" type="button" data-cart-clear hidden>Hapus semua</button></div>
            <div class="store-cart-lines" data-cart-lines></div>
            <div class="cart-empty" data-cart-empty hidden>
                <span class="cart-empty-mark">♡</span>
                <h3>Belum ada pilihan</h3>
                <p>Jelajahi koleksi dan simpan produk yang Anda sukai.</p>
                <a class="store-button store-button-dark" href="{{ route('shop.index') }}">Jelajahi koleksi <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <aside class="store-cart-aside">
            <p class="store-eyebrow">LANGKAH BERIKUTNYA</p>
            <h2>Siap menemukan<br>favorit Anda?</h2>
            <div class="cart-total-row"><span>Perkiraan total pilihan</span><strong data-cart-total>Rp 0</strong></div>
            <p class="cart-disclaimer">Daftar ini belum menjadi pesanan dan tidak menahan stok. Kunjungi butik dan tunjukkan pilihan ini kepada staf kami. Transaksi serta pengecekan stok akan dilakukan di kasir.</p>
            <button class="store-button store-button-dark store-copy-button" type="button" data-cart-copy disabled>Salin daftar pilihan <span aria-hidden="true">↗</span></button>
            <a class="store-text-link cart-continue-link" href="{{ route('shop.index') }}">Lanjut jelajahi koleksi <span aria-hidden="true">→</span></a>
            <div class="cart-help"><span>✦</span><p>Harga dan ketersediaan dapat berubah. Tim LUNARA akan membantu memastikan detailnya saat Anda berkunjung.</p></div>
        </aside>
    </section>
@endsection
