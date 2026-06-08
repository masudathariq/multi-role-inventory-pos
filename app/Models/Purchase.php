<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'supplier_id',
        'user_id',
        'invoice_number',
        'total_amount',
        'purchase_date',
        'note',
    ];

    /**
     * RELATION SUPPLIER
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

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
        return $this->hasMany(PurchaseDetail::class);
    }
}