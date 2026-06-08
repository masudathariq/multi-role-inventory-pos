<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',
        'total_amount',
        'payment_amount',
        'change_amount',
        'sale_date',
    ];

    /**
     * RELATION USER
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * RELATION DETAILS
     */
    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }
}