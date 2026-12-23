<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationLog extends Model
{
    protected $fillable = [
        'partner_id', 'event', 'status', 'idempotency_key',
        'request_payload', 'response_payload', 'error_message',
    ];

    protected function casts(): array
    {
        return ['request_payload' => 'array', 'response_payload' => 'array'];
    }

    public function partner()
    {
        return $this->belongsTo(IntegrationPartner::class, 'partner_id');
    }
}
