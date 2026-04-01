<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // --- Stats Cards ---
        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();

        $totalInventoryValue = Inventory::with('product')
            ->get()
            ->sum(fn($inv) => $inv->quantity * $inv->product->price);

        $lowStockCount = Inventory::whereColumn('quantity', '<=', 'min_stock')->count();

        $stats = [
            [
                'name' => 'Total Products',
                'value' => $totalProducts,
                'icon' => 'Users',
                'bg' => 'bg-blue-50',
                'color' => 'text-blue-600',
            ],
            [
                'name' => 'Suppliers',
                'value' => $totalSuppliers,
                'icon' => 'UserPlus',
                'bg' => 'bg-green-50',
                'color' => 'text-green-600',
            ],
            [
                'name' => 'Inventory Value',
                'value' => '$' . number_format($totalInventoryValue, 2),
                'icon' => 'AlertCircle',
                'bg' => 'bg-purple-50',
                'color' => 'text-purple-600',
            ],
            [
                'name' => 'Low Stock Items',
                'value' => $lowStockCount,
                'icon' => 'AlertCircle',
                'bg' => 'bg-red-50',
                'color' => 'text-red-600',
            ],
        ];

        // --- Recent Products (like "recentStudents" in the component) ---
        $recentProducts = Product::with('supplier')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'supplier' => $product->supplier->name,
                'price' => $product->price,
                'registered_at' => $product->created_at->format('M d, Y'),
            ]);

        // --- Low Stock Alerts (like "upcomingEvents" in the component) ---
        $lowStockAlerts = Inventory::with('product')
            ->whereColumn('quantity', '<=', 'min_stock')
            ->limit(5)
            ->get()
            ->map(fn($inv) => [
                'id' => $inv->id,
                'month' => Carbon::parse($inv->updated_at)->format('M'),
                'day' => Carbon::parse($inv->updated_at)->format('d'),
                'title' => $inv->product->name,
                'type' => 'Low Stock Alert',
            ]);

        // --- Chart Data: New Products per Month (last 6 months) ---
        $months = collect(range(5, 0))->map(fn($i) => Carbon::now()->subMonths($i)->format('M'));
        $productCounts = [];
        foreach ($months as $index => $month) {
            $start = Carbon::now()->subMonths(5 - $index)->startOfMonth();
            $end = Carbon::now()->subMonths(5 - $index)->endOfMonth();
            $productCounts[] = Product::whereBetween('created_at', [$start, $end])->count();
        }

        $chartData = [
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'New Products',
                    'data' => $productCounts,
                    'backgroundColor' => 'rgba(190, 242, 100, 0.2)',
                    'borderColor' => '#bef264',
                    'borderWidth' => 3,
                    'pointBackgroundColor' => '#000000',
                    'pointBorderColor' => '#000000',
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'tension' => 0.3,
                    'fill' => true,
                ],
            ],
        ];

        // --- Market Trend: Month-over-month product growth ---
        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd   = Carbon::now()->subMonth()->endOfMonth();
        $prevMonthStart = Carbon::now()->subMonths(2)->startOfMonth();
        $prevMonthEnd   = Carbon::now()->subMonths(2)->endOfMonth();

        $lastMonthCount = Product::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
        $prevMonthCount = Product::whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])->count();

        $growth = $prevMonthCount > 0 ? round(($lastMonthCount - $prevMonthCount) / $prevMonthCount * 100, 1) : 0;
        $isUp = $growth >= 0;

        $marketTrend = [
            'enrolleeGrowth' => abs($growth),
            'isUp'           => $isUp,
            'total'          => $totalProducts,
        ];

        // Render the Inertia page with all the data
        return Inertia::render('Dashboard', [
            'stats'          => $stats,
            'recentStudents' => $recentProducts,  // key matches component
            'upcomingEvents' => $lowStockAlerts,  // key matches component
            'chartData'      => $chartData,
            'marketTrend'    => $marketTrend,
        ]);
    }
}
