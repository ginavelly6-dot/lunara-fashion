<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$from, $to] = $this->dateRange($request);
        $sales = $this->salesInRange($from, $to);
        $items = SaleItem::query()->whereHas('sale', fn ($query) => $query->where('status', 'completed')->whereBetween('sold_at', [$from, $to]));

        return view('reports.index', [
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'salesCount' => (clone $sales)->count(),
            'revenue' => (clone $sales)->sum('total_amount'),
            'unitsSold' => (clone $sales)->sum('total_items'),
            'averageSale' => (clone $sales)->avg('total_amount') ?? 0,
            'daily' => (clone $sales)->selectRaw('DATE(sold_at) as day, COUNT(*) as transactions, SUM(total_amount) as revenue')
                ->groupBy('day')->orderBy('day')->get(),
            'topProducts' => (clone $items)->selectRaw('product_name, sku, SUM(quantity) as units, SUM(line_total) as revenue')
                ->groupBy('product_name', 'sku')->orderByDesc('units')->limit(8)->get(),
            'categories' => (clone $items)->selectRaw('category_name, SUM(quantity) as units, SUM(line_total) as revenue')
                ->groupBy('category_name')->orderByDesc('revenue')->get(),
            'brands' => (clone $items)->selectRaw("COALESCE(brand_name, 'Tanpa brand') as brand_name, SUM(quantity) as units, SUM(line_total) as revenue")
                ->groupBy('brand_name')->orderByDesc('revenue')->limit(8)->get(),
            'sizes' => (clone $items)->selectRaw('size, SUM(quantity) as units, SUM(line_total) as revenue')
                ->groupBy('size')->orderByDesc('units')->get(),
            'colors' => (clone $items)->selectRaw('color, SUM(quantity) as units, SUM(line_total) as revenue')
                ->groupBy('color')->orderByDesc('units')->limit(10)->get(),
            'lowStockCount' => ProductVariant::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'stockUnits' => ProductVariant::sum('stock'),
            'purchaseValue' => PurchaseOrder::where('status', 'received')->whereBetween('order_date', [$from->toDateString(), $to->toDateString()])->sum('total'),
        ]);
    }

    public function export(Request $request)
    {
        [$from, $to] = $this->dateRange($request);
        $sales = $this->salesInRange($from, $to)->with(['items'])->orderBy('sold_at')->get();

        return response()->streamDownload(function () use ($sales) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Invoice', 'Tanggal', 'Kasir', 'Pelanggan', 'Jumlah Item', 'Subtotal', 'Diskon', 'Pajak', 'Total', 'Pembayaran']);
            foreach ($sales as $sale) {
                fputcsv($output, [
                    $sale->invoice_number,
                    $sale->sold_at->format('Y-m-d H:i:s'),
                    $sale->cashier_name,
                    $sale->customer_name ?? 'Walk-in',
                    $sale->total_items,
                    $sale->subtotal,
                    $sale->discount_amount,
                    $sale->tax_amount,
                    $sale->total_amount,
                    strtoupper($sale->payment_method),
                ]);
            }
            fclose($output);
        }, "laporan-penjualan-{$from->toDateString()}-{$to->toDateString()}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function dateRange(Request $request): array
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = Carbon::parse($validated['from'] ?? now()->subDays(29)->toDateString())->startOfDay();
        $to = Carbon::parse($validated['to'] ?? now()->toDateString())->endOfDay();

        return [$from, $to];
    }

    private function salesInRange(Carbon $from, Carbon $to)
    {
        return Sale::query()->where('status', 'completed')->whereBetween('sold_at', [$from, $to]);
    }
}
