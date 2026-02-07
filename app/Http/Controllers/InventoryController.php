<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Category; // Importante para sa filter
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::with(['supplier', 'product', 'category']);

        // 1. Search Logic
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        // 2. Filter by Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 3. Filter by Expiry Status
        if ($request->filled('expiry_filter')) {
            if ($request->expiry_filter == 'upcoming') {
                $query->where('expiry_date', '<=', now()->addDays(30))
                      ->where('expiry_date', '>=', now());
            } elseif ($request->expiry_filter == 'expired') {
                $query->where('expiry_date', '<', now());
            }
        }

        $categories = Category::all();
        $inventories = $query->paginate(10)->appends($request->all());

        return view('inventory.index', compact('inventories', 'categories'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::with('category')->get();
        return view('inventory.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'     => 'required|exists:suppliers,id',
            'product_barcode' => 'required|exists:products,barcode',
            'cost_price'      => 'required|numeric|min:0',
            'selling_price'   => 'required|numeric|min:0',
            'quantity'        => 'required|integer|min:1',
            'expiry_date'     => 'nullable|date',
        ]);

        $product = Product::with('category')->where('barcode', $request->product_barcode)->first();

        Inventory::create([
            'supplier_id'     => $request->supplier_id,
            'date_added'      => now()->toDateString(),
            'barcode'         => $product->barcode,
            'product_barcode' => $product->barcode,
            'category_id'     => $product->category_id,
            'description'     => $product->description,
            'expiry_date'     => $request->expiry_date,
            'cost_price'      => $request->cost_price,
            'selling_price'   => $request->selling_price,
            'quantity'        => $request->quantity,
        ]);

        return redirect()->route('inventory.index')->with('success', 'Inventory added successfully.');
    }

    public function edit(Inventory $inventory)
    {
        $suppliers = Supplier::all();
        $products = Product::with('category')->get();
        return view('inventory.edit', compact('inventory', 'suppliers', 'products'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'supplier_id'     => 'required|exists:suppliers,id',
            'product_barcode' => 'required|exists:products,barcode',
            'cost_price'      => 'required|numeric|min:0',
            'selling_price'   => 'required|numeric|min:0',
            'quantity'        => 'required|integer|min:1',
            'expiry_date'     => 'nullable|date',
        ]);

        $product = Product::with('category')->where('barcode', $request->product_barcode)->first();

        $inventory->update([
            'supplier_id'     => $request->supplier_id,
            'barcode'         => $product->barcode,
            'product_barcode' => $product->barcode,
            'category_id'     => $product->category_id,
            'description'     => $product->description,
            'expiry_date'     => $request->expiry_date,
            'cost_price'      => $request->cost_price,
            'selling_price'   => $request->selling_price,
            'quantity'        => $request->quantity,
        ]);

        return redirect()->route('inventory.index')->with('success', 'Inventory updated successfully.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventory.index')->with('success', 'Inventory deleted successfully.');
    }
}