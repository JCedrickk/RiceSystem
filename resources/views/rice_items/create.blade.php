@extends('layouts.master')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Add New Rice Product</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('rice-items.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">Rice Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g., Sinandomeng" required>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Price per KG (₱)</label>
                    <input type="number" step="0.01" name="price_per_kg" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Initial Stock (KG)</label>
                    <input type="number" name="stock_quantity" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Optional details..."></textarea>
            </div>

            <div class="d-flex justify-content-between pt-3">
                <a href="{{ route('rice-items.index') }}" class="btn btn-outline-secondary">Back to List</a>
                <button type="submit" class="btn btn-success px-4">Save Product</button>
            </div>
        </form>
    </div>
</div>
@endsection