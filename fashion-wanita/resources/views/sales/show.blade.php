@extends('layouts.app')

@section('title', 'Detail Penjualan')
@section('breadcrumb', 'Penjualan / Detail')

@section('content')
    <div class="module-heading"><div><p class="eyebrow"><a href="{{ route('sales.index') }}">PENJUALAN</a> <span></span> INVOICE</p><h1>{{ $sale->invoice_number }}</h1><p class="page-subtitle">{{ $sale->sold_at->format('d F Y, H:i') }} · {{ $sale->cashier_name }}</p></div><div class="row-actions"><a class="button button-subtle" href="{{ route('sales.index') }}">Kembali</a><a class="button button-primary" href="{{ route('sales.receipt', $sale) }}">Lihat struk</a></div></div>
    <section class="sales-detail-grid">
        <article class="panel sales-detail-main">
            <div class="panel-heading"><div><p class="panel-kicker">ITEM TERJUAL</p><h2>Rincian produk</h2></div><span class="status-pill status-active">Selesai</span></div>
            <div class="table-wrap"><table class="data-table supply-table"><thead><tr><th>PRODUK</th><th>VARIASI</th><th>HARGA</th><th>QTY</th><th>SUBTOTAL</th></tr></thead><tbody>
                @foreach ($sale->items as $item)
                    <tr><td><strong class="table-main">{{ $item->product_name }}</strong><small class="table-sub">{{ $item->sku }}</small></td><td>{{ $item->size }} / {{ $item->color }}</td><td>Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td><td>{{ $item->quantity }}</td><td><strong>Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</strong></td></tr>
                @endforeach
            </tbody></table></div>
        </article>
        <aside class="panel sales-detail-summary">
            <p class="panel-kicker">PAYMENT SUMMARY</p><h2>Ringkasan pembayaran</h2>
            <div class="sale-meta"><span>Pelanggan</span><strong>{{ $sale->customer_name ?: 'Walk-in' }}</strong></div>
            <div class="sale-meta"><span>Metode</span><strong>{{ strtoupper($sale->payment_method) }}</strong></div>
            <div class="sale-meta"><span>Subtotal</span><strong>Rp {{ number_format((float) $sale->subtotal, 0, ',', '.') }}</strong></div>
            <div class="sale-meta"><span>Diskon</span><strong>− Rp {{ number_format((float) $sale->discount_amount, 0, ',', '.') }}</strong></div>
            <div class="sale-meta"><span>Pajak</span><strong>Rp {{ number_format((float) $sale->tax_amount, 0, ',', '.') }}</strong></div>
            <div class="sale-total"><span>Total pembayaran</span><strong>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</strong></div>
            @if ($sale->payment_method === 'cash')
                <div class="sale-meta"><span>Uang diterima</span><strong>Rp {{ number_format((float) $sale->amount_received, 0, ',', '.') }}</strong></div>
                <div class="sale-meta"><span>Kembalian</span><strong>Rp {{ number_format((float) $sale->change_amount, 0, ',', '.') }}</strong></div>
            @endif
        </aside>
    </section>
@endsection
