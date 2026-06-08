<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class Activity
{
    public static function log(
        string $module,
        string $action,
        string $description
    ) {

        ActivityLog::create([

            'user_id' => Auth::id(),

            'module' => $module,

            'action' => $action,

            'description' => $description,

            'ip_address' => request()->ip(),
        ]);
    }
}