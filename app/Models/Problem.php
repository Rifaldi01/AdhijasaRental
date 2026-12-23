<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Problem extends Model
{
    protected $fillable = ['rental_id','description','status','resolved_at','reported_by','resolved_by'];
    protected function casts(): array { return ['resolved_at'=>'datetime']; }
    public function rental() { return $this->belongsTo(Rental::class)->withTrashed(); }
    public function reporter() { return $this->belongsTo(User::class,'reported_by'); }
    public function resolver() { return $this->belongsTo(User::class,'resolved_by'); }
}
