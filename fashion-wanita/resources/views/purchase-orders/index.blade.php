@extends('layouts.app')

@section('title', 'Purchase Order')
@section('breadcrumb', 'Purchase Order')

@section('content')
    <div class="module-heading">
        <div>
            <p class="eyebrow">KATALOG <span></span> INVENTORI</p>
            <h1>Purchase Order</h1>
            <p class="page-subtitle">Kelola pemesanan supplier dan penerimaan barang ke stok.</p>
        </div>
        <a class="button button-primary" href="{{ route('purchase-orders.create') }}"><svg aria-hidden="true"><use href="#icon-plus"/></svg> Buat PO</a>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <section class="catalog-summary" aria-label="Ringkasan purchase order">
        <article class="summary-card"><span class="summary-icon summary-rose"><svg aria-hidden="true"><use href="#icon-clipboard"/></svg></span><div><small>Total purchase order</small><strong>{{ number_format($orderCount) }} <i>dokumen</i></strong><span>Semua status</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-sand"><svg aria-hidden="true"><use href="#icon-clock"/></svg></span><div><small>Menunggu proses</small><strong>{{ number_format($pendingCount) }} <i>PO</i></strong><span>Pending atau disetujui</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-peach"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span><div><small>Nilai PO diterima</small><strong>Rp {{ number_format((float) $receivedValue, 0, ',', '.') }}</strong><span>Barang sudah masuk stok</span></div></article>
    </section>

    <section class="panel catalog-panel">
        <div class="catalog-toolbar">
            <div><p class="panel-kicker">PEMBELIAN STOK</p><h2>Daftar purchase order <span class="result-count">{{ $orders->total() }}</span></h2></div>
            <form class="filter-form" method="GET" action="{{ route('purchase-orders.index') }}">
                <label class="table-search"><svg aria-hidden="true"><use href="#icon-search"/></svg><input name="q" value="{{ request('q') }}" placeholder="Cari nomor PO / supplier..." aria-label="Cari purchase order"></label>
                <select name="status" aria-label="Filter status">
                    <option value="">Semua status</option>
                    @foreach (['pending' => 'Pending', 'approved' => 'Disetujui', 'received' => 'Diterima', 'cancelled' => 'Dibatalkan'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="button button-subtle" type="submit">Filter</button>
            </form>
        </div>
        <div class="table-wrap">
            <table class="data-table supply-table">
                <thead><tr><th>NOMOR PO</th><th>SUPPLIER</th><th>TANGGAL</th><th>ITEM</th><th>TOTAL</th><th>STATUS</th><th>AKSI</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong class="table-main">{{ $order->po_number }}</strong><small class="table-sub">{{ $order->notes ? \Illuminate\Support\Str::limit($order->notes, 48) : 'Tanpa catatan' }}</small></td>
                            <td>{{ $order->supplier->name }}</td>
                            <td>{{ $order->order_date->format('d M Y') }}</td>
                            <td>{{ $order->items->sum('quantity') }} pcs <span class="table-muted">({{ $order->items->count() }} variasi)</span></td>
                            <td><strong>Rp {{ number_format((float) $order->total, 0, ',', '.') }}</strong></td>
                            <td><span class="status-pill status-{{ $order->status }}">{{ ['pending' => 'Pending', 'approved' => 'Disetujui', 'received' => 'Diterima', 'cancelled' => 'Dibatalkan'][$order->status] ?? $order->status }}</span></td>
                            <td>
                                <div class="row-actions supply-actions">
                                    @if ($order->status === 'pending')
                                        <form method="POST" action="{{ route('purchase-orders.approve', $order) }}">@csrf<button class="text-action" type="submit">Setujui</button></form>
                                    @endif
                                    @if ($order->status === 'approved')
                                        <form method="POST" action="{{ route('purchase-orders.receive', $order) }}" data-confirm="Terima semua barang PO {{ $order->po_number }}? Stok akan bertambah.">@csrf<button class="text-action" type="submit">Terima barang</button></form>
                                    @endif
                                    @if (in_array($order->status, ['pending', 'approved'], true))
                                        <form method="POST" action="{{ route('purchase-orders.cancel', $order) }}" data-confirm="Batalkan PO {{ $order->po_number }}?">@csrf<button class="text-action text-danger" type="submit">Batalkan</button></form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="table-empty"><strong>Belum ada purchase order</strong><p>Buat PO baru untuk mulai memesan stok dari supplier.</p><a class="button button-primary button-small" href="{{ route('purchase-orders.create') }}">Buat PO</a></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-pagination"><span>Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} PO</span>{{ $orders->links() }}</div>
    </section>
@endsection
