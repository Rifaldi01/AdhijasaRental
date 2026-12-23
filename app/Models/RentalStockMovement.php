<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalStockMovement extends Model
{
    protected $fillable = [
        'accessory_id', 'division_id', 'movement_type', 'quantity',
        'stock_before', 'stock_after', 'reference_type', 'reference_id',
        'created_by', 'notes',
    ];

    public function accessory()
    {
        return $this->belongsTo(RentalAccessory::class, 'accessory_id');
    }

    public function division()\n    {\n        return $this->belongsTo(RentalDivision::class, 'division_id');\n    }\n\n    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
