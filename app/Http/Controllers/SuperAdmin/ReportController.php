<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleDetail;

use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * REPORT DASHBOARD
     */
    public function index(Request $request)
    {
        return $this->sales($request);
    }

    public function sales(Request $request)
    {
        /**
         * FILTER DATE
         */
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        /**
         * SALES
         */
        $totalSales = Sale::whereBetween('created_at', [
                $startDate,
                $endDate
            ])
            ->sum('total_amount');

        /**
         * PURCHASE
         */
        $totalPurchases = Purchase::whereBetween('created_at', [
                $startDate,
                $endDate
            ])
            ->sum('total_amount');

        /**
         * TRANSACTION COUNT
         */
        $totalTransactions = Sale::whereBetween('created_at', [
                $startDate,
                $endDate
            ])
            ->count();

        /**
         * TOTAL PRODUCTS
         */
        $totalProducts = Product::count();

        /**
         * LOW STOCK
         */
        $lowStockProducts = Product::where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(10)
            ->get();

        /**
         * TOP SELLING PRODUCTS
         */
        $topProducts = SaleDetail::select(
                'product_id',
                DB::raw('SUM(quantity) as total_qty')
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        /**
         * CASHIER PERFORMANCE
         */
        $cashierPerformance = Sale::select(
                'user_id',
                DB::raw('SUM(total_amount) as total_sales'),
                DB::raw('COUNT(*) as total_transactions')
            )
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('total_sales')
            ->get();

        /**
         * PROFIT ESTIMATION
         */
        $profit = $totalSales - $totalPurchases;

        return view('super-admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalSales',
            'totalPurchases',
            'totalTransactions',
            'totalProducts',
            'lowStockProducts',
            'topProducts',
            'cashierPerformance',
            'profit'
        ));
    }
}

