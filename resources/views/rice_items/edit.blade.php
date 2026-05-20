@extends('layouts.master')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Edit Rice Product: {{ $riceItem->name }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('rice-items.update', $riceItem->id) }}" method="POST">
            @csrf
            @method('PUT') <!-- This tells Laravel to treat this as an Update request -->
            
            <div class="mb-3">
                <label class="form-label fw-bold">Rice Name</label>
                <input type="text" name="name" class="form-control" value="{{ $riceItem->name }}" required>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Price per KG (₱)</label>
                    <input type="number" step="0.01" name="price_per_kg" class="form-control" value="{{ $riceItem->price_per_kg }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Stock Quantity (KG)</label>
                    <input type="number" name="stock_quantity" class="form-control" value="{{ $riceItem->stock_quantity }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ $riceItem->description }}</textarea>
            </div>

            <div class="d-flex justify-content-between pt-3">
                <a href="{{ route('rice-items.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Update Product</button>
            </div>
        </form>
    </div>
</div>
@endsection