<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;


class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'payment_id',
        'order_payment_id',
        'status',
        'amount'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}