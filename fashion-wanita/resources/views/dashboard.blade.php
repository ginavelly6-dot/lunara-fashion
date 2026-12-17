<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#faf7f7">
    <title>LUNARA — Women Fashion Store</title>
    <link rel="stylesheet" href="{{ asset('dashboard.css') }}">
</head>
<body>
    <svg class="icon-library" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <symbol id="icon-grid" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></symbol>
        <symbol id="icon-bag" viewBox="0 0 24 24"><path d="M5 8h14l1 12H4L5 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/></symbol>
        <symbol id="icon-box" viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4.5 7.7 7.5 4.4 7.5-4.4M12 12v9"/></symbol>
        <symbol id="icon-tag" viewBox="0 0 24 24"><path d="M20 13 13 20l-9-9V4h7l9 9Z"/><circle cx="8" cy="8" r="1"/></symbol>
        <symbol id="icon-layers" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></symbol>
        <symbol id="icon-truck" viewBox="0 0 24 24"><path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z"/><circle cx="7.5" cy="18" r="1.5"/><circle cx="17.5" cy="18" r="1.5"/></symbol>
        <symbol id="icon-clipboard" viewBox="0 0 24 24"><rect x="5" y="5" width="14" height="16" rx="2"/><path d="M9 5.5V4h6v1.5M8.5 11h7M8.5 15h7"/></symbol>
        <symbol id="icon-receipt" viewBox="0 0 24 24"><path d="M5 3v18l3-2 4 2 4-2 3 2V3l-3 2-4-2-4 2-3-2Z"/><path d="M8.5 9h7M8.5 13h7"/></symbol>
        <symbol id="icon-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20zM16 5.5a3 3 0 0 1 0 5.8M17 14a4.5 4.5 0 0 1 3.5 4.4V20"/></symbol>
        <symbol id="icon-chart" viewBox="0 0 24 24"><path d="M4 20V4M4 20h17"/><rect x="7" y="12" width="3" height="5" rx="1"/><rect x="12" y="8" width="3" height="9" rx="1"/><rect x="17" y="5" width="3" height="12" rx="1"/></symbol>
        <symbol id="icon-settings" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.1.9-1.5 2.6-1.4-.5-.2-.1a7.7 7.7 0 0 1-1.6.9l-.2.1-.2 1.5h-3l-.2-1.5-.2-.1a7.7 7.7 0 0 1-1.6-.9l-.2.1-1.4.5-1.5-2.6 1.1-.9.1-.1a7 7 0 0 1 0-1.9l-.1-.1-1.1-.9 1.5-2.6 1.4.5.2.1a7.7 7.7 0 0 1 1.6-.9l.2-.1.2-1.5h3l.2 1.5.2.1a7.7 7.7 0 0 1 1.6.9l.2-.1 1.4-.5 1.5 2.6-1.1.9-.1.1a7 7 0 0 1 0 1.9Z"/></symbol>
        <symbol id="icon-search" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></symbol>
        <symbol id="icon-bell" viewBox="0 0 24 24"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></symbol>
        <symbol id="icon-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
        <symbol id="icon-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
        <symbol id="icon-sparkle" viewBox="0 0 24 24"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/><path d="m19 16 .8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16Z"/></symbol>
        <symbol id="icon-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></symbol>
    </svg>

    <div class="app-shell">
        <button class="sidebar-scrim" id="sidebarScrim" type="button" aria-label="Tutup menu"></button>
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="LUNARA dashboard">
                <span class="brand-mark">L</span>
                <span class="brand-copy"><strong>LUNARA</strong><small>WOMEN'S BOUTIQUE</small></span>
            </a>

            <div class="workspace-switcher">
                <span class="workspace-avatar">L</span>
                <span><strong>Lunara Studio</strong><small>Outlet utama</small></span>
                <span class="switcher-caret">⌄</span>
            </div>

            <nav class="side-nav" aria-label="Navigasi utama">
                <p class="nav-heading">WORKSPACE</p>
                <a class="nav-link is-active" href="{{ route('dashboard') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-grid"/></svg><span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('pos.*') ? 'is-active' : '' }}" href="{{ route('pos.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-bag"/></svg><span>Point of Sale</span>
                </a>

                <p class="nav-heading">KATALOG & INVENTORI</p>
                <a class="nav-link" href="{{ route('products.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-box"/></svg><span>Produk</span>
                </a>
                <a class="nav-link" href="{{ route('categories.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-tag"/></svg><span>Kategori</span>
                </a>
                <a class="nav-link" href="{{ route('brands.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-layers"/></svg><span>Brand</span>
                </a>
                <a class="nav-link" href="{{ route('inventory.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-box"/></svg><span>Inventori</span>
                </a>
                <a class="nav-link" href="{{ route('suppliers.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-truck"/></svg><span>Supplier</span>
                </a>
                <a class="nav-link" href="{{ route('purchase-orders.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-clipboard"/></svg><span>Purchase Order</span>
                </a>

                <p class="nav-heading">PELANGGAN & LAPORAN</p>
                <a class="nav-link {{ request()->routeIs('sales.*') ? 'is-active' : '' }}" href="{{ route('sales.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-receipt"/></svg><span>Penjualan</span>
                </a>
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'is-active' : '' }}" href="{{ route('customers.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-users"/></svg><span>Pelanggan</span>
                </a>
                <a class="nav-link {{ request()->routeIs('employees.*') ? 'is-active' : '' }}" href="{{ route('employees.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-users"/></svg><span>Karyawan</span>
                </a>
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'is-active' : '' }}" href="{{ route('reports.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-chart"/></svg><span>Laporan</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <a class="nav-link {{ request()->routeIs('settings.*') ? 'is-active' : '' }}" href="{{ route('settings.index') }}" data-nav-item>
                    <svg aria-hidden="true"><use href="#icon-settings"/></svg><span>Pengaturan</span>
                </a>
                <div class="profile-card">
                    <span class="profile-avatar">LS</span>
                    <span class="profile-copy"><strong>Store Admin</strong><small>Administrator</small></span>
                    <span class="profile-dots">•••</span>
                </div>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <button class="icon-button mobile-menu-button" id="menuToggle" type="button" aria-label="Buka menu">
                    <svg aria-hidden="true"><use href="#icon-menu"/></svg>
                </button>
                <div class="breadcrumbs"><span>Workspace</span><span class="breadcrumb-divider">/</span><strong>Dashboard</strong></div>
                <div class="topbar-actions">
                    <label class="search-box">
                        <svg aria-hidden="true"><use href="#icon-search"/></svg>
                        <input id="menuSearch" type="search" placeholder="Cari menu..." autocomplete="off" aria-label="Cari menu navigasi">
                        <kbd>⌘ K</kbd>
                    </label>
                    <span class="topbar-date" id="todayDate"></span>
                    <div class="notification-wrap">
                        <button class="icon-button notification-button" id="notificationToggle" type="button" aria-label="Lihat notifikasi" aria-expanded="false">
                            <svg aria-hidden="true"><use href="#icon-bell"/></svg><i></i>
                        </button>
                        <div class="notification-popover" id="notificationPopover" hidden>
                            <strong>Notifikasi</strong>
                            <p>Belum ada notifikasi baru.</p>
                        </div>
                    </div>
                    <span class="topbar-avatar">LS</span>
                </div>
            </header>

            <div class="page-content">
                <section class="page-intro">
                    <div>
                        <p class="eyebrow">OVERVIEW <span></span> OUTLET UTAMA</p>
                        <h1>Ringkasan toko</h1>
                        <p class="page-subtitle">Pantau aktivitas butik dan kelola bisnis fashion Anda.</p>
                    </div>
                    <span class="date-chip"><svg aria-hidden="true"><use href="#icon-sparkle"/></svg><span id="dateChip"></span></span>
                </section>

                <section class="welcome-banner" aria-labelledby="welcomeTitle">
                    <div class="welcome-copy">
                        <span class="banner-kicker"><svg aria-hidden="true"><use href="#icon-sparkle"/></svg> YOUR BOUTIQUE, IN BALANCE</span>
                        <h2 id="welcomeTitle">Selamat datang di<br><em>Lunara Studio.</em></h2>
                        <p>Pantau katalog, persediaan, dan transaksi butik dari satu ruang kerja yang terhubung.</p>
                        <a class="banner-link" href="{{ route('pos.index') }}">Buka kasir <svg aria-hidden="true"><use href="#icon-arrow"/></svg></a>
                    </div>
                    <div class="banner-art" aria-hidden="true">
                        <div class="art-orbit orbit-one"></div>
                        <div class="art-orbit orbit-two"></div>
                        <div class="art-flower"><span></span><span></span><span></span><span></span><span></span><i></i></div>
                        <div class="art-note"><span>01</span><small>STUDIO<br>COLLECTION</small></div>
                        <div class="art-caption">a softer way<br>to manage retail</div>
                    </div>
                    <span class="banner-number">L / 01</span>
                </section>

                <section class="metrics-grid" aria-label="Ringkasan metrik toko">
                    <article class="metric-card">
                        <div class="metric-top"><span class="metric-icon pink"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span><span class="metric-state">LIVE DATA</span></div>
                        <p class="metric-label">Total pendapatan</p><p class="metric-value">Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}</p>
                        <p class="metric-foot">Dari transaksi yang selesai</p>
                    </article>
                    <article class="metric-card">
                        <div class="metric-top"><span class="metric-icon peach"><svg aria-hidden="true"><use href="#icon-receipt"/></svg></span><span class="metric-state">LIVE DATA</span></div>
                        <p class="metric-label">Total transaksi</p><p class="metric-value">{{ number_format($transactionCount) }} <span class="metric-unit">transaksi</span></p>
                        <p class="metric-foot">Riwayat transaksi tersimpan</p>
                    </article>
                    <article class="metric-card">
                        <div class="metric-top"><span class="metric-icon lavender"><svg aria-hidden="true"><use href="#icon-box"/></svg></span><span class="metric-state">LIVE DATA</span></div>
                        <p class="metric-label">Produk aktif</p><p class="metric-value">{{ number_format($activeProducts) }} <span class="metric-unit">produk</span></p>
                        <p class="metric-foot">{{ number_format($categoryCount) }} kategori tersedia</p>
                    </article>
                    <article class="metric-card">
                        <div class="metric-top"><span class="metric-icon sand"><svg aria-hidden="true"><use href="#icon-users"/></svg></span><span class="metric-state">LIVE DATA</span></div>
                        <p class="metric-label">Pelanggan</p><p class="metric-value">{{ number_format($customerCount) }} <span class="metric-unit">pelanggan</span></p>
                        <p class="metric-foot">Kontak pelanggan terdaftar</p>
                    </article>
                    <article class="metric-card">
                        <div class="metric-top"><span class="metric-icon peach"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span><span class="metric-state">HARI INI</span></div>
                        <p class="metric-label">Pendapatan hari ini</p><p class="metric-value">Rp {{ number_format((float) $todayRevenue, 0, ',', '.') }}</p>
                        <p class="metric-foot">Transaksi pada tanggal ini</p>
                    </article>
                    <article class="metric-card">
                        <div class="metric-top"><span class="metric-icon sand"><svg aria-hidden="true"><use href="#icon-bell"/></svg></span><span class="metric-state">PERHATIAN</span></div>
                        <p class="metric-label">Stok menipis</p><p class="metric-value">{{ number_format($lowStockVariants) }} <span class="metric-unit">variasi</span></p>
                        <p class="metric-foot">Perlu diperiksa di inventori</p>
                    </article>
                </section>

                <section class="dashboard-grid">
                    <article class="panel sales-panel">
                        <div class="panel-heading">
                            <div><p class="panel-kicker">PERFORMA</p><h2>Aktivitas penjualan</h2><p class="panel-description">Pendapatan harian dari tujuh hari terakhir.</p></div>
                            <a class="period-select" href="{{ route('reports.index') }}">Lihat laporan <span>→</span></a>
                        </div>
                        <div class="chart-placeholder">
                            <div class="chart-area">
                                <div class="chart-grid-lines"><i></i><i></i><i></i><i></i></div>
                                @if ($transactionCount > 0)
                                    <div class="dashboard-sales-bars">
                                        @foreach ($dailySales as $day)
                                            <div class="dashboard-sales-bar" title="{{ $day['date'] }} · Rp {{ number_format($day['revenue'], 0, ',', '.') }}">
                                                <span style="height: {{ $day['revenue'] > 0 ? max(4, ($day['revenue'] / $maxDailyRevenue) * 100) : 0 }}%"></span>
                                                <small>{{ $day['label'] }}</small>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="chart-empty-state"><span class="empty-chart-icon"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span><strong>Belum ada data penjualan</strong><span>Grafik akan diperbarui setelah transaksi pertama.</span></div>
                                @endif
                            </div>
                        </div>
                    </article>

                    <article class="panel readiness-panel" id="next-steps">
                        <div class="panel-heading compact-heading"><div><p class="panel-kicker">OPERASIONAL</p><h2>Akses cepat</h2></div><span class="step-count">L <i>/ 05</i></span></div>
                        <p class="readiness-intro">Kelola aktivitas harian butik melalui menu utama.</p>
                        <div class="readiness-list">
                            <a class="readiness-item" href="{{ route('pos.index') }}"><span class="readiness-index">01</span><span><strong>Kasir / POS</strong><small>Buat transaksi penjualan</small></span><span class="readiness-arrow">→</span></a>
                            <a class="readiness-item" href="{{ route('products.index') }}"><span class="readiness-index">02</span><span><strong>Katalog produk</strong><small>Kelola koleksi dan harga</small></span><span class="readiness-arrow">→</span></a>
                            <a class="readiness-item" href="{{ route('inventory.index') }}"><span class="readiness-index">03</span><span><strong>Persediaan</strong><small>Pantau stok dan pergerakan</small></span><span class="readiness-arrow">→</span></a>
                            <a class="readiness-item" href="{{ route('reports.index') }}"><span class="readiness-index">04</span><span><strong>Laporan</strong><small>Analisis performa butik</small></span><span class="readiness-arrow">→</span></a>
                        </div>
                    </article>
                </section>

                <section class="bottom-grid">
                    <article class="panel transactions-panel">
                        <div class="panel-heading">
                            <div><p class="panel-kicker">AKTIVITAS TERBARU</p><h2>Transaksi terakhir</h2></div>
                            <a class="soon-label" href="{{ route('sales.index') }}">Semua penjualan →</a>
                        </div>
                        @forelse ($recentSales as $sale)
                            <a class="dashboard-recent-sale" href="{{ route('sales.show', $sale) }}"><span class="recent-sale-icon"><svg aria-hidden="true"><use href="#icon-receipt"/></svg></span><span><strong>{{ $sale->invoice_number }}</strong><small>{{ $sale->customer_name ?: 'Walk-in' }} · {{ $sale->sold_at->format('d M, H:i') }}</small></span><b>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</b></a>
                        @empty
                            <div class="empty-transactions"><span class="empty-bag"><svg aria-hidden="true"><use href="#icon-bag"/></svg></span><div><strong>Belum ada transaksi</strong><p>Transaksi kasir akan muncul di sini.</p></div></div>
                        @endforelse
                    </article>
                    <article class="panel inventory-panel">
                        <div class="panel-heading">
                            <div><p class="panel-kicker">INVENTORI</p><h2>Perhatian stok</h2></div>
                            <a class="alert-dot" href="{{ route('inventory.index') }}" aria-label="Buka inventori"></a>
                        </div>
                        <div class="inventory-empty">
                            <span class="inventory-rings"><i></i><i></i><i></i></span>
                            <strong>{{ number_format($lowStockVariants) }} variasi stok rendah</strong>
                            <p>Stok dibandingkan dengan batas minimum tiap variasi.</p>
                        </div>
                    </article>
                </section>

                <footer class="page-footer"><span>© <span id="currentYear"></span> LUNARA STUDIO</span><span>Women Fashion Store Management <i>·</i> Prototype akademik</span></footer>
            </div>
        </main>
    </div>
    <script src="{{ asset('dashboard.js') }}" defer></script>
</body>
</html>
