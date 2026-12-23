<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalDivisiDetail extends Model
{
    protected $fillable=['rental_divisi_id','accessories_id','qty','returned_qty','status'];
    protected function casts(): array { return ['qty'=>'integer','returned_qty'=>'integer']; }
    public function rentalDivisi() { return $this->belongsTo(RentalDivisi::class,'rental_divisi_id'); }
    public function accessory() { return $this->belongsTo(RentalAccessory::class,'accessories_id')->withTrashed(); }
}
