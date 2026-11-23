<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Layanan - Highdry Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Highdry Laundry</a>
            <div class="d-flex">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm me-2">Home</a>
                @auth
                    <a href="{{ route('orders.create') }}" class="btn btn-light btn-sm">Buat Pesanan</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Daftar Layanan Laundry</h2>
        </div>

        <!-- Form Search & Filter -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('services.index') }}" class="row g-3">
                    <div class="col-md-6">
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               class="form-control"
                               placeholder="Cari nama layanan (misal: Cuci Kering, Setrika)...">
                    </div>
                    <div class="col-md-4">
                        <select name="type" class="form-select">
                            <option value="">-- Semua Jenis Layanan --</option>
                            <option value="kiloan" {{ request('type') == 'kiloan' ? 'selected' : '' }}>Kiloan</option>
                            <option value="satuan" {{ request('type') == 'satuan' ? 'selected' : '' }}>Satuan</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Cari</button>
                        @if(request('q') || request('type'))
                            <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar Layanan -->
        <div class="row">
            @forelse($services as $service)
                <x-service-card :service="$service" />
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        Layanan yang Anda cari tidak ditemukan.
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-4">
            {{ $services->links() }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
