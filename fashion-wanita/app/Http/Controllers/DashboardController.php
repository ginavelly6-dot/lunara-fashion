<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Sale;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $dailyTotals = Sale::query()
            ->whereBetween('sold_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->selectRaw('DATE(sold_at) as day, SUM(total_amount) as revenue')
            ->groupBy('day')
            ->pluck('revenue', 'day');

        $dailySales = collect(range(6, 0))->map(function (int $daysAgo) use ($dailyTotals) {
            $date = Carbon::today()->subDays($daysAgo);

            return [
                'label' => $date->format('D'),
                'date' => $date->toDateString(),
                'revenue' => (float) $dailyTotals->get($date->toDateString(), 0),
            ];
        });

        return view('dashboard', [
            'activeProducts' => Product::where('status', 'active')->count(),
            'categoryCount' => Category::where('is_active', true)->count(),
            'lowStockVariants' => ProductVariant::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'totalRevenue' => Sale::where('status', 'completed')->sum('total_amount'),
            'transactionCount' => Sale::where('status', 'completed')->count(),
            'customerCount' => Customer::count(),
            'todayRevenue' => Sale::where('status', 'completed')->whereDate('sold_at', today())->sum('total_amount'),
            'recentSales' => Sale::with('customer')->latest('sold_at')->take(5)->get(),
            'dailySales' => $dailySales,
            'maxDailyRevenue' => max(1, (float) $dailySales->max('revenue')),
        ]);
    }
}
