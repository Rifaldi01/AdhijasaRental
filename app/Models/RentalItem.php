<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'division_id', 'asset_code', 'name', 'serial_number',
        'image_path', 'condition', 'status', 'description',
    ];

    public function category()
    {
        return $this->belongsTo(RentalCategory::class, 'category_id');
    }

    public function division()
    {
        return $this->belongsTo(RentalDivision::class, 'division_id');
    }

    public function transferDetails()
    {
        return $this->hasMany(RentalTransferDetail::class, 'item_id')
            ->where('item_type', 'item');
    }
}
