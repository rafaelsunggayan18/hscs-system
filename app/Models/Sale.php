<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    
    protected $fillable = [
        'user_id', 
        'gross_amount', 
        'discount_amount', 
        'net_amount', 
        'discount_name'
    ];
}