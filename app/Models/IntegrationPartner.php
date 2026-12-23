<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationPartner extends Model
{
    protected $fillable = ['uuid', 'code', 'name', 'base_url', 'status', 'description'];

    public function mappings()
    {
        return $this->hasMany(IntegrationMapping::class, 'partner_id');
    }

    public function requests()
    {
        return $this->hasMany(IntegrationRequest::class, 'partner_id');
    }
}
