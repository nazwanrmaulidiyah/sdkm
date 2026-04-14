<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomOrder extends Model
{
    protected $fillable = [
    'product_id',
    'name',
    'email',
    'phone',
    'whatsapp',
    'color',
    'size',
    'quantity',
    'shipping_method',
    'payment_method',
    'payment_proof',
    'artist',
    'notes',
    'design_file',
    'price',
    'status'
];


    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    
   
}


