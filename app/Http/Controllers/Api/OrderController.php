<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('customer')->orderByDesc('created_at');

        $status = $request->string('status')->trim()->toString();
        if ($status !== '') {
            $query->where('order_status', $status);
        }

        $payment = $request->string('payment')->trim()->toString();
        if ($payment !== '') {
            $query->where('payment_status', $payment);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        $search = $request->string('q')->trim()->toString();
        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('id', $search)
                    ->orWhereHas('customer', function ($customer) use ($search) {
                        $customer->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        return OrderResource::collection($orders);
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'items.product']);

        return new OrderResource($order);
    }
}
