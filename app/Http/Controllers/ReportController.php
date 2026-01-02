<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Display reports page
     */
    public function index(Request $request)
    {
        $period = $request->get('period', 'week');
        
        // Get statistics
        $stats = $this->getStatistics($period);
        
        // Get sales chart data
        $salesChartData = $this->getSalesChartData($period);
        
        // Get transaction chart data
        $transactionChartData = $this->getTransactionChartData($period);
        
        // Get top products
        $topProducts = $this->getTopProducts($period);

        return view('reports.index', compact(
            'stats',
            'salesChartData',
            'transactionChartData',
            'topProducts',
            'period'
        ));
    }

    /**
     * Get statistics
     */
    private function getStatistics(string $period): array
    {
        $query = Transaction::completed();
        $previousQuery = Transaction::completed();

        switch ($period) {
            case 'today':
                $query->today();
                $previousQuery->whereDate('transaction_date', now()->subDay());
                break;
            case 'week':
                $query->thisWeek();
                $previousQuery->whereBetween('transaction_date', [
                    now()->subWeek()->startOfWeek(),
                    now()->subWeek()->endOfWeek()
                ]);
                break;
            case 'month':
                $query->thisMonth();
                $previousQuery->whereMonth('transaction_date', now()->subMonth()->month)
                              ->whereYear('transaction_date', now()->subMonth()->year);
                break;
        }

        $currentTotal = $query->sum('total');
        $currentCount = $query->count();
        $previousTotal = $previousQuery->sum('total');
        $previousCount = $previousQuery->count();

        // Calculate growth percentages
        $revenueGrowth = $previousTotal > 0 
            ? (($currentTotal - $previousTotal) / $previousTotal) * 100 
            : 0;
        $transactionGrowth = $previousCount > 0 
            ? (($currentCount - $previousCount) / $previousCount) * 100 
            : 0;

        // Get products sold count
        $productsSold = TransactionItem::whereHas('transaction', function ($q) use ($period) {
            $q->where('status', 'selesai');
            switch ($period) {
                case 'today':
                    $q->whereDate('transaction_date', today());
                    break;
                case 'week':
                    $q->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $q->whereMonth('transaction_date', now()->month)->whereYear('transaction_date', now()->year);
                    break;
            }
        })->sum('quantity');

        return [
            'total_revenue' => $currentTotal,
            'total_transactions' => $currentCount,
            'average_transaction' => $currentCount > 0 ? $currentTotal / $currentCount : 0,
            'products_sold' => $productsSold,
            'revenue_growth' => round($revenueGrowth, 1),
            'transaction_growth' => round($transactionGrowth, 1),
        ];
    }

    /**
     * Get sales chart data
     */
    private function getSalesChartData(string $period): array
    {
        $data = [];
        
        if ($period === 'week') {
            $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            $startOfWeek = now()->startOfWeek();
            
            for ($i = 0; $i < 7; $i++) {
                $date = $startOfWeek->copy()->addDays($i);
                $total = Transaction::completed()
                    ->whereDate('transaction_date', $date)
                    ->sum('total');
                
                $data[] = [
                    'name' => $days[$i],
                    'value' => (int) $total,
                ];
            }
        } elseif ($period === 'month') {
            $startOfMonth = now()->startOfMonth();
            $daysInMonth = now()->daysInMonth;
            
            for ($i = 0; $i < $daysInMonth; $i++) {
                $date = $startOfMonth->copy()->addDays($i);
                $total = Transaction::completed()
                    ->whereDate('transaction_date', $date)
                    ->sum('total');
                
                $data[] = [
                    'name' => $date->format('d'),
                    'value' => (int) $total,
                ];
            }
        }

        return $data;
    }

    /**
     * Get transaction chart data
     */
    private function getTransactionChartData(string $period): array
    {
        $data = [];
        
        if ($period === 'week') {
            $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            $startOfWeek = now()->startOfWeek();
            
            for ($i = 0; $i < 7; $i++) {
                $date = $startOfWeek->copy()->addDays($i);
                $count = Transaction::completed()
                    ->whereDate('transaction_date', $date)
                    ->count();
                
                $data[] = [
                    'name' => $days[$i],
                    'value' => $count,
                ];
            }
        }

        return $data;
    }

    /**
     * Get top products
     */
    private function getTopProducts(string $period): array
    {
        $query = TransactionItem::select(
                'product_id',
                'product_name',
                DB::raw('SUM(quantity) as total_sold'),
                DB::raw('SUM(subtotal) as total_revenue')
            )
            ->whereHas('transaction', function ($q) use ($period) {
                $q->where('status', 'selesai');
                switch ($period) {
                    case 'today':
                        $q->whereDate('transaction_date', today());
                        break;
                    case 'week':
                        $q->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;
                    case 'month':
                        $q->whereMonth('transaction_date', now()->month)->whereYear('transaction_date', now()->year);
                        break;
                }
            })
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get();

        $maxRevenue = $query->max('total_revenue') ?: 1;

        return $query->map(function ($item, $index) use ($maxRevenue) {
            return [
                'rank' => $index + 1,
                'name' => $item->product_name,
                'sold' => $item->total_sold,
                'revenue' => $item->total_revenue,
                'performance' => round(($item->total_revenue / $maxRevenue) * 100),
            ];
        })->toArray();
    }

    /**
     * Export report to PDF
     */
    public function exportPdf(Request $request)
    {
        $period = $request->get('period', 'week');
        
        $stats = $this->getStatistics($period);
        $salesChartData = $this->getSalesChartData($period);
        $topProducts = $this->getTopProducts($period);
        
        // Get period label
        $periodLabels = [
            'today' => 'Hari Ini',
            'week' => 'Minggu Ini',
            'month' => 'Bulan Ini',
            'year' => 'Tahun Ini',
        ];
        $periodLabel = $periodLabels[$period] ?? 'Minggu Ini';
        
        // Get date range based on period
        switch ($period) {
            case 'today':
                $startDate = now()->startOfDay();
                $endDate = now()->endOfDay();
                break;
            case 'week':
                $startDate = now()->startOfWeek();
                $endDate = now()->endOfWeek();
                break;
            case 'month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                break;
            default:
                $startDate = now()->startOfWeek();
                $endDate = now()->endOfWeek();
        }
        
        // Get payment methods data
        $paymentMethods = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'selesai')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total) as total')
            ->groupBy('payment_method')
            ->get();
        
        // Get recent transactions
        $recentTransactions = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $pdf = Pdf::loadView('reports.pdf', compact(
            'stats', 
            'salesChartData', 
            'topProducts', 
            'period',
            'periodLabel',
            'paymentMethods',
            'recentTransactions'
        ));
        
        return $pdf->download('Laporan_Penjualan_TokoAmira_' . date('Y-m-d') . '.pdf');
    }
}
