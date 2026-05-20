@extends('layouts.master')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-secondary">Sales & Inventory Report</h2>
    
    <div class="row text-center mb-5">
        <!-- Revenue Card -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <h6>Total Revenue</h6>
                    <h2 class="display-6">₱{{ number_format($totalSales, 2) }}</h2>
                </div>
            </div>
        </div>
        <!-- Orders Card -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h6>Total Orders</h6>
                    <h2 class="display-6">{{ $totalOrders }}</h2>
                </div>
            </div>
        </div>
        <!-- Inventory Card -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <h6>Stock on Hand</h6>
                    <h2 class="display-6">{{ $totalStock }} KG</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Product Sales Performance</h5>
        </div>
        <div class="card-body">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Rice Variety</th>
                        <th>KG Sold</th>
                        <th>Revenue Contribution</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($popularRice as $stat)
                    <tr>
                        <td class="fw-bold">{{ $stat->riceItem->name ?? 'Unknown' }}</td>
                        <td>{{ $stat->total_sold }} KG</td>
                        <td class="text-success">₱{{ number_format($stat->total_sold * ($stat->riceItem->price_per_kg ?? 0), 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection