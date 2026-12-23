<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'customer_id','customer_name','phone','item_name','serial_number','description','type',
        'total_invoice','nominal_in','nominal_out','discount','replacement_cost','shipping_cost',
        'date_service','date_finish','service_type','invoice_number','invoice_date','status',
    ];
    protected function casts(): array
    {
        return [
            'total_invoice'=>'integer','nominal_in'=>'integer','nominal_out'=>'integer',
            'discount'=>'integer','replacement_cost'=>'integer','shipping_cost'=>'integer',
            'date_service'=>'date','date_finish'=>'date','invoice_date'=>'date',
        ];
    }
    public function debtPayments() { return $this->hasMany(DebtService::class, 'service_id'); }
    public function customer() { return $this->belongsTo(Customer::class)->withTrashed(); }
}
