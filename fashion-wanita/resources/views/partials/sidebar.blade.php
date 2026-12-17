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
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}" data-nav-item>
            <svg aria-hidden="true"><use href="#icon-grid"/></svg><span>Dashboard</span>
        </a>
        <a class="nav-link {{ request()->routeIs('pos.*') ? 'is-active' : '' }}" href="{{ route('pos.index') }}" data-nav-item>
            <svg aria-hidden="true"><use href="#icon-bag"/></svg><span>Point of Sale</span>
        </a>
        <p class="nav-heading">KATALOG & INVENTORI</p>
        <a class="nav-link {{ request()->routeIs('products.*') ? 'is-active' : '' }}" href="{{ route('products.index') }}" data-nav-item>
            <svg aria-hidden="true"><use href="#icon-box"/></svg><span>Produk</span>
        </a>
        <a class="nav-link {{ request()->routeIs('categories.*') ? 'is-active' : '' }}" href="{{ route('categories.index') }}" data-nav-item>
            <svg aria-hidden="true"><use href="#icon-tag"/></svg><span>Kategori</span>
        </a>
        <a class="nav-link {{ request()->routeIs('brands.*') ? 'is-active' : '' }}" href="{{ route('brands.index') }}" data-nav-item>
            <svg aria-hidden="true"><use href="#icon-layers"/></svg><span>Brand</span>
        </a>
        <a class="nav-link {{ request()->routeIs('inventory.*') ? 'is-active' : '' }}" href="{{ route('inventory.index') }}" data-nav-item>
            <svg aria-hidden="true"><use href="#icon-box"/></svg><span>Inventori</span>
        </a>
        <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'is-active' : '' }}" href="{{ route('suppliers.index') }}" data-nav-item>
            <svg aria-hidden="true"><use href="#icon-truck"/></svg><span>Supplier</span>
        </a>
        <a class="nav-link {{ request()->routeIs('purchase-orders.*') ? 'is-active' : '' }}" href="{{ route('purchase-orders.index') }}" data-nav-item>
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
            <span class="profile-avatar">{{ collect(explode(' ', auth()->user()->name))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}</span>
            <span class="profile-copy"><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="profile-logout" type="submit" aria-label="Keluar dari akun" title="Keluar">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><path d="M10 5H6.5A1.5 1.5 0 0 0 5 6.5v11A1.5 1.5 0 0 0 6.5 19H10m4-3 4-4-4-4m4 4H9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
