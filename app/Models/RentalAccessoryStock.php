<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalAccessoryStock extends Model
{
    protected $fillable = ['accessory_id', 'division_id', 'quantity', 'reserved_quantity'];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'reserved_quantity' => 'integer'];
    }

    public function accessory()
    {
        return $this->belongsTo(RentalAccessory::class, 'accessory_id');
    }

    public function division()
    {
        return $this->belongsTo(RentalDivision::class, 'division_id');
    }

    public function getAvailableQuantityAttribute(): int
    {
        return max(0, $this->quantity - $this->reserved_quantity);
    }
}
