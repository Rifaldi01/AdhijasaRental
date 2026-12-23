<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DebtService extends Model
{
    protected $table='debt_servics';
    protected $fillable=['service_id','bank_id','amount','recipient','date_pay','description','created_by'];
    protected function casts(): array { return ['amount'=>'integer','date_pay'=>'date']; }
    public function service() { return $this->belongsTo(Service::class); }
    public function bank() { return $this->belongsTo(Bank::class); }
}
