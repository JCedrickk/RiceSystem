@extends('layouts.master')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0 text-dark">Payment Transactions</h4>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Rice Item</th>
                    <th>Total Due</th>
                    <th>Payment Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>#{{ $payment->order_id }}</td>
                    <td>{{ $payment->order->riceItem->name ?? 'N/A' }}</td>
                    <td>₱{{ number_format($payment->order->total_cost, 2) }}</td>
                    <td>
                        <span class="badge {{ $payment->payment_status == 'Paid' ? 'bg-success' : 'bg-danger' }}">
                            {{ $payment->payment_status }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($payment->payment_status == 'Unpaid')
                            <form action="{{ route('payments.process', $payment->order_id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="payment_method" value="Cash">
                                <button type="submit" class="btn btn-success btn-sm">Process Cash Payment</button>
                            </form>
                        @else
                            <button class="btn btn-secondary btn-sm" disabled>Paid</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No payment records found. Process an order first!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection