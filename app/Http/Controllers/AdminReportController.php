<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        // Date range filter
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Sales Report
        $totalSales = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->sum('total_amount');
        
        $totalOrders = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])->count();
        $completedOrders = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->count();
        $pendingOrders = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'pending')
            ->count();

        // Daily Sales Chart Data
        $dailySales = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top Products
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('orders.status', 'completed')
            ->select('products.name', 'products.category', DB::raw('SUM(order_items.quantity) as total_quantity'), DB::raw('SUM(order_items.subtotal) as total_revenue'))
            ->groupBy('products.id', 'products.name', 'products.category')
            ->orderByDesc('total_quantity')
            ->take(10)
            ->get();

        // Top Customers
        $topCustomers = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->select('user_id', DB::raw('COUNT(*) as order_count'), DB::raw('SUM(total_amount) as total_spent'))
            ->groupBy('user_id')
            ->with('user')
            ->orderByDesc('total_spent')
            ->take(10)
            ->get();

        // Order Status Distribution
        $statusDistribution = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        // Monthly Comparison
        $currentMonthSales = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'completed')
            ->sum('total_amount');
        
        $lastMonthSales = Order::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->where('status', 'completed')
            ->sum('total_amount');

        $salesGrowth = $lastMonthSales > 0 
            ? round((($currentMonthSales - $lastMonthSales) / $lastMonthSales) * 100, 2)
            : 0;

        // Purchase History - All orders with details
        $purchaseHistory = Order::with(['user', 'orderItems.product'])
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->latest()
            ->get();

        return view('admin.reports', compact(
            'totalSales',
            'totalOrders',
            'completedOrders',
            'pendingOrders',
            'dailySales',
            'topProducts',
            'topCustomers',
            'statusDistribution',
            'currentMonthSales',
            'lastMonthSales',
            'salesGrowth',
            'startDate',
            'endDate',
            'purchaseHistory'
        ));
    }
}

