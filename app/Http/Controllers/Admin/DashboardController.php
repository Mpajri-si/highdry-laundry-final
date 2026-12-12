<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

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

    // Pendapatan 7 hari terakhir
    $raw = Order::where('status', 'Selesai')
        ->where('created_at', '>=', now()->subDays(6)->startOfDay())
        ->selectRaw('DATE(created_at) as d, SUM(total) as t')
        ->groupBy('d')->pluck('t', 'd');

    $chartLabels = []; $chartData = [];
    for ($i = 6; $i >= 0; $i--) {
        $day = now()->subDays($i);
        $chartLabels[] = $day->format('d/m');
        $chartData[]   = (float) ($raw[$day->toDateString()] ?? 0);
    }

    $statusCount = Order::select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c', 'status');
    $pending = Order::with('customer', 'items.service')
        ->where('status', 'Menunggu Verifikasi')->latest()->take(5)->get();

    return view('admin.dashboard', compact('stats', 'chartLabels', 'chartData', 'statusCount', 'pending'));
}
}
