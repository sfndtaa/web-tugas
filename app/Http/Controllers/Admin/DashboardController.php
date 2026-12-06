<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $totalCustomers = Customer::count();

        // Total revenue from completed or paid orders (exclude cancelled)
        $totalRevenue = Order::where('status', '!=', 'cancelled')
            ->where(function ($q) {
                $q->where('payment_status', 'paid')
                  ->orWhere('status', 'completed');
            })
            ->sum('total_amount');

        // Low stock products
        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        // Best sellers
        $bestSellers = Product::with('category')
            ->orderBy('sold_count', 'desc')
            ->take(5)
            ->get();

        // Recent orders
        $recentOrders = Order::with('orderDetails')
            ->latest()
            ->take(8)
            ->get();

        // Daily sales data for last 7 days (Chart.js)
        $dailyLabels = [];
        $dailyRevenues = [];
        $dailyOrdersCount = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dailyLabels[] = $date->translatedFormat('d M');

            $dayStats = Order::whereDate('created_at', $date)
                ->where('status', '!=', 'cancelled')
                ->selectRaw('COUNT(*) as total_count, SUM(total_amount) as total_rev')
                ->first();

            $dailyRevenues[] = (float) ($dayStats->total_rev ?? 0);
            $dailyOrdersCount[] = (int) ($dayStats->total_count ?? 0);
        }

        // Monthly sales data for this year
        $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyRevenues = array_fill(0, 12, 0);

        $monthStats = Order::whereYear('created_at', Carbon::now()->year)
            ->where('status', '!=', 'cancelled')
            ->selectRaw('MONTH(created_at) as month_num, SUM(total_amount) as total_rev')
            ->groupBy('month_num')
            ->get();

        foreach ($monthStats as $stat) {
            $monthIndex = (int) $stat->month_num - 1;
            if ($monthIndex >= 0 && $monthIndex < 12) {
                $monthlyRevenues[$monthIndex] = (float) $stat->total_rev;
            }
        }

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'totalCustomers',
            'totalRevenue',
            'lowStockProducts',
            'bestSellers',
            'recentOrders',
            'dailyLabels',
            'dailyRevenues',
            'dailyOrdersCount',
            'monthlyLabels',
            'monthlyRevenues'
        ));
    }

    public function apiPolling()
    {
        $pendingCount = Order::where('status', 'pending')->count();
        $processingCount = Order::where('status', 'processing')->count();
        $recentPending = Order::where('status', 'pending')->latest()->take(3)->get(['id', 'order_code', 'customer_name', 'total_amount', 'created_at']);

        return response()->json([
            'pending_count' => $pendingCount,
            'processing_count' => $processingCount,
            'recent_pending' => $recentPending,
        ]);
    }
}
