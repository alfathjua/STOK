<?php

namespace App\Http\Controllers;

use App\Models\DetailStock;
use App\Models\Stock;
use App\Models\StockOut;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the global dashboard.
     *
     * Directors see a summary with real data and charts.
     * Foremen see a motivational message.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->role !== 'director') {
            return view('dash.index');
        }

        // Data bulan ini dan bulan lalu untuk persentase
        $now = Carbon::now();
        $thisMonth = $now->copy()->startOfMonth();
        $lastMonth = $now->copy()->subMonth()->startOfMonth();
        $lastMonthEnd = $lastMonth->copy()->endOfMonth();

        // Stok Masuk (hitung dari detail_stocks yang dibuat bulan ini)
        $stockInThisMonth = DetailStock::whereBetween('created_at', [$thisMonth, $now])->sum('qty');
        $stockInLastMonth = DetailStock::whereBetween('created_at', [$lastMonth, $lastMonthEnd])->sum('qty');
        $stockInPercentage = $this->calculatePercentageChange($stockInLastMonth, $stockInThisMonth);

        // Stok Gudang (total qty_remaining dari stocks)
        $totalStockRemaining = Stock::sum('qty_remaining');

        // Stok Keluar (hitung dari stock_outs bulan ini)
        $stockOutThisMonth = StockOut::whereBetween('created_at', [$thisMonth, $now])->sum('qty');
        $stockOutLastMonth = StockOut::whereBetween('created_at', [$lastMonth, $lastMonthEnd])->sum('qty');
        $stockOutPercentage = $this->calculatePercentageChange($stockOutLastMonth, $stockOutThisMonth);

        // Chart data 6 bulan terakhir
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = $now->copy()->subMonths($i)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            $stockIn = DetailStock::whereBetween('created_at', [$monthStart, $monthEnd])->sum('qty');
            $stockOut = StockOut::whereBetween('created_at', [$monthStart, $monthEnd])->sum('qty');

            $chartData[] = [
                'month' => $monthStart->translatedFormat('M'),
                'in' => $stockIn,
                'out' => $stockOut,
            ];
        }

        return view('dash.index', compact(
            'stockInThisMonth',
            'stockInPercentage',
            'totalStockRemaining',
            'stockOutThisMonth',
            'stockOutPercentage',
            'chartData'
        ));
    }

    /**
     * Calculate percentage change between two values.
     */
    private function calculatePercentageChange(int $old, int $new): array
    {
        if ($old === 0) {
            return [
                'value' => $new > 0 ? 100 : 0,
                'direction' => $new > 0 ? 'up' : 'neutral',
            ];
        }

        $change = (($new - $old) / $old) * 100;

        return [
            'value' => abs(round($change)),
            'direction' => $change > 0 ? 'up' : ($change < 0 ? 'down' : 'neutral'),
        ];
    }
}
