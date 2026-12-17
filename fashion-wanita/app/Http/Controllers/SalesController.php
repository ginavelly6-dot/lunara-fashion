<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SalesController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'payment_method' => ['nullable', Rule::in(['cash', 'debit', 'credit', 'qris'])],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $sales = Sale::query()
            ->with(['customer', 'items'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim($request->string('q')->toString());
                $query->where(function ($query) use ($search) {
                    $query->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('cashier_name', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('payment_method'), fn ($query) => $query->where('payment_method', $request->input('payment_method')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('sold_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('sold_at', '<=', $request->input('to')))
            ->latest('sold_at')
            ->paginate(15)
            ->withQueryString();

        $filtered = Sale::query()
            ->when($request->filled('from'), fn ($query) => $query->whereDate('sold_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('sold_at', '<=', $request->input('to')));

        return view('sales.index', [
            'sales' => $sales,
            'transactionCount' => (clone $filtered)->count(),
            'revenue' => (clone $filtered)->sum('total_amount'),
            'payments' => ['cash' => 'Tunai', 'debit' => 'Debit', 'credit' => 'Kredit', 'qris' => 'QRIS'],
        ]);
    }

    public function show(Sale $sale): View
    {
        return view('sales.show', ['sale' => $sale->load(['items', 'customer', 'employee'])]);
    }

    public function receipt(Sale $sale): View
    {
        return view('sales.receipt', ['sale' => $sale->load(['items', 'customer', 'employee'])]);
    }
}
