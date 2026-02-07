<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\Vat;      
use App\Models\Discount; 

class POSController extends Controller
{
    public function index()
    {
        
        $products = Inventory::with(['product.category'])->get();

        
        $vatSetting = Vat::first(); 
        $vatRate = $vatSetting ? $vatSetting->rate : 12; 

        
        $discounts = Discount::all();

        return view('inventory.pos.index', compact('products', 'vatRate', 'discounts'));
    }
}