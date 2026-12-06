<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $metrics = [
            'total_revenue' => (float) Order::where('payment_status', 'paid')->sum('total'),
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'total_customers' => User::where('is_admin', false)->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'low_stock_count' => Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
        ];

        $salesByMonth = $this->getMonthlySalesSeries();
        $recentOrders = Order::with('user')->latest()->take(8)->get();
        $bestSellingProducts = Product::with(['images', 'category'])
            ->orderByDesc('sales_count')
            ->take(5)
            ->get();
        $lowStockProducts = Product::with('category')
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'metrics',
            'salesByMonth',
            'recentOrders',
            'bestSellingProducts',
            'lowStockProducts'
        ));
    }

    public function analytics(): View
    {
        $salesByMonth = $this->getMonthlySalesSeries();
        $ordersByStatus = Order::select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as revenue'))
            ->groupBy('status')
            ->get();
        $paymentBreakdown = Order::select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as revenue'))
            ->groupBy('payment_method')
            ->get();
        $topCategories = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(order_items.line_total) as revenue'), DB::raw('SUM(order_items.quantity) as units'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('revenue')
            ->take(6)
            ->get();

        return view('admin.analytics', compact(
            'salesByMonth',
            'ordersByStatus',
            'paymentBreakdown',
            'topCategories'
        ));
    }

    protected function getMonthlySalesSeries(): array
    {
        $orders = Order::where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->where('status', '!=', 'cancelled')
            ->get(['total', 'created_at']);

        $labels = [];
        $revenues = [];
        $counts = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $key = $month->format('Y-m');
            $labels[] = $month->format('M Y');
            $monthOrders = $orders->filter(fn ($o) => $o->created_at->format('Y-m') === $key);
            $revenues[] = round((float) $monthOrders->sum('total'), 2);
            $counts[] = $monthOrders->count();
        }

        return [
            'labels' => $labels,
            'revenues' => $revenues,
            'counts' => $counts,
        ];
    }
}
