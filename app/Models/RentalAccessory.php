<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalAccessory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'code', 'name', 'unit', 'stock',
        'minimum_stock', 'description', 'is_active',
    ];

    protected function casts(): array
    {
        return ['stock' => 'integer', 'minimum_stock' => 'integer', 'is_active' => 'boolean'];
    }

    public function category()
    {
        return $this->belongsTo(RentalCategory::class, 'category_id');
    }

    public function stocks()
    {
        return $this->hasMany(RentalAccessoryStock::class, 'accessory_id');
    }

    public function movements()
    {
        return $this->hasMany(RentalStockMovement::class, 'accessory_id');
    }
}
