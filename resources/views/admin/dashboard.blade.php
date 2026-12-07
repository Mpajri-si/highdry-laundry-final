@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h3 class="mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    @foreach ([
        ['Pesanan hari ini', $stats['orders_today']],
        ['Menunggu verifikasi', $stats['waiting']],
        ['Dalam proses', $stats['in_progress']],
        ['Pendapatan hari ini', 'Rp ' . number_format($stats['revenue_today'], 0, ',', '.')],
    ] as [$label, $value])
        <div class="col-md-3">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">{{ $label }}</div>
                <div class="fs-4 fw-bold">{{ $value }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6>Pendapatan 7 Hari Terakhir</h6>
            <canvas id="revChart" height="120"></canvas>
        </div></div>
    </div>
    <div class="col-md-5">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6>Status Pesanan</h6>
            @foreach (array_merge(\App\Models\Order::STATUSES, ['Dibatalkan', 'Ditolak']) as $st)
                <div class="d-flex justify-content-between border-bottom py-1">
                    <x-status-badge :status="$st" />
                    <strong>{{ $statusCount[$st] ?? 0 }}</strong>
                </div>
            @endforeach
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm"><div class="card-body">
    <h6>Pesanan Perlu Diverifikasi</h6>
    <table class="table align-middle mb-0">
        <thead><tr><th>No.</th><th>Pelanggan</th><th>Layanan</th><th class="text-end">Total</th><th></th></tr></thead>
        <tbody>
        @forelse ($pending as $o)
            <tr>
                <td>{{ $o->order_number }}</td>
                <td>{{ $o->customer->name }}</td>
                <td>{{ $o->items->pluck('service.name')->join(', ') }}</td>
                <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                <td><a href="{{ route('admin.orders.show', $o) }}">Buka</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted text-center">Tidak ada pesanan menunggu.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
new Chart(document.getElementById('revChart'), {
    type: 'bar',
    data: { labels: @json($chartLabels), datasets: [{ label: 'Pendapatan (Rp)', data: @json($chartData), backgroundColor: '#0d6efd' }] },
    options: { plugins: { legend: { display: false } } }
});
</script>
@endpush