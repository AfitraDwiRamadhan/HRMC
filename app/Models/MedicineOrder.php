<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineOrder extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'medicine_id',
        'quantity',
        'total_price',
        'status',
        'notes',
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
