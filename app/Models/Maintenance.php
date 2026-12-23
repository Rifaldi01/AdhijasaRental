<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = ['item_id','description','status','started_at','completed_at','reported_by','completed_by'];
    protected function casts(): array { return ['started_at'=>'datetime','completed_at'=>'datetime']; }
    public function item() { return $this->belongsTo(RentalItem::class)->withTrashed(); }
    public function reporter() { return $this->belongsTo(User::class,'reported_by'); }
    public function completer() { return $this->belongsTo(User::class,'completed_by'); }
}
