<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationRequestDetail extends Model
{
    protected $fillable = [
        'integration_request_id', 'item_type', 'local_identifier',
        'external_identifier', 'serial_number', 'item_name',
        'requested_quantity', 'approved_quantity', 'fulfilled_quantity',
    ];

    public function request()
    {
        return $this->belongsTo(IntegrationRequest::class, 'integration_request_id');
    }
}
