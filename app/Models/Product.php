<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'barcode';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'barcode',
        'name',
        'category_id',
        'description',
        'has_expiration',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            $product->barcode = self::generateEAN13();
        });
    }

    private static function generateEAN13()
    {
        $number = str_pad(mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);

        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int) $number[$i];
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }
        $checkDigit = (10 - ($sum % 10)) % 10;

        return $number . $checkDigit;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}