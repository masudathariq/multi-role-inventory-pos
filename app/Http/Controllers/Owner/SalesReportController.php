<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->toDateString()
            : now()->startOfMonth()->toDateString();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->toDateString()
            : now()->toDateString();

        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $salesQuery = Sale::query()->whereBetween('sale_date', [$startDate, $endDate]);

        $totalSales = (clone $salesQuery)->sum('total_amount');
        $totalTransactions = (clone $salesQuery)->count();
        $averageTransaction = $totalTransactions > 0 ? $totalSales / $totalTransactions : 0;
        $highestTransaction = (clone $salesQuery)->max('total_amount') ?? 0;

        $todaySalesQuery = Sale::query()->whereDate('sale_date', now()->toDateString());
        $monthSalesQuery = Sale::query()
            ->whereBetween('sale_date', [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ]);

        $dailyReports = Sale::selectRaw('sale_date, COUNT(*) as total_transactions, SUM(total_amount) as total_sales, AVG(total_amount) as average_transaction')
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->groupBy('sale_date')
            ->orderByDesc('sale_date')
            ->get();

        $monthlyReports = Sale::selectRaw('YEAR(sale_date) as year, MONTH(sale_date) as month, COUNT(*) as total_transactions, SUM(total_amount) as total_sales, AVG(total_amount) as average_transaction')
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->groupBy('year', 'month')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get()
            ->map(function ($item) {
                $item->period_label = Carbon::create((int) $item->year, (int) $item->month, 1)->translatedFormat('F Y');

                return $item;
            });

        $topProducts = SaleDetail::select(
                'product_id',
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(subtotal) as total_sales')
            )
            ->with('product')
            ->whereHas('sale', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('sale_date', [$startDate, $endDate]);
            })
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->take(5)
            ->get();

        $recentTransactions = (clone $salesQuery)
            ->with('user')
            ->latest('sale_date')
            ->latest('id')
            ->take(8)
            ->get();

        $transactionStats = [
            'today_sales' => (clone $todaySalesQuery)->sum('total_amount'),
            'today_transactions' => (clone $todaySalesQuery)->count(),
            'month_sales' => (clone $monthSalesQuery)->sum('total_amount'),
            'month_transactions' => (clone $monthSalesQuery)->count(),
            'average_transaction' => $averageTransaction,
            'highest_transaction' => $highestTransaction,
        ];

        return view('owner.reports.sales', compact(
            'startDate',
            'endDate',
            'totalSales',
            'totalTransactions',
            'dailyReports',
            'monthlyReports',
            'topProducts',
            'recentTransactions',
            'transactionStats'
        ));
    }
}
