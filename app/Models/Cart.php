<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    
    protected $table = 'cart'; // Use singular table name
    public $timestamps = false; // Disable automatic timestamps
    
    protected $fillable = [
        'user_id',
        'product_id',
        'varient_id',
        'qty',
    ];
}
