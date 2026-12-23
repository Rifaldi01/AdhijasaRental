<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationOutbox extends Model
{
    protected $fillable = [
        'event_uuid', 'partner_id', 'event_type', 'aggregate_type',
        'aggregate_id', 'payload', 'status', 'attempts', 'available_at',
        'processed_at', 'last_error',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'available_at' => 'datetime',
            'processed_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }

    public function partner()
    {
        return $this->belongsTo(IntegrationPartner::class, 'partner_id');
    }
}
