<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
{
    // Load payments with the related order and rice item data
    $payments = \App\Models\Payment::with('order.riceItem')->latest()->get();
    return view('payments.index', compact('payments'));
}

public function process(Request $request, $orderId)
{
    $order = \App\Models\Order::findOrFail($orderId);
    $payment = $order->payment;

    // Update payment record
    $payment->update([
        'amount_paid' => $order->total_cost,
        'payment_status' => 'Paid',
        'payment_method' => $request->payment_method ?? 'Cash'
    ]);

    // Mark order as completed
    $order->update(['status' => 'Completed']);

    return redirect()->route('payments.index')->with('success', 'Payment successful and order completed!');
}
}
