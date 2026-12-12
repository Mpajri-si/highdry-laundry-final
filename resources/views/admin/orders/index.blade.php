@extends('layouts.admin')
@section('title', 'Kelola Pesanan')

@section('content')
<h3 class="mb-3">Kelola Pesanan</h3>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (array_merge(\App\Models\Order::STATUSES, ['Dibatalkan', 'Ditolak']) as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
    <div class="col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari no. pesanan / pelanggan"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Cari</button></div>
</form>

<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr><th>No.</th><th>Pelanggan</th><th>Layanan</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($orders as $o)
            <tr>
                <td><a href="{{ route('admin.orders.show', $o) }}">{{ $o->order_number }}</a></td>
                <td>{{ $o->customer->name }}</td>
                <td>{{ $o->items->pluck('service.name')->join(', ') }}</td>
                <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                <td><x-status-badge :status="$o->status" /></td>
                <td class="d-flex gap-2">
                    @if ($o->status === 'Menunggu Verifikasi')
                        <form method="POST" action="{{ route('admin.orders.verify', $o) }}">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-success">Verifikasi</button></form>
                        <form method="POST" action="{{ route('admin.orders.reject', $o) }}" onsubmit="return confirm('Tolak pesanan ini?')">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-danger">Tolak</button></form>
                    @elseif (in_array($o->status, ['Diproses', 'Dicuci', 'Disetrika']))
                        <form method="POST" action="{{ route('admin.orders.status', $o) }}" class="d-flex gap-1">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select form-select-sm">
                                @foreach (['Diproses', 'Dicuci', 'Disetrika', 'Selesai'] as $st)
                                    <option value="{{ $st }}" @selected($o->status === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                    @else
                        <a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Pesanan tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection