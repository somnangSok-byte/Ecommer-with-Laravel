<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $this->filtered($request)->paginate(15)->withQueryString();

        return view('admin.orders.index', [
            'orders'   => $orders,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        if (! $order->changeStatus($data['status'])) {
            return back()->with('error', 'មិនអាចប្តូរស្ថានភាពនេះបានទេ');
        }

        return back()->with('success', 'បានប្តូរស្ថានភាពកម្មង់');
    }

    public function invoice(Order $order)
    {
        $order->load('items.product', 'user');

        return view('admin.orders.invoice', compact('order'));
    }

    public function export(Request $request)
    {
        $orders = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM ឲ្យ Excel អានអក្សរខ្មែរបាន

            fputcsv($out, ['ID', 'Customer', 'Phone', 'Address', 'Total', 'Status', 'Date']);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->id, $o->customer_name, $o->phone, $o->address,
                    $o->total, $o->status, $o->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        }, 'orders-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv']);
    }

    private function filtered(Request $request)
    {
        return Order::with('user')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $term) => $q->where(function ($w) use ($term) {
                $term = ltrim($term, '#');
                $w->where('customer_name', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%");
                if (ctype_digit($term)) {
                    $w->orWhere('id', $term);
                }
            }))
            ->when($request->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest();
    }
}