<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['category', 'brand'])
            ->withCount('variants')
            ->withSum('variants', 'stock')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim($request->string('q')->toString());
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'summary' => [
                'products' => Product::count(),
                'variants' => DB::table('product_variants')->count(),
                'stock_value' => DB::table('product_variants')
                    ->join('products', 'products.id', '=', 'product_variants.product_id')
                    ->sum(DB::raw('product_variants.stock * products.purchase_price')),
                'low_stock' => DB::table('product_variants')
                    ->whereColumn('stock', '<=', 'minimum_stock')
                    ->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('products.form', [
            'product' => new Product(),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'brands' => Brand::where('is_active', true)->orderBy('name')->get(),
            'sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'All Size'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedProduct($request);
        $imagePath = $request->file('image')?->storePublicly('products', 'public');

        $product = DB::transaction(function () use ($validated, $imagePath) {
            $product = Product::create([
                'category_id' => $validated['category_id'],
                'brand_id' => $validated['brand_id'] ?? null,
                'sku' => $validated['sku'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'purchase_price' => $validated['purchase_price'] ?? 0,
                'selling_price' => $validated['selling_price'],
                'image_path' => $imagePath,
                'status' => $validated['status'],
            ]);

            $product->variants()->createMany($validated['variants']);

            return $product;
        });

        return redirect()->route('products.index')->with('success', "Produk {$product->name} berhasil ditambahkan.");
    }

    public function edit(Product $product): View
    {
        return view('products.form', [
            'product' => $product->load('variants'),
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'All Size'],
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validatedProduct($request, $product);
        $retainedVariantIds = collect($validated['variants'])->pluck('id')->filter();
        $removedVariantIds = $product->variants()->whereNotIn('id', $retainedVariantIds)->pluck('id');

        if ($removedVariantIds->isNotEmpty() && (
            DB::table('stock_movements')->whereIn('product_variant_id', $removedVariantIds)->exists()
            || DB::table('purchase_order_items')->whereIn('product_variant_id', $removedVariantIds)->exists()
        )) {
            throw ValidationException::withMessages([
                'variants' => 'Variasi yang memiliki riwayat stok atau pembelian tidak dapat dihapus.',
            ]);
        }

        $imagePath = $request->file('image')?->storePublicly('products', 'public') ?? $product->image_path;

        DB::transaction(function () use ($product, $validated, $imagePath) {
            $product->update([
                'category_id' => $validated['category_id'],
                'brand_id' => $validated['brand_id'] ?? null,
                'sku' => $validated['sku'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'purchase_price' => $validated['purchase_price'] ?? 0,
                'selling_price' => $validated['selling_price'],
                'image_path' => $imagePath,
                'status' => $validated['status'],
            ]);

            $retainedVariantIds = [];

            foreach ($validated['variants'] as $variantData) {
                $variantId = $variantData['id'] ?? null;
                unset($variantData['id']);

                if ($variantId) {
                    $variant = $product->variants()->whereKey($variantId)->firstOrFail();
                    $variant->update($variantData);
                    $retainedVariantIds[] = $variant->id;
                } else {
                    $retainedVariantIds[] = $product->variants()->create($variantData)->id;
                }
            }

            $product->variants()->whereNotIn('id', $retainedVariantIds)->delete();
        });

        return redirect()->route('products.index')->with('success', "Produk {$product->name} berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $variantIds = $product->variants()->pluck('id');

        if (
            DB::table('stock_movements')->whereIn('product_variant_id', $variantIds)->exists()
            || DB::table('purchase_order_items')->whereIn('product_variant_id', $variantIds)->exists()
        ) {
            return back()->withErrors(['catalog' => 'Produk memiliki riwayat stok atau purchase order dan tidak dapat dihapus.']);
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('products.index')->with('success', "Produk {$name} berhasil dihapus.");
    }

    private function validatedProduct(Request $request, ?Product $product = null): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($product?->id)],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:3000'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'status' => ['required', Rule::in(['active', 'draft', 'archived'])],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['nullable', 'integer', 'distinct'],
            'variants.*.size' => ['required', 'string', 'max:30'],
            'variants.*.color' => ['required', 'string', 'max:60'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
            'variants.*.minimum_stock' => ['required', 'integer', 'min:0'],
        ]);

        $combinations = [];

        foreach ($validated['variants'] as $index => $variant) {
            $combination = mb_strtolower(trim($variant['size']).'|'.trim($variant['color']));

            if (isset($combinations[$combination])) {
                throw ValidationException::withMessages([
                    "variants.{$index}.color" => 'Kombinasi ukuran dan warna harus unik.',
                ]);
            }

            $combinations[$combination] = true;
        }

        if ($product) {
            $variantIds = collect($validated['variants'])->pluck('id')->filter();
            $belongsToProduct = $product->variants()->whereIn('id', $variantIds)->count() === $variantIds->count();

            if (! $belongsToProduct) {
                throw ValidationException::withMessages([
                    'variants' => 'Variasi yang dikirim tidak sesuai dengan produk ini.',
                ]);
            }
        }

        return $validated;
    }
}
