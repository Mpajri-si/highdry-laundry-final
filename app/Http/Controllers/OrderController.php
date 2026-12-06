<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Promo;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = auth()->user()->orders()
            ->with('items.service')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->q, fn ($q, $v) => $q->where('order_number', 'like', "%{$v}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $services = Service::active()->orderBy('name')->get();
        $selected = old('service_id', session('selected_service', $request->service_id));

        return view('customer.orders.create', compact('services', 'selected'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => 'required|exists:services,id',
            'quantity' => 'required|numeric|min:0.5|max:100',
            'delivery_method' => 'required|in:antar_sendiri,dijemput',
            'pickup_address' => 'required_if:delivery_method,dijemput|nullable|string',
            'promo_code' => 'nullable|string',
            'notes' => 'nullable|string|max:500',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $service = Service::active()->findOrFail($data['service_id']);
        $subtotal = $service->price * $data['quantity'];

        $promo = null;
        $discount = 0;
        if (! empty($data['promo_code'])) {
            $promo = Promo::where('code', $data['promo_code'])->first();
            if (! $promo || ! $promo->isValid()) {
                return back()->withInput()->withErrors([
                    'promo_code' => 'Kode promo tidak valid atau kedaluwarsa.',
                ]);
            }
            $discount = $promo->discountFor($subtotal);
        }

        $total = $subtotal - $discount;

        $order = DB::transaction(function () use ($request, $data, $service, $promo, $discount, $total, $subtotal) {
            $order = Order::create([
                'order_number' => 'HD-' . now()->format('ymd') . '-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT),
                'customer_id' => auth()->id(),
                'promo_id' => $promo?->id,
                'delivery_method' => $data['delivery_method'],
                'pickup_address' => $data['pickup_address'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => 'Menunggu Verifikasi',
                'discount' => $discount,
                'total' => $total,
            ]);

            $order->items()->create([
                'service_id' => $service->id,
                'quantity' => $data['quantity'],
                'unit_price' => $service->price,
                'subtotal' => $subtotal,
            ]);

            $order->payment()->create([
                'receipt_number' => 'NT-' . $order->order_number,
                'status' => 'belum_lunas',
                'amount' => $total,
            ]);

            $order->histories()->create([
                'status' => 'Menunggu Verifikasi',
            ]);

            foreach ($request->file('photos', []) as $photo) {
                $order->photos()->create([
                    'path' => $photo->store('orders', 'public'),
                ]);
            }

            return $order;
        });

        session()->forget('selected_service');

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(Order $order)
    {
        abort_unless($order->customer_id === auth()->id(), 403);
        $order->load('items.service', 'payment', 'histories', 'photos', 'promo');

        return view('customer.orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        abort_unless($order->customer_id === auth()->id(), 403);

        if ($order->status !== 'Menunggu Verifikasi') {
            return back()->with('error', 'Pesanan sudah diverifikasi dan tidak bisa dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'Dibatalkan']);
            $order->histories()->create(['status' => 'Dibatalkan']);
        });

        return redirect()->route('orders.index')->with('success', 'Pesanan dibatalkan.');
    }

    public function receipt(Order $order)
    {
        abort_unless($order->customer_id === auth()->id(), 403);
        $order->load('items.service', 'payment', 'customer');

        // Opsi A (butuh composer require barryvdh/laravel-dompdf):
        // return \Barryvdh\DomPDF\Facade\Pdf::loadView('customer.orders.receipt', compact('order'))
        //     ->download($order->order_number . '.pdf');

        // Opsi B (tanpa package): tampilkan halaman nota lalu cetak/simpan PDF dari browser
        return view('customer.orders.receipt', compact('order'));
    }

    public function checkPromo(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $promo = Promo::where('code', $request->code)->first();
        if (! $promo || ! $promo->isValid()) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode promo tidak valid atau kedaluwarsa.',
            ], 422);
        }

        return response()->json([
            'valid' => true,
            'discount' => $promo->discountFor((float) $request->subtotal),
            'message' => 'Promo "' . $promo->name . '" diterapkan.',
        ]);
    }
}