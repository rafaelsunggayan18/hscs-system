<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'supplier_id',
        'date_added',
        'barcode',
        'product_barcode',
        'category_id',
        'description',
        'expiry_date',
        'cost_price',
        'selling_price',
        'quantity',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_barcode', 'barcode');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}