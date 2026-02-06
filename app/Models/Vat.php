<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vat extends Model
{
    protected $table = 'vat'; // explicitly set since it's not plural

    protected $fillable = [
        'rate',
    ];
}