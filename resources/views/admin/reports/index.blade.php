@extends('layouts.admin')
@section('title', 'Laporan Transaksi')

@section('content')
<h3 class="mb-3">Laporan Transaksi</h3>

<form method="GET" class="row g-2 mb-3 align-items-end">
    <div class="col-md-3"><label class="form-label small">Dari</label><input type="date" name="from" value="{{ $from }}" class="form-control"></div>
    <div class="col-md-3"><label class="form-label small">Sampai</label><input type="date" name="to" value="{{ $to }}" class="form-control"></div>
    <div class="col-md-6 d-flex gap-2">
        <button class="btn btn-primary">Tampilkan</button>
        <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Cetak</button>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Total transaksi</div><div class="fs-4 fw-bold">{{ $summary['count'] }}</div></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Total pendapatan</div><div class="fs-4 fw-bold">Rp {{ number_format($summary['revenue'], 0, ',', '.') }}</div></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Rata-rata / pesanan</div><div class="fs-4 fw-bold">Rp {{ number_format($summary['average'], 0, ',', '.') }}</div></div></div></div>
</div>

<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Tanggal</th><th>No.</th><th>Pelanggan</th><th>Layanan</th><th class="text-end">Total</th><th>Pembayaran</th></tr></thead>
        <tbody>
        @forelse ($orders as $o)
            <tr>
                <td>{{ $o->created_at->format('d/m/Y') }}</td>
                <td>{{ $o->order_number }}</td>
                <td>{{ $o->customer->name }}</td>
                <td>{{ $o->items->pluck('service.name')->join(', ') }}</td>
                <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                <td><span class="badge text-bg-{{ $o->payment?->status === 'lunas' ? 'success' : 'warning' }}">{{ $o->payment?->status === 'lunas' ? 'Lunas' : 'Belum' }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection