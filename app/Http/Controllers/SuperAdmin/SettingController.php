<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Activity;
use App\Models\Setting;

class SettingController extends Controller
{
    /**
     * SETTINGS PAGE
     */
    public function index()
    {
        $setting = Setting::first();

        return view('super-admin.settings.index', compact(
            'setting'
        ));
    }

    /**
     * UPDATE SETTINGS
     */
    public function update(Request $request)
    {
        $request->validate([

            'store_name' => 'required',

            'tax_percentage' => 'required|integer|min:0',

            'invoice_prefix' => 'required',
        ]);

        $setting = Setting::first();

        /**
         * CREATE DEFAULT
         */
        if (!$setting) {

            $setting = Setting::create([]);
        }

        /**
         * UPLOAD LOGO
         */
        if ($request->hasFile('store_logo')) {

            $logo = $request->file('store_logo')
                ->store('settings', 'public');

            $setting->store_logo = $logo;
        }

        /**
         * UPDATE
         */
        $setting->update([

            'store_name' => $request->store_name,

            'store_phone' => $request->store_phone,

            'store_address' => $request->store_address,

            'tax_percentage' => $request->tax_percentage,

            'invoice_prefix' => $request->invoice_prefix,
        ]);

        $setting->save();

        Activity::log(
            'Setting',
            'Update',
            "Updated store settings for {$setting->store_name}. Tax: {$setting->tax_percentage}%, invoice prefix: {$setting->invoice_prefix}."
        );

        return back()->with(
            'success',
            'Settings updated successfully'
        );
    }
}

