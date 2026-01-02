<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Notification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display dashboard
     */
    public function index()
    {
        $stats = $this->getStats();
        $recentTransactions = Transaction::with('items')
            ->completed()
            ->latest()
            ->take(5)
            ->get();
        
        $lowStockProducts = Product::lowStock()
            ->orderBy('stock')
            ->take(5)
            ->get();

        $notifications = Notification::unread()
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'recentTransactions',
            'lowStockProducts',
            'notifications'
        ));
    }

    /**
     * Get dashboard statistics
     */
    private function getStats(): array
    {
        $totalProducts = Product::count();
        $lowStockCount = Product::lowStock()->count();
        $criticalStockCount = Product::criticalStock()->count();
        
        $totalRevenue = Transaction::completed()->sum('total');
        $totalTransactions = Transaction::completed()->count();
        
        $todayRevenue = Transaction::today()->completed()->sum('total');
        $todayTransactions = Transaction::today()->completed()->count();
        
        $thisWeekRevenue = Transaction::thisWeek()->completed()->sum('total');
        $thisMonthRevenue = Transaction::thisMonth()->completed()->sum('total');

        return [
            'total_products' => $totalProducts,
            'low_stock_count' => $lowStockCount,
            'critical_stock_count' => $criticalStockCount,
            'total_revenue' => $totalRevenue,
            'total_transactions' => $totalTransactions,
            'today_revenue' => $todayRevenue,
            'today_transactions' => $todayTransactions,
            'this_week_revenue' => $thisWeekRevenue,
            'this_month_revenue' => $thisMonthRevenue,
        ];
    }
}
