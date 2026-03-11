@extends('layouts.app')

@section('title', 'Customer Profile')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">{{ $customer->name }}</h4>
        <div class="text-muted">Customer profile</div>
    </div>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card p-4">
            <h5 class="mb-3">Details</h5>
            <div class="mb-2"><strong>Email:</strong> {{ $customer->email }}</div>
            <div class="mb-2"><strong>Phone:</strong> {{ $customer->phone }}</div>
            <div class="mb-2"><strong>Address:</strong> {{ $customer->address }}</div>
            <div class="mb-2"><strong>Joined:</strong> {{ $customer->created_at->format('M d, Y') }}</div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card p-4">
            <h5 class="mb-3">Orders</h5>
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customer->orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>${{ number_format($order->total_price, 2) }}</td>
                            <td>{{ ucfirst($order->order_status) }}</td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
