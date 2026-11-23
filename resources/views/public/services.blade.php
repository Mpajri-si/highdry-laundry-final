@extends('layouts.app')
@section('title', 'Katalog Layanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h3 class="mb-0">Katalog Layanan</h3>
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari layanan...">
        <select name="type" class="form-select">
            <option value="">Semua jenis</option>
            <option value="kiloan" @selected(request('type') === 'kiloan')>Kiloan</option>
            <option value="satuan" @selected(request('type') === 'satuan')>Satuan</option>
        </select>
        <button class="btn btn-primary">Cari</button>
    </form>
</div>

<div class="row g-3">
    @forelse ($services as $service)
        <div class="col-md-4"><x-service-card :service="$service" /></div>
    @empty
        <div class="col-12"><div class="alert alert-info">Layanan tidak ditemukan.</div></div>
    @endforelse
</div>

<div class="mt-4">{{ $services->links() }}</div>
@endsection
