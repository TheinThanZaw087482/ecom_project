@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted">Total Revenue</div>
            <div class="h4 mt-2">${{ number_format($totalRevenue, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted">Total Orders</div>
            <div class="h4 mt-2">{{ $totalOrders }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted">Total Customers</div>
            <div class="h4 mt-2">{{ $totalCustomers }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted">Total Products</div>
            <div class="h4 mt-2">{{ $totalProducts }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card chart-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="h5 mb-0">Monthly Sales Revenue</div>
                <span class="badge badge-soft">Last 12 months</span>
            </div>
            <canvas id="revenueChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card chart-card p-4">
            <div class="h5 mb-3">Orders Per Month</div>
            <canvas id="ordersChart" height="220"></canvas>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card chart-card p-4">
            <div class="h5 mb-3">Top Selling Products</div>
            <canvas id="topProductsChart" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4">
            <div class="h5 mb-3">Recent Orders</div>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->customer?->name }}</td>
                            <td>${{ number_format($order->total_price, 2) }}</td>
                            <td><span class="pill {{ $order->order_status === 'completed' ? 'success' : ($order->order_status === 'processing' ? 'warning' : 'danger') }}">{{ ucfirst($order->order_status) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card p-4">
            <div class="h5 mb-3">Low Stock Products</div>
            <ul class="list-group list-group-flush">
                @foreach ($lowStockProducts as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $product->name }}</span>
                        <span class="pill warning">{{ $product->stock }} left</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-4">
            <div class="h5 mb-3">Latest Customers</div>
            <ul class="list-group list-group-flush">
                @foreach ($latestCustomers as $customer)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $customer->name }}</span>
                        <span class="text-muted small">{{ $customer->created_at->format('M d, Y') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-4">
            <div class="h5 mb-3">Quick Insights</div>
            <p class="text-muted">Monitor product health and customer growth from this overview.</p>
            <ul class="list-unstyled">
                <li class="mb-2">Avg order value: <strong>${{ $totalOrders ? number_format($totalRevenue / $totalOrders, 2) : '0.00' }}</strong></li>
                <li class="mb-2">Top category products: <strong>{{ $topProducts->first()?->product?->category?->name ?? 'N/A' }}</strong></li>
                <li class="mb-2">Low stock alerts: <strong>{{ $lowStockProducts->count() }}</strong></li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const revenueCtx = document.getElementById('revenueChart');
    const ordersCtx = document.getElementById('ordersChart');
    const topCtx = document.getElementById('topProductsChart');

    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: @json($monthLabels),
            datasets: [{
                label: 'Revenue',
                data: @json($monthlyRevenue),
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.2)',
                tension: 0.3,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    new Chart(ordersCtx, {
        type: 'bar',
        data: {
            labels: @json($monthLabels),
            datasets: [{
                label: 'Orders',
                data: @json($monthlyOrders),
                backgroundColor: '#10b981'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    new Chart(topCtx, {
        type: 'doughnut',
        data: {
            labels: @json($topProducts->pluck('product.name')),
            datasets: [{
                data: @json($topProducts->pluck('qty')),
                backgroundColor: ['#f59e0b', '#10b981', '#f97316', '#0ea5e9', '#e11d48']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endpush
