<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceAccessory extends Model
{
    protected $fillable = ['accessory_id','division_id','quantity','description','status','completed_at','created_by','completed_by'];
    protected function casts(): array { return ['quantity'=>'integer','completed_at'=>'datetime']; }
    public function accessory() { return $this->belongsTo(RentalAccessory::class,'accessory_id'); }
    public function division() { return $this->belongsTo(RentalDivision::class,'division_id'); }
}
