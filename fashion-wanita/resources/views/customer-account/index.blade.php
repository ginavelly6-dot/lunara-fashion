@extends('layouts.storefront')

@section('title', 'Akun Saya')

@section('content')
    <section class="account-welcome">
        <div>
            <p class="store-eyebrow">RUANG PERSONAL ANDA</p>
            <h1>Halo, <em>{{ $customer->name }}</em>.</h1>
            <p>Kelola informasi Anda dan lihat perjalanan belanja bersama LUNARA.</p>
        </div>
        <form method="POST" action="{{ route('customer.logout') }}">
            @csrf
            <button class="store-button store-button-outline" type="submit">Keluar akun</button>
        </form>
    </section>

    <div class="customer-account-layout">
        <section class="customer-account-panel">
            <div class="customer-panel-heading"><span class="customer-panel-icon">01</span><div><h2>Informasi pribadi</h2><p>Pastikan email Anda sama dengan email yang diberikan saat transaksi.</p></div></div>
            @if (session('success'))
                <div class="customer-account-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="customer-account-error">{{ $errors->first() }}</div>
            @endif
            <form class="customer-profile-form" method="POST" action="{{ route('customer.profile.update') }}">
                @csrf
                @method('PUT')
                <label><span>Nama lengkap</span><input name="name" value="{{ old('name', $customer->name) }}" maxlength="150" required></label>
                <label><span>Email</span><input type="email" name="email" value="{{ old('email', $customer->email) }}" maxlength="150" required></label>
                <label><span>Nomor telepon</span><input type="tel" name="phone" value="{{ old('phone', $customer->phone) }}" maxlength="40"></label>
                <label><span>Alamat</span><textarea name="address" rows="3" maxlength="1200">{{ old('address', $customer->address) }}</textarea></label>
                <button class="store-button store-button-dark" type="submit">Simpan profil <span aria-hidden="true">→</span></button>
            </form>
        </section>

        <section class="customer-account-panel customer-history-panel">
            <div class="customer-panel-heading"><span class="customer-panel-icon customer-panel-icon-rose">02</span><div><h2>Riwayat transaksi</h2><p>Transaksi yang dicatat Owner menggunakan akun pelanggan Anda.</p></div></div>
            @if ($sales->isNotEmpty())
                <div class="customer-order-list">
                    @foreach ($sales as $sale)
                        <a class="customer-order-card" href="{{ route('customer.sales.show', $sale) }}">
                            <span class="customer-order-icon">L</span>
                            <span class="customer-order-copy">
                                <strong>{{ $sale->invoice_number }}</strong>
                                <small>{{ $sale->sold_at->format('d M Y · H:i') }} · {{ $sale->total_items }} item</small>
                            </span>
                            <span class="customer-order-total">Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}<small>{{ $sale->status === 'completed' ? 'Selesai' : ucfirst($sale->status) }}</small></span>
                        </a>
                    @endforeach
                </div>
                <div class="customer-history-pagination">{{ $sales->links() }}</div>
            @else
                <div class="customer-history-empty"><span>♡</span><strong>Belum ada transaksi</strong><p>Riwayat akan muncul setelah Owner mencatat pembelian Anda di kasir dengan memilih akun pelanggan ini.</p><a class="store-text-link" href="{{ route('shop.index') }}">Jelajahi koleksi <span aria-hidden="true">→</span></a></div>
            @endif
        </section>
    </div>
@endsection
