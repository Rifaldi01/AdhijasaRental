<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalDivisi extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'source_division_id','divisi_id','item_id','kode_pinjaman','description','status',
        'requested_by','approved_by','dispatched_by','returned_by','approved_at','dispatched_at','returned_at',
    ];

    protected function casts(): array
    {
        return ['item_id'=>'array','approved_at'=>'datetime','dispatched_at'=>'datetime','returned_at'=>'datetime'];
    }

    public function sourceDivision() { return $this->belongsTo(RentalDivision::class,'source_division_id'); }
    public function divisi() { return $this->belongsTo(RentalDivision::class,'divisi_id'); }
    public function details() { return $this->hasMany(RentalDivisiDetail::class,'rental_divisi_id'); }
    public function requester() { return $this->belongsTo(User::class,'requested_by'); }
}
