@extends('layouts.app')
@section('title', 'Promo')

@section('content')
<h3 class="mb-3">Promo dan Diskon</h3>
<div class="row g-3">
    @forelse ($promos as $promo)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <span class="badge text-bg-warning mb-2">{{ $promo->code }}</span>
                <h5>{{ $promo->name }}</h5>
                <p class="text-muted small mb-0">
                    {{ $promo->start_date->format('d/m/Y') }} - {{ $promo->end_date->format('d/m/Y') }}
                </p>
            </div></div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Belum ada promo.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $promos->links() }}</div>
@endsection
