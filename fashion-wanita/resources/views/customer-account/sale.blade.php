@extends('layouts.storefront')

@section('title', 'Detail Transaksi')

@section('content')
    <div class="store-breadcrumb"><a href="{{ route('shop.home') }}">Beranda</a><span>/</span><a href="{{ route('customer.account') }}">Akun saya</a><span>/</span><strong>{{ $sale->invoice_number }}</strong></div>
    <section class="customer-sale-detail">
        <a class="customer-sale-back" href="{{ route('customer.account') }}">← Kembali ke akun</a>
        <div class="customer-sale-heading">
            <span class="customer-panel-icon">L</span>
            <div><p class="store-eyebrow">RINGKASAN PEMBELIAN</p><h1>{{ $sale->invoice_number }}</h1><p>{{ $sale->sold_at->format('d F Y, H:i') }}</p></div>
        </div>
        <div class="customer-sale-items">
            @foreach ($sale->items as $item)
                <div class="customer-sale-item">
                    <span><strong>{{ $item->product_name }}</strong><small>{{ $item->size }} · {{ $item->color }} · {{ $item->quantity }} item</small></span>
                    <b>Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</b>
                </div>
            @endforeach
        </div>
        <div class="customer-sale-totals">
            <span>Subtotal <b>Rp {{ number_format((float) $sale->subtotal, 0, ',', '.') }}</b></span>
            @if ((float) $sale->discount_amount > 0)<span>Diskon <b>− Rp {{ number_format((float) $sale->discount_amount, 0, ',', '.') }}</b></span>@endif
            @if ((float) $sale->tax_amount > 0)<span>Pajak <b>Rp {{ number_format((float) $sale->tax_amount, 0, ',', '.') }}</b></span>@endif
            <span class="customer-sale-grand">Total pembayaran <b>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</b></span>
            <span>Metode pembayaran <b>{{ strtoupper($sale->payment_method) }}</b></span>
            <span>Status <b>{{ $sale->status === 'completed' ? 'Selesai' : ucfirst($sale->status) }}</b></span>
        </div>
    </section>
@endsection
