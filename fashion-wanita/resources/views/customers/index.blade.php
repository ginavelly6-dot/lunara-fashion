@extends('layouts.app')

@section('title', 'Pelanggan')
@section('breadcrumb', 'Pelanggan')

@section('content')
    <div class="module-heading"><div><p class="eyebrow">CUSTOMER <span></span> RELATIONSHIP</p><h1>Pelanggan</h1><p class="page-subtitle">Simpan kontak pelanggan dan lihat ringkasan pembeliannya.</p></div></div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <section class="catalog-summary" aria-label="Ringkasan pelanggan">
        <article class="summary-card"><span class="summary-icon summary-rose"><svg aria-hidden="true"><use href="#icon-users"/></svg></span><div><small>Total pelanggan</small><strong>{{ number_format($customerCount) }} <i>orang</i></strong><span>Terdaftar di butik</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-sand"><svg aria-hidden="true"><use href="#icon-receipt"/></svg></span><div><small>Pernah bertransaksi</small><strong>{{ number_format($customerSales) }} <i>orang</i></strong><span>Memiliki riwayat pembelian</span></div></article>
    </section>

    <section class="supply-layout">
        <section class="panel supply-form-panel">
            <div class="panel-heading"><p class="panel-kicker">DATA PELANGGAN</p><h2>Tambah pelanggan</h2></div>
            <form class="stacked-form" method="POST" action="{{ route('customers.store') }}">
                @csrf
                <label class="form-field"><span>Nama pelanggan <b>*</b></span><input name="name" value="{{ old('name') }}" required maxlength="150"></label>
                <label class="form-field"><span>Nomor telepon</span><input name="phone" value="{{ old('phone') }}" maxlength="40"></label>
                <label class="form-field"><span>Email</span><input type="email" name="email" value="{{ old('email') }}" maxlength="150"></label>
                <label class="form-field"><span>Alamat</span><textarea name="address" rows="3" maxlength="1200"></textarea></label>
                <button class="button button-primary" type="submit">Simpan pelanggan</button>
            </form>
        </section>

        <section class="panel catalog-panel">
            <div class="catalog-toolbar">
                <div><p class="panel-kicker">CUSTOMER DIRECTORY</p><h2>Daftar pelanggan <span class="result-count">{{ $customers->total() }}</span></h2></div>
                <form class="filter-form" method="GET" action="{{ route('customers.index') }}">
                    <label class="table-search"><svg aria-hidden="true"><use href="#icon-search"/></svg><input name="q" value="{{ request('q') }}" placeholder="Cari nama, telepon, email..." aria-label="Cari pelanggan"></label>
                    <button class="button button-subtle" type="submit">Cari</button>
                </form>
            </div>
            <div class="table-wrap">
                <table class="data-table supply-table">
                    <thead><tr><th>PELANGGAN</th><th>KONTAK</th><th>AKUN</th><th>TRANSAKSI</th><th>TOTAL PEMBELIAN</th><th>AKSI</th></tr></thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td><strong class="table-main">{{ $customer->name }}</strong><small class="table-sub">{{ $customer->address ?: 'Alamat belum diisi' }}</small></td>
                                <td><span class="table-main">{{ $customer->phone ?: '—' }}</span><small class="table-sub">{{ $customer->email ?: '—' }}</small></td>
                                <td>
                                    @if ($customer->user_id)
                                        <span class="status-pill status-active">Akun aktif</span>
                                        <small class="table-sub">{{ $customer->user?->email }}</small>
                                    @elseif ($availableAccounts->isNotEmpty())
                                        <details class="supply-disclosure">
                                            <summary class="text-action">Hubungkan akun</summary>
                                            <form class="supply-edit-form customer-link-form" method="POST" action="{{ route('customers.link-account', $customer) }}">
                                                @csrf
                                                <label class="form-field"><span>Pilih akun pelanggan</span>
                                                    <select name="user_id" required>
                                                        <option value="">Pilih akun</option>
                                                        @foreach ($availableAccounts as $account)
                                                            <option value="{{ $account->id }}">{{ $account->name }} · {{ $account->email }}</option>
                                                        @endforeach
                                                    </select>
                                                </label>
                                                <small>Pastikan identitas pelanggan sudah diverifikasi. Riwayat transaksi akan digabung.</small>
                                                <button class="button button-primary button-small" type="submit">Hubungkan</button>
                                            </form>
                                        </details>
                                    @else
                                        <span class="status-pill status-draft">Belum dibuat</span>
                                    @endif
                                </td>
                                <td>{{ number_format($customer->sales_count) }}</td>
                                <td><strong>Rp {{ number_format((float) $customer->sales_sum_total_amount, 0, ',', '.') }}</strong></td>
                                <td>
                                    <details class="supply-disclosure">
                                        <summary class="text-action">Edit</summary>
                                        <form class="supply-edit-form" method="POST" action="{{ route('customers.update', $customer) }}">
                                            @csrf @method('PUT')
                                            <label class="form-field"><span>Nama</span><input name="name" value="{{ $customer->name }}" required maxlength="150"></label>
                                            <label class="form-field"><span>Telepon</span><input name="phone" value="{{ $customer->phone }}" maxlength="40"></label>
                                            <label class="form-field"><span>Email</span><input type="email" name="email" value="{{ $customer->email }}" maxlength="150"></label>
                                            <label class="form-field"><span>Alamat</span><textarea name="address" rows="2" maxlength="1200">{{ $customer->address }}</textarea></label>
                                            <button class="button button-primary button-small" type="submit">Simpan perubahan</button>
                                        </form>
                                    </details>
                                    <form class="inline-form" method="POST" action="{{ route('customers.destroy', $customer) }}" data-confirm="Hapus pelanggan {{ $customer->name }}? Riwayat penjualan tetap tersimpan.">@csrf @method('DELETE')<button class="text-action text-danger" type="submit">Hapus</button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="table-empty"><strong>Belum ada pelanggan</strong><p>Tambahkan pelanggan atau ubah kata pencarian.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="table-pagination"><span>Menampilkan {{ $customers->firstItem() ?? 0 }}–{{ $customers->lastItem() ?? 0 }} dari {{ $customers->total() }} pelanggan</span>{{ $customers->links() }}</div>
        </section>
    </section>
@endsection
