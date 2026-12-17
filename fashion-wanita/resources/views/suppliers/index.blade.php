@extends('layouts.app')

@section('title', 'Supplier')
@section('breadcrumb', 'Supplier')

@section('content')
    <div class="module-heading">
        <div>
            <p class="eyebrow">KATALOG <span></span> INVENTORI</p>
            <h1>Supplier</h1>
            <p class="page-subtitle">Simpan kontak pemasok dan pantau riwayat pembelian butik.</p>
        </div>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <section class="catalog-summary" aria-label="Ringkasan supplier">
        <article class="summary-card"><span class="summary-icon summary-rose"><svg aria-hidden="true"><use href="#icon-truck"/></svg></span><div><small>Semua supplier</small><strong>{{ number_format($supplierCount) }} <i>supplier</i></strong><span>Terdaftar di sistem</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-sand"><svg aria-hidden="true"><use href="#icon-check"/></svg></span><div><small>Supplier aktif</small><strong>{{ number_format($activeSupplierCount) }} <i>aktif</i></strong><span>Dapat dipilih untuk purchase order</span></div></article>
    </section>

    <section class="supply-layout">
        <section class="panel supply-form-panel">
            <div class="panel-heading"><p class="panel-kicker">DATA PEMASOK</p><h2>Tambah supplier</h2></div>
            <form class="stacked-form" method="POST" action="{{ route('suppliers.store') }}">
                @csrf
                <label class="form-field"><span>Nama supplier <b>*</b></span><input name="name" value="{{ old('name') }}" required maxlength="150" placeholder="Contoh: Atelier Bandung"></label>
                <label class="form-field"><span>Nama kontak</span><input name="contact_person" value="{{ old('contact_person') }}" maxlength="120" placeholder="Nama perwakilan"></label>
                <div class="form-grid">
                    <label class="form-field"><span>Nomor telepon</span><input name="phone" value="{{ old('phone') }}" maxlength="40" placeholder="+62..."></label>
                    <label class="form-field"><span>Email</span><input type="email" name="email" value="{{ old('email') }}" maxlength="150" placeholder="email@contoh.id"></label>
                </div>
                <label class="form-field"><span>Alamat</span><textarea name="address" rows="3" maxlength="1000" placeholder="Alamat supplier">{{ old('address') }}</textarea></label>
                <input type="hidden" name="is_active" value="0">
                <label class="toggle-field"><span><strong>Status aktif</strong><small>Supplier aktif bisa dipilih saat membuat PO.</small></span><input type="checkbox" name="is_active" value="1" checked></label>
                <button class="button button-primary" type="submit">Simpan supplier</button>
            </form>
        </section>

        <section class="panel catalog-panel">
            <div class="catalog-toolbar">
                <div><p class="panel-kicker">MITRA BUTIK</p><h2>Daftar supplier <span class="result-count">{{ $suppliers->total() }}</span></h2></div>
                <form class="filter-form" method="GET" action="{{ route('suppliers.index') }}">
                    <label class="table-search"><svg aria-hidden="true"><use href="#icon-search"/></svg><input name="q" value="{{ request('q') }}" placeholder="Cari supplier..." aria-label="Cari supplier"></label>
                    <button class="button button-subtle" type="submit">Cari</button>
                </form>
            </div>
            <div class="table-wrap">
                <table class="data-table supply-table">
                    <thead><tr><th>NAMA SUPPLIER</th><th>KONTAK</th><th>TELEPON / EMAIL</th><th>PURCHASE ORDER</th><th>STATUS</th><th>AKSI</th></tr></thead>
                    <tbody>
                        @forelse ($suppliers as $supplier)
                            <tr>
                                <td><strong class="table-main">{{ $supplier->name }}</strong><small class="table-sub">{{ $supplier->address ?: 'Alamat belum diisi' }}</small></td>
                                <td>{{ $supplier->contact_person ?: '—' }}</td>
                                <td><span class="table-main">{{ $supplier->phone ?: '—' }}</span><small class="table-sub">{{ $supplier->email ?: '—' }}</small></td>
                                <td>{{ number_format($supplier->purchase_orders_count) }} PO</td>
                                <td><span class="status-pill {{ $supplier->is_active ? 'status-active' : 'status-archived' }}">{{ $supplier->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td>
                                    <details class="supply-disclosure">
                                        <summary class="text-action">Edit</summary>
                                        <form class="supply-edit-form" method="POST" action="{{ route('suppliers.update', $supplier) }}">
                                            @csrf @method('PUT')
                                            <label class="form-field"><span>Nama supplier</span><input name="name" value="{{ $supplier->name }}" required maxlength="150"></label>
                                            <label class="form-field"><span>Nama kontak</span><input name="contact_person" value="{{ $supplier->contact_person }}" maxlength="120"></label>
                                            <div class="form-grid">
                                                <label class="form-field"><span>Telepon</span><input name="phone" value="{{ $supplier->phone }}" maxlength="40"></label>
                                                <label class="form-field"><span>Email</span><input type="email" name="email" value="{{ $supplier->email }}" maxlength="150"></label>
                                            </div>
                                            <label class="form-field"><span>Alamat</span><textarea name="address" rows="2" maxlength="1000">{{ $supplier->address }}</textarea></label>
                                            <input type="hidden" name="is_active" value="0">
                                            <label class="toggle-field"><span><strong>Supplier aktif</strong></span><input type="checkbox" name="is_active" value="1" @checked($supplier->is_active)></label>
                                            <button class="button button-primary button-small" type="submit">Simpan perubahan</button>
                                        </form>
                                    </details>
                                    <form class="inline-form" method="POST" action="{{ route('suppliers.destroy', $supplier) }}" data-confirm="Hapus supplier {{ $supplier->name }}?">
                                        @csrf @method('DELETE')
                                        <button class="text-action text-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="table-empty"><strong>Supplier belum ditemukan</strong><p>Tambahkan supplier baru atau ubah kata pencarian.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="table-pagination"><span>Menampilkan {{ $suppliers->firstItem() ?? 0 }}–{{ $suppliers->lastItem() ?? 0 }} dari {{ $suppliers->total() }} supplier</span>{{ $suppliers->links() }}</div>
        </section>
    </section>
@endsection
