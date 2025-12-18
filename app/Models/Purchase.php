<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'order_no',
        'date',
        'supplier_id',
        'total',
        'paid',
        'due',
        'status',
        'notes',
    ];

    // ✅ ADD THIS RELATIONSHIP
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
