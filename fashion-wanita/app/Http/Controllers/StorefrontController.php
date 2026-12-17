<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        return view('storefront.home', [
            'categories' => Category::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'products' => $this->activeProducts()
                ->with(['category', 'brand'])
                ->withSum('variants', 'stock')
                ->latest()
                ->take(8)
                ->get(),
            'storeName' => Setting::query()->where('name', 'store_name')->value('value') ?: 'LUNARA Studio',
        ]);
    }

    public function index(Request $request): View
    {
        $categoryId = $request->integer('category');
        $search = trim($request->string('q')->toString());
        $sort = $request->string('sort')->toString();

        $products = $this->activeProducts()
            ->with(['category', 'brand'])
            ->withSum('variants', 'stock')
            ->when($categoryId > 0, fn (Builder $query) => $query->where('category_id', $categoryId))
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            });

        if ($sort === 'price_low') {
            $products->orderBy('selling_price');
        } elseif ($sort === 'price_high') {
            $products->orderByDesc('selling_price');
        } else {
            $products->latest();
        }

        return view('storefront.catalog', [
            'products' => $products->paginate(12)->withQueryString(),
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->status === 'active', 404);

        $product->load([
            'category',
            'brand',
            'variants' => fn ($query) => $query->where('stock', '>', 0)->orderBy('size')->orderBy('color'),
        ]);

        $relatedProducts = $this->activeProducts()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->with(['category', 'brand'])
            ->withSum('variants', 'stock')
            ->latest()
            ->take(4)
            ->get();

        return view('storefront.product', compact('product', 'relatedProducts'));
    }

    public function cart(): View
    {
        return view('storefront.cart');
    }

    private function activeProducts(): Builder
    {
        return Product::query()->where('status', 'active');
    }
}
