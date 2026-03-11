<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRevenue = Order::sum('total_price');
        $totalOrders = Order::count();
        $totalCustomers = Customer::count();
        $totalProducts = Product::count();

        $now = Carbon::now();
        $start = $now->copy()->subMonths(11)->startOfMonth();
        $end = $now->copy()->endOfMonth();

        $months = collect(range(0, 11))->map(function ($i) use ($now) {
            return $now->copy()->subMonths(11 - $i)->format('Y-m');
        });

        $monthLabels = $months->map(function ($ym) {
            return Carbon::createFromFormat('Y-m', $ym)->format('M Y');
        })->values();

        $revenueData = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, SUM(total_price) as total")
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $ordersData = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $monthlyRevenue = $months->map(fn ($ym) => (float) ($revenueData[$ym] ?? 0));
        $monthlyOrders = $months->map(fn ($ym) => (int) ($ordersData[$ym] ?? 0));

        $topProducts = OrderItem::selectRaw('product_id, SUM(quantity) as qty')
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('qty')
            ->take(5)
            ->get();

        $recentOrders = Order::with('customer')->latest()->take(5)->get();
        $lowStockProducts = Product::where('stock', '<=', 5)->orderBy('stock')->take(5)->get();
        $latestCustomers = Customer::latest()->take(5)->get();

        return view('dashboard.index', [
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'totalCustomers' => $totalCustomers,
            'totalProducts' => $totalProducts,
            'monthLabels' => $monthLabels,
            'monthlyRevenue' => $monthlyRevenue,
            'monthlyOrders' => $monthlyOrders,
            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
            'latestCustomers' => $latestCustomers,
        ]);
    }
}
