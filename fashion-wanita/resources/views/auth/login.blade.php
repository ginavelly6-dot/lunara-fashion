<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f1f0">
    <title>{{ $setupMode ? 'Buat akun admin' : 'Masuk' }} — LUNARA</title>
    <link rel="stylesheet" href="{{ asset('auth.css') }}">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-visual" aria-label="LUNARA women's boutique">
            <img class="auth-photo" src="{{ asset('storage/products/aurelia-dress.jpg') }}" alt="Koleksi busana LUNARA">
            <div class="auth-visual-shade"></div>
            <a class="auth-brand" href="{{ route('login') }}" aria-label="LUNARA">
                <span class="auth-brand-mark">L</span>
                <span><strong>LUNARA</strong><small>WOMEN'S BOUTIQUE</small></span>
            </a>
            <div class="auth-story">
                <span class="auth-eyebrow">RUANG UNTUK BERTUMBUH</span>
                <h1>Gaya yang indah,<br>dimulai dari cerita.</h1>
                <p>Kelola butik Anda dengan lebih tenang, rapi, dan penuh sentuhan personal.</p>
            </div>
            <span class="auth-photo-credit">LUNARA STUDIO · JAKARTA</span>
        </section>

        <section class="auth-content">
            <div class="auth-form-wrap">
                <div class="auth-mobile-brand">
                    <span class="auth-brand-mark">L</span>
                    <span><strong>LUNARA</strong><small>WOMEN'S BOUTIQUE</small></span>
                </div>

                <div class="auth-heading">
                    <span class="auth-heading-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5 19 6v5.2c0 4.2-2.8 7.5-7 9.3-4.2-1.8-7-5.1-7-9.3V6l7-2.5Z" stroke="currentColor" stroke-width="1.5"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="auth-eyebrow">{{ $setupMode ? 'PENGATURAN AWAL' : 'SELAMAT DATANG KEMBALI' }}</span>
                    <h2>{{ $setupMode ? 'Buat akun admin' : 'Masuk ke LUNARA' }}</h2>
                    <p>{{ $setupMode ? 'Buat akun pemilik untuk mulai mengelola butik Anda.' : 'Masuk untuk melanjutkan ke ruang kerja butik Anda.' }}</p>
                </div>

                @if ($setupMode)
                    <div class="auth-setup-note">
                        <span aria-hidden="true">✦</span>
                        <p>Akun admin pertama ini akan digunakan untuk mengamankan seluruh halaman pengelolaan.</p>
                    </div>
                @endif

                <form class="auth-form" method="POST" action="{{ route($setupMode ? 'setup.store' : 'login.store') }}">
                    @csrf

                    @if ($setupMode)
                        <label class="auth-field">
                            <span>Nama lengkap</span>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama pemilik butik" autocomplete="name" required>
                            @error('name')<small class="auth-error">{{ $message }}</small>@enderror
                        </label>
                    @endif

                    <label class="auth-field">
                        <span>Alamat email</span>
                        <span class="auth-input-wrap">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><rect x="3.5" y="5.5" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="m4.5 7 7.5 5.5L19.5 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                        </span>
                        @error('email')<small class="auth-error">{{ $message }}</small>@enderror
                    </label>

                    <label class="auth-field">
                        <span>Kata sandi</span>
                        <span class="auth-input-wrap">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M12 14v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            <input type="password" name="password" placeholder="{{ $setupMode ? 'Minimal 10 karakter' : 'Masukkan kata sandi' }}" autocomplete="{{ $setupMode ? 'new-password' : 'current-password' }}" required>
                        </span>
                        @error('password')<small class="auth-error">{{ $message }}</small>@enderror
                    </label>

                    @if ($setupMode)
                        <label class="auth-field">
                            <span>Ulangi kata sandi</span>
                            <span class="auth-input-wrap">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                <input type="password" name="password_confirmation" placeholder="Ketik ulang kata sandi" autocomplete="new-password" required>
                            </span>
                        </label>
                    @else
                        <div class="auth-form-options">
                            <label class="auth-remember"><input type="checkbox" name="remember" value="1"><span>Ingat saya</span></label>
                            <span class="auth-secure"><span></span>Sesi aman</span>
                        </div>
                    @endif

                    <button class="auth-submit" type="submit">
                        <span>{{ $setupMode ? 'Buat akun & mulai' : 'Masuk ke dashboard' }}</span>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </form>

                @if (! $setupMode && $needsSetup)
                    <div class="auth-first-run">
                        <span>Baru pertama kali menggunakan LUNARA?</span>
                        <a href="{{ route('setup') }}">Buat akun admin pertama <span aria-hidden="true">→</span></a>
                    </div>
                @endif

                @if (! $setupMode)
                    <div class="auth-customer-link"><span>Akun pelanggan?</span> <a href="{{ route('customer.login') }}">Masuk atau daftar di sini</a></div>
                @endif
                <div class="auth-storefront-link"><a href="{{ route('shop.home') }}">Lihat katalog pelanggan <span aria-hidden="true">→</span></a></div>
                <p class="auth-footer">© {{ date('Y') }} LUNARA STUDIO <span>·</span> Dibuat dengan sepenuh hati</p>
            </div>
        </section>
    </main>
</body>
</html>
