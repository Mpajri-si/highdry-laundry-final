@extends('layouts.admin')
@section('title', 'Pesanan ' . $order->order_number)

@section('content')
<h3 class="mb-3">Pesanan {{ $order->order_number }} <x-status-badge :status="$order->status" /></h3>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <h6>Pelanggan</h6>
            <p class="mb-0">{{ $order->customer->name }}<br>
               <span class="text-muted small">{{ $order->customer->phone }} &middot; {{ $order->customer->email }}</span></p>
            @if ($order->pickup_address)<p class="small mt-2 mb-0">Penjemputan: {{ $order->pickup_address }}</p>@endif
            <p class="small mt-2 mb-0">Catatan: {{ $order->notes ?: '-' }}</p>
        </div></div>
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6>Rincian</h6>
            @foreach ($order->items as $i)
                <div class="d-flex justify-content-between small">
                    <span>{{ $i->service->name }} ({{ $i->quantity + 0 }} {{ $i->service->unit }})</span>
                    <span>Rp {{ number_format($i->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <hr class="my-2">
            <div class="d-flex justify-content-between fw-bold"><span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
            @if ($order->photos->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 mt-3">
                    @foreach ($order->photos as $p)
                        <a href="{{ asset('storage/' . $p->path) }}" target="_blank"><img src="{{ asset('storage/' . $p->path) }}" style="height:70px" class="rounded border"></a>
                    @endforeach
                </div>
            @endif
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6>Riwayat Status</h6>
            <ul class="list-group list-group-flush">
                @foreach ($order->histories as $h)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $h->status }} @if ($h->admin)<small class="text-muted">oleh {{ $h->admin->name }}</small>@endif</span>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($h->changed_at)->format('d/m/Y H:i') }}</small>
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary mt-3">Kembali</a>
        </div></div>
    </div>
</div>
@endsection