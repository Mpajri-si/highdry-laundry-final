<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Order::whereDate('created_at', today());

        $stats = [
            'orders_today'  => (clone $today)->count(),
            'waiting'       => Order::where('status', 'Menunggu Verifikasi')->count(),
            'in_progress'   => Order::whereIn('status', ['Diproses', 'Dicuci', 'Disetrika'])->count(),
            'revenue_today' => (clone $today)->where('status', 'Selesai')->sum('total'),
        ];

        $recentOrders = Order::with('customer')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
