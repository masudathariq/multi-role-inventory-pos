<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleDetail;

use Carbon\Carbon;

class AnalyticsDashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        /**
         * SUMMARY
         */
        $totalSales = Sale::sum('total_amount');

        $totalPurchases = Purchase::sum('total_amount');

        $totalTransactions = Sale::count();

        $totalProducts = Product::count();

        /**
         * TODAY SALES
         */
        $todaySales = Sale::whereDate(
                'created_at',
                today()
            )
            ->sum('total_amount');

        /**
         * MONTHLY SALES CHART
         */
        $monthlySales = [];

        $monthlyPurchases = [];

        $months = [];

        for ($i = 1; $i <= 12; $i++) {

            $months[] = Carbon::create()
                ->month($i)
                ->format('M');

            $monthlySales[] = Sale::whereMonth(
                    'created_at',
                    $i
                )
                ->sum('total_amount');

            $monthlyPurchases[] = Purchase::whereMonth(
                    'created_at',
                    $i
                )
                ->sum('total_amount');
        }

        /**
         * TOP PRODUCTS
         */
        $topProducts = SaleDetail::select(
                'product_id',
                DB::raw('SUM(quantity) as total_qty')
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        /**
         * LOW STOCK
         */
        $lowStockProducts = Product::where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view(
            'super-admin.analytics-dashboard',
            compact(
                'totalSales',
                'totalPurchases',
                'totalTransactions',
                'totalProducts',
                'todaySales',
                'monthlySales',
                'monthlyPurchases',
                'months',
                'topProducts',
                'lowStockProducts'
            )
        );
    }
}

