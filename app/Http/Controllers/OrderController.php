<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RiceItem;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() {
        $orders = Order::with('riceItem')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create() {
        $riceItems = RiceItem::where('stock_quantity', '>', 0)->get();
        return view('orders.create', compact('riceItems'));
    }

    public function store(Request $request) {
        $request->validate([
            'rice_item_id' => 'required|exists:rice_items,id',
            'quantity_kg' => 'required|integer|min:1',
        ]);

        $riceItem = RiceItem::findOrFail($request->rice_item_id);

        if ($riceItem->stock_quantity < $request->quantity_kg) {
            return back()->withErrors(['quantity_kg' => 'Not enough stock available!']);
        }

        // Calculate total cost
        $totalCost = $riceItem->price_per_kg * $request->quantity_kg;

        // Create Order
        $order = Order::create([
            'rice_item_id' => $riceItem->id,
            'quantity_kg' => $request->quantity_kg,
            'total_cost' => $totalCost,
            'status' => 'Pending'
        ]);

        // Auto-create associated Unpaid Payment record
        Payment::create([
            'order_id' => $order->id,
            'amount_paid' => 0,
            'payment_status' => 'Unpaid'
        ]);

        // Deduct inventory stock
        $riceItem->decrement('stock_quantity', $request->quantity_kg);

        return redirect()->route('orders.index')->with('success', 'Order created successfully!');
    }
}
