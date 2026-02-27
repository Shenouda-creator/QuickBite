<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard with real statistics.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function dashboard()
    {
        // --- Stat Cards ---
        $totalRevenue      = Order::sum('total_amount');
        $totalOrders       = Order::count();
        $totalCustomers    = User::where('role', 'customer')->count();
        $totalRestaurants  = Restaurant::count();

        // Today's stats
        $todayRevenue      = Order::whereDate('created_at', Carbon::today())->sum('total_amount');
        $pendingOrders     = Order::where('status', 'pending')->count();

        // --- Recent Orders (last 10) ---
        $recentOrders = Order::with(['user', 'restaurant'])
            ->latest()
            ->take(10)
            ->get();

        // --- Category Doughnut Chart ---
        // Count orders per category via order_items → menu_items → categories
        $categoryStats = DB::table('order_items')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->join('categories', 'menu_items.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(order_items.quantity) as total_qty'))
            ->groupBy('categories.name')
            ->orderByDesc('total_qty')
            ->limit(6)
            ->get();

        $categoryLabels = $categoryStats->pluck('name')->toArray();
        $categoryData   = $categoryStats->pluck('total_qty')->toArray();

        // Fallback if no data  
        if (empty($categoryLabels)) {
            $categoryLabels = Category::limit(4)->pluck('name')->toArray();
            $categoryData   = array_fill(0, count($categoryLabels), 0);
        }

        // --- Monthly Revenue (last 6 months) ---
        $monthlyRevenue = Order::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->where('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $revenueLabels = $monthlyRevenue->map(function ($item) {
            return Carbon::parse($item->month . '-01')->format('M Y');
        })->toArray();
        $revenueData = $monthlyRevenue->pluck('revenue')->toArray();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalCustomers',
            'totalRestaurants',
            'todayRevenue',
            'pendingOrders',
            'recentOrders',
            'categoryLabels',
            'categoryData',
            'revenueLabels',
            'revenueData'
        ));
    }
}
