@extends('layouts.admin')
@section('title', 'Kelola Layanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h3 class="mb-0">Kelola Layanan</h3>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari layanan...">
            <button class="btn btn-outline-primary">Cari</button>
        </form>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">+ Tambah Layanan</a>
    </div>
</div>

<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr><th>#</th><th>Gambar</th><th>Nama</th><th>Jenis</th><th>Harga</th><th>Estimasi</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($services as $s)
            <tr>
                <td>{{ $services->firstItem() + $loop->index }}</td>
                <td>
                    @if ($s->image)
                        <img src="{{ asset('storage/' . $s->image) }}" style="height:40px" class="rounded">
                    @else - @endif
                </td>
                <td>{{ $s->name }}</td>
                <td>{{ ucfirst($s->type) }}</td>
                <td>Rp {{ number_format($s->price, 0, ',', '.') }}/{{ $s->unit }}</td>
                <td>{{ $s->estimated_days }} hari</td>
                <td><span class="badge text-bg-{{ $s->is_active ? 'success' : 'secondary' }}">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="d-flex gap-2">
                    <a href="{{ route('admin.services.edit', $s) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                    <form method="POST" action="{{ route('admin.services.destroy', $s) }}" onsubmit="return confirm('Hapus layanan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $services->links() }}</div>
@endsection