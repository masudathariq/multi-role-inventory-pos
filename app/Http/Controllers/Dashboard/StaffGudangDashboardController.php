<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class StaffGudangDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboards.staff-gudang');
    }
}
