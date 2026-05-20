<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RiceItem;
use App\Models\Payment;

class ReportController extends Controller
{
    public function index() {
        $totalSales = Payment::where('payment_status', 'Paid')->sum('amount_paid');
        $totalOrders = Order::count();
        $totalStock = RiceItem::sum('stock_quantity');
        
        // Fetch items processing stats
        $popularRice = Order::selectRaw('rice_item_id, sum(quantity_kg) as total_sold')
            ->groupBy('rice_item_id')
            ->with('riceItem')
            ->orderByDesc('total_sold')
            ->get();

        return view('reports.index', compact('totalSales', 'totalOrders', 'totalStock', 'popularRice'));
    }
}
