<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale; // Siguraduhing may Sale model ka
use Carbon\Carbon;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        // Default: ngayong araw lang ang ipapakita
        $date = $request->get('date', Carbon::today()->toDateString());

        // Kunin ang sales para sa piniling petsa
        $sales = Sale::with(['user']) // Para makita kung sinong cashier ang nagbenta
                    ->whereDate('created_at', $date)
                    ->latest()
                    ->get();

        // Computations para sa Summary Cards
        $totalGross = $sales->sum('gross_amount');
        $totalDiscount = $sales->sum('discount_amount');
        $totalNet = $sales->sum('net_amount');

        return view('inventory.sales.report', compact('sales', 'date', 'totalGross', 'totalDiscount', 'totalNet'));
    }
}