@extends('layouts.app')
@section('title', 'Beranda - High&Dry Laundry')

@section('content')
<div class="hero p-5 mb-5">
    <h1 class="fw-bold">Laundry online, cucian beres tanpa antre</h1>
    <p class="lead mb-4">Pesan, pantau status, dan unduh nota dari mana saja.</p>
    <a href="{{ route('services.index') }}" class="btn btn-light btn-lg me-2">Pesan Sekarang</a>
    <a href="{{ route('promos.index') }}" class="btn btn-outline-light btn-lg">Lihat Promo</a>
</div>

@if ($promos->isNotEmpty())
    <h4 class="mb-3">Promo Berjalan</h4>
    <div class="row g-3 mb-5">
        @foreach ($promos as $promo)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="badge text-bg-warning mb-2">{{ $promo->code }}</span>
                        <h5>{{ $promo->name }}</h5>
                        <p class="mb-0 text-muted small">
                            Diskon {{ $promo->discount_type === 'persen' ? $promo->discount_value + 0 . '%' : 'Rp ' . number_format($promo->discount_value, 0, ',', '.') }}
                            &middot; sampai {{ $promo->end_date->format('d/m/Y') }}
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

<h4 class="mb-3">Layanan Populer</h4>
<div class="row g-3">
    @foreach ($popular as $service)
        <div class="col-md-4"><x-service-card :service="$service" /></div>
    @endforeach
</div>
@endsection
