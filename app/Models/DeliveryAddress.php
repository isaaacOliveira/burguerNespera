<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryAddress extends Model
{
    protected $fillable = [
        'province',
        'city',
        'neighborhood',
        'street',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];
}
