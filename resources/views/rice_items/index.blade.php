@extends('layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Rice Inventory Menu</h2>
    <a href="{{ route('rice-items.create') }}" class="btn btn-primary">Add New Rice</a>
</div>

<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Price / KG</th>
            <th>Stock (KG)</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>₱{{ number_format($item->price_per_kg, 2) }}</td>
            <td>{{ $item->stock_quantity }}</td>
            <td>{{ $item->description }}</td>
            <td>
                <a href="{{ route('rice-items.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('rice-items.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this item?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection