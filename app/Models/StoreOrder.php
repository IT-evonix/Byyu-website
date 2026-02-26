<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreOrder extends Model
{
    use HasFactory;
    
    protected $table = 'store_orders';
    public $timestamps = false; // Disable automatic timestamps
    
    protected $fillable = [
        'product_name',
        'varient_image',
        'quantity',
        'unit',
        'varient_id',
        'qty',
        'price',
        'total_mrp',
        'order_cart_id',
        'order_date',
        'store_id',
        'type',
        'device_id',
        'delivery_type',
        'delivery_date',
        'delivery_time',
        'personalized_message',
        'egg_eggless',
        'flavour',
    ];
}
