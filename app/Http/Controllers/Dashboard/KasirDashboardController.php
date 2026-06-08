<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class KasirDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboards.kasir');
    }
}
