@extends('layouts.master')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Order History</h4>
        <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">Create New Order</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Rice Item</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->riceItem->name }}</td>
                    <td>{{ $order->quantity_kg }} KG</td>
                    <td>₱{{ number_format($order->total_cost, 2) }}</td>
                    <td>
                        <span class="badge {{ $order->status == 'Completed' ? 'bg-success' : 'bg-warning' }}">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No orders found. Click "Create New Order" to start selling!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection