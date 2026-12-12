<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['customer', 'items.service', 'payment'])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->from, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($request->to, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->when($request->q, function ($q, $v) {
                $q->where(function ($w) use ($v) {
                    $w->where('order_number', 'like', "%{$v}%")
                        ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$v}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'items.service', 'payment', 'histories.admin', 'photos', 'promo']);

        return view('admin.orders.show', compact('order'));
    }

    public function verify(Order $order)
    {
        abort_unless($order->status === 'Menunggu Verifikasi', 422);
        $this->changeStatus($order, 'Diproses');

        return back()->with('success', 'Pesanan diverifikasi.');
    }

    public function reject(Order $order)
    {
        abort_unless($order->status === 'Menunggu Verifikasi', 422);
        $this->changeStatus($order, 'Ditolak');

        return back()->with('success', 'Pesanan ditolak.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:Diproses,Dicuci,Disetrika,Selesai']);
        $this->changeStatus($order, $request->status);

        if ($request->status === 'Selesai' && $order->payment) {
            $order->payment->update(['status' => 'lunas', 'paid_at' => now()]);
        }

        return back()->with('success', 'Status diperbarui.');
    }

    private function changeStatus(Order $order, string $status): void
    {
        DB::transaction(function () use ($order, $status) {
            $order->update(['status' => $status, 'admin_id' => Auth::id()]);
            $order->histories()->create(['status' => $status, 'admin_id' => Auth::id()]);
        });
    }
}