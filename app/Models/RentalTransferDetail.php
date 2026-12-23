<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalTransferDetail extends Model
{
    protected $fillable = [
        'transfer_id', 'item_type', 'item_id', 'item_code', 'item_name',
        'serial_number', 'unit', 'category_name', 'condition', 'requested_quantity', 'approved_quantity',
        'shipped_quantity', 'received_quantity', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'requested_quantity' => 'integer',
            'approved_quantity' => 'integer',
            'shipped_quantity' => 'integer',
            'received_quantity' => 'integer',
        ];
    }

    public function transfer()
    {
        return $this->belongsTo(RentalTransfer::class, 'transfer_id');
    }
}
