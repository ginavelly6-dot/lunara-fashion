@extends('layouts.app')

@section('title', 'Produk')
@section('breadcrumb', 'Produk')

@section('content')
    <div class="module-heading">
        <div>
            <p class="eyebrow">KATALOG <span></span> INVENTORI</p>
            <h1>Produk</h1>
            <p class="page-subtitle">Kelola koleksi, harga, variasi, dan stok butik Anda.</p>
        </div>
        <a class="button button-primary" href="{{ route('products.create') }}"><svg aria-hidden="true"><use href="#icon-plus"/></svg> Produk baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->has('catalog'))
        <div class="alert alert-error">{{ $errors->first('catalog') }}</div>
    @endif

    <section class="catalog-summary" aria-label="Ringkasan katalog">
        <article class="summary-card"><span class="summary-icon summary-rose"><svg aria-hidden="true"><use href="#icon-box"/></svg></span><div><small>Produk & variasi</small><strong>{{ number_format($summary['products']) }} <i>produk</i></strong><span>{{ number_format($summary['variants']) }} variasi ukuran/warna</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-sand"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span><div><small>Nilai modal stok</small><strong>Rp {{ number_format($summary['stock_value'], 0, ',', '.') }}</strong><span>Harga modal × jumlah stok</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-peach"><svg aria-hidden="true"><use href="#icon-tag"/></svg></span><div><small>Kategori</small><strong>{{ number_format($categories->count()) }} <i>kategori</i></strong><span>Koleksi yang tersedia</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-lavender"><svg aria-hidden="true"><use href="#icon-box"/></svg></span><div><small>Peringatan stok</small><strong>{{ number_format($summary['low_stock']) }} <i>variasi</i></strong><span>Stok mencapai batas minimum</span></div></article>
    </section>

    <section class="panel catalog-panel">
        <div class="catalog-toolbar">
            <div><p class="panel-kicker">DAFTAR KOLEKSI</p><h2>Semua produk <span class="result-count">{{ $products->total() }}</span></h2></div>
            <form class="filter-form" method="GET" action="{{ route('products.index') }}">
                <label class="table-search"><svg aria-hidden="true"><use href="#icon-search"/></svg><input name="q" value="{{ request('q') }}" placeholder="Cari nama atau SKU..." aria-label="Cari produk"></label>
                <select name="category" aria-label="Filter kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <select name="status" aria-label="Filter status">
                    <option value="">Semua status</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    <option value="archived" @selected(request('status') === 'archived')>Arsip</option>
                </select>
                <button class="button button-subtle" type="submit">Filter</button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>PRODUK</th><th>SKU</th><th>KATEGORI / BRAND</th><th>HARGA JUAL</th><th>VARIASI</th><th>TOTAL STOK</th><th>STATUS</th><th></th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="product-cell">
                                    @if ($product->image_path)
                                        <img class="product-thumb" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
                                    @else
                                        <span class="product-thumb product-thumb-placeholder">{{ mb_substr($product->name, 0, 1) }}</span>
                                    @endif
                                    <span><strong>{{ $product->name }}</strong><small>{{ $product->description ? \Illuminate\Support\Str::limit($product->description, 42) : 'Fashion wanita' }}</small></span>
                                </div>
                            </td>
                            <td><code>{{ $product->sku }}</code></td>
                            <td><span class="table-main">{{ $product->category->name }}</span><small class="table-sub">{{ $product->brand?->name ?? 'Tanpa brand' }}</small></td>
                            <td><strong class="price-text">Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</strong></td>
                            <td>{{ $product->variants_count }} <span class="table-muted">variasi</span></td>
                            <td><strong>{{ number_format((int) $product->variants_sum_stock) }}</strong> <span class="table-muted">pcs</span></td>
                            <td><span class="status-pill status-{{ $product->status }}">{{ $product->status === 'active' ? 'Aktif' : ($product->status === 'draft' ? 'Draft' : 'Arsip') }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="text-action" href="{{ route('products.edit', $product) }}">Edit</a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" data-confirm="Hapus produk {{ $product->name }}?">
                                        @csrf @method('DELETE')
                                        <button class="text-action text-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><div class="table-empty"><span class="empty-bag"><svg aria-hidden="true"><use href="#icon-box"/></svg></span><strong>Produk belum ditemukan</strong><p>Tambahkan produk pertama atau ubah filter pencarian.</p><a class="button button-primary button-small" href="{{ route('products.create') }}">Tambah produk</a></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-pagination"><span>Menampilkan {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk</span>{{ $products->links() }}</div>
    </section>
@endsection
