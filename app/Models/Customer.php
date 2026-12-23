<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'no_identity',
        'phone',
        'phn',
        'addres',
        'image',
        'point_rental',
        'point_service',
    ];

    protected function casts(): array
    {
        return [
            'image' => 'array',
            'point_rental' => 'integer',
            'point_service' => 'integer',
        ];
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class, 'customer_id');
    }
}
