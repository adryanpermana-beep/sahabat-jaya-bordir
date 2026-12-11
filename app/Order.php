<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_code', 'product_id', 'customer_name', 'whatsapp_number',
        'quantity', 'custom_description', 'design_file', 'total_price',
        'payment_proof', 'status'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}