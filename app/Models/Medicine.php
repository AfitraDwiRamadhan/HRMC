<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'name',
        'description',
        'usage',
        'side_effects',
        'price',
        'stock',
        'category',
        'is_active',
    ];

    public function medicineOrders()
    {
        return $this->hasMany(MedicineOrder::class);
    }
}
