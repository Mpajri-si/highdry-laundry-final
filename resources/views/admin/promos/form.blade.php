@extends('layouts.admin')
@section('title', $service->exists ? 'Ubah Layanan' : 'Tambah Layanan')

@section('content')
<h3 class="mb-3">{{ $service->exists ? 'Ubah' : 'Tambah' }} Layanan</h3>
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" enctype="multipart/form-data"
      action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
    @csrf
    @if ($service->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama layanan</label>
            <input name="name" value="{{ old('name', $service->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Jenis</label>
            <select name="type" class="form-select">
                @foreach (['kiloan', 'satuan'] as $t)
                    <option value="{{ $t }}" @selected(old('type', $service->type) === $t)>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Satuan</label>
            <input name="unit" value="{{ old('unit', $service->unit ?? 'kg') }}" class="form-control" placeholder="kg / pcs / pasang">
        </div>
        <div class="col-md-4">
            <label class="form-label">Harga per satuan</label>
            <input type="number" name="price" value="{{ old('price', $service->price) }}" class="form-control @error('price') is-invalid @enderror">
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Estimasi (hari)</label>
            <input type="number" name="estimated_days" value="{{ old('estimated_days', $service->estimated_days ?? 2) }}" class="form-control">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_active" value="1" id="act" class="form-check-input"
                       @checked(old('is_active', $service->exists ? $service->is_active : true))>
                <label for="act" class="form-check-label">Aktif</label>
            </div>
        </div>
        <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $service->description) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label">Gambar (maks. 2 MB)</label>
            <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if ($service->image)
                <img src="{{ asset('storage/' . $service->image) }}" class="mt-2 rounded" style="height:90px">
            @endif
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
</div></div>
@endsection