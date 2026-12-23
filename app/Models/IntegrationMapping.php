<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationMapping extends Model
{
    protected $fillable = ['partner_id', 'entity_type', 'local_identifier', 'external_identifier'];

    public function partner()
    {
        return $this->belongsTo(IntegrationPartner::class, 'partner_id');
    }
}
