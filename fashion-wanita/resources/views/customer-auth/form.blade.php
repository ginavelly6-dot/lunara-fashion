@extends('layouts.customer-auth')

@section('title', $mode === 'register' ? 'Daftar pelanggan' : 'Masuk pelanggan')

@section('content')
    <p class="store-eyebrow">{{ $mode === 'register' ? 'MENJADI BAGIAN LUNARA' : 'SENANG BERTEMU LAGI' }}</p>
    <h2 class="customer-auth-title">{{ $mode === 'register' ? 'Buat akun Anda.' : 'Selamat datang kembali.' }}</h2>
    <p class="customer-auth-description">{{ $mode === 'register' ? 'Simpan profil dan lihat riwayat pembelian Anda.' : 'Masuk untuk melihat profil dan transaksi Anda.' }}</p>

    @if (session('success'))
        <div class="customer-auth-success">{{ session('success') }}</div>
    @endif

    <form class="customer-auth-form" method="POST" action="{{ route($mode === 'register' ? 'customer.register.store' : 'customer.login.store') }}">
        @csrf

        @if ($mode === 'register')
            <label class="customer-auth-field">
                <span>Nama lengkap</span>
                <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Nama Anda" required>
                @error('name')<small>{{ $message }}</small>@enderror
            </label>
        @endif

        <label class="customer-auth-field">
            <span>Email</span>
            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required>
            @error('email')<small>{{ $message }}</small>@enderror
        </label>

        @if ($mode === 'register')
            <label class="customer-auth-field">
                <span>Nomor telepon <i>opsional</i></span>
                <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="08xx xxxx xxxx">
                @error('phone')<small>{{ $message }}</small>@enderror
            </label>
        @endif

        <label class="customer-auth-field">
            <span>Kata sandi</span>
            <input type="password" name="password" autocomplete="{{ $mode === 'register' ? 'new-password' : 'current-password' }}" placeholder="{{ $mode === 'register' ? 'Minimal 10 karakter' : 'Masukkan kata sandi' }}" required>
            @error('password')<small>{{ $message }}</small>@enderror
        </label>

        @if ($mode === 'register')
            <label class="customer-auth-field">
                <span>Ulangi kata sandi</span>
                <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ketik ulang kata sandi" required>
            </label>
        @else
            <label class="customer-auth-remember"><input type="checkbox" name="remember" value="1"><span>Ingat saya</span></label>
        @endif

        <button class="store-button store-button-dark customer-auth-submit" type="submit">
            {{ $mode === 'register' ? 'Buat akun pelanggan' : 'Masuk ke akun' }}
            <span aria-hidden="true">→</span>
        </button>
    </form>

    <div class="customer-auth-switch">
        @if ($mode === 'register')
            <span>Sudah memiliki akun?</span> <a href="{{ route('customer.login') }}">Masuk di sini</a>
        @else
            <span>Belum memiliki akun?</span> <a href="{{ route('customer.register') }}">Daftar sebagai pelanggan</a>
        @endif
    </div>
    <p class="customer-auth-note">Pembelian tetap dilakukan di butik. Riwayat akan muncul jika transaksi dicatat Owner menggunakan akun pelanggan Anda.</p>
@endsection
