@props(['service'])

<div class="col-md-4 mb-4">
    <div class="card h-100">
        @if($service->image)
            <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top" alt="{{ $service->name }}">
        @endif
        <div class="card-body">
            <span class="badge bg-info text-dark mb-2">{{ $service->type }}</span>
            <h5 class="card-title">{{ $service->name }}</h5>
            <p class="card-text text-muted small">{{ $service->description }}</p>
            <p class="fw-bold mb-1">Rp {{ number_format($service->price, 0, ',', '.') }} / {{ $service->unit }}</p>
            <small class="text-secondary">Estimasi: {{ $service->estimated_days }} hari</small>
        </div>
        <div class="card-footer bg-white border-top-0">
            <a href="{{ route('services.choose', $service->id) }}" class="btn btn-primary w-100">
                Pilih Layanan
            </a>
        </div>
    </div>
</div>
