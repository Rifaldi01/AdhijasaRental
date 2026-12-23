<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rental extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id', 'division_id', 'item_id', 'accessories_id', 'tgl_inv', 'total_invoice',
        'no_inv', 'name_company', 'addres_company', 'phone_company', 'no_po',
        'nominal_in', 'nominal_out', 'diskon', 'fee', 'biaya_ganti', 'ongkir',
        'date_pays', 'date_start', 'date_end', 'image', 'status',
        'keterangan_item', 'keterangan_acces',
    ];

    protected function casts(): array
    {
        return [
            'tgl_inv' => 'date',
            'date_start' => 'date',
            'date_end' => 'date',
            'nominal_in' => 'integer',
            'nominal_out' => 'integer',
            'diskon' => 'integer',
            'fee' => 'integer',
            'biaya_ganti' => 'integer',
            'ongkir' => 'integer',
            'status' => 'integer',
            'item_id' => 'array',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class)->withTrashed();
    }

    public function division()
    {
        return $this->belongsTo(RentalDivision::class, 'division_id');
    }

    public function accessories()
    {
        return $this->belongsToMany(RentalAccessory::class, 'rental_accessories_rentals', 'rental_id', 'accessory_id')
            ->withPivot(['quantity'])
            ->withTimestamps();
    }

    public function problems()
    {
        return $this->hasMany(Problem::class);
    }

    public function debts()
    {
        return $this->hasMany(Debt::class);
    }
}
