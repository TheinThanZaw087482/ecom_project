@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Orders</h4>
        <div class="text-muted">Manage customer orders</div>
    </div>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-3">
        <input class="form-control" name="q" value="{{ $filters['q'] }}" placeholder="Search order or customer...">
    </div>
    <div class="col-md-2">
        <select class="form-select" name="status">
            <option value="">All Status</option>
            @foreach (['pending','processing','completed','cancelled'] as $status)
                <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select class="form-select" name="payment">
            <option value="">All Payments</option>
            @foreach (['paid','unpaid','refunded'] as $payment)
                <option value="{{ $payment }}" @selected($filters['payment'] === $payment)>{{ ucfirst($payment) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">Filter</button>
    </div>
</form>

<div class="card p-3">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Created</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->customer?->name }}</td>
                    <td>${{ number_format($order->total_price, 2) }}</td>
                    <td>{{ ucfirst($order->payment_status) }}</td>
                    <td><span class="pill {{ $order->order_status === 'completed' ? 'success' : ($order->order_status === 'processing' ? 'warning' : 'danger') }}">{{ ucfirst($order->order_status) }}</span></td>
                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $orders->links() }}
</div>
@endsection
