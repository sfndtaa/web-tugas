<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Promotion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'month'); // today, week, month, year, custom
        $startDate = null;
        $endDate = null;

        switch ($period) {
            case 'today':
                $startDate = Carbon::today()->startOfDay();
                $endDate = Carbon::today()->endOfDay();
                $periodLabel = 'Hari Ini (' . $startDate->translatedFormat('d M Y') . ')';
                break;
            case 'week':
                $startDate = Carbon::now()->subDays(6)->startOfDay();
                $endDate = Carbon::now()->endOfDay();
                $periodLabel = '7 Hari Terakhir';
                break;
            case 'year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                $periodLabel = 'Tahun ' . Carbon::now()->year;
                break;
            case 'custom':
                if ($request->filled('start_date') && $request->filled('end_date')) {
                    $startDate = Carbon::parse($request->start_date)->startOfDay();
                    $endDate = Carbon::parse($request->end_date)->endOfDay();
                    $periodLabel = $startDate->translatedFormat('d M Y') . ' s/d ' . $endDate->translatedFormat('d M Y');
                } else {
                    $startDate = Carbon::now()->startOfMonth();
                    $endDate = Carbon::now()->endOfMonth();
                    $periodLabel = 'Bulan Ini (' . Carbon::now()->translatedFormat('F Y') . ')';
                }
                break;
            case 'month':
            default:
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                $periodLabel = 'Bulan Ini (' . Carbon::now()->translatedFormat('F Y') . ')';
                break;
        }

        // Query valid orders in range (exclude cancelled)
        $ordersQuery = Order::whereBetween('created_at', [$startDate, $endDate]);

        $totalTransactions = (clone $ordersQuery)->count();
        $successfulTransactions = (clone $ordersQuery)->where('status', '!=', 'cancelled')->count();
        $cancelledTransactions = (clone $ordersQuery)->where('status', 'cancelled')->count();

        // Revenue only counts valid transactions (paid or completed, not cancelled)
        $totalRevenue = (clone $ordersQuery)
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) {
                $q->where('payment_status', 'paid')
                  ->orWhere('status', 'completed');
            })
            ->sum('total_amount');

        $averageOrderValue = $successfulTransactions > 0 ? $totalRevenue / $successfulTransactions : 0;

        // Top selling products during this period
        $topProducts = OrderDetail::select(
                'product_name',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_sales')
            )
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate])
                  ->where('status', '!=', 'cancelled');
            })
            ->groupBy('product_name')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        // Low selling / slow moving products
        $allProducts = Product::select('id', 'name', 'stock', 'sold_count')
            ->orderBy('sold_count', 'asc')
            ->take(5)
            ->get();

        // Orders list in period
        $orders = (clone $ordersQuery)->with(['orderDetails', 'payment'])->latest()->get();

        // Chart Data (Daily timeline in range)
        $chartLabels = [];
        $chartRevenues = [];
        $chartCounts = [];

        $diffDays = $startDate->diffInDays($endDate);
        if ($diffDays <= 31) {
            $cur = $startDate->copy();
            while ($cur->lte($endDate)) {
                $chartLabels[] = $cur->translatedFormat('d M');
                $dayStats = Order::whereDate('created_at', $cur)
                    ->where('status', '!=', 'cancelled')
                    ->selectRaw('COUNT(*) as count, SUM(total_amount) as rev')
                    ->first();
                $chartRevenues[] = (float) ($dayStats->rev ?? 0);
                $chartCounts[] = (int) ($dayStats->count ?? 0);
                $cur->addDay();
            }
        } else {
            // Group by month
            $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $chartRevenues = array_fill(0, 12, 0);
            $chartCounts = array_fill(0, 12, 0);

            $yearlyStats = Order::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', '!=', 'cancelled')
                ->selectRaw('MONTH(created_at) as m, COUNT(*) as count, SUM(total_amount) as rev')
                ->groupBy('m')
                ->get();

            foreach ($yearlyStats as $ys) {
                $idx = (int) $ys->m - 1;
                if ($idx >= 0 && $idx < 12) {
                    $chartRevenues[$idx] = (float) $ys->rev;
                    $chartCounts[$idx] = (int) $ys->count;
                }
            }
        }

        // Promotions summary
        $promotions = Promotion::withCount('usages')->get();

        return view('admin.reports.index', compact(
            'period',
            'periodLabel',
            'startDate',
            'endDate',
            'totalTransactions',
            'successfulTransactions',
            'cancelledTransactions',
            'totalRevenue',
            'averageOrderValue',
            'topProducts',
            'allProducts',
            'orders',
            'chartLabels',
            'chartRevenues',
            'chartCounts',
            'promotions'
        ));
    }

    public function print(Request $request)
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfMonth();

        $orders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->with(['orderDetails', 'payment'])
            ->latest()
            ->get();

        $totalRevenue = $orders->where('payment_status', 'paid')->sum('total_amount');
        $totalOrders = $orders->count();

        $topProducts = OrderDetail::select(
                'product_name',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_sales')
            )
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate])
                  ->where('status', '!=', 'cancelled');
            })
            ->groupBy('product_name')
            ->orderBy('total_qty', 'desc')
            ->take(10)
            ->get();

        return view('admin.reports.print', compact('orders', 'startDate', 'endDate', 'totalRevenue', 'totalOrders', 'topProducts'));
    }
}
