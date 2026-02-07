<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\Vat;      // Idagdag ito
use App\Models\Discount; // Idagdag ito

class POSController extends Controller
{
    public function index()
    {
        // Kukunin ang products kasama ang category para sa filtering
        $products = Inventory::with(['product.category'])->get();

        // Kunin ang pinaka-latest na VAT rate galing sa maintenance
        $vatSetting = Vat::first(); 
        $vatRate = $vatSetting ? $vatSetting->rate : 12; // Default ay 12 kung wala pang laman

        // Kunin lahat ng active discounts
        $discounts = Discount::all();

        return view('inventory.pos.index', compact('products', 'vatRate', 'discounts'));
    }
}