<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $fillable = ['rental_id','bank_id','amount','recipient','date_pay','description','created_by'];
    protected function casts(): array { return ['amount'=>'integer','date_pay'=>'date']; }
    public function rental() { return $this->belongsTo(Rental::class)->withTrashed(); }
    public function bank() { return $this->belongsTo(Bank::class); }
    public function creator() { return $this->belongsTo(User::class,'created_by'); }
}
