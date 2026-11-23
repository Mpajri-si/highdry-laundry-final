<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Default: awal bulan ini sampai hari ini jika filter belum diisi
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to   = $request->input('to', now()->toDateString());

        $query = Order::with('customer')
            ->where('status', 'Selesai')
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59']);

        $orders            = (clone $query)->latest()->get();
        $totalTransactions = $orders->count();
        $totalRevenue      = $orders->sum('total');
        $averageRevenue    = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        // Fitur Unduh PDF (jika tombol ?export=pdf diklik)
        if ($request->export === 'pdf') {
            return Pdf::loadView('admin.reports.pdf', compact(
                'orders', 'from', 'to', 'totalTransactions', 'totalRevenue', 'averageRevenue'
            ))->download("laporan-{$from}-sd-{$to}.pdf");
        }

        return view('admin.reports.index', compact(
            'orders', 'from', 'to', 'totalTransactions', 'totalRevenue', 'averageRevenue'
        ));
    }
}
