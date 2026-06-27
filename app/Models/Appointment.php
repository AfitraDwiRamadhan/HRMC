<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'keluhan',
        'tanggal_janji',
        'status',
        'notes',
    ];
}
