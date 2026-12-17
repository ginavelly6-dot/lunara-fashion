<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\StockMovement;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PointOfSaleController extends Controller
{
    public function index(): View
    {
        return view('sales.pos', [
            'products' => Product::where('status', 'active')
                ->with(['category', 'variants' => fn ($query) => $query->orderBy('size')])
                ->orderBy('name')
                ->get(),
            'categories' => Product::where('status', 'active')->with('category')->get()
                ->pluck('category')->unique('id')->sortBy('name')->values(),
            'customers' => Customer::orderBy('name')->get(),
            'employees' => Employee::where('is_active', true)
                ->whereIn('role', ['Admin', 'Owner', 'Manager', 'Cashier'])
                ->orderBy('name')->get(),
            'taxRate' => (float) Setting::where('name', 'tax_rate')->value('value'),
            'checkoutToken' => (string) Str::uuid(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('checkout_token')) {
            $existing = Sale::where('checkout_token', $request->input('checkout_token'))->first();
            if ($existing) {
                return redirect()->route('sales.show', $existing);
            }
        }

        $validated = $request->validate([
            'checkout_token' => ['required', 'string', 'max:80'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.variant_id' => ['required', 'integer', 'distinct', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:9999'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', Rule::in(['cash', 'debit', 'credit', 'qris'])],
            'amount_received' => ['nullable', 'numeric', 'min:0', 'required_if:payment_method,cash'],
        ]);

        $employee = null;
        if (! empty($validated['employee_id'])) {
            $employee = Employee::whereKey($validated['employee_id'])
                ->where('is_active', true)
                ->whereIn('role', ['Admin', 'Owner', 'Manager', 'Cashier'])
                ->first();

            if (! $employee) {
                throw ValidationException::withMessages(['employee_id' => 'Pilih kasir yang aktif dan memiliki peran kasir.']);
            }
        }

        try {
            $sale = DB::transaction(function () use ($validated, $employee) {
                $quantities = collect($validated['items'])->keyBy('variant_id');
                $variants = ProductVariant::with(['product.category', 'product.brand'])
                    ->whereIn('id', $quantities->keys())
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($variants->count() !== $quantities->count()) {
                    throw ValidationException::withMessages(['items' => 'Salah satu variasi produk tidak lagi tersedia.']);
                }

                $lines = [];
                $subtotal = 0.0;
                $totalItems = 0;

                foreach ($validated['items'] as $item) {
                    $variant = $variants->get($item['variant_id']);
                    $quantity = (int) $item['quantity'];

                    if ($variant->product->status !== 'active') {
                        throw ValidationException::withMessages(['items' => "Produk {$variant->product->name} tidak aktif."]);
                    }

                    if ($variant->stock < $quantity) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$variant->product->name} ({$variant->size} / {$variant->color}) tidak mencukupi.",
                        ]);
                    }

                    $unitPrice = (float) $variant->product->selling_price;
                    $lineTotal = round($unitPrice * $quantity, 2);
                    $subtotal += $lineTotal;
                    $totalItems += $quantity;
                    $lines[] = compact('variant', 'quantity', 'unitPrice', 'lineTotal');
                }

                $discount = round((float) ($validated['discount_amount'] ?? 0), 2);
                if ($discount > $subtotal) {
                    throw ValidationException::withMessages(['discount_amount' => 'Diskon tidak boleh melebihi subtotal.']);
                }

                $taxRate = max(0, (float) Setting::where('name', 'tax_rate')->value('value'));
                $taxAmount = round(($subtotal - $discount) * $taxRate / 100, 2);
                $total = round($subtotal - $discount + $taxAmount, 2);
                $paymentMethod = $validated['payment_method'];
                $amountReceived = $paymentMethod === 'cash' ? (float) $validated['amount_received'] : $total;

                if ($amountReceived < $total) {
                    throw ValidationException::withMessages(['amount_received' => 'Uang yang diterima kurang dari total pembayaran.']);
                }

                $customer = isset($validated['customer_id'])
                    ? Customer::find($validated['customer_id'])
                    : null;
                $invoice = 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));

                $sale = Sale::create([
                    'invoice_number' => $invoice,
                    'checkout_token' => $validated['checkout_token'],
                    'customer_id' => $customer?->id,
                    'customer_name' => $customer?->name,
                    'employee_id' => $employee?->id,
                    'cashier_name' => $employee?->name ?? 'Store Admin',
                    'total_items' => $totalItems,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discount,
                    'tax_amount' => $taxAmount,
                    'total_amount' => $total,
                    'payment_method' => $paymentMethod,
                    'amount_received' => $amountReceived,
                    'change_amount' => max(0, $amountReceived - $total),
                    'status' => 'completed',
                    'sold_at' => now(),
                ]);

                foreach ($lines as $line) {
                    $variant = $line['variant'];
                    $before = $variant->stock;
                    $after = $before - $line['quantity'];

                    $sale->items()->create([
                        'product_variant_id' => $variant->id,
                        'product_name' => $variant->product->name,
                        'sku' => $variant->product->sku,
                        'category_name' => $variant->product->category->name,
                        'brand_name' => $variant->product->brand?->name,
                        'size' => $variant->size,
                        'color' => $variant->color,
                        'unit_price' => $line['unitPrice'],
                        'quantity' => $line['quantity'],
                        'line_total' => $line['lineTotal'],
                    ]);

                    $variant->update(['stock' => $after]);
                    StockMovement::create([
                        'product_variant_id' => $variant->id,
                        'type' => 'sale_out',
                        'quantity' => $line['quantity'],
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'reference' => $invoice,
                        'note' => 'Penjualan kasir',
                    ]);
                }

                return $sale;
            });
        } catch (UniqueConstraintViolationException $exception) {
            $existing = Sale::where('checkout_token', $validated['checkout_token'])->first();

            if (! $existing) {
                throw $exception;
            }

            return redirect()->route('sales.show', $existing);
        }

        return redirect()->route('sales.show', $sale)->with('success', 'Transaksi berhasil disimpan.');
    }
}
