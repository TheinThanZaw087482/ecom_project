<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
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

        return view('orders.index', [
            'orders' => $orders,
            'filters' => [
                'status' => $status,
                'payment' => $payment,
                'q' => $search,
            ],
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'items.product']);

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'order_status' => ['required', 'in:pending,processing,completed,cancelled'],
            'payment_status' => ['required', 'in:paid,unpaid,refunded'],
        ]);

        $order->update($data);

        return redirect()->route('orders.show', $order)->with('success', 'Order updated.');
    }
}
