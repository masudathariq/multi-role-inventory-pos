<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SuperAdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $transactionLabels = [];
        $transactionCounts = [];
        $transactionRevenue = [];

        for ($day = 6; $day >= 0; $day--) {
            $date = today()->subDays($day);

            $transactionLabels[] = $date->format('d M');
            $transactionCounts[] = Sale::whereDate('sale_date', $date)->count();
            $transactionRevenue[] = Sale::whereDate('sale_date', $date)->sum('total_amount');
        }

        $totalRevenue = Sale::sum('total_amount');
        $todayRevenue = Sale::whereDate('sale_date', today())->sum('total_amount');
        $monthRevenue = Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->sum('total_amount');

        return view('dashboards.super-admin', [
            'totalUsers' => User::count(),
            'roleCounts' => User::query()
                ->selectRaw('role, count(*) as total')
                ->groupBy('role')
                ->pluck('total', 'role'),
            'salesStats' => [
                'todayRevenue' => $todayRevenue,
                'monthRevenue' => $monthRevenue,
                'totalTransactions' => Sale::count(),
                'todayTransactions' => Sale::whereDate('sale_date', today())->count(),
                'averageTransaction' => Sale::avg('total_amount') ?? 0,
            ],
            'totalRevenue' => $totalRevenue,
            'transactionChart' => [
                'labels' => $transactionLabels,
                'counts' => $transactionCounts,
                'revenue' => $transactionRevenue,
            ],
            'topProducts' => SaleDetail::select(
                    'product_id',
                    DB::raw('SUM(quantity) as total_qty'),
                    DB::raw('SUM(subtotal) as total_sales')
                )
                ->with('product')
                ->groupBy('product_id')
                ->orderByDesc('total_qty')
                ->take(5)
                ->get(),
            'lowStockProducts' => Product::whereColumn('stock', '<=', 'min_stock')
                ->orderBy('stock')
                ->take(6)
                ->get(),
            'recentActivities' => ActivityLog::with('user')
                ->latest()
                ->take(6)
                ->get(),
            'generatedAt' => Carbon::now(),
        ]);
    }
}
