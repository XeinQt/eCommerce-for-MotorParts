<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Redirect based on role
        if (Auth::user()->isAdmin()) {
            // Get statistics for dashboard
            $totalOrders = \App\Models\Order::count();
            $todayOrders = \App\Models\Order::whereDate('created_at', today())->count();
            $totalCustomers = \App\Models\User::where('role', 'user')->count();
            $totalProducts = \App\Models\Product::count();
            $activeProducts = \App\Models\Product::where('status', 'Active')->count();
            $totalRevenue = \App\Models\Order::where('status', 'completed')->sum('total_amount');
            $todayRevenue = \App\Models\Order::where('status', 'completed')->whereDate('created_at', today())->sum('total_amount');
            $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
            $recentOrders = \App\Models\Order::with('user')->latest()->take(5)->get();
            
            // Chart data: Orders this week vs last week
            $thisWeekOrders = [];
            $lastWeekOrders = [];
            $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            
            for ($i = 0; $i < 7; $i++) {
                $date = now()->startOfWeek()->addDays($i);
                $thisWeekOrders[] = \App\Models\Order::whereDate('created_at', $date)->count();
                
                $lastWeekDate = $date->copy()->subWeek();
                $lastWeekOrders[] = \App\Models\Order::whereDate('created_at', $lastWeekDate)->count();
            }
            
            // Status summary data
            $completedOrders = \App\Models\Order::where('status', 'completed')->count();
            $processingOrders = \App\Models\Order::where('status', 'processing')->count();
            $cancelledOrders = \App\Models\Order::where('status', 'cancelled')->count();
            
            // Donut chart data
            $totalVisitors = $totalCustomers;
            $visitorPercentage = $totalCustomers > 0 ? round(($totalCustomers / max($totalCustomers + 100, 1)) * 100, 2) : 0;
            $totalVisits = $totalOrders;
            
            return view('dashboard', compact(
                'totalOrders', 
                'todayOrders', 
                'totalCustomers', 
                'totalProducts', 
                'activeProducts',
                'totalRevenue',
                'todayRevenue',
                'pendingOrders',
                'recentOrders',
                'thisWeekOrders',
                'lastWeekOrders',
                'days',
                'completedOrders',
                'processingOrders',
                'cancelledOrders',
                'totalVisitors',
                'visitorPercentage',
                'totalVisits'
            ));
        } else {
            return redirect()->route('user.dashboard');
        }
    }
}


