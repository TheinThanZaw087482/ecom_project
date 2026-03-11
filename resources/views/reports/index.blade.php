@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Reports</h4>
        <div class="text-muted">Sales analytics & exports</div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('reports.export', request()->query()) }}">Export CSV</a>
</div>

<div class="card p-4 mb-4">
    <form class="row g-3" method="get">
        <div class="col-md-3">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ $filters['start_date'] }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" value="{{ $filters['end_date'] }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select">
                <option value="">All</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($filters['category_id'] == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Order Status</label>
            <select name="order_status" class="form-select">
                <option value="">All</option>
                @foreach (['pending','processing','completed','cancelled'] as $status)
                    <option value="{{ $status }}" @selected($filters['order_status'] === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <button class="btn btn-accent">Apply Filters</button>
        </div>
    </form>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card p-4">
            <div class="text-muted">Total Sales</div>
            <div class="h4">${{ number_format($salesTotal, 2) }}</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <div class="text-muted">Orders Count</div>
            <div class="h4">{{ $orderCount }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-4">
            <h5 class="mb-3">Sales Revenue</h5>
            <canvas id="salesChart" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4">
            <h5 class="mb-3">Orders</h5>
            <canvas id="ordersChart" height="220"></canvas>
        </div>
    </div>
</div>

<div class="card p-4 mt-4">
    <h5 class="mb-3">Top Selling Products</h5>
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($topProducts as $product)
                <tr>
                    <td>{{ $product['product'] }}</td>
                    <td>{{ $product['qty'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Sales',
                data: @json($salesByMonth),
                borderColor: '#f97316',
                backgroundColor: 'rgba(249, 115, 22, 0.2)',
                fill: true,
                tension: 0.3,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('ordersChart'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Orders',
                data: @json($ordersByMonth),
                backgroundColor: '#0ea5e9',
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });
</script>
@endpush
