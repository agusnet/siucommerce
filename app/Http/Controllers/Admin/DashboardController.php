<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalSales = (float) Order::where('status', '!=', 'cancelled')->sum('total');
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<=', 5)->count();
        $recentOrders = Order::with('user')->latest('id')->take(10)->get();

        $startDate = now()->subDays(29)->startOfDay();
        $dailySalesRaw = Order::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $chartLabels = [];
        $chartData = [];
        for ($i = 29; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $key = $day->format('Y-m-d');
            $chartLabels[] = $day->format('d/m');
            $chartData[] = (float) ($dailySalesRaw[$key] ?? 0);
        }

        return view('admin.dashboard', compact(
            'totalSales',
            'pendingOrders',
            'totalProducts',
            'lowStockProducts',
            'recentOrders',
            'chartLabels',
            'chartData'
        ));
    }
}
