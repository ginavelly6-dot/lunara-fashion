<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use App\Models\PurchaseOrder;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = PurchaseOrder::query()
            ->with(['supplier', 'items.variant.product'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim($request->string('q')->toString());
                $query->where(function ($query) use ($search) {
                    $query->where('po_number', 'like', "%{$search}%")
                        ->orWhereHas('supplier', fn ($supplier) => $supplier->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('order_date')
            ->paginate(12)
            ->withQueryString();

        return view('purchase-orders.index', [
            'orders' => $orders,
            'orderCount' => PurchaseOrder::count(),
            'pendingCount' => PurchaseOrder::whereIn('status', ['pending', 'approved'])->count(),
            'receivedValue' => PurchaseOrder::where('status', 'received')->sum('total'),
        ]);
    }

    public function create(): View
    {
        return view('purchase-orders.create', [
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
            'variants' => ProductVariant::with('product')->whereHas('product', fn ($query) => $query->where('status', 'active'))->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'order_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.variant_id' => ['required', 'integer', 'distinct', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
        ]);

        if (! Supplier::whereKey($validated['supplier_id'])->where('is_active', true)->exists()) {
            throw ValidationException::withMessages([
                'supplier_id' => 'Pilih supplier yang masih aktif.',
            ]);
        }

        $variantIds = collect($validated['items'])->pluck('variant_id')->unique();
        $activeVariantCount = ProductVariant::whereIn('id', $variantIds)
            ->whereHas('product', fn ($query) => $query->where('status', 'active'))
            ->count();

        if ($activeVariantCount !== $variantIds->count()) {
            throw ValidationException::withMessages([
                'items' => 'Semua variasi harus berasal dari produk yang aktif.',
            ]);
        }

        $poNumber = 'PO-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));

        DB::transaction(function () use ($validated, $poNumber) {
            $order = PurchaseOrder::create([
                'supplier_id' => $validated['supplier_id'],
                'po_number' => $poNumber,
                'status' => 'pending',
                'order_date' => $validated['order_date'],
                'total' => collect($validated['items'])->sum(fn ($item) => $item['quantity'] * $item['unit_cost']),
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $order->items()->create([
                    'product_variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'line_total' => $item['quantity'] * $item['unit_cost'],
                ]);
            }
        });

        return redirect()->route('purchase-orders.index')->with('success', "Purchase order {$poNumber} berhasil dibuat.");
    }

    public function approve(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $approved = DB::transaction(function () use ($purchaseOrder): bool {
            $order = PurchaseOrder::whereKey($purchaseOrder->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== 'pending') {
                return false;
            }

            $order->update(['status' => 'approved']);

            return true;
        });

        if (! $approved) {
            return back()->withErrors(['purchase_order' => 'Hanya purchase order berstatus pending yang dapat disetujui.']);
        }

        return back()->with('success', "Purchase order {$purchaseOrder->po_number} disetujui.");
    }

    public function receive(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        DB::transaction(function () use ($purchaseOrder) {
            $order = PurchaseOrder::whereKey($purchaseOrder->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== 'approved') {
                throw ValidationException::withMessages([
                    'purchase_order' => 'Purchase order harus disetujui sebelum barang diterima.',
                ]);
            }

            $items = $order->items()->with('variant')->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['purchase_order' => 'Purchase order tidak memiliki barang.']);
            }

            foreach ($items as $item) {
                $variant = ProductVariant::whereKey($item->product_variant_id)->lockForUpdate()->firstOrFail();
                $before = $variant->stock;
                $after = $before + $item->quantity;

                $variant->update(['stock' => $after]);
                $item->update(['received_quantity' => $item->quantity]);

                StockMovement::create([
                    'product_variant_id' => $variant->id,
                    'type' => 'purchase_in',
                    'quantity' => $item->quantity,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference' => $order->po_number,
                    'note' => 'Penerimaan purchase order',
                ]);
            }

            $order->update(['status' => 'received', 'received_at' => now()]);
        });

        return back()->with('success', "Barang untuk {$purchaseOrder->po_number} berhasil diterima dan stok diperbarui.");
    }

    public function cancel(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $cancelled = DB::transaction(function () use ($purchaseOrder): bool {
            $order = PurchaseOrder::whereKey($purchaseOrder->id)->lockForUpdate()->firstOrFail();

            if (! in_array($order->status, ['pending', 'approved'], true)) {
                return false;
            }

            $order->update(['status' => 'cancelled']);

            return true;
        });

        if (! $cancelled) {
            return back()->withErrors(['purchase_order' => 'Purchase order ini tidak dapat dibatalkan.']);
        }

        return back()->with('success', "Purchase order {$purchaseOrder->po_number} dibatalkan.");
    }
}
