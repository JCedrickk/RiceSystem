@extends('layouts.master')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">New Order Transaction</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">Select Rice Item</label>
                <select name="rice_item_id" id="rice_id" class="form-select" required>
                    <option value="" disabled selected>Choose rice type...</option>
                    @foreach($riceItems as $item)
                        <option value="{{ $item->id }}" data-price="{{ $item->price_per_kg }}">
                            {{ $item->name }} - ₱{{ $item->price_per_kg }}/KG (Stock: {{ $item->stock_quantity }}KG)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Quantity (in KG)</label>
                <input type="number" name="quantity_kg" id="qty" class="form-control" min="1" required>
            </div>

            <div class="alert alert-secondary d-flex justify-content-between align-items-center">
                <span class="h5 mb-0">Total Amount:</span>
                <span class="h3 mb-0 text-primary">₱<span id="total">0.00</span></span>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success px-5">Confirm Order</button>
            </div>
        </form>
    </div>
</div>

<script>
    const riceSelect = document.getElementById('rice_id');
    const qtyInput = document.getElementById('qty');
    const totalDisplay = document.getElementById('total');

    function updatePrice() {
        const selected = riceSelect.options[riceSelect.selectedIndex];
        const price = selected ? selected.getAttribute('data-price') : 0;
        const qty = qtyInput.value || 0;
        const total = price * qty;
        totalDisplay.innerText = total.toLocaleString(undefined, {minimumFractionDigits: 2});
    }

    riceSelect.addEventListener('change', updatePrice);
    qtyInput.addEventListener('input', updatePrice);
</script>
@endsection