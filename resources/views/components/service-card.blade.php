@props(['service'])
<div class="card card-service h-100 shadow-sm border-0">
    @if ($service->image)
        <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top" alt="{{ $service->name }}">
    @else
        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height:160px">Tanpa gambar</div>
    @endif
    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $service->name }}</h5>
        <p class="text-primary fw-semibold mb-1">Rp {{ number_format($service->price, 0, ',', '.') }} / {{ $service->unit }}</p>
        <p class="small text-muted mb-2">Estimasi selesai: {{ $service->estimated_days }} hari</p>
        <p class="small flex-grow-1">{{ \Illuminate\Support\Str::limit($service->description, 80) }}</p>
        @if ($service->is_active)
            <a href="{{ route('services.choose', $service) }}" class="btn btn-primary w-100">Pilih Layanan</a>
        @else
            <button class="btn btn-secondary w-100" disabled>Layanan tidak tersedia</button>
        @endif
    </div>
</div>
