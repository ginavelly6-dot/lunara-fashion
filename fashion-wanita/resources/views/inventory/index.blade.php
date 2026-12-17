@extends('layouts.app')

@section('title', 'Inventori')
@section('breadcrumb', 'Inventori')

@section('content')
    <div class="module-heading">
        <div>
            <p class="eyebrow">KATALOG <span></span> INVENTORI</p>
            <h1>Inventori</h1>
            <p class="page-subtitle">Pantau stok setiap variasi dan catat penyesuaian dengan aman.</p>
        </div>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <section class="catalog-summary" aria-label="Ringkasan inventori">
        <article class="summary-card"><span class="summary-icon summary-rose"><svg aria-hidden="true"><use href="#icon-box"/></svg></span><div><small>Variasi produk</small><strong>{{ number_format($variantCount) }} <i>variasi</i></strong><span>Ukuran dan warna</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-sand"><svg aria-hidden="true"><use href="#icon-layers"/></svg></span><div><small>Total unit stok</small><strong>{{ number_format($unitCount) }} <i>pcs</i></strong><span>Stok semua variasi</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-peach"><svg aria-hidden="true"><use href="#icon-bell"/></svg></span><div><small>Stok menipis</small><strong>{{ number_format($lowStockCount) }} <i>variasi</i></strong><span>Mencapai batas minimum</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-lavender"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span><div><small>Pergerakan tercatat</small><strong>{{ number_format($movementCount) }} <i>catatan</i></strong><span>Penyesuaian dan penerimaan</span></div></article>
    </section>

    <section class="panel catalog-panel">
        <div class="catalog-toolbar">
            <div><p class="panel-kicker">KONTROL STOK</p><h2>Variasi produk <span class="result-count">{{ $variants->total() }}</span></h2></div>
            <form class="filter-form" method="GET" action="{{ route('inventory.index') }}">
                <label class="table-search"><svg aria-hidden="true"><use href="#icon-search"/></svg><input name="q" value="{{ request('q') }}" placeholder="Cari produk atau SKU..." aria-label="Cari inventori"></label>
                <label class="filter-check"><input type="checkbox" name="low_stock" value="1" @checked(request()->boolean('low_stock'))> Stok menipis</label>
                <button class="button button-subtle" type="submit">Filter</button>
            </form>
        </div>
        <div class="table-wrap">
            <table class="data-table supply-table">
                <thead><tr><th>PRODUK</th><th>SKU</th><th>KATEGORI</th><th>VARIASI</th><th>STOK SAAT INI</th><th>BATAS MINIMUM</th><th>STATUS</th><th>AKSI</th></tr></thead>
                <tbody>
                    @forelse ($variants as $variant)
                        <tr>
                            <td><strong class="table-main">{{ $variant->product->name }}</strong></td>
                            <td><code>{{ $variant->product->sku }}</code></td>
                            <td>{{ $variant->product->category->name }}</td>
                            <td>{{ $variant->size }} <span class="table-muted">/</span> {{ $variant->color }}</td>
                            <td><strong>{{ number_format($variant->stock) }}</strong> pcs</td>
                            <td>{{ number_format($variant->minimum_stock) }} pcs</td>
                            <td><span class="status-pill {{ $variant->stock <= $variant->minimum_stock ? 'status-draft' : 'status-active' }}">{{ $variant->stock <= $variant->minimum_stock ? 'Perlu restock' : 'Aman' }}</span></td>
                            <td>
                                <details class="supply-disclosure">
                                    <summary class="text-action">Atur stok</summary>
                                    <form class="supply-edit-form" method="POST" action="{{ route('inventory.adjust', $variant) }}">
                                        @csrf
                                        <p class="panel-kicker">STOK TERSEDIA: {{ number_format($variant->stock) }} PCS</p>
                                        <label class="form-field"><span>Jenis penyesuaian</span>
                                            <select name="type" required>
                                                <option value="in">Stok masuk</option>
                                                <option value="out">Stok keluar</option>
                                                <option value="set">Atur jumlah akhir</option>
                                            </select>
                                        </label>
                                        <label class="form-field"><span>Jumlah / stok akhir</span><input type="number" name="quantity" min="0" step="1" required></label>
                                        <label class="form-field"><span>Catatan</span><input name="note" maxlength="160" required placeholder="Alasan penyesuaian"></label>
                                        <button class="button button-primary button-small" type="submit">Simpan penyesuaian</button>
                                    </form>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><div class="table-empty"><strong>Variasi tidak ditemukan</strong><p>Tambahkan variasi pada katalog atau ubah filter.</p><a class="button button-primary button-small" href="{{ route('products.index') }}">Lihat produk</a></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-pagination"><span>Menampilkan {{ $variants->firstItem() ?? 0 }}–{{ $variants->lastItem() ?? 0 }} dari {{ $variants->total() }} variasi</span>{{ $variants->links() }}</div>
    </section>
@endsection
