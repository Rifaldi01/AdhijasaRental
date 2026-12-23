<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalTransfer extends Model
{
    protected $fillable = [
        'uuid', 'transfer_number', 'source_division_id', 'destination_division_id',
        'source_division_code', 'destination_division_code', 'source_system', 'destination_system', 'external_request_id',
        'status', 'notes', 'requested_by', 'approved_by', 'shipped_by', 'received_by',
        'approved_at', 'shipped_at', 'received_at',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'shipped_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    public function details(): HasMany
    {
        return $this->hasMany(RentalTransferDetail::class, 'transfer_id');
    }

    public function sourceDivision()
    {
        return $this->belongsTo(RentalDivision::class, 'source_division_id');
    }

    public function destinationDivision()
    {
        return $this->belongsTo(RentalDivision::class, 'destination_division_id');
    }
}
