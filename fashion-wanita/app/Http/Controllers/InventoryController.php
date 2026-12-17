<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $variants = ProductVariant::query()
            ->with('product.category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim($request->string('q')->toString());
                $query->where(function ($query) use ($search) {
                    $query->whereHas('product', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%");
                    })->orWhere('color', 'like', "%{$search}%");
                });
            })
            ->when($request->boolean('low_stock'), fn ($query) => $query->whereColumn('stock', '<=', 'minimum_stock'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('inventory.index', [
            'variants' => $variants,
            'variantCount' => ProductVariant::count(),
            'unitCount' => ProductVariant::sum('stock'),
            'lowStockCount' => ProductVariant::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'movementCount' => StockMovement::count(),
        ]);
    }

    public function adjust(Request $request, ProductVariant $variant): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['in', 'out', 'set'])],
            'quantity' => ['required', 'integer', 'min:0'],
            'note' => ['required', 'string', 'max:160'],
        ]);

        if ($validated['type'] !== 'set' && $validated['quantity'] < 1) {
            throw ValidationException::withMessages(['quantity' => 'Jumlah stok masuk atau keluar harus lebih dari nol.']);
        }

        DB::transaction(function () use ($validated, $variant) {
            $lockedVariant = ProductVariant::whereKey($variant->id)->lockForUpdate()->firstOrFail();
            $before = $lockedVariant->stock;

            if ($validated['type'] === 'out' && $validated['quantity'] > $before) {
                throw ValidationException::withMessages(['quantity' => 'Stok keluar melebihi stok yang tersedia.']);
            }

            $after = match ($validated['type']) {
                'in' => $before + $validated['quantity'],
                'out' => $before - $validated['quantity'],
                default => $validated['quantity'],
            };

            $movementType = match ($validated['type']) {
                'in' => 'manual_in',
                'out' => 'manual_out',
                default => 'adjustment',
            };

            $lockedVariant->update(['stock' => $after]);
            StockMovement::create([
                'product_variant_id' => $lockedVariant->id,
                'type' => $movementType,
                'quantity' => abs($after - $before),
                'stock_before' => $before,
                'stock_after' => $after,
                'note' => $validated['note'],
            ]);
        });

        return redirect()->route('inventory.index')->with('success', 'Stok berhasil diperbarui dan pergerakan dicatat.');
    }
}
