@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Order #{{ $order->id }}</h4>
        <div class="text-muted">Placed on {{ $order->created_at->format('M d, Y') }}</div>
    </div>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card p-4">
            <h5 class="mb-3">Customer</h5>
            <div class="fw-semibold">{{ $order->customer?->name }}</div>
            <div class="text-muted">{{ $order->customer?->email }}</div>
            <div class="text-muted">{{ $order->customer?->phone }}</div>
            <div class="text-muted">{{ $order->customer?->address }}</div>
        </div>
        <div class="card p-4 mt-3">
            <h5 class="mb-3">Update Status</h5>
            <form method="post" action="{{ route('orders.updateStatus', $order) }}">
                @csrf
                @method('patch')
                <div class="mb-3">
                    <label class="form-label">Order Status</label>
                    <select class="form-select" name="order_status">
                        @foreach (['pending','processing','completed','cancelled'] as $status)
                            <option value="{{ $status }}" @selected($order->order_status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Payment Status</label>
                    <select class="form-select" name="payment_status">
                        @foreach (['paid','unpaid','refunded'] as $payment)
                            <option value="{{ $payment }}" @selected($order->payment_status === $payment)>{{ ucfirst($payment) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-accent" type="submit">Update</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card p-4">
            <h5 class="mb-3">Order Items</h5>
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product?->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->unit_price, 2) }}</td>
                            <td>${{ number_format($item->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-end fw-semibold">Total: ${{ number_format($order->total_price, 2) }}</div>
        </div>
    </div>
</div>
@endsection
