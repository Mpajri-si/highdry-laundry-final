@extends('layouts.app')
@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
@php
    $done = $order->histories->keyBy('status');
    $cancelled = in_array($order->status, ['Dibatalkan', 'Ditolak']);
@endphp

<h3 class="mb-3">Detail Pesanan {{ $order->order_number }} <x-status-badge :status="$order->status" /></h3>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <h5>Informasi Pesanan</h5>
            <dl class="row mb-0 small">
                <dt class="col-4 text-muted fw-normal">Tanggal</dt><dd class="col-8">{{ $order->created_at->format('d/m/Y H:i') }}</dd>
                <dt class="col-4 text-muted fw-normal">Metode</dt><dd class="col-8">{{ $order->delivery_method === 'dijemput' ? 'Dijemput kurir' : 'Antar sendiri' }}</dd>
                @if ($order->pickup_address)
                    <dt class="col-4 text-muted fw-normal">Alamat</dt><dd class="col-8">{{ $order->pickup_address }}</dd>
                @endif
                <dt class="col-4 text-muted fw-normal">Catatan</dt><dd class="col-8">{{ $order->notes ?: '-' }}</dd>
            </dl>
            @if ($order->photos->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 mt-3">
                    @foreach ($order->photos as $photo)
                        <a href="{{ asset('storage/' . $photo->path) }}" target="_blank">
                            <img src="{{ asset('storage/' . $photo->path) }}" class="rounded border" style="height:70px">
                        </a>
                    @endforeach
                </div>
            @endif
        </div></div>

        <div class="card border-0 shadow-sm"><div class="card-body">
            <h5>Rincian Pembayaran</h5>
            @foreach ($order->items as $item)
                <div class="d-flex justify-content-between small">
                    <span>{{ $item->service->name }} ({{ $item->quantity + 0 }} {{ $item->service->unit }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }})</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
            @if ($order->discount > 0)
                <div class="d-flex justify-content-between small text-success">
                    <span>Diskon {{ $order->promo?->code }}</span>
                    <span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                </div>
            @endif
            <hr>
            <div class="d-flex justify-content-between fw-bold">
                <span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
            <span class="badge text-bg-{{ $order->payment?->status === 'lunas' ? 'success' : 'warning' }} mt-2">
                Status bayar: {{ $order->payment?->status === 'lunas' ? 'Lunas' : 'Belum lunas' }}
            </span>
        </div></div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h5 class="mb-3">Pelacakan Status</h5>
            <ul class="list-unstyled mb-4">
                @foreach (\App\Models\Order::STATUSES as $st)
                    @php $h = $done->get($st); @endphp
                    <li class="d-flex align-items-start mb-3">
                        <span class="me-3 mt-1 rounded-circle d-inline-block {{ $h ? 'bg-primary' : 'border border-secondary' }}"
                              style="width:16px;height:16px"></span>
                        <div>
                            <div class="{{ $h ? 'fw-semibold' : 'text-muted' }}">{{ $st }}</div>
                            <div class="small text-muted">{{ $h ? \Carbon\Carbon::parse($h->changed_at)->format('d/m/Y H:i') : '-' }}</div>
                        </div>
                    </li>
                @endforeach
                @if ($cancelled)
                    <li class="text-danger fw-semibold">Pesanan {{ strtolower($order->status) }}</li>
                @endif
            </ul>

            <div class="d-flex flex-wrap gap-2">
                @if ($order->status === 'Selesai')
                    <a href="{{ route('orders.receipt', $order) }}" class="btn btn-primary">Download Nota</a>
                @endif
                @if ($order->status === 'Menunggu Verifikasi')
                    <form method="POST" action="{{ route('orders.cancel', $order) }}"
                          onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf @method('PATCH')
                        <button class="btn btn-outline-danger">Batalkan Pesanan</button>
                    </form>
                @endif
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div></div>
    </div>
</div>
@endsection