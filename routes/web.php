<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->dashboardRoute());
    }

    return redirect()->route('login');
});




require __DIR__.'/auth.php';
require __DIR__.'/superadmin.php';
require __DIR__.'/staffgudang.php';
require __DIR__.'/kasir.php';
require __DIR__.'/owner.php';
