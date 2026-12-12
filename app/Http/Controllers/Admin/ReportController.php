<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to   = $request->input('to', today()->toDateString());

        $orders = Order::with('customer', 'items.service', 'payment')
            ->whereNotIn('status', ['Dibatalkan', 'Ditolak'])
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->latest()->get();

        $summary = [
            'count'   => $orders->count(),
            'revenue' => $orders->sum('total'),
            'average' => $orders->count() ? $orders->avg('total') : 0,
        ];

        return view('admin.reports.index', compact('orders', 'summary', 'from', 'to'));
    }
}