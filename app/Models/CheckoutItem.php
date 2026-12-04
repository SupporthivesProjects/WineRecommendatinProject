<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckoutItem extends Model
{
    protected $fillable = [
        'checkout_id',
        'product_id',
        'user_id',
        'store_manager_id',
        'product_name',
        'price',
        'quantity',
        'store_manager_upload_id',
        // Uploaded sales keep their own sale date
        'created_at',
    ];


    public function checkout()
    {
        return $this->belongsTo(CartCheckout::class, 'checkout_id');
    }
}