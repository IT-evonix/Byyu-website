<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;
    
    protected $table = 'address'; // Use singular table name
    public $timestamps = false; // Disable automatic timestamps
    
    protected $fillable = [
        'type',
        'user_id',
        'receiver_name',
        'receiver_phone',
        'city',
        'society',
        'city_id',
        'society_id',
        'house_no',
        'landmark',
        'state',
        'pincode',
        'lat',
        'lng',
        'select_status',
        'added_at',
        'emirates',
        'building_villa',
        'street',
        'country_code',
        'flag_code',
        'prefix_code',
        'to_name',
        'cityname',
        'whom',
    ];
}
