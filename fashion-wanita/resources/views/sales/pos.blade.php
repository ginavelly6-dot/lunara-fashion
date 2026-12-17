@extends('layouts.app')

@section('title', 'Point of Sale')
@section('breadcrumb', 'Point of Sale')

@section('content')
    <div class="module-heading"><div><p class="eyebrow">LUNARA CHECKOUT <span></span> POINT OF SALE</p><h1>Kasir</h1><p class="page-subtitle">Pilih produk, variasi, dan selesaikan pembayaran pelanggan.</p></div><a class="button button-subtle" href="{{ route('sales.index') }}">Riwayat penjualan</a></div>
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <form class="pos-layout" id="posForm" method="POST" action="{{ route('pos.checkout') }}" data-pos-form data-tax-rate="{{ $taxRate }}">
        @csrf
        <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">
        <section class="panel pos-catalog-panel">
            <div class="pos-toolbar">
                <label class="table-search"><svg aria-hidden="true"><use href="#icon-search"/></svg><input type="search" data-pos-search placeholder="Cari nama produk atau SKU..." aria-label="Cari produk"></label>
                <div class="pos-category-filters" aria-label="Filter kategori">
                    <button class="pos-category is-active" type="button" data-pos-category="">Semua</button>
                    @foreach ($categories as $category)
                        <button class="pos-category" type="button" data-pos-category="{{ $category->id }}">{{ $category->name }}</button>
                    @endforeach
                </div>
            </div>
            <div class="pos-product-grid" data-pos-products>
                @foreach ($products as $product)
                    @php $photo = $product->image_path ? asset('storage/'.$product->image_path) : asset('images/product-placeholder.svg'); @endphp
                    <article class="pos-product-card" data-pos-product data-category-id="{{ $product->category_id }}" data-search="{{ \Illuminate\Support\Str::lower($product->name.' '.$product->sku) }}">
                        <img src="{{ $photo }}" alt="{{ $product->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
                        <div class="pos-product-copy"><small>{{ $product->category->name }} · {{ $product->sku }}</small><strong>{{ $product->name }}</strong><b>Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</b></div>
                        <div class="pos-product-controls">
                            <select aria-label="Pilih variasi {{ $product->name }}" data-pos-variant>
                                <option value="">Pilih ukuran / warna</option>
                                @foreach ($product->variants as $variant)
                                    <option value="{{ $variant->id }}" data-stock="{{ $variant->stock }}" data-size="{{ $variant->size }}" data-color="{{ $variant->color }}" data-product="{{ $product->name }}" data-sku="{{ $product->sku }}" data-price="{{ $product->selling_price }}" @disabled($variant->stock < 1)>
                                        {{ $variant->size }} / {{ $variant->color }} · stok {{ $variant->stock }}
                                    </option>
                                @endforeach
                            </select>
                            <button class="button button-subtle button-small" type="button" data-pos-add>Tambah</button>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="pos-no-products" data-pos-no-products hidden>Produk tidak ditemukan atau belum tersedia.</div>
        </section>

        <aside class="panel pos-cart-panel">
            <div class="panel-heading"><div><p class="panel-kicker">CURRENT ORDER</p><h2>Keranjang</h2></div><span class="result-count" data-cart-count>0</span></div>
            <div class="pos-customer-fields">
                <label class="form-field"><span>Pelanggan</span><select name="customer_id"><option value="">Walk-in customer</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach</select></label>
                <label class="form-field"><span>Kasir</span><select name="employee_id"><option value="">Store Admin</option>@foreach ($employees as $employee)<option value="{{ $employee->id }}">{{ $employee->name }} · {{ $employee->role }}</option>@endforeach</select></label>
            </div>
            <div class="pos-cart-items" data-cart-items><div class="pos-cart-empty"><span class="empty-bag"><svg aria-hidden="true"><use href="#icon-bag"/></svg></span><strong>Keranjang masih kosong</strong><small>Pilih variasi dari katalog untuk memulai.</small></div></div>
            <div data-cart-inputs hidden></div>
            <div class="pos-discount-field"><label class="form-field"><span>Diskon (Rp)</span><input type="number" name="discount_amount" min="0" step="1000" value="0" data-pos-discount></label><span class="pos-tax-note">Pajak toko: {{ number_format($taxRate, 2) }}%</span></div>
            <div class="pos-payment-fields">
                <label class="form-field"><span>Metode pembayaran</span><select name="payment_method" required data-payment-method><option value="cash">Tunai</option><option value="debit">Debit</option><option value="credit">Kredit</option><option value="qris">QRIS</option></select></label>
                <label class="form-field" data-cash-field><span>Uang diterima (Rp)</span><input type="number" name="amount_received" min="0" step="1000" value="0" data-cash-received></label>
            </div>
            <div class="pos-totals">
                <div><span>Subtotal</span><strong data-pos-subtotal>Rp 0</strong></div>
                <div><span>Diskon</span><strong data-pos-discount-total>− Rp 0</strong></div>
                <div><span>Pajak</span><strong data-pos-tax>Rp 0</strong></div>
                <div class="pos-grand-total"><span>Total bayar</span><strong data-pos-total>Rp 0</strong></div>
                <div class="pos-change"><span>Estimasi kembalian</span><strong data-pos-change>Rp 0</strong></div>
            </div>
            <button class="button button-primary pos-checkout-button" type="submit" data-pos-submit disabled>Selesaikan pembayaran</button>
            <p class="pos-security-note">Stok diperiksa ulang dan dikurangi secara aman saat transaksi disimpan.</p>
        </aside>
    </form>
@endsection
