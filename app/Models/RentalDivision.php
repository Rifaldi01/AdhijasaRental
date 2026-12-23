<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalDivision extends Model
{
    use SoftDeletes;

    protected $fillable = ['code', 'name', 'phone', 'address', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function items()
    {
        return $this->hasMany(RentalItem::class, 'division_id');
    }

    public function accessoryStocks()
    {
        return $this->hasMany(RentalAccessoryStock::class, 'division_id');
    }
}
