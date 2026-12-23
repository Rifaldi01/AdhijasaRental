<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationRequest extends Model
{
    protected $fillable = [
        'uuid', 'request_number', 'partner_id', 'direction', 'requesting_system',
        'fulfilling_system', 'status', 'idempotency_key', 'notes', 'requested_by',
        'approved_by', 'approved_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return ['approved_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function partner()
    {
        return $this->belongsTo(IntegrationPartner::class, 'partner_id');
    }

    public function details()
    {
        return $this->hasMany(IntegrationRequestDetail::class, 'integration_request_id');
    }
}
