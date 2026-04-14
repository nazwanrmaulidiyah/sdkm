<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
   protected $fillable = [
        'custom_order_id',
        'user_id',
        'name',
        'email',
        'phone',
        'amount',
        'payment_method',
        'payment_proof',
        'status'
    ];

     public function customOrder()
    {
        return $this->belongsTo(CustomOrder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

