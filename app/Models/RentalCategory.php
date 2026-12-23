<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalCategory extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function accessories()
    {
        return $this->hasMany(RentalAccessory::class, 'category_id');
    }

    public function items()
    {
        return $this->hasMany(RentalItem::class, 'category_id');
    }
}
