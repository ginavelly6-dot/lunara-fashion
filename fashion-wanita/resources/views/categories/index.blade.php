@extends('layouts.app')

@section('title', 'Kategori')
@section('breadcrumb', 'Kategori')

@section('content')
    <div class="module-heading">
        <div><p class="eyebrow">KATALOG <span></span> PENGELOMPOKAN</p><h1>Kategori</h1><p class="page-subtitle">Atur jenis koleksi agar katalog mudah dijelajahi.</p></div>
    </div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <div class="catalog-summary category-summary">
        <article class="summary-card"><span class="summary-icon summary-rose"><svg aria-hidden="true"><use href="#icon-tag"/></svg></span><div><small>Total kategori</small><strong>{{ number_format($categories->total()) }} <i>kategori</i></strong><span>Kelompok koleksi produk</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-sand"><svg aria-hidden="true"><use href="#icon-box"/></svg></span><div><small>Produk terhubung</small><strong>{{ number_format($productCount) }} <i>produk</i></strong><span>Terhubung dengan katalog</span></div></article>
    </div>

    <div class="category-layout">
        <section class="panel category-create-panel">
            <div class="panel-heading"><div><p class="panel-kicker">KOLEKSI BARU</p><h2>Tambah kategori</h2></div><span class="form-section-icon"><svg aria-hidden="true"><use href="#icon-plus"/></svg></span></div>
            <form method="POST" action="{{ route('categories.store') }}" class="stacked-form">
                @csrf
                <label class="form-field">Nama kategori <span>*</span><input name="name" value="{{ old('name') }}" maxlength="100" required placeholder="Contoh: Dress"></label>
                <label class="form-field">Deskripsi<textarea name="description" rows="4" maxlength="1000" placeholder="Deskripsi singkat koleksi...">{{ old('description') }}</textarea></label>
                <label class="toggle-field"><span><strong>Status aktif</strong><small>Kategori tersedia saat mengelola produk.</small></span><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" checked></label>
                <button class="button button-primary button-wide" type="submit"><svg aria-hidden="true"><use href="#icon-plus"/></svg> Simpan kategori</button>
            </form>
        </section>

        <section class="panel category-list-panel">
            <div class="catalog-toolbar category-toolbar">
                <div><p class="panel-kicker">KATEGORI TOKO</p><h2>Daftar kategori <span class="result-count">{{ $categories->total() }}</span></h2></div>
                <form class="filter-form" method="GET" action="{{ route('categories.index') }}">
                    <label class="table-search"><svg aria-hidden="true"><use href="#icon-search"/></svg><input name="q" value="{{ request('q') }}" placeholder="Cari kategori..." aria-label="Cari kategori"></label>
                    <button class="button button-subtle" type="submit">Cari</button>
                </form>
            </div>
            <div class="category-cards">
                @forelse ($categories as $category)
                    <article class="category-card">
                        <div class="category-card-top"><span class="category-art">{{ mb_substr($category->name, 0, 1) }}</span><span class="status-pill {{ $category->is_active ? 'status-active' : 'status-archived' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
                        <h3>{{ $category->name }}</h3>
                        <p>{{ $category->description ?: 'Belum ada deskripsi kategori.' }}</p>
                        <div class="category-card-foot"><span>{{ $category->products_count }} produk</span><details class="edit-details"><summary>Edit</summary>
                            <form method="POST" action="{{ route('categories.update', $category) }}" class="inline-edit-form">
                                @csrf @method('PUT')
                                <label class="form-field">Nama<input name="name" value="{{ $category->name }}" required maxlength="100"></label>
                                <label class="form-field">Deskripsi<textarea name="description" rows="3" maxlength="1000">{{ $category->description }}</textarea></label>
                                <label class="toggle-field"><span><strong>Status aktif</strong></span><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked($category->is_active)></label>
                                <button class="button button-primary button-small" type="submit">Simpan</button>
                            </form>
                        </details></div>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" data-confirm="Hapus kategori {{ $category->name }}?">
                            @csrf @method('DELETE')
                            <button class="category-delete" type="submit" aria-label="Hapus {{ $category->name }}">Hapus kategori</button>
                        </form>
                    </article>
                @empty
                    <div class="table-empty category-empty"><span class="empty-bag"><svg aria-hidden="true"><use href="#icon-tag"/></svg></span><strong>Belum ada kategori</strong><p>Buat kategori pertama menggunakan formulir.</p></div>
                @endforelse
            </div>
            <div class="table-pagination"><span>{{ $categories->total() }} kategori</span>{{ $categories->links() }}</div>
        </section>
    </div>
@endsection
