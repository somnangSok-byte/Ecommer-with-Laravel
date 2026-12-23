<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product, User};

class DashboardController extends Controller
{
    public function index()
    {
        // ចំណូល 7 ថ្ងៃចុងក្រោយ (កម្មង់ដែលមិនបានបោះបង់)
        $raw = Order::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as d, SUM(total) as t')
            ->groupBy('d')
            ->pluck('t', 'd');

        $chart = collect(range(6, 0))->map(function ($i) use ($raw) {
            $date = now()->subDays($i);
            return [
                'label' => $date->format('d/m'),
                'value' => (float) ($raw[$date->toDateString()] ?? 0),
            ];
        });

        return view('admin.dashboard', [
            'ordersCount'    => Order::count(),
            'pendingCount'   => Order::where('status', 'pending')->count(),
            'productsCount'  => Product::count(),
            'customersCount' => User::where('role', 'customer')->count(),
            'revenue'        => Order::where('status', 'completed')->sum('total'),
            'byStatus'       => Order::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status'),
            'chart'          => $chart,
            'maxValue'       => max($chart->max('value'), 1),
            'lowStock'       => Product::where('stock', '<=', 5)->orderBy('stock')->take(5)->get(),
            'latestOrders'   => Order::with('user')->latest()->take(5)->get(),
        ]);
    }
}