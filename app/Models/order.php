<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    protected $fillable = [
        'user_id',
        'total_price',
        'order_number',
        'status',
        'shipping_address',
        'payment_method',
        'payment_status',
        'shipped_at',
        'delivered_at',

    ];
}
