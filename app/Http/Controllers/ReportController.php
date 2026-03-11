<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $ordersQuery = Order::with('customer')
            ->when($filters['start_date'], fn ($q) => $q->whereDate('created_at', '>=', $filters['start_date']))
            ->when($filters['end_date'], fn ($q) => $q->whereDate('created_at', '<=', $filters['end_date']))
            ->when($filters['order_status'], fn ($q) => $q->where('order_status', $filters['order_status']));

        $orders = $ordersQuery->get();

        $orderIds = $orders->pluck('id');
        $itemsQuery = OrderItem::with('product.category')
            ->whereIn('order_id', $orderIds)
            ->when($filters['category_id'], function ($q) use ($filters) {
                $q->whereHas('product', function ($p) use ($filters) {
                    $p->where('category_id', $filters['category_id']);
                });
            });

        $items = $itemsQuery->get();

        $salesTotal = $orders->sum('total_price');
        $orderCount = $orders->count();

        $labels = $orders->groupBy(function ($order) {
            return $order->created_at->format('Y-m');
        })->keys()->sort()->values();

        $salesByMonth = $labels->map(function ($ym) use ($orders) {
            return (float) $orders->where('created_at', '>=', Carbon::createFromFormat('Y-m', $ym)->startOfMonth())
                ->where('created_at', '<=', Carbon::createFromFormat('Y-m', $ym)->endOfMonth())
                ->sum('total_price');
        });

        $ordersByMonth = $labels->map(function ($ym) use ($orders) {
            return $orders->filter(function ($order) use ($ym) {
                return $order->created_at->format('Y-m') === $ym;
            })->count();
        });

        $topProducts = $items->groupBy('product_id')->map(function ($group) {
            return [
                'product' => optional($group->first()->product)->name ?? 'Unknown',
                'qty' => $group->sum('quantity'),
            ];
        })->sortByDesc('qty')->take(5)->values();

        return view('reports.index', [
            'categories' => Category::orderBy('name')->get(),
            'filters' => $filters,
            'salesTotal' => $salesTotal,
            'orderCount' => $orderCount,
            'labels' => $labels->map(fn ($ym) => Carbon::createFromFormat('Y-m', $ym)->format('M Y')),
            'salesByMonth' => $salesByMonth,
            'ordersByMonth' => $ordersByMonth,
            'topProducts' => $topProducts,
        ]);
    }

    public function exportCsv(Request $request)
    {
        $filters = $this->filters($request);

        $ordersQuery = Order::with('customer')
            ->when($filters['start_date'], fn ($q) => $q->whereDate('created_at', '>=', $filters['start_date']))
            ->when($filters['end_date'], fn ($q) => $q->whereDate('created_at', '<=', $filters['end_date']))
            ->when($filters['order_status'], fn ($q) => $q->where('order_status', $filters['order_status']));

        $orders = $ordersQuery->get();

        $rows = [
            ['Order ID', 'Customer', 'Email', 'Total', 'Payment Status', 'Order Status', 'Date'],
        ];

        foreach ($orders as $order) {
            $rows[] = [
                $order->id,
                $order->customer?->name,
                $order->customer?->email,
                $order->total_price,
                $order->payment_status,
                $order->order_status,
                $order->created_at->format('Y-m-d'),
            ];
        }

        $output = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        $filename = 'report_' . now()->format('Ymd_His') . '.csv';

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function filters(Request $request): array
    {
        return [
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'category_id' => $request->input('category_id'),
            'order_status' => $request->input('order_status'),
        ];
    }
}
