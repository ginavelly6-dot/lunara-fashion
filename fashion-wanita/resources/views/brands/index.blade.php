@extends('layouts.app')

@section('title', 'Brand')
@section('breadcrumb', 'Brand')

@section('content')
    <div class="module-heading">
        <div><p class="eyebrow">KATALOG <span></span> LABEL PILIHAN</p><h1>Brand</h1><p class="page-subtitle">Kelola label dan brand yang tersedia di butik.</p></div>
    </div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <div class="catalog-summary category-summary">
        <article class="summary-card"><span class="summary-icon summary-lavender"><svg aria-hidden="true"><use href="#icon-layers"/></svg></span><div><small>Total brand</small><strong>{{ number_format($brands->total()) }} <i>brand</i></strong><span>Label di dalam katalog</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-rose"><svg aria-hidden="true"><use href="#icon-box"/></svg></span><div><small>Produk terhubung</small><strong>{{ number_format($brandedProductCount) }} <i>produk</i></strong><span>Produk dengan label brand</span></div></article>
    </div>

    <div class="category-layout">
        <section class="panel category-create-panel">
            <div class="panel-heading"><div><p class="panel-kicker">LABEL BARU</p><h2>Tambah brand</h2></div><span class="form-section-icon form-section-icon-lavender"><svg aria-hidden="true"><use href="#icon-plus"/></svg></span></div>
            <form method="POST" action="{{ route('brands.store') }}" class="stacked-form">
                @csrf
                <label class="form-field">Nama brand <span>*</span><input name="name" value="{{ old('name') }}" maxlength="100" required placeholder="Contoh: Naya Studio"></label>
                <label class="form-field">Deskripsi<textarea name="description" rows="4" maxlength="1000" placeholder="Deskripsi singkat brand...">{{ old('description') }}</textarea></label>
                <label class="toggle-field"><span><strong>Status aktif</strong><small>Brand tersedia saat mengelola produk.</small></span><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" checked></label>
                <button class="button button-primary button-wide" type="submit"><svg aria-hidden="true"><use href="#icon-plus"/></svg> Simpan brand</button>
            </form>
        </section>

        <section class="panel category-list-panel">
            <div class="catalog-toolbar category-toolbar">
                <div><p class="panel-kicker">LABEL TOKO</p><h2>Daftar brand <span class="result-count">{{ $brands->total() }}</span></h2></div>
                <form class="filter-form" method="GET" action="{{ route('brands.index') }}">
                    <label class="table-search"><svg aria-hidden="true"><use href="#icon-search"/></svg><input name="q" value="{{ request('q') }}" placeholder="Cari brand..." aria-label="Cari brand"></label>
                    <button class="button button-subtle" type="submit">Cari</button>
                </form>
            </div>
            <div class="category-cards">
                @forelse ($brands as $brand)
                    <article class="category-card brand-card">
                        <div class="category-card-top"><span class="category-art brand-art">{{ mb_substr($brand->name, 0, 1) }}</span><span class="status-pill {{ $brand->is_active ? 'status-active' : 'status-archived' }}">{{ $brand->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
                        <h3>{{ $brand->name }}</h3>
                        <p>{{ $brand->description ?: 'Belum ada deskripsi brand.' }}</p>
                        <div class="category-card-foot"><span>{{ $brand->products_count }} produk</span><details class="edit-details"><summary>Edit</summary>
                            <form method="POST" action="{{ route('brands.update', $brand) }}" class="inline-edit-form">
                                @csrf @method('PUT')
                                <label class="form-field">Nama<input name="name" value="{{ $brand->name }}" required maxlength="100"></label>
                                <label class="form-field">Deskripsi<textarea name="description" rows="3" maxlength="1000">{{ $brand->description }}</textarea></label>
                                <label class="toggle-field"><span><strong>Status aktif</strong></span><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked($brand->is_active)></label>
                                <button class="button button-primary button-small" type="submit">Simpan</button>
                            </form>
                        </details></div>
                        <form method="POST" action="{{ route('brands.destroy', $brand) }}" data-confirm="Hapus brand {{ $brand->name }}? Produk terkait akan tetap tersimpan tanpa brand.">
                            @csrf @method('DELETE')
                            <button class="category-delete" type="submit" aria-label="Hapus {{ $brand->name }}">Hapus brand</button>
                        </form>
                    </article>
                @empty
                    <div class="table-empty category-empty"><span class="empty-bag"><svg aria-hidden="true"><use href="#icon-layers"/></svg></span><strong>Belum ada brand</strong><p>Buat brand pertama menggunakan formulir.</p></div>
                @endforelse
            </div>
            <div class="table-pagination"><span>{{ $brands->total() }} brand</span>{{ $brands->links() }}</div>
        </section>
    </div>
@endsection
