@extends('layouts.app')

@section('title', 'Buat Purchase Order')
@section('breadcrumb', 'Buat Purchase Order')

@section('content')
    <div class="module-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('purchase-orders.index') }}">PURCHASE ORDER</a> <span></span> PEMBELIAN</p>
            <h1>Buat purchase order</h1>
            <p class="page-subtitle">Pilih supplier dan variasi produk yang ingin dipesan.</p>
        </div>
        <a class="button button-subtle" href="{{ route('purchase-orders.index') }}">Kembali</a>
    </div>

    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    @if ($suppliers->isEmpty() || $variants->isEmpty())
        <div class="panel supply-empty-panel">
            <h2>Data belum lengkap</h2>
            <p>{{ $suppliers->isEmpty() ? 'Tambahkan supplier aktif terlebih dahulu. ' : '' }}{{ $variants->isEmpty() ? 'Tambahkan variasi pada produk aktif terlebih dahulu.' : '' }}</p>
            <div class="row-actions">
                @if ($suppliers->isEmpty())<a class="button button-primary" href="{{ route('suppliers.index') }}">Kelola supplier</a>@endif
                @if ($variants->isEmpty())<a class="button button-subtle" href="{{ route('products.index') }}">Kelola produk</a>@endif
            </div>
        </div>
    @else
        <form class="panel po-form" method="POST" action="{{ route('purchase-orders.store') }}" data-po-form>
            @csrf
            <div class="form-grid">
                <label class="form-field"><span>Supplier <b>*</b></span>
                    <select name="supplier_id" required>
                        <option value="">Pilih supplier</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="form-field"><span>Tanggal pemesanan <b>*</b></span><input type="date" name="order_date" value="{{ old('order_date', now()->toDateString()) }}" required></label>
                <label class="form-field form-field-wide"><span>Catatan</span><textarea name="notes" rows="3" maxlength="1500" placeholder="Catatan tambahan untuk PO">{{ old('notes') }}</textarea></label>
            </div>

            <div class="po-items-heading"><div><p class="panel-kicker">DETAIL PEMESANAN</p><h2>Barang yang dipesan</h2></div><button class="button button-subtle button-small" type="button" data-add-po-item>Tambah barang</button></div>
            <div class="po-item-list" data-po-items>
                @foreach ((is_array(old('items')) ? old('items') : [[]]) as $oldItem)
                    <div class="po-item-row" data-po-item>
                        <label class="form-field"><span>Produk / variasi <b>*</b></span>
                            <select name="items[{{ $loop->index }}][variant_id]" required data-variant-select>
                                <option value="">Pilih variasi produk</option>
                                @foreach ($variants as $variant)
                                    <option value="{{ $variant->id }}" data-cost="{{ $variant->product->purchase_price }}" @selected(data_get($oldItem, 'variant_id') == $variant->id)>{{ $variant->product->name }} — {{ $variant->size }} / {{ $variant->color }} (stok {{ $variant->stock }})</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="form-field"><span>Jumlah <b>*</b></span><input type="number" name="items[{{ $loop->index }}][quantity]" min="1" step="1" value="{{ data_get($oldItem, 'quantity', 1) }}" required data-quantity></label>
                        <label class="form-field"><span>Harga modal / unit <b>*</b></span><input type="number" name="items[{{ $loop->index }}][unit_cost]" min="0" step="0.01" value="{{ data_get($oldItem, 'unit_cost', 0) }}" required data-unit-cost></label>
                        <button class="icon-button po-remove-item" type="button" data-remove-po-item aria-label="Hapus barang" @disabled($loop->first)>&times;</button>
                    </div>
                @endforeach
            </div>
            <div class="po-total"><span>Estimasi total</span><strong data-po-total>Rp 0</strong></div>
            <div class="form-actions"><a class="button button-subtle" href="{{ route('purchase-orders.index') }}">Batal</a><button class="button button-primary" type="submit">Simpan purchase order</button></div>
        </form>
        <template data-po-item-template>
            <div class="po-item-row" data-po-item>
                <label class="form-field"><span>Produk / variasi <b>*</b></span>
                    <select data-name="variant_id" required data-variant-select>
                        <option value="">Pilih variasi produk</option>
                        @foreach ($variants as $variant)
                            <option value="{{ $variant->id }}" data-cost="{{ $variant->product->purchase_price }}">{{ $variant->product->name }} — {{ $variant->size }} / {{ $variant->color }} (stok {{ $variant->stock }})</option>
                        @endforeach
                    </select>
                </label>
                <label class="form-field"><span>Jumlah <b>*</b></span><input type="number" data-name="quantity" min="1" step="1" value="1" required data-quantity></label>
                <label class="form-field"><span>Harga modal / unit <b>*</b></span><input type="number" data-name="unit_cost" min="0" step="0.01" value="0" required data-unit-cost></label>
                <button class="icon-button po-remove-item" type="button" data-remove-po-item aria-label="Hapus barang">&times;</button>
            </div>
        </template>
    @endif
@endsection
