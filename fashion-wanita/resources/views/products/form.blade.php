@extends('layouts.app')

@section('title', $product->exists ? 'Edit produk' : 'Produk baru')
@section('breadcrumb', 'Produk / '.($product->exists ? 'Edit' : 'Produk baru'))

@section('content')
    @php
        $variantRows = old('variants', $product->exists
            ? $product->variants->map(fn ($variant) => $variant->only(['id', 'size', 'color', 'stock', 'minimum_stock']))->all()
            : [['size' => 'M', 'color' => '', 'stock' => 0, 'minimum_stock' => 3]]);
    @endphp

    <div class="module-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('products.index') }}">PRODUK</a> <span></span> {{ $product->exists ? 'EDIT' : 'TAMBAH BARU' }}</p>
            <h1>{{ $product->exists ? 'Edit produk' : 'Tambah produk' }}</h1>
            <p class="page-subtitle">Isi informasi produk dan stok untuk setiap kombinasi ukuran dan warna.</p>
        </div>
        <a class="button button-subtle" href="{{ route('products.index') }}">Kembali ke katalog</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-error"><strong>Periksa kembali formulir:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" enctype="multipart/form-data" id="productForm">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <div class="product-form-grid">
            <div class="form-column">
                <section class="panel form-panel">
                    <div class="form-section-heading"><span class="form-section-icon"><svg aria-hidden="true"><use href="#icon-box"/></svg></span><div><h2>Informasi produk</h2><p>Identitas dasar koleksi butik.</p></div></div>
                    <div class="form-grid">
                        <label class="form-field form-field-wide">Nama produk <span>*</span><input name="name" value="{{ old('name', $product->name) }}" maxlength="160" required placeholder="Contoh: Aurelia Wrap Dress"></label>
                        <label class="form-field">SKU <span>*</span><input name="sku" value="{{ old('sku', $product->sku) }}" maxlength="80" required placeholder="LNR-DR-001"></label>
                        <label class="form-field">Status <span>*</span><select name="status" required><option value="active" @selected(old('status', $product->status ?: 'active') === 'active')>Aktif</option><option value="draft" @selected(old('status', $product->status) === 'draft')>Draft</option><option value="archived" @selected(old('status', $product->status) === 'archived')>Arsip</option></select></label>
                        <label class="form-field">Kategori <span>*</span><select name="category_id" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>@endforeach</select></label>
                        <label class="form-field">Brand<select name="brand_id"><option value="">Tanpa brand</option>@foreach ($brands as $brand)<option value="{{ $brand->id }}" @selected((string) old('brand_id', $product->brand_id) === (string) $brand->id)>{{ $brand->name }}</option>@endforeach</select></label>
                        <label class="form-field form-field-wide">Deskripsi<textarea name="description" rows="4" maxlength="3000" placeholder="Ceritakan bahan, potongan, atau detail produk...">{{ old('description', $product->description) }}</textarea></label>
                    </div>
                </section>

                <section class="panel form-panel">
                    <div class="form-section-heading"><span class="form-section-icon form-section-icon-sand"><svg aria-hidden="true"><use href="#icon-layers"/></svg></span><div><h2>Variasi & stok</h2><p>Kelola stok dengan kombinasi ukuran dan warna.</p></div><button class="button button-subtle button-small add-variant" type="button" id="addVariant"><svg aria-hidden="true"><use href="#icon-plus"/></svg> Tambah variasi</button></div>
                    <div class="variant-list" id="variantList">
                        @foreach ($variantRows as $index => $variant)
                            <div class="variant-row">
                                @if (!empty($variant['id']))<input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant['id'] }}">@endif
                                <label class="form-field">Ukuran <span>*</span><select name="variants[{{ $index }}][size]" required>@foreach ($sizes as $size)<option value="{{ $size }}" @selected(($variant['size'] ?? '') === $size)>{{ $size }}</option>@endforeach</select></label>
                                <label class="form-field">Warna <span>*</span><input name="variants[{{ $index }}][color]" value="{{ $variant['color'] ?? '' }}" required maxlength="60" placeholder="Dusty Rose"></label>
                                <label class="form-field">Stok <span>*</span><input name="variants[{{ $index }}][stock]" type="number" min="0" value="{{ $variant['stock'] ?? 0 }}" required></label>
                                <label class="form-field">Minimum stok<input name="variants[{{ $index }}][minimum_stock]" type="number" min="0" value="{{ $variant['minimum_stock'] ?? 3 }}" required></label>
                                <button class="variant-remove" type="button" aria-label="Hapus variasi">×</button>
                            </div>
                        @endforeach
                    </div>
                    <template id="variantTemplate">
                        <div class="variant-row">
                            <label class="form-field">Ukuran <span>*</span><select name="variants[__INDEX__][size]" required>@foreach ($sizes as $size)<option value="{{ $size }}" @selected($size === 'M')>{{ $size }}</option>@endforeach</select></label>
                            <label class="form-field">Warna <span>*</span><input name="variants[__INDEX__][color]" required maxlength="60" placeholder="Dusty Rose"></label>
                            <label class="form-field">Stok <span>*</span><input name="variants[__INDEX__][stock]" type="number" min="0" value="0" required></label>
                            <label class="form-field">Minimum stok<input name="variants[__INDEX__][minimum_stock]" type="number" min="0" value="3" required></label>
                            <button class="variant-remove" type="button" aria-label="Hapus variasi">×</button>
                        </div>
                    </template>
                    <p class="field-help">Stok setiap variasi disimpan terpisah. Gunakan warna dan ukuran yang sama hanya satu kali.</p>
                </section>
            </div>

            <aside class="form-column form-aside">
                <section class="panel form-panel">
                    <div class="form-section-heading"><span class="form-section-icon form-section-icon-lavender"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span><div><h2>Harga</h2><p>Tentukan harga modal dan jual.</p></div></div>
                    <label class="form-field">Harga modal (Rp)<input name="purchase_price" type="number" min="0" step="1000" value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" placeholder="0"></label>
                    <label class="form-field">Harga jual (Rp) <span>*</span><input name="selling_price" type="number" min="0" step="1000" value="{{ old('selling_price', $product->selling_price) }}" required placeholder="0"></label>
                </section>
                <section class="panel form-panel image-panel">
                    <div class="form-section-heading"><span class="form-section-icon form-section-icon-peach"><svg aria-hidden="true"><use href="#icon-bag"/></svg></span><div><h2>Foto produk</h2><p>JPG, PNG, atau WebP · maks. 3 MB</p></div></div>
                    <label class="image-dropzone" for="productImage">
                        @if ($product->image_path)
                            <img id="imagePreview" src="{{ asset('storage/'.$product->image_path) }}" alt="Foto {{ $product->name }}" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
                        @else
                            <span class="image-placeholder" id="imagePlaceholder"><svg aria-hidden="true"><use href="#icon-box"/></svg><strong>Tambahkan foto</strong><small>Seret atau klik untuk memilih</small></span>
                            <img id="imagePreview" alt="Preview foto produk" hidden>
                        @endif
                    </label>
                    <input class="visually-hidden" id="productImage" name="image" type="file" accept=".jpg,.jpeg,.png,.webp">
                </section>
                <section class="form-actions">
                    <button class="button button-primary button-wide" type="submit">{{ $product->exists ? 'Simpan perubahan' : 'Simpan produk' }} <svg aria-hidden="true"><use href="#icon-arrow"/></svg></button>
                    <a class="button button-subtle button-wide" href="{{ route('products.index') }}">Batal</a>
                </section>
            </aside>
        </div>
    </form>
@endsection
